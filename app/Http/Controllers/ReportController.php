<?php

namespace App\Http\Controllers;

use App\Models\AssetRequest;
use App\Models\InvestmentAnalysis;
use App\Models\InvestmentReport;
use App\Models\Asset;
use App\Models\Category;
use Illuminate\Http\Request;
use PDF;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display finance reports index
     */
    public function financeIndex(Request $request)
    {
        $categories = Category::all();

        // ── Aset yang sudah dibuat (disbursed/asset_created/completed) ──
        $query = Asset::with(['assetRequest.category', 'assetRequest.investmentReport', 'assetRequest.investmentAnalysis']);

        if ($request->filled('start_date')) {
            $query->whereDate('purchase_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('purchase_date', '<=', $request->end_date);
        }
        if ($request->filled('category')) {
            $query->whereHas('assetRequest', fn($q) => $q->where('category_id', $request->category));
        }

        $assets = $query->orderBy('purchase_date', 'desc')->get();

        // ── ROI & Payback dari InvestmentReport (sumber kebenaran) ──
        $reports = \App\Models\InvestmentReport::all();
        $avgRoiTotal = $reports->count() > 0 ? round($reports->avg('roi'), 2) : 0;
        $avgRoiTahunan = $reports->count() > 0 ? round($reports->avg(fn($r) => $r->roi_tahunan), 2) : 0;
        $avgPbpRaw = $reports->count() > 0 ? (float) $reports->avg('payback_period') : 0;

        // Format rata-rata payback: "X Thn Y Bln"
        $pbpY = (int) floor($avgPbpRaw);
        $pbpM = (int) round(($avgPbpRaw - $pbpY) * 12);
        if ($pbpM >= 12) { $pbpY++; $pbpM = 0; }
        $avgPbp = $pbpY . ' Thn' . ($pbpM > 0 ? ' ' . $pbpM . ' Bln' : '');

        // Rata-rata BCR — ambil dari cost_breakdown pada asset_request (bcr tidak ada di investment_reports)
        $bcrFromCba = \App\Models\AssetRequest::whereNotNull('cost_breakdown')->get()
            ->map(function ($r) {
                $cb = $r->cost_breakdown ?? null;
                return is_array($cb) && isset($cb['bcr']) && (float) $cb['bcr'] > 0
                    ? (float) $cb['bcr']
                    : null;
            })->filter();

        $avgBcrGlobal = $bcrFromCba->count() > 0 ? round($bcrFromCba->avg(), 4) : 0;

        // ── Pengajuan Disetujui (approved + setelahnya) ──
        $approvedRequests = AssetRequest::with(['category', 'staff', 'investmentReport'])
            ->whereIn('status', ['approved', 'disbursed', 'funded', 'asset_created', 'completed'])
            ->latest('manager_approved_at')
            ->get();

        // ── Pengajuan Ditolak ──
        $rejectedRequests = AssetRequest::with(['category', 'staff'])
            ->where('status', 'rejected')
            ->latest('manager_approved_at')
            ->get();

        // ── Komposisi Kategori (untuk Donut Chart) ──
        // Berdasarkan total nilai pengajuan yang disetujui per kategori
        $categoryComposition = AssetRequest::with('category')
            ->whereIn('status', ['approved', 'disbursed', 'funded', 'asset_created', 'completed'])
            ->get()
            ->groupBy(fn($r) => $r->category->name ?? 'Lainnya')
            ->map(fn($group) => [
                'count' => $group->count(),
                'total' => $group->sum(fn($r) => $r->estimated_price * $r->quantity),
            ])
            ->sortByDesc('total');

        // ── Metode Pembayaran (untuk Bar Chart) ──
        $paymentMethodStats = \App\Models\FundDisbursement::selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('payment_method')
            ->get()
            ->keyBy('payment_method');

        $paymentMethods = [
            'transfer' => [
                'label' => 'Transfer Bank',
                'count' => $paymentMethodStats->get('transfer')->count ?? 0,
                'total' => $paymentMethodStats->get('transfer')->total ?? 0,
                'color' => '#3b82f6',
            ],
            'cash' => [
                'label' => 'Tunai',
                'count' => $paymentMethodStats->get('cash')->count ?? 0,
                'total' => $paymentMethodStats->get('cash')->total ?? 0,
                'color' => '#10b981',
            ],
        ];

        $stats = [
            'total_assets'      => $assets->count(),
            'total_investment'  => $assets->sum('purchase_price'),
            'avg_roi_total'     => $avgRoiTotal,
            'avg_roi_tahunan'   => $avgRoiTahunan,
            'avg_pbp'           => $avgPbp,
            'avg_bcr'           => $avgBcrGlobal,
            'feasible_count'    => $reports->where('conclusion', 'Layak')->count(),
            'approved_count'    => $approvedRequests->count(),
            'rejected_count'    => $rejectedRequests->count(),
        ];

        return view('finance.reports.index', compact(
            'categories', 'assets', 'stats',
            'approvedRequests', 'rejectedRequests',
            'categoryComposition', 'paymentMethods'
        ));
    }

    /**
     * Display detailed investment analysis report with filters
     */
    public function investmentAnalysisReport(Request $request)
    {
        $categories = Category::all();
        $query = InvestmentAnalysis::with(['assetRequest.category', 'assetRequest.staff']);

        // Filter berdasarkan tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter berdasarkan kelayakan
        if ($request->filled('feasibility')) {
            $query->where('is_feasible', $request->feasibility);
        }

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->whereHas('assetRequest', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // Filter berdasarkan range ROI
        if ($request->filled('roi_min')) {
            $query->where('roi_percentage', '>=', $request->roi_min);
        }

        if ($request->filled('roi_max')) {
            $query->where('roi_percentage', '<=', $request->roi_max);
        }

        $analyses = $query->orderBy('created_at', 'desc')->get();

        // Statistik berdasarkan filter - PERBAIKAN: handle empty collection
        // Hitung rata-rata BCR dari cost_breakdown di assetRequest jika tersedia
        $bcrValues = $analyses->map(function($a) {
            $cb = $a->assetRequest->cost_breakdown ?? null;
            return is_array($cb) && isset($cb['bcr']) ? (float) $cb['bcr'] : null;
        })->filter();
        $avgBcr = $bcrValues->count() > 0 ? round($bcrValues->avg(), 4) : 0;

        $statistics = [
            'total_analyses'     => $analyses->count(),
            'feasible_count'     => $analyses->where('is_feasible', true)->count(),
            'not_feasible_count' => $analyses->where('is_feasible', false)->count(),
            'avg_roi_tahunan'    => $analyses->count() > 0 ? round($analyses->avg('roi_percentage'), 2) : 0,
            'avg_roi_total'      => $analyses->count() > 0 ? round($analyses->avg(fn($a) => $a->roi_total), 2) : 0,
            'avg_pbp'            => (function() use ($analyses) {
                if ($analyses->count() === 0) return '—';
                $raw = (float) $analyses->avg('payback_period');
                $y = (int) floor($raw);
                $m = (int) round(($raw - $y) * 12);
                if ($m >= 12) { $y++; $m = 0; }
                return $y . ' Thn' . ($m > 0 ? ' ' . $m . ' Bln' : '');
            })(),
            'avg_bcr'            => $avgBcr,
            'total_investment'   => $analyses->sum(function($item) {
                return $item->assetRequest->estimated_price ?? 0;
            }),
            'roi_categories'     => [
                'excellent'  => $analyses->where('roi_percentage', '>=', 30)->count(),
                'very_good'  => $analyses->whereBetween('roi_percentage', [20, 29.99])->count(),
                'acceptable' => $analyses->whereBetween('roi_percentage', [10, 19.99])->count(),
                'marginal'   => $analyses->whereBetween('roi_percentage', [0, 9.99])->count(),
                'poor'       => $analyses->where('roi_percentage', '<', 0)->count(),
            ]
        ];

        if ($request->format === 'pdf') {
            return $this->generatePDF($analyses, $statistics, $request);
        }

        return view('finance.reports.investment-analysis', compact('analyses', 'statistics', 'categories'));
    }

    /**
     * Generate PDF report
     */
    private function generatePDF($analyses, $statistics, $request)
    {
        return PDF::loadView('finance.reports.investment-analysis-pdf', [
            'analyses' => $analyses,
            'statistics' => $statistics,
            'filters' => $request->all(),
            'generated_at' => Carbon::now()
        ])->setPaper('A4', 'landscape')
          ->download('laporan-analisis-investasi-' . date('Y-m-d-His') . '.pdf');
    }

    /**
     * Export to Excel/CSV
     */
    public function investmentAnalysisExport(Request $request)
    {
        $query = InvestmentAnalysis::with(['assetRequest.category', 'assetRequest.staff']);

        // Apply filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('feasibility')) {
            $query->where('is_feasible', $request->feasibility);
        }
        if ($request->filled('category_id')) {
            $query->whereHas('assetRequest', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }
        if ($request->filled('roi_min')) {
            $query->where('roi_percentage', '>=', $request->roi_min);
        }
        if ($request->filled('roi_max')) {
            $query->where('roi_percentage', '<=', $request->roi_max);
        }

        $analyses = $query->orderBy('created_at', 'desc')->get();

        $filename = 'laporan-analisis-investasi-' . date('Y-m-d-His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($analyses) {
            $file = fopen('php://output', 'w');
            
            // UTF-8 BOM for Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header CSV
            fputcsv($file, [
                'No',
                'Kode Pengajuan',
                'Nama Aset',
                'Kategori',
                'Pengaju',
                'Harga Perolehan',
                'Umur Ekonomis (Tahun)',
                'Keuntungan/Tahun',
                'ROI(%)',
                'ROI Tahunan (%)',
                'PBP (Tahun)',
                'Kategori ROI',
                'Status Kelayakan',
                'Tanggal Analisis'
            ]);

            // Data rows
            foreach ($analyses as $index => $analysis) {
                $roiCategory = '';
                if ($analysis->roi_percentage >= 30) $roiCategory = 'Sangat Baik';
                elseif ($analysis->roi_percentage >= 20) $roiCategory = 'Baik Sekali';
                elseif ($analysis->roi_percentage >= 10) $roiCategory = 'Layak';
                elseif ($analysis->roi_percentage >= 0) $roiCategory = 'Rendah';
                else $roiCategory = 'Negatif';

                fputcsv($file, [
                    $index + 1,
                    $analysis->assetRequest->request_code ?? '-',
                    $analysis->assetRequest->asset_name ?? '-',
                    $analysis->assetRequest->category->name ?? '-',
                    $analysis->assetRequest->staff->name ?? '-',
                    $analysis->assetRequest->estimated_price ?? 0,
                    $analysis->economic_life ?? 0,
                    $analysis->annual_net_profit ?? 0,
                    number_format($analysis->roi_total, 2, '.', ''),
                    number_format($analysis->roi_tahunan, 2, '.', ''),
                    number_format($analysis->payback_period, 2, '.', ''),
                    $roiCategory,
                    $analysis->is_feasible ? 'Layak' : 'Tidak Layak',
                    $analysis->created_at->format('d-m-Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * STAFF: Staff report index
     */
    public function staffIndex()
    {
        return view('staff.reports.index');
    }

    /**
     * MANAGER: Manager report index
     */
    public function managerIndex(Request $request)
    {
        $query = InvestmentReport::with(['assetRequest.category', 'assetRequest.staff']);

        if ($request->filled('conclusion')) {
            $query->where('conclusion', $request->conclusion);
        }

        if ($request->filled('roi_filter')) {
            $request->roi_filter === 'positive'
                ? $query->where('roi', '>=', 0)
                : $query->where('roi', '<', 0);
        }

        match ($request->input('sort', 'latest')) {
            'oldest'   => $query->oldest(),
            'roi_high' => $query->orderByDesc('roi'),
            'roi_low'  => $query->orderBy('roi'),
            default    => $query->latest(),
        };

        $reports = $query->get();

        return view('manager.reports.index', compact('reports'));
    }

    /**
     * MANAGER: Export manager reports
     */
    public function managerExport(Request $request)
    {
        $reports = InvestmentReport::with(['assetRequest.category', 'assetRequest.staff'])
            ->latest()
            ->get();

        $filename = 'laporan-investasi-manager-' . date('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($reports) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Kode Pengajuan',
                'Nama Aset',
                'Kategori',
                'Staff',
                'Investasi',
                'Arus Kas Tahunan',
                'Umur Ekonomis',
                'ROI(%)',
                'ROI Tahunan (%)',
                'Payback Period',
                'Kesimpulan',
                'Tanggal Laporan',
            ]);

            foreach ($reports as $report) {
                $assetRequest = $report->assetRequest;

                fputcsv($handle, [
                    $assetRequest?->request_code ?? '-',
                    $assetRequest?->asset_name ?? '-',
                    $assetRequest?->category?->name ?? '-',
                    $assetRequest?->staff?->name ?? '-',
                    $assetRequest ? ($assetRequest->estimated_price * $assetRequest->quantity) : 0,
                    $report->annual_cashflow,
                    $report->economic_life,
                    $report->roi_total,
                    $report->roi_tahunan,
                    $report->payback_period,
                    $report->conclusion,
                    $report->created_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * ADMIN: Admin report index
     */
    public function adminIndex()
    {
        return view('admin.reports.index');
    }

    /**
     * FINANCE: General export
     */
    public function export(Request $request)
    {
        //
    }

    /**
     * FINANCE: ROI Report
     */
    public function roiReport()
    {
        $analyses = InvestmentAnalysis::with(['assetRequest.category', 'assetRequest.staff'])
            ->orderBy('roi_percentage', 'desc')
            ->get();
        
        return view('finance.reports.roi', compact('analyses'));
    }

    /**
     * FINANCE: Disbursement Report
     */
    public function disbursementReport()
    {
        return view('finance.reports.disbursement');
    }
}
