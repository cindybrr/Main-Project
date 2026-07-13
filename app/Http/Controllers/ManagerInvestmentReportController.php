<?php

namespace App\Http\Controllers;

use App\Models\AssetRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ManagerInvestmentReportController extends Controller
{
    /**
     * Display investment reports for Manager
     * Filter: per bulan, per aset (asset_request), dengan search
     */
    public function index(Request $request)
    {
        $query = AssetRequest::with(['staff', 'category', 'investmentReport', 'asset'])
            ->whereHas('investmentReport'); // Hanya yang sudah ada laporan investasi

        // Filter by month & year
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $bulan = (int) $request->bulan;
            $tahun = (int) $request->tahun;
            $query->whereMonth('finance_approved_at', $bulan)
                  ->whereYear('finance_approved_at', $tahun);
        }

        // Filter by asset request (pencarian nama aset atau request code)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('asset_name', 'like', "%{$search}%")
                  ->orWhere('request_code', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Order by latest approved
        $query->orderByDesc('finance_approved_at');

        $reports = $query->paginate(12)->withQueryString();

        // Mapping data untuk view dengan perhitungan ulang
        $reports->getCollection()->transform(function ($req) {
            return $this->mapReportData($req);
        });

        // Stats untuk summary cards
        $allReports = AssetRequest::whereHas('investmentReport');
        
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $allReports->whereMonth('finance_approved_at', $request->bulan)
                       ->whereYear('finance_approved_at', $request->tahun);
        }
        
        $statsData = $allReports->with('investmentReport')->get()
            ->map(fn ($r) => $this->mapReportData($r));

        $totalInvestasi = $statsData->sum('acquisition_cost');
        $avgRoiTotal    = $statsData->count() > 0 ? round($statsData->avg('roi_total'), 2) : 0;
        $avgRoiTahunan  = $statsData->count() > 0 ? round($statsData->avg('roi_tahunan'), 2) : 0;
        $feasibleCount  = $statsData->where('is_feasible', true)->count();
        $totalReports   = $statsData->count();

        // Categories for filter
        $categories = \App\Models\Category::orderBy('name')->get();

        // Bulan & Tahun list
        $bulanList = collect(range(1, 12))->map(fn($m) => [
            'value' => $m,
            'label' => Carbon::create()->month($m)->translatedFormat('F'),
        ]);
        
        // Tahun list dinamis: dari tahun pertama ada data sampai 2 tahun ke depan
        $minYear = AssetRequest::whereHas('investmentReport')
            ->min(\DB::raw('YEAR(finance_approved_at)')) ?? now()->year;
        $maxYear = now()->year + 2;
        $tahunList = range($minYear, $maxYear);

        return view('manager.investment-reports.index', compact(
            'reports',
            'totalInvestasi',
            'avgRoiTotal',
            'avgRoiTahunan',
            'feasibleCount',
            'totalReports',
            'categories',
            'bulanList',
            'tahunList'
        ));
    }

    /**
     * Show detail of a single investment report
     */
    public function show($id)
    {
        $assetRequest = AssetRequest::with([
            'staff',
            'category',
            'investmentReport',
            'asset',
            'managerApproval',
            'fundDisbursement'
        ])
        ->whereHas('investmentReport')
        ->findOrFail($id);

        $report = $this->mapReportData($assetRequest);

        return view('manager.investment-reports.show', compact('report', 'assetRequest'));
    }

    /**
     * Map AssetRequest dengan InvestmentReport menjadi object data lengkap
     */
    private function mapReportData(AssetRequest $req): object
    {
        $rep    = $req->investmentReport;
        $cb     = $req->cost_breakdown ?? [];
        $capex  = (float) $req->estimated_price * (int) $req->quantity;
        $life   = (int) ($rep?->economic_life ?? $req->economic_life ?? 0);

        // Annual cashflow dengan koreksi data bulanan lama
        $annualRaw = (float) ($rep?->annual_cashflow ?? $req->expected_cashflow ?? 0);
        if ($life > 0 && $capex > 0 && ($annualRaw * $life) < ($capex * 0.05)
            && (($annualRaw * 12) * $life) >= ($capex * 0.05)) {
            $annualCf = $annualRaw * 12;
        } else {
            $annualCf = $annualRaw;
        }

        $totalBenefit = $annualCf * $life;

        // Total Biaya dari cost_breakdown
        $totalCost = $cb['total_investasi'] ?? $cb['total_biaya'] ?? 0;
        if (!$totalCost) {
            $isCloud = str_contains(strtolower($req->category->name ?? ''), 'cloud');
            if ($isCloud) {
                $cloudCost = ((float)($cb['biaya_langganan_bulanan'] ?? 0) * 12)
                    + (float)($cb['biaya_setup_cloud'] ?? 0)
                    + (float)($cb['biaya_support_tahunan'] ?? 0);
                $totalCost = $cloudCost * (int)($life ?? 1);
            } else {
                $totalCost = (float)($cb['biaya_pengiriman'] ?? 0)
                    + (float)($cb['biaya_setup'] ?? 0)
                    + (float)($cb['biaya_upgrade_awal'] ?? 0);
            }
            $totalCost += $capex;
        }

        // ROI Tahunan = ((Total Benefit - CAPEX) / Umur Ekonomis) / CAPEX * 100
        $roiCalc = ($capex > 0 && $life > 0) ? ((($totalBenefit - $capex) / $life) / $capex) * 100 : 0;
        // ROI= ((Total Benefit - CAPEX) / CAPEX) * 100
        $roiTotal = ($capex > 0) ? (($totalBenefit - $capex) / $capex) * 100 : 0;
        
        // Payback = Investasi Awal / Annual Cashflow
        $paybackCalc = $annualCf > 0 ? $capex / $annualCf : 0;
        
        // BCR = Total Benefit / CAPEX
        $bcrCalc = ($capex > 0) ? $totalBenefit / $capex : 0;
        
        $isFeasible = $roiCalc > 0 && $bcrCalc >= 1;

        // Format Payback Period
        $pbpYears  = (int) floor($paybackCalc);
        $pbpMonths = (int) round(($paybackCalc - $pbpYears) * 12);
        if ($pbpMonths >= 12) {
            $pbpYears++;
            $pbpMonths = 0;
        }
        $paybackLabel = $pbpYears . ' Tahun' . ($pbpMonths > 0 ? ' ' . $pbpMonths . ' Bulan' : '');

        return (object) [
            'id'                  => $req->id,
            'report_id'           => $rep?->id,
            'assetRequest'        => $req,
            'request_code'        => $req->request_code,
            'asset_name'          => $req->asset_name,
            'category'            => $req->category?->name ?? 'N/A',
            'staff_name'          => $req->staff?->name ?? 'N/A',
            'acquisition_cost'    => $capex,
            'annual_cashflow'     => $annualCf,
            'total_benefit'       => $totalBenefit,
            'economic_life'       => $life,
            'roi_total'           => round($roiTotal, 2),
            'roi_tahunan'         => round($roiCalc, 2),
            'roi_percentage'      => round($roiCalc, 2),
            'payback_period'      => round($paybackCalc, 2),
            'payback_label'       => $paybackLabel,
            'bcr'                 => round($bcrCalc, 4),
            'is_feasible'         => $isFeasible,
            'conclusion'          => $rep?->conclusion ?? ($isFeasible ? 'Layak' : 'Tidak Layak'),
            'analyzed_at'         => $req->finance_approved_at ?? $rep?->created_at ?? $req->updated_at,
            'status'              => $req->status,
            'cost_breakdown'      => $cb,
        ];
    }

    /**
     * Export investment reports to Excel
     */
    public function exportExcel(Request $request)
    {
        $query = AssetRequest::with(['staff', 'category', 'investmentReport'])
            ->whereHas('investmentReport');

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('finance_approved_at', $request->bulan)
                  ->whereYear('finance_approved_at', $request->tahun);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('asset_name', 'like', "%{$search}%")
                  ->orWhere('request_code', 'like', "%{$search}%");
            });
        }

        $reports = $query->orderByDesc('finance_approved_at')
            ->get()
            ->map(fn ($r) => $this->mapReportData($r));

        $bulan = $request->filled('bulan') ? $request->bulan : null;
        $tahun = $request->filled('tahun') ? $request->tahun : null;
        
        $periodLabel = 'Semua Periode';
        if ($bulan && $tahun) {
            $periodLabel = Carbon::create()->month((int)$bulan)->translatedFormat('F') . ' ' . $tahun;
        }

        $filename = 'Laporan_Investasi_Manager_' . str_replace(' ', '_', $periodLabel) . '.xls';

        // Build HTML table for Excel
        $html  = '<html xmlns:o="urn:schemas-microsoft-com:office:office" ';
        $html .= 'xmlns:x="urn:schemas-microsoft-com:office:excel" ';
        $html .= 'xmlns="http://www.w3.org/TR/REC-html40">';
        $html .= '<head><meta charset="UTF-8"><style>';
        $html .= 'body{font-family:Arial,sans-serif;font-size:11pt;}';
        $html .= 'table{border-collapse:collapse;width:100%;}';
        $html .= 'th{background-color:#1e3a5f;color:white;padding:8px 10px;border:1px solid #ccc;font-size:11pt;}';
        $html .= 'td{padding:7px 10px;border:1px solid #ddd;font-size:10pt;}';
        $html .= '.title-row td{background-color:#c8005e;color:white;font-size:14pt;font-weight:bold;text-align:center;padding:12px;border:none;}';
        $html .= '.sub-row td{background-color:#1e3a5f;color:white;font-size:10pt;text-align:center;padding:6px;border:none;}';
        $html .= '.num{text-align:right;}';
        $html .= '</style></head><body><table>';

        $html .= '<tr class="title-row"><td colspan="10">LAPORAN INVESTASI ASET</td></tr>';
        $html .= '<tr class="sub-row"><td colspan="10">Periode: ' . $periodLabel . '</td></tr>';
        $html .= '<tr class="sub-row"><td colspan="10">Diekspor: ' . now()->format('d M Y, H:i') . ' WIB</td></tr>';
        $html .= '<tr><td colspan="10" style="border:none;padding:4px;"></td></tr>';

        $html .= '<tr>';
        $html .= '<th>No</th>';
        $html .= '<th>Kode Request</th>';
        $html .= '<th>Nama Aset</th>';
        $html .= '<th>Kategori</th>';
        $html .= '<th>Staff</th>';
        $html .= '<th class="num">Investasi (Rp)</th>';
        $html .= '<th class="num">ROI(%)</th>';
        $html .= '<th class="num">ROI Tahunan (%)</th>';
        $html .= '<th>Payback Period</th>';
        $html .= '<th class="num">BCR</th>';
        $html .= '<th>Kelayakan</th>';
        $html .= '</tr>';

        foreach ($reports as $idx => $rep) {
            $html .= '<tr>';
            $html .= '<td>' . ($idx + 1) . '</td>';
            $html .= '<td>' . htmlspecialchars($rep->request_code) . '</td>';
            $html .= '<td>' . htmlspecialchars($rep->asset_name) . '</td>';
            $html .= '<td>' . htmlspecialchars($rep->category) . '</td>';
            $html .= '<td>' . htmlspecialchars($rep->staff_name) . '</td>';
            $html .= '<td class="num">' . number_format($rep->acquisition_cost, 0, ',', '.') . '</td>';
            $html .= '<td class="num">' . number_format($rep->roi_total, 2, ',', '.') . '</td>';
            $html .= '<td class="num">' . number_format($rep->roi_tahunan, 2, ',', '.') . '</td>';
            $html .= '<td>' . htmlspecialchars($rep->payback_label) . '</td>';
            $html .= '<td class="num">' . number_format($rep->bcr, 4, ',', '.') . '</td>';
            $html .= '<td>' . htmlspecialchars($rep->conclusion) . '</td>';
            $html .= '</tr>';
        }

        $html .= '</table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
