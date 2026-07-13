<?php

namespace App\Http\Controllers;

use App\Models\AssetRequest;
use App\Models\InvestmentAnalysis;
use App\Services\CbaCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvestmentAnalysisController extends Controller
{
    /**
     * Display a listing of investment analyses
     */
    public function index()
    {
        // Sumber data laporan = pengajuan yang sudah dianalisis Finance (punya InvestmentReport).
        // Data lama InvestmentAnalysis (legacy) tidak lagi dipakai karena alur CBA/ROI
        // menyimpan hasil ke InvestmentReport + cost_breakdown.
        $analyses = AssetRequest::with(['staff', 'category', 'investmentReport'])
            ->whereHas('investmentReport')
            ->orderByDesc('finance_approved_at')
            ->orderByDesc('updated_at')
            ->paginate(15);

        $analyses->getCollection()->transform(fn ($req) => $this->mapReportToAnalysis($req));

        return view('finance.investment-analysis.index', compact('analyses'));
    }

    /**
     * Normalisasi AssetRequest + InvestmentReport + cost_breakdown menjadi objek
     * yang kompatibel dengan view laporan analisis investasi.
     */
    private function mapReportToAnalysis(AssetRequest $req): object
    {
        $cb     = $req->cost_breakdown ?? [];
        $rep    = $req->investmentReport;
        $capex  = (float) $req->estimated_price * (int) $req->quantity;
        $life   = (int) ($rep?->economic_life ?? $req->economic_life ?? 0);

        // Recalculate dengan rumus yang benar
        $annualRaw = (float) ($rep?->annual_cashflow ?? $req->expected_cashflow ?? 0);
        // Koreksi data lama: jika tersimpan sebagai bulanan
        if ($life > 0 && $capex > 0 && ($annualRaw * $life) < ($capex * 0.05)
            && (($annualRaw * 12) * $life) >= ($capex * 0.05)) {
            $annualR = $annualRaw * 12;
        } else {
            $annualR = $annualRaw;
        }
        $totalBen   = $annualR * $life;

        // Hitung Total Biaya (Investasi + Operasional)
        $totalCost = $cb['total_investasi'] ?? $cb['total_biaya'] ?? 0;
        if (!$totalCost) {
            $isCloud = str_contains(strtolower($req->category->name ?? ''), 'cloud');
            if ($isCloud) {
                $cbaCloudCostComponents = ((float)($cb['biaya_langganan_bulanan'] ?? 0) * 12)
                    + (float)($cb['biaya_setup_cloud'] ?? 0)
                    + (float)($cb['biaya_support_tahunan'] ?? 0);
                $totalCost = $cbaCloudCostComponents * (int)($life ?? 1);
            } else {
                $totalCost = (float)($cb['biaya_pengiriman'] ?? 0)
                    + (float)($cb['biaya_setup'] ?? 0)
                    + (float)($cb['biaya_upgrade_awal'] ?? 0);
            }
            $totalCost += $capex;
        }

        // ROI = ((Total Penghematan - Harga Pembelian) / Umur Ekonomis) / Harga Pembelian * 100
        $roiCalc    = ($capex > 0 && $life > 0) ? ((($totalBen - $capex) / $life) / $capex) * 100 : 0;
        // Payback = Investasi Awal / Annual Cashflow
        $paybackCalc = $annualR > 0 ? $capex / $annualR : 0;
        // BCR = Total Benefit / Harga Pembelian
        $bcrCalc    = ($capex > 0) ? $totalBen / $capex : 0;
        $isFeasible = $roiCalc > 0 && $bcrCalc >= 1;

        return (object) [
            'id'               => $req->id,
            'report_id'        => $rep?->id,
            'assetRequest'     => $req,
            'acquisition_cost' => $capex,
            'annual_net_profit'=> $annualR,
            'economic_life'    => $life,
            'roi_percentage'   => round($roiCalc, 2),
            'roi_total'        => round(($capex > 0) ? (($totalBen - $capex) / $capex) * 100 : 0, 2),
            'payback_period'   => round($paybackCalc, 4),
            'is_feasible'      => $isFeasible,
            'bcr'              => round($bcrCalc, 4),
            'analyzed_at'      => $req->finance_approved_at ?? $rep?->created_at ?? $req->updated_at,
        ];
    }

    /**
     * Show the form for creating a new analysis
     */
    public function create(AssetRequest $assetRequest)
    {
        // Cek apakah request dalam status finance_review atau submitted
        if (!in_array($assetRequest->status, ['submitted', 'finance_review'])) {
            return redirect()->route('finance.requests.index')
                ->with('error', 'Hanya pengajuan dengan status "Submitted" atau "Finance Review" yang dapat dianalisis.');
        }

        // Cek apakah sudah ada analisis untuk request ini
        $existingAnalysis = InvestmentAnalysis::where('asset_request_id', $assetRequest->id)->first();
        
        if ($existingAnalysis) {
            return redirect()->route('finance.investment-analysis.edit', $existingAnalysis->id)
                ->with('info', 'Analisis sudah ada. Anda dapat mengeditnya.');
        }

        return view('finance.investment-analysis.create', compact('assetRequest'));
    }

    /**
     * Store a newly created analysis in storage.
     * ROI, Payback Period, BCR dihitung server-side dengan rumus yang benar.
     *
     * Input yang diperlukan:
     *   acquisition_cost        = Investasi Awal (harga perolehan, bukan total biaya)
     *   monthly_benefit         = Benefit / penghematan per bulan
     *   monthly_operational_cost= Biaya operasional per bulan (maintenance + listrik)
     *   economic_life           = Umur ekonomis (tahun)
     *   annual_net_profit       = Net benefit per tahun (untuk display & fallback)
     *   feasibility_reason      = Alasan kelayakan
     *   is_feasible             = Keputusan akhir
     *   discount_rate           = Tingkat diskonto (opsional, default 0%)
     *   residual_value          = Nilai sisa (opsional)
     */
    public function store(Request $request, AssetRequest $assetRequest)
    {
        $validated = $request->validate([
            'economic_life'           => 'required|integer|min:1',
            'acquisition_cost'        => 'required|numeric|min:0',
            'monthly_benefit'         => 'required|numeric|min:0',
            'monthly_operational_cost'=> 'required|numeric|min:0',
            'annual_net_profit'       => 'required|numeric',
            'feasibility_reason'      => 'nullable|string|max:1000',
            'discount_rate'           => 'nullable|numeric|min:0',
            'residual_value'          => 'nullable|numeric|min:0',
            'is_feasible'             => 'required|boolean',
        ]);

        // ── Server-side CBA calculation dengan rumus yang benar ───────────────
        $cba = CbaCalculator::calculateFromMonthly(
            (float) $validated['acquisition_cost'],
            (float) $validated['monthly_benefit'],
            (float) $validated['monthly_operational_cost'],
            (int)   $validated['economic_life'],
            (float) ($validated['discount_rate'] ?? 0.0),
            (float) ($validated['residual_value'] ?? 0.0)
        );

        DB::beginTransaction();
        try {
            $analysis = InvestmentAnalysis::create([
                'asset_request_id'  => $assetRequest->id,
                'economic_life'     => $validated['economic_life'],
                'acquisition_cost'  => $validated['acquisition_cost'],
                'annual_net_profit' => $cba['net_benefit_per_year'],
                'roi_percentage'    => $cba['roi_percentage'],
                'payback_period'    => round($cba['payback_period'], 2),
                'is_feasible'       => $validated['is_feasible'],
                'feasibility_reason'=> $validated['feasibility_reason'],
                'analyzed_by'       => Auth::id(),
                'analyzed_at'       => now(),
            ]);

            $updateData = [
                'economic_life'       => $validated['economic_life'],
                'finance_reviewed_at' => now(),
            ];

            if ($validated['is_feasible']) {
                $updateData['status'] = 'manager_review';
                $updateData['finance_notes'] = 'Disetujui berdasarkan analisis investasi. '
                    . 'ROI: ' . number_format($cba['roi_percentage'], 2) . '%, '
                    . 'PBP: ' . $cba['payback_label'] . '. '
                    . 'BCR: ' . ($cba['bcr'] !== null ? number_format($cba['bcr'], 4) : '-') . '. '
                    . ($validated['feasibility_reason'] ?? '')
                    . ' Menunggu approval Manager.';
            } else {
                $updateData['status']           = 'rejected';
                $updateData['finance_notes']    = 'Ditolak berdasarkan analisis investasi. '
                    . 'ROI: ' . number_format($cba['roi_percentage'], 2) . '% (standar minimum > 0%). '
                    . 'BCR: ' . ($cba['bcr'] !== null ? number_format($cba['bcr'], 4) : '-') . '. '
                    . ($validated['feasibility_reason'] ?? '');
                $updateData['rejected_at']      = now();
                $updateData['rejection_reason'] = 'Investasi tidak layak berdasarkan analisis ROI, PBP, dan BCR.';
                $updateData['rejected_by_role'] = 'finance';
            }

            $assetRequest->update($updateData);
            DB::commit();

            $message = $validated['is_feasible']
                ? 'Analisis berhasil disimpan (ROI: ' . number_format($cba['roi_percentage'], 2) . '%, PBP: ' . $cba['payback_label'] . '). Pengajuan dikirim ke Manager!'
                : 'Analisis berhasil disimpan. Pengajuan ditolak karena tidak layak (ROI: ' . number_format($cba['roi_percentage'], 2) . '%).';

            return redirect()->route('finance.requests.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified analysis
     */
    public function show($id)
    {
        $analysis = InvestmentAnalysis::with(['assetRequest.staff', 'assetRequest.category', 'analyzer'])
            ->findOrFail($id);

        return view('finance.investment-analysis.show', compact('analysis'));
    }

    /**
     * Show the form for editing the specified analysis
     */
    public function edit($id)
    {
        $analysis = InvestmentAnalysis::with('assetRequest')->findOrFail($id);
        
        // Hanya bisa edit jika request masih dalam status finance_review, manager_review, atau rejected
        if (!in_array($analysis->assetRequest->status, ['finance_review', 'manager_review', 'rejected'])) {
            return redirect()->route('finance.investment-analysis.index')
                ->with('error', 'Analisis tidak dapat diedit untuk pengajuan dengan status ini.');
        }

        return view('finance.investment-analysis.edit', compact('analysis'));
    }

    /**
     * Update the specified analysis in storage.
     * Semua kalkulasi dilakukan server-side dengan rumus yang benar.
     */
    public function update(Request $request, $id)
    {
        $analysis     = InvestmentAnalysis::findOrFail($id);
        $assetRequest = $analysis->assetRequest;

        $validated = $request->validate([
            'economic_life'           => 'required|integer|min:1',
            'acquisition_cost'        => 'required|numeric|min:0',
            'monthly_benefit'         => 'required|numeric|min:0',
            'monthly_operational_cost'=> 'required|numeric|min:0',
            'annual_net_profit'       => 'required|numeric',
            'is_feasible'             => 'required|boolean',
            'feasibility_reason'      => 'nullable|string|max:1000',
            'discount_rate'           => 'nullable|numeric|min:0',
            'residual_value'          => 'nullable|numeric|min:0',
        ]);

        // ── Server-side CBA calculation ───────────────────────────────────────
        $cba = CbaCalculator::calculateFromMonthly(
            (float) $validated['acquisition_cost'],
            (float) $validated['monthly_benefit'],
            (float) $validated['monthly_operational_cost'],
            (int)   $validated['economic_life'],
            (float) ($validated['discount_rate'] ?? 0.0),
            (float) ($validated['residual_value'] ?? 0.0)
        );

        DB::beginTransaction();
        try {
            $analysis->update([
                'economic_life'     => $validated['economic_life'],
                'acquisition_cost'  => $validated['acquisition_cost'],
                'annual_net_profit' => $cba['net_benefit_per_year'],
                'roi_percentage'    => $cba['roi_percentage'],
                'payback_period'    => round($cba['payback_period'], 2),
                'is_feasible'       => $validated['is_feasible'],
                'feasibility_reason'=> $validated['feasibility_reason'],
                'analyzed_at'       => now(),
            ]);

            $updateData = [
                'economic_life' => $validated['economic_life'],
            ];

            if ($validated['is_feasible']) {
                $updateData['status'] = 'manager_review';
                $updateData['finance_notes'] = 'Disetujui berdasarkan analisis investasi (updated). '
                    . 'ROI: ' . number_format($cba['roi_percentage'], 2) . '%, '
                    . 'PBP: ' . $cba['payback_label'] . '. '
                    . 'BCR: ' . ($cba['bcr'] !== null ? number_format($cba['bcr'], 4) : '-') . '. '
                    . ($validated['feasibility_reason'] ?? '')
                    . ' Menunggu approval Manager.';
                $updateData['rejected_at']      = null;
                $updateData['rejection_reason'] = null;
                $updateData['rejected_by_role'] = null;
            } else {
                $updateData['status']           = 'rejected';
                $updateData['finance_notes']    = 'Ditolak berdasarkan analisis investasi (updated). '
                    . 'ROI: ' . number_format($cba['roi_percentage'], 2) . '% (standar minimum > 0%). '
                    . 'BCR: ' . ($cba['bcr'] !== null ? number_format($cba['bcr'], 4) : '-') . '. '
                    . ($validated['feasibility_reason'] ?? '');
                $updateData['rejected_at']      = now();
                $updateData['rejection_reason'] = 'Investasi tidak layak berdasarkan analisis ROI, PBP, dan BCR.';
                $updateData['rejected_by_role'] = 'finance';
            }

            $assetRequest->update($updateData);
            DB::commit();

            return redirect()->route('finance.investment-analysis.show', $analysis->id)
                ->with('success', 'Analisis investasi berhasil diperbarui! '
                    . 'ROI: ' . number_format($cba['roi_percentage'], 2) . '%, '
                    . 'PBP: ' . $cba['payback_label']);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * FINANCE: Cetak dari InvestmentReport (data legacy/lama) — download PDF
     */
    public function printReport(Request $request, $id)
    {
        $report = \App\Models\InvestmentReport::with(['assetRequest.staff', 'assetRequest.category'])
            ->findOrFail($id);

        if ($request->get('download') === '1') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'finance.investment-analysis.print-report',
                compact('report')
            )
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont'          => 'Arial',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => false,
                'dpi'                  => 150,
            ]);

            $filename = 'Analisis-Investasi-' . $report->assetRequest->request_code . '.pdf';

            return $pdf->download($filename);
        }

        return view('finance.investment-analysis.print-report', compact('report'))
            ->with('previewMode', true);
    }

    /**
     * FINANCE: Cetak semua laporan analisis investasi sebagai PDF
     */
    public function printAll(Request $request)
    {
        $query = AssetRequest::with(['staff', 'category', 'investmentReport'])
            ->whereHas('investmentReport');

        // Filter opsional dari query string (berdasarkan tanggal disetujui Finance)
        if ($request->filled('start_date')) {
            $query->whereDate('finance_approved_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('finance_approved_at', '<=', $request->end_date);
        }

        $analyses = $query->orderByDesc('finance_approved_at')->get()
            ->map(fn ($req) => $this->mapReportToAnalysis($req));

        $totalSpending  = $analyses->sum('acquisition_cost');
        $avgRoi         = $analyses->count() > 0 ? round($analyses->avg('roi_percentage'), 2) : 0;
        $avgPbpRaw      = $analyses->count() > 0 ? (float) $analyses->avg('payback_period') : 0;
        $pbpAllY = (int) floor($avgPbpRaw); $pbpAllM = (int) round(($avgPbpRaw - $pbpAllY) * 12);
        if ($pbpAllM >= 12) { $pbpAllY++; $pbpAllM = 0; }
        $avgPbp         = $pbpAllY . ' Thn' . ($pbpAllM > 0 ? ' ' . $pbpAllM . ' Bln' : '');
        $bcrValues      = $analyses->pluck('bcr')->filter(fn ($v) => $v !== null);
        $avgBcr         = $bcrValues->count() > 0 ? round($bcrValues->avg(), 4) : 0;
        $feasibleCount  = $analyses->where('is_feasible', true)->count();
        $periodLabel    = 'Semua Periode';

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $periodLabel = \Carbon\Carbon::parse($request->start_date)->translatedFormat('d F Y')
                         . ' — '
                         . \Carbon\Carbon::parse($request->end_date)->translatedFormat('d F Y');
        } elseif ($request->filled('start_date')) {
            $periodLabel = 'Sejak ' . \Carbon\Carbon::parse($request->start_date)->translatedFormat('d F Y');
        } elseif ($request->filled('end_date')) {
            $periodLabel = 'Sampai ' . \Carbon\Carbon::parse($request->end_date)->translatedFormat('d F Y');
        }

        return view('finance.investment-analysis.print-all', compact(
            'analyses', 'totalSpending', 'avgRoi', 'avgPbp', 'avgBcr',
            'feasibleCount', 'periodLabel'
        ));
    }

    /**
     * FINANCE: Cetak laporan analisis tunggal (lampiran persetujuan) — download PDF
     */
    public function printSingle(Request $request, $id)
    {
        $analysis = InvestmentAnalysis::with(['assetRequest.staff', 'assetRequest.category', 'analyzer'])
            ->findOrFail($id);

        if ($request->get('download') === '1') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'finance.investment-analysis.print-single',
                compact('analysis')
            )
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont'     => 'Arial',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'dpi'             => 150,
            ]);

            $filename = 'Analisis-Investasi-' . $analysis->assetRequest->request_code . '.pdf';

            return $pdf->download($filename);
        }

        return view('finance.investment-analysis.print-single', compact('analysis'))
            ->with('previewMode', true);
    }

    /**
     * FINANCE: Cetak laporan bulanan ringkasan semua aset
     */
    public function printMonthly(Request $request)
    {
        $month = $request->get('month');

        if ($month) {
            [$year, $mon] = explode('-', $month);

            $analyses = AssetRequest::with(['staff', 'category', 'investmentReport'])
                ->whereHas('investmentReport')
                ->whereYear('finance_approved_at', $year)
                ->whereMonth('finance_approved_at', $mon)
                ->orderByDesc('finance_approved_at')
                ->get()
                ->map(fn ($req) => $this->mapReportToAnalysis($req));

            $totalSpending = $analyses->sum('acquisition_cost');
            $avgRoi        = $analyses->count() > 0 ? round($analyses->avg('roi_percentage'), 2) : 0;
            $avgPbpRawMo   = $analyses->count() > 0 ? (float) $analyses->avg('payback_period') : 0;
            $pbpMoY = (int) floor($avgPbpRawMo); $pbpMoM = (int) round(($avgPbpRawMo - $pbpMoY) * 12);
            if ($pbpMoM >= 12) { $pbpMoY++; $pbpMoM = 0; }
            $avgPbp        = $pbpMoY . ' Thn' . ($pbpMoM > 0 ? ' ' . $pbpMoM . ' Bln' : '');
            $feasibleCount = $analyses->where('is_feasible', true)->count();
            $bcrValues     = $analyses->pluck('bcr')->filter(fn ($v) => $v !== null);
            $avgBcr        = $bcrValues->count() > 0 ? round($bcrValues->avg(), 4) : 0;
            $periodLabel   = \Carbon\Carbon::createFromDate($year, $mon, 1)->translatedFormat('F Y');
        } else {
            $analyses      = collect();
            $totalSpending = 0;
            $avgRoi        = 0;
            $avgPbp        = '0 Thn';
            $feasibleCount = 0;
            $avgBcr        = 0;
            $periodLabel   = '';
        }

        return view('finance.investment-analysis.print-monthly', compact(
            'analyses', 'totalSpending', 'avgRoi', 'avgPbp', 'avgBcr',
            'feasibleCount', 'periodLabel', 'month'
        ));
    }

    /**
     * Remove the specified analysis from storage
     */
    public function destroy($id)
    {
        $analysis = InvestmentAnalysis::findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Kembalikan status asset request ke submitted (awal)
            $analysis->assetRequest->update([
                'status' => 'submitted',
                'finance_notes' => null,
                'finance_reviewed_at' => null,
                'rejected_at' => null,
                'rejection_reason' => null,
                'rejected_by_role' => null,
            ]);

            $analysis->delete();

            DB::commit();

            return redirect()->route('finance.investment-analysis.index')
                ->with('success', 'Analisis berhasil dihapus dan status pengajuan dikembalikan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}