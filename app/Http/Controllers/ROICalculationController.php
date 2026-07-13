<?php

namespace App\Http\Controllers;

use App\Models\AssetRequest;
use App\Models\InvestmentReport;
use App\Services\CbaCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ROICalculationController extends Controller
{
    /**
     * Tampilkan halaman Kalkulator ROI & Payback Period interaktif
     */
    public function roiCalculator($id)
    {
        $request = AssetRequest::with(['investmentReport', 'category', 'staff'])->findOrFail($id);

        return view('finance.roi-calculator', compact('request'));
    }

    public function create($id)
    {
        $request = AssetRequest::findOrFail($id);

        return view('finance.analysis.create', compact('request'));
    }

    /**
     * Simpan dari form manual (non-inline)
     *
     * Input yang diterima:
     *   benefit_per_bulan         = Penghematan / benefit per bulan
     *   biaya_operasional_per_bulan = Total biaya operasional per bulan (maintenance + listrik)
     *   economic_life             = Umur ekonomis (tahun)
     */
    public function store(Request $request, $id)
    {
        $asset = AssetRequest::findOrFail($id);

        $request->validate([
            'benefit_per_bulan'           => 'required|numeric|min:0',
            'biaya_operasional_per_bulan' => 'required|numeric|min:0',
            'economic_life'               => 'required|integer|min:1',
        ]);

        $investasiAwal              = (float) $asset->estimated_price * (int) $asset->quantity;
        $benefitPerBulan            = (float) $request->benefit_per_bulan;
        $biayaOperasionalPerBulan   = (float) $request->biaya_operasional_per_bulan;
        $umurEkonomis               = (int)   $request->economic_life;

        $cba = CbaCalculator::calculateFromMonthly(
            $investasiAwal,
            $benefitPerBulan,
            $biayaOperasionalPerBulan,
            $umurEkonomis
        );

        InvestmentReport::updateOrCreate(
            ['asset_request_id' => $asset->id],
            [
                'annual_cashflow' => $cba['annual_benefit'],
                'economic_life'   => $umurEkonomis,
                'roi'             => $cba['roi_total'],
                'payback_period'  => round($cba['payback_period'], 2),
                'conclusion'      => $cba['roi_total'] > 0 ? 'Layak' : 'Tidak Layak',
            ]
        );

        return redirect()
            ->route('finance.requests.show', $asset->id)
            ->with('success', 'Analisis ROI & Payback berhasil disimpan. '
                . 'ROI: ' . number_format($cba['roi_percentage'], 2) . '%, '
                . 'PBP: ' . $cba['payback_label']);
    }

    /**
     * Simpan hasil kalkulasi dari modal inline (input manual Finance).
     *
     * Menerima nilai yang sudah dihitung di sisi client:
     *   benefit_per_bulan, biaya_operasional_per_bulan, economic_life
     * Lalu server menghitung ulang untuk memastikan keakuratan.
     */
    public function saveCalculation(Request $request, $id)
    {
        $request->validate([
            'benefit_per_bulan'           => 'required|numeric|min:0',
            'biaya_operasional_per_bulan' => 'required|numeric|min:0',
            'economic_life'               => 'required|integer|min:1',
            'conclusion'                  => 'required|in:Layak,Tidak Layak',
        ]);

        $assetRequest               = AssetRequest::findOrFail($id);
        $investasiAwal              = (float) $assetRequest->estimated_price * (int) $assetRequest->quantity;
        $benefitPerBulan            = (float) $request->benefit_per_bulan;
        $biayaOperasionalPerBulan   = (float) $request->biaya_operasional_per_bulan;
        $umurEkonomis               = (int)   $request->economic_life;

        // Server-side recalculation
        $cba = CbaCalculator::calculateFromMonthly(
            $investasiAwal,
            $benefitPerBulan,
            $biayaOperasionalPerBulan,
            $umurEkonomis
        );

        // Simpan annual benefit dan cost_breakdown ke asset_request
        $cb = $assetRequest->cost_breakdown ?? [];
        $cb['roi'] = round($cba['roi_tahunan'], 2);
        $cb['roi_tahunan'] = round($cba['roi_tahunan'], 2);
        $cb['roi_total'] = round($cba['roi_total'], 2);
        $cb['payback'] = round($cba['payback_period'], 2);
        $cb['bcr'] = round($cba['bcr'], 2);
        $cb['total_investasi'] = $investasiAwal;
        $cb['total_benefit'] = $cba['total_benefit'];

        $assetRequest->update([
            'expected_cashflow' => $cba['annual_benefit'],
            'cost_breakdown'    => $cb,
        ]);

        InvestmentReport::updateOrCreate(
            ['asset_request_id' => $assetRequest->id],
            [
                'annual_cashflow' => $cba['annual_benefit'],
                'economic_life'   => $umurEkonomis,
                'roi'             => $cba['roi_total'],
                'payback_period'  => round($cba['payback_period'], 2),
                'conclusion'      => $cba['roi_total'] > 0 ? 'Layak' : 'Tidak Layak',
            ]
        );

        // Jika request adalah AJAX, return JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'            => true,
                'message'            => 'Hasil kalkulasi berhasil disimpan.',
                'roi'                => $cba['roi_percentage'],
                'payback_period'     => round($cba['payback_period'], 2),
                'payback_label'      => $cba['payback_label'],
                'annual_benefit'     => $cba['annual_benefit'],
                'net_benefit_per_year'=> $cba['net_benefit_per_year'],
                'total_benefit'      => $cba['total_benefit'],
                'total_costs'        => $cba['total_costs'],
                'bcr'                => $cba['bcr'],
                'conclusion'         => $cba['roi_percentage'] > 0 ? 'Layak' : 'Tidak Layak',
            ]);
        }

        // Untuk regular form submission, redirect dengan pesan sukses
        return redirect()
            ->route('finance.requests.show', $assetRequest->id)
            ->with('success', 'Hasil analisis BCR/ROI berhasil disimpan! ROI: ' . number_format($cba['roi_percentage'], 2) . '%, BCR: ' . number_format($cba['bcr'], 2) . ', Payback: ' . $cba['payback_label']);
    }

    /**
     * Hitung ROI otomatis dari data yang sudah tersimpan di AssetRequest.
     *
     * Menggunakan:
     *   estimated_price × quantity  = investasi awal
     *   expected_cashflow           = benefit per tahun (disimpan sebagai tahunan)
     *   economic_life               = umur ekonomis
     *
     * Catatan: biaya operasional di sini diasumsikan 0 jika tidak tersedia
     * karena data lama hanya menyimpan cashflow bersih.
     */
    public function calculateROI($id)
    {
        $assetRequest = AssetRequest::findOrFail($id);

        $investasiAwal = (float) $assetRequest->estimated_price * (int) $assetRequest->quantity;
        $umurEkonomis  = (int)   $assetRequest->economic_life;
        $rawCashflow   = (float) $assetRequest->expected_cashflow;

        if ($investasiAwal <= 0 || $rawCashflow <= 0 || $umurEkonomis <= 0) {
            return redirect()
                ->back()
                ->with('error', 'Data pengajuan tidak valid untuk perhitungan ROI. Pastikan investasi awal, cashflow, dan umur ekonomis sudah diisi.');
        }

        // Deteksi apakah expected_cashflow tersimpan sebagai BULANAN atau TAHUNAN.
        // Heuristik: total benefit dari nilai tahunan harusnya masuk akal dibanding investasi.
        // Jika rawCashflow × umurEkonomis < 10% investasi, kemungkinan nilai bulanan.
        $totalBenefitAsAnnual  = $rawCashflow * $umurEkonomis;
        $totalBenefitAsMonthly = ($rawCashflow * 12) * $umurEkonomis;

        // Jika nilai annual terlalu kecil (< 5% investasi) tapi × 12 masuk akal → pakai sebagai bulanan
        $annualBenefit = $rawCashflow;
        if ($totalBenefitAsAnnual < $investasiAwal * 0.05 && $totalBenefitAsMonthly >= $investasiAwal * 0.05) {
            $annualBenefit = $rawCashflow * 12;  // koreksi: tersimpan sebagai bulanan
        }

        $benefitPerBulan = $annualBenefit / 12;

        // Ambil biaya operasional dari cost_breakdown jika ada
        $cbaData             = $assetRequest->cost_breakdown ?? [];
        $biayaOpPerBulan     = (float) ($cbaData['annual_operational_cost'] ?? 0) / 12;
        if ($biayaOpPerBulan <= 0) {
            $biayaOpPerBulan = (float) ($cbaData['total_setelah_per_bulan'] ?? 0);
        }

        $cba = CbaCalculator::calculateFromMonthly(
            $investasiAwal,
            $benefitPerBulan,
            $biayaOpPerBulan,
            $umurEkonomis
        );

        // Update expected_cashflow dan cost_breakdown di asset_request menjadi TAHUNAN
        $cb = $assetRequest->cost_breakdown ?? [];
        $cb['roi'] = round($cba['roi_tahunan'], 2);
        $cb['roi_tahunan'] = round($cba['roi_tahunan'], 2);
        $cb['roi_total'] = round($cba['roi_total'], 2);
        $cb['payback'] = round($cba['payback_period'], 2);
        $cb['bcr'] = round($cba['bcr'], 2);
        $cb['total_investasi'] = $investasiAwal;
        $cb['total_benefit'] = $cba['total_benefit'];

        $assetRequest->update([
            'expected_cashflow' => $cba['annual_benefit'],
            'cost_breakdown'    => $cb,
        ]);

        // Update investmentReport dengan nilai yang benar
        InvestmentReport::updateOrCreate(
            ['asset_request_id' => $assetRequest->id],
            [
                'annual_cashflow' => $cba['annual_benefit'],  // simpan sebagai TAHUNAN
                'economic_life'   => $umurEkonomis,
                'roi'             => $cba['roi_total'],
                'payback_period'  => round($cba['payback_period'], 2),
                'conclusion'      => $cba['roi_total'] > 0 ? 'Layak' : 'Tidak Layak',
            ]
        );

        return redirect()
            ->back()
            ->with(
                'success',
                'Perhitungan ROI berhasil diperbarui! '
                . 'ROI: '    . number_format($cba['roi_percentage'], 2) . '%, '
                . 'Payback: ' . $cba['payback_label'] . ', '
                . 'BCR: '    . ($cba['bcr'] !== null ? number_format($cba['bcr'], 2) : '—') . ', '
                . 'Kesimpulan: ' . ($cba['roi_percentage'] > 0 ? 'Layak' : 'Tidak Layak')
            );
    }
}