<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ROICalculationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ManagerApprovalController;
use App\Http\Controllers\AssetEvidenceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\JurnalUmumController;
use App\Http\Controllers\BukuBesarController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\MasterAssetController;
use App\Http\Controllers\InvestmentAnalysisController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
})->name('landing');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| PUBLIC API ROUTES (Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Categories API - accessible to all authenticated users for dropdowns
    Route::get('/api/categories', [CategoryController::class, 'apiAll'])
        ->name('api.categories');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT (KUNCI UTAMA)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return match (auth()->user()->role) {
        'staff'   => redirect()->route('staff.dashboard'),
        'finance' => redirect()->route('finance.dashboard'),
        'manager' => redirect()->route('manager.dashboard'),
        'admin'   => redirect()->route('admin.dashboard'),
        default   => abort(403, 'Role tidak dikenali'),
    };
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| STAFF ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('staff')
    ->middleware(['auth', 'role:staff'])
    ->name('staff.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [PurchaseRequestController::class, 'staffDashboard'])
            ->name('dashboard');

        // Asset Requests CRUD
        Route::prefix('request')->name('request.')->group(function () {
            Route::get('/', [PurchaseRequestController::class, 'staffIndex'])->name('index');
            Route::get('/create', [PurchaseRequestController::class, 'create'])->name('create');
            Route::post('/', [PurchaseRequestController::class, 'store'])->name('store');
            Route::get('/{id}', [PurchaseRequestController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [PurchaseRequestController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PurchaseRequestController::class, 'update'])->name('update');
            Route::delete('/{id}', [PurchaseRequestController::class, 'destroy'])->name('destroy');
        });

        // Purchase Evidence Management (staff: read-only + upload saja)
        Route::prefix('evidence')->name('evidence.')->group(function () {
            Route::get('/', [AssetEvidenceController::class, 'index'])
                ->name('index');
            Route::get('/create', [AssetEvidenceController::class, 'create'])
                ->name('create');
            Route::post('/', [AssetEvidenceController::class, 'store'])
                ->name('store');
            Route::get('/{evidence}', [AssetEvidenceController::class, 'show'])
                ->name('show');
            Route::get('/{evidence}/download', [AssetEvidenceController::class, 'download'])
                ->name('download');
            Route::get('/{evidence}/reupload', [AssetEvidenceController::class, 'reuploadForm'])
                ->name('reupload');
            Route::post('/{evidence}/reupload', [AssetEvidenceController::class, 'reuploadStore'])
                ->name('reupload.store');
        });

        // Assets (Read-only)
        Route::prefix('assets')->name('assets.')->group(function () {
            Route::get('/', [AssetController::class, 'staffIndex'])->name('index');
            Route::get('/{id}', [AssetController::class, 'staffShow'])->name('show');
        });

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'staffIndex'])->name('index');
        });

        // API Master Assets (untuk dropdown form create)
        Route::get('/master-assets/api', [MasterAssetController::class, 'apiForStaff'])
     ->name('master-assets.api');
    });

/*
|--------------------------------------------------------------------------
| FINANCE ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('finance')
    ->middleware(['auth', 'role:finance'])
    ->name('finance.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [PaymentController::class, 'dashboard'])
            ->name('dashboard');

        // Requests Management
        Route::prefix('requests')->name('requests.')->group(function () {
            Route::get('/', [PurchaseRequestController::class, 'financeIndex'])
                ->name('index');
            
            Route::get('/{id}', [PurchaseRequestController::class, 'financeShow'])
                ->name('show');
            
            // ✅ Review Pengajuan
            Route::post('/{id}/review', [PurchaseRequestController::class, 'financeReview'])
                ->name('review');
            
            // ✅ Kalkulator ROI - Halaman interaktif
            Route::get('/{id}/roi-calculator', [ROICalculationController::class, 'roiCalculator'])
                ->name('roi.calculator');

            // ✅ Calculate ROI - dari modal inline (POST dengan data form)
            Route::post('/{id}/calculate-roi', [ROICalculationController::class, 'calculateROI'])
                ->name('calculate_roi');

            // ✅ Save kalkulasi dari modal (dengan input manual)
            Route::post('/{id}/save-calculation', [ROICalculationController::class, 'saveCalculation'])
                ->name('save_calculation');

            // ✅ Simpan Cost-Benefit Analysis dari Finance (AJAX inline)
            Route::post('/{id}/save-cba', [PurchaseRequestController::class, 'saveCba'])
                ->name('save_cba');

            // ✅ CBA Analysis — Halaman Standalone
            Route::get('/{id}/cba', [PurchaseRequestController::class, 'showCba'])
                ->name('cba');
            Route::post('/{id}/cba', [PurchaseRequestController::class, 'storeCbaAnalysis'])
                ->name('cba.store');
            
            // ✅ Approve Final
            Route::post('/{id}/approve', [PaymentController::class, 'finalApprove'])
                ->name('approve');
            
            // ✅ Create Asset dari Approved Request
            Route::post('/{id}/create-asset', [AssetController::class, 'storeFromApprovedRequest'])
                ->name('asset.create');
        });

        // Payment/Disbursement routes
        Route::prefix('payment')->name('payment.')->group(function () {
            Route::get('/',                [PaymentController::class, 'index'])
                ->name('index');
            Route::get('/{id}/disburse',   [PaymentController::class, 'showDisburse'])
                ->name('disburse');
            Route::post('/{id}/disburse',  [PaymentController::class, 'processDisburse'])
                ->name('disburse.process');
        });

        // Assets Management
        Route::prefix('assets')->name('assets.')->group(function () {
            Route::get('/', [AssetController::class, 'financeIndex'])
                ->name('index');
            
            Route::get('/{id}', [AssetController::class, 'financeShow'])
                ->name('show');
            
            Route::get('/{id}/edit', [AssetController::class, 'edit'])
                ->name('edit');
            
            Route::put('/{id}', [AssetController::class, 'update'])
                ->name('update');
            
            Route::delete('/{id}', [AssetController::class, 'destroy'])
                ->name('destroy');
        });

        // ✅ Evidence Review - FIXED: Menggunakan POST method untuk approve & reject
        Route::prefix('evidence')->name('evidence.')->group(function () {
            Route::get('/', [AssetEvidenceController::class, 'financeIndex'])
                ->name('index');
            Route::get('/{id}', [AssetEvidenceController::class, 'financeShow'])
                ->name('show');
            Route::get('/{evidence}/download', [AssetEvidenceController::class, 'download'])
                ->name('download');
            
            // ✅ PERBAIKAN: Gunakan POST method (bukan PUT)
            Route::post('/{id}/approve', [AssetEvidenceController::class, 'approve'])
                ->name('approve');
            Route::post('/{id}/reject', [AssetEvidenceController::class, 'reject'])
                ->name('reject');
            Route::post('/{id}/revise', [AssetEvidenceController::class, 'revise'])
                ->name('revise');
        });

        // Reports - FIXED: Gabungkan semua route reports menjadi satu group
        Route::prefix('reports')->name('reports.')->group(function () {
            // Index/Dashboard Laporan
            Route::get('/', [ReportController::class, 'financeIndex'])
                ->name('index');
            
            // Export Umum
            Route::get('/export', [ReportController::class, 'export'])
                ->name('export');
            
            // Laporan ROI
            Route::get('/roi', [ReportController::class, 'roiReport'])
                ->name('roi');
            
            // Laporan Pencairan Dana
            Route::get('/disbursement', [ReportController::class, 'disbursementReport'])
                ->name('disbursement');

            // ✅ Cetak Laporan Bulanan (ringkasan semua aset)
            Route::get('/print-monthly', [InvestmentAnalysisController::class, 'printMonthly'])
                ->name('print-monthly');

            // ✅ Cetak dari InvestmentReport (data lama/legacy)
            Route::get('/print-report/{id}', [InvestmentAnalysisController::class, 'printReport'])
                ->name('print-report');
        });

        // Investment Analysis
        Route::prefix('investment-analysis')->name('investment-analysis.')->group(function () {
            Route::get('/', [InvestmentAnalysisController::class, 'index'])->name('index');
            Route::get('/print-all', [InvestmentAnalysisController::class, 'printAll'])->name('print-all');
            Route::get('/{id}', [InvestmentAnalysisController::class, 'show'])->name('show');
            Route::get('/{id}/print', [InvestmentAnalysisController::class, 'printSingle'])->name('print');
        });

        // Chart of Accounts (COA)
        Route::resource('coa', ChartOfAccountController::class)->except(['show', 'destroy']);

        // Master Data Aset
        Route::prefix('master-assets')->name('master-assets.')->group(function () {
            Route::get('/',           [MasterAssetController::class, 'index'])->name('index');
            Route::get('/create',     [MasterAssetController::class, 'create'])->name('create');
            Route::post('/',          [MasterAssetController::class, 'store'])->name('store');
            Route::get('/api',        [MasterAssetController::class, 'apiList'])->name('api');
            Route::get('/{id}',       [MasterAssetController::class, 'show'])->name('show');
            Route::get('/{id}/edit',  [MasterAssetController::class, 'edit'])->name('edit');
            Route::put('/{id}',       [MasterAssetController::class, 'update'])->name('update');
            Route::delete('/{id}',    [MasterAssetController::class, 'destroy'])->name('destroy');
        });

        // Jurnal Umum
        Route::prefix('jurnal-umum')->name('jurnal-umum.')->group(function () {
            Route::get('/', [JurnalUmumController::class, 'index'])->name('index');
            Route::get('/export-excel', [JurnalUmumController::class, 'exportExcel'])->name('export-excel');
        });

        // Buku Besar
        Route::prefix('buku-besar')->name('buku-besar.')->group(function () {
            Route::get('/', [BukuBesarController::class, 'index'])->name('index');
            Route::get('/export-excel', [BukuBesarController::class, 'exportExcel'])->name('export-excel');
        });

        // Master Data Kategori (Finance only)
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->name('index');
            Route::get('/create', [CategoryController::class, 'create'])->name('create');
            Route::post('/', [CategoryController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
            Route::get('/api', [CategoryController::class, 'apiAll'])->name('api');
        });
    });

/*
|--------------------------------------------------------------------------
| MANAGER ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('manager')
    ->middleware(['auth', 'role:manager'])
    ->name('manager.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [ManagerApprovalController::class, 'dashboard'])
            ->name('dashboard');

        // Approvals Management
        Route::prefix('approvals')->name('approvals.')->group(function () {
            Route::get('/', [ManagerApprovalController::class, 'index'])
                ->name('index');
            
            Route::get('/{id}', [ManagerApprovalController::class, 'show'])
                ->name('show');
            
            // Decision Route (Main)
            Route::post('/{id}/decision', [ManagerApprovalController::class, 'decision'])
                ->name('decision');

            // Minta Revisi
            Route::post('/{id}/revision', [ManagerApprovalController::class, 'requestRevision'])
                ->name('revision');

            // Alternative routes (optional)
            Route::post('/{id}/approve', [ManagerApprovalController::class, 'approve'])
                ->name('approve');

            Route::post('/{id}/reject', [ManagerApprovalController::class, 'reject'])
                ->name('reject');
        });

        // Monitor Pengajuan Tim
        Route::get('/monitor', [ManagerApprovalController::class, 'monitor'])
            ->name('monitor');

        // Assets View (Read-only)
        Route::prefix('assets')->name('assets.')->group(function () {
            Route::get('/', [AssetController::class, 'managerIndex'])
                ->name('index');
            
            Route::get('/{id}', [AssetController::class, 'managerShow'])
                ->name('show');
        });

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'managerIndex'])
                ->name('index');
            
            Route::get('/export', [ReportController::class, 'managerExport'])
                ->name('export');
        });

        // Investment Reports (Laporan Investasi Finance)
        Route::prefix('investment-reports')->name('investment-reports.')->group(function () {
            Route::get('/', [\App\Http\Controllers\ManagerInvestmentReportController::class, 'index'])
                ->name('index');
            
            Route::get('/{id}', [\App\Http\Controllers\ManagerInvestmentReportController::class, 'show'])
                ->name('show');
            
            Route::get('/export/excel', [\App\Http\Controllers\ManagerInvestmentReportController::class, 'exportExcel'])
                ->name('export-excel');
        });
    });

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            $stats = [
                'total_users'     => \App\Models\User::count(),
                'staff'           => \App\Models\User::where('role', 'staff')->count(),
                'finance'         => \App\Models\User::where('role', 'finance')->count(),
                'manager'         => \App\Models\User::where('role', 'manager')->count(),
                'admin'           => \App\Models\User::where('role', 'admin')->count(),
                'total_assets'    => \App\Models\MasterAsset::count(),
                'total_requests'  => \App\Models\AssetRequest::count(),
                'total_categories'=> \App\Models\Category::count(),
            ];

            $recentUsers = \App\Models\User::latest()->take(5)->get();

            return view('admin.dashboard', compact('stats', 'recentUsers'));
        })->name('dashboard');

        // User Management
        Route::resource('users', UserController::class);

        // System Reports
        Route::get('/reports', [ReportController::class, 'adminIndex'])
            ->name('reports.index');

        // Settings
        Route::get('/settings', function () {
            return view('admin.settings');
        })->name('settings');
    });