<?php

namespace App\Http\Controllers;

use App\Models\AssetRequest;
use App\Models\Category;
use App\Models\InvestmentReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PurchaseRequestController extends Controller
{
    // ==========================================
    // STAFF METHODS
    // ==========================================

    public function staffDashboard()
    {
        $staffId = Auth::id();

        $total = AssetRequest::where('staff_id', $staffId)->count();

        $pending = AssetRequest::where('staff_id', $staffId)
            ->whereIn('status', ['submitted', 'finance_review', 'manager_review'])
            ->count();

        $approved = AssetRequest::where('staff_id', $staffId)
            ->where('status', 'approved')
            ->count();

        $rejected = AssetRequest::where('staff_id', $staffId)
            ->where('status', 'rejected')
            ->count();

        $recentRequests = AssetRequest::with('category')
            ->where('staff_id', $staffId)
            ->latest()
            ->take(5)
            ->get();

        return view('staff.dashboard', compact(
            'total', 'pending', 'approved', 'rejected', 'recentRequests'
        ));
    }

    public function staffIndex(Request $request)
    {
        $query = AssetRequest::with(['category', 'evidences'])
            ->where('staff_id', Auth::id());

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $requests = $query->oldest()->paginate(10);
        $requests->appends($request->all());

        return view('staff.request.index', compact('requests'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('staff.request.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $category   = Category::find($request->category_id);
        $isCloudCat = $category && str_contains(strtolower($category->name), 'cloud');

        $validated = $request->validate([
            'category_id'              => 'required|exists:categories,id',
            'asset_name'               => 'required|string|max:255',
            'description'              => 'nullable|string',
            'quantity'                 => 'required|integer|min:1',
            'estimated_price'          => 'required|numeric|min:0',
            'economic_life'            => $isCloudCat ? 'nullable|integer|min:1|max:50' : 'required|integer|min:1|max:50',
            'priority'                 => 'nullable|in:low,medium,high,critical',
            'needed_date'              => 'nullable|date|after_or_equal:today',
            'vendor_name'              => $isCloudCat ? 'nullable|string|max:255' : 'required|string|max:255',
            'vendor_contact'           => $isCloudCat ? 'nullable|string|max:255' : 'required|string|max:255',
            'vendor_address'           => $isCloudCat ? 'nullable|string'         : 'required|string',
            'duration_months'          => 'nullable|integer|min:1|max:120',
            'replaced_asset_id'        => [
                'nullable',
                Rule::exists('master_assets', 'id')->where(function ($query) use ($request) {
                    return $query
                        ->where('category_id', $request->category_id)
                        ->where('status', 'aktif')
                        ->whereNull('deleted_at');
                }),
            ],
            'operational_issues'       => 'required|array|min:1',
            'operational_issues.*'     => 'string|max:100',
            'operational_impact'       => 'required|string|max:100',
            'request_priority'         => 'required|in:tinggi,sedang,rendah',
            'justification_notes'      => 'nullable|string|max:2000',
            'survey_link'              => 'nullable|url|max:500',
            'purchase_link'            => 'nullable|url|max:500',
            'product_image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'spec_key'                 => 'nullable|array',
            'spec_key.*'               => 'nullable|string|max:100',
            'spec_value'               => 'nullable|array',
            'spec_value.*'             => 'nullable|string|max:500',
            'alternative_name'         => 'nullable|array',
            'alternative_name.*'       => 'nullable|string|max:255',
            'alternative_price'        => 'nullable|array',
            'alternative_price.*'      => 'nullable|numeric|min:0',
            'alternative_pros'         => 'nullable|array',
            'alternative_pros.*'       => 'nullable|string|max:255',
            'alternative_cons'         => 'nullable|array',
            'alternative_cons.*'       => 'nullable|string|max:255',
            'comparison_notes'         => 'nullable|string',
            'preferred_payment_method' => 'nullable|in:transfer,cash',
            'bank_name'                => 'nullable|required_if:preferred_payment_method,transfer|string|max:100',
            'bank_account_number'      => 'nullable|required_if:preferred_payment_method,transfer|string|max:50',
            'bank_account_name'        => 'nullable|required_if:preferred_payment_method,transfer|string|max:150',
        ]);

        try {
            DB::beginTransaction();

            $productImagePath = null;
            if ($request->hasFile('product_image')) {
                $productImagePath = $request->file('product_image')
                    ->store('asset-requests/products', 'public');
            }

            $specifications = null;
            if (!empty($request->spec_key)) {
                $specs = [];
                foreach ($request->spec_key as $i => $key) {
                    $key = trim($key ?? '');
                    $val = trim($request->spec_value[$i] ?? '');
                    if ($key !== '') {
                        $specs[] = ['key' => $key, 'value' => $val];
                    }
                }
                $specifications = !empty($specs) ? $specs : null;
            }

            $alternatives = null;
            if (!empty($request->alternative_name)) {
                $alts = [];
                foreach ($request->alternative_name as $i => $name) {
                    $name = trim($name ?? '');
                    if ($name !== '') {
                        $alts[] = [
                            'name'  => $name,
                            'price' => $request->alternative_price[$i] ?? null,
                            'pros'  => $request->alternative_pros[$i] ?? null,
                            'cons'  => $request->alternative_cons[$i] ?? null,
                        ];
                    }
                }
                $alternatives = !empty($alts) ? $alts : null;
            }

            $lastRequest = AssetRequest::latest('id')->lockForUpdate()->first();
            $nextNumber  = $lastRequest ? $lastRequest->id + 1 : 1;
            $requestCode = 'REQ-' . date('Ymd') . '-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

            $status = $request->has('save_as_draft') ? 'draft' : 'submitted';
            $procurementPurpose = !empty($validated['replaced_asset_id'])
                ? 'penggantian_aset_lama'
                : 'penambahan_kapasitas_kerja';

            AssetRequest::create([
                'request_code'             => $requestCode,
                'staff_id'                 => Auth::id(),
                'category_id'              => $validated['category_id'],
                'asset_name'               => $validated['asset_name'],
                'description'              => $validated['description']     ?? null,
                'quantity'                 => $validated['quantity'],
                'estimated_price'          => $validated['estimated_price'],
                'economic_life'            => $isCloudCat
                    ? (int) ceil(($validated['duration_months'] ?? 12) / 12)
                    : ($validated['economic_life'] ?? 5),
                'duration_months'          => $validated['duration_months'] ?? null,
                'priority'                 => $validated['priority']         ?? 'medium',
                'urgency'                  => 'normal',
                'needed_date'              => $validated['needed_date']      ?? null,
                'vendor_name'              => $validated['vendor_name'],
                'vendor_contact'           => $validated['vendor_contact'],
                'vendor_address'           => $validated['vendor_address'],
                'survey_link'              => $validated['survey_link'],
                'purchase_link'            => $validated['purchase_link'],
                'product_image'            => $productImagePath,
                'specifications'           => $specifications,
                'alternatives'             => $alternatives,
                'comparison_notes'         => $validated['comparison_notes']    ?? null,
                'procurement_purpose'      => $procurementPurpose,
                'operational_issues'       => $validated['operational_issues'] ?? [],
                'operational_impact'       => $validated['operational_impact'],
                'request_priority'         => $validated['request_priority'],
                'justification_notes'      => $validated['justification_notes'] ?? null,
                'preferred_payment_method' => $validated['preferred_payment_method'] ?? null,
                'bank_name'                => ($validated['preferred_payment_method'] ?? null) === 'transfer'
                    ? ($validated['bank_name'] ?? null) : null,
                'bank_account_number'      => ($validated['preferred_payment_method'] ?? null) === 'transfer'
                    ? ($validated['bank_account_number'] ?? null) : null,
                'bank_account_name'        => ($validated['preferred_payment_method'] ?? null) === 'transfer'
                    ? ($validated['bank_account_name'] ?? null) : null,
                'status'                   => $status,
                'replaced_asset_id'        => $validated['replaced_asset_id'] ?? null,
            ]);

            DB::commit();

            return redirect()
                ->route('staff.request.index')
                ->with('success', $status === 'draft'
                    ? 'Pengajuan disimpan sebagai draft.'
                    : 'Pengajuan aset berhasil dikirim!');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($productImagePath) {
                Storage::disk('public')->delete($productImagePath);
            }

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $assetRequest = AssetRequest::with([
                'category',
                'replacedAsset.category',
                'financeReview',
                'managerApproval',
                'evidences',
                'investmentReport',
            ])
            ->where('staff_id', Auth::id())
            ->findOrFail($id);

        return view('staff.request.show', compact('assetRequest'));
    }

    public function edit($id)
    {
        $assetRequest = AssetRequest::where('staff_id', Auth::id())->findOrFail($id);

        if (!$assetRequest->canBeEdited()) {
            return redirect()
                ->route('staff.request.index')
                ->with('error', 'Pengajuan tidak dapat diedit karena sudah diproses.');
        }

        $categories = Category::orderBy('name')->get();
        $request    = $assetRequest;
        return view('staff.request.edit', compact('assetRequest', 'request', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $assetRequest = AssetRequest::where('staff_id', Auth::id())->findOrFail($id);

        if (!$assetRequest->canBeEdited()) {
            return redirect()
                ->route('staff.request.index')
                ->with('error', 'Pengajuan tidak dapat diedit.');
        }

        $category   = Category::find($request->category_id);
        $isCloudCat = $category && str_contains(strtolower($category->name), 'cloud');

        $validated = $request->validate([
            'category_id'              => 'required|exists:categories,id',
            'asset_name'               => 'required|string|max:255',
            'description'              => 'nullable|string',
            'quantity'                 => 'required|integer|min:1',
            'estimated_price'          => 'required|numeric|min:0',
            'economic_life'            => $isCloudCat ? 'nullable|integer|min:1|max:50' : 'required|integer|min:1|max:50',
            'priority'                 => 'nullable|in:low,medium,high,critical',
            'needed_date'              => 'nullable|date|after_or_equal:today',
            'vendor_name'              => $isCloudCat ? 'nullable|string|max:255' : 'required|string|max:255',
            'vendor_contact'           => $isCloudCat ? 'nullable|string|max:255' : 'required|string|max:255',
            'vendor_address'           => $isCloudCat ? 'nullable|string'         : 'required|string',
            'survey_link'              => 'nullable|url|max:500',
            'purchase_link'            => 'nullable|url|max:500',
            'product_image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'spec_key'                 => 'nullable|array',
            'spec_key.*'               => 'nullable|string|max:100',
            'spec_value'               => 'nullable|array',
            'spec_value.*'             => 'nullable|string|max:500',
            'alternative_name'         => 'nullable|array',
            'alternative_name.*'       => 'nullable|string|max:255',
            'alternative_price'        => 'nullable|array',
            'alternative_price.*'      => 'nullable|numeric|min:0',
            'alternative_pros'         => 'nullable|array',
            'alternative_pros.*'       => 'nullable|string|max:255',
            'alternative_cons'         => 'nullable|array',
            'alternative_cons.*'       => 'nullable|string|max:255',
            'comparison_notes'         => 'nullable|string',
            'preferred_payment_method' => 'nullable|in:transfer,cash',
            'bank_name'                => 'nullable|required_if:preferred_payment_method,transfer|string|max:100',
            'bank_account_number'      => 'nullable|required_if:preferred_payment_method,transfer|string|max:50',
            'bank_account_name'        => 'nullable|required_if:preferred_payment_method,transfer|string|max:150',
        ]);

        try {
            $updateData = $validated;

            if ($request->hasFile('product_image')) {
                if ($assetRequest->product_image) {
                    Storage::disk('public')->delete($assetRequest->product_image);
                }
                $updateData['product_image'] = $request->file('product_image')
                    ->store('asset-requests/products', 'public');
            } else {
                unset($updateData['product_image']);
            }

            $specs = [];
            foreach ($request->spec_key ?? [] as $i => $key) {
                $key = trim($key ?? '');
                if ($key !== '') {
                    $specs[] = ['key' => $key, 'value' => trim($request->spec_value[$i] ?? '')];
                }
            }
            $updateData['specifications'] = !empty($specs) ? $specs : null;
            unset($updateData['spec_key'], $updateData['spec_value']);

            $alts = [];
            foreach ($request->alternative_name ?? [] as $i => $name) {
                $name = trim($name ?? '');
                if ($name !== '') {
                    $alts[] = [
                        'name'  => $name,
                        'price' => $request->alternative_price[$i] ?? null,
                        'pros'  => $request->alternative_pros[$i] ?? null,
                        'cons'  => $request->alternative_cons[$i] ?? null,
                    ];
                }
            }
            $updateData['alternatives'] = !empty($alts) ? $alts : null;
            unset(
                $updateData['alternative_name'],
                $updateData['alternative_price'],
                $updateData['alternative_pros'],
                $updateData['alternative_cons']
            );

            $pm = $updateData['preferred_payment_method'] ?? null;
            $updateData['bank_name']           = $pm === 'transfer' ? ($updateData['bank_name'] ?? null) : null;
            $updateData['bank_account_number'] = $pm === 'transfer' ? ($updateData['bank_account_number'] ?? null) : null;
            $updateData['bank_account_name']   = $pm === 'transfer' ? ($updateData['bank_account_name'] ?? null) : null;

            $assetRequest->update($updateData);

            return redirect()
                ->route('staff.request.index')
                ->with('success', 'Pengajuan berhasil diperbarui! Tim Finance akan mereview kembali.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $assetRequest = AssetRequest::where('staff_id', Auth::id())->findOrFail($id);

        if (!$assetRequest->canBeDeleted()) {
            return back()->with('error', 'Pengajuan tidak dapat dihapus.');
        }

        try {
            if ($assetRequest->product_image) {
                Storage::disk('public')->delete($assetRequest->product_image);
            }

            $assetRequest->delete();

            return redirect()
                ->route('staff.request.index')
                ->with('success', 'Pengajuan berhasil dihapus!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus pengajuan.');
        }
    }

    public function deleteImage($id)
    {
        $assetRequest = AssetRequest::findOrFail($id);

        $isOwner      = $assetRequest->staff_id === Auth::id();
        $isAuthorized = in_array(Auth::user()->role, ['finance', 'manager', 'admin']);

        if (!$isOwner && !$isAuthorized) {
            return response()->json(['success' => false, 'message' => 'Tidak memiliki izin.'], 403);
        }

        if (!$assetRequest->canBeEdited()) {
            return response()->json(['success' => false, 'message' => 'Tidak dapat menghapus gambar pada status ini.'], 403);
        }

        if ($assetRequest->product_image) {
            Storage::disk('public')->delete($assetRequest->product_image);
            $assetRequest->update(['product_image' => null]);
            return response()->json(['success' => true, 'message' => 'Gambar berhasil dihapus.']);
        }

        return response()->json(['success' => false, 'message' => 'Tidak ada gambar untuk dihapus.'], 404);
    }

    // ==========================================
    // FINANCE METHODS
    // ==========================================

    public function saveCba(Request $request, $id)
    {
        $assetRequest = AssetRequest::findOrFail($id);

        $request->validate([
            'cba_data' => 'required|string',
        ]);

        $cbaData = json_decode($request->cba_data, true);

        if (!is_array($cbaData)) {
            return response()->json(['success' => false, 'message' => 'Data CBA tidak valid.'], 422);
        }

        $econLife       = max(1, (int) ($assetRequest->economic_life ?: 1));
        $investasiAwal  = (float) $assetRequest->estimated_price * (int) $assetRequest->quantity;
        $hasTotalBenefit = array_key_exists('total_penghematan', $cbaData)
            || array_key_exists('total_benefit', $cbaData);

        if ($hasTotalBenefit) {
            $totalBenefit = (float) ($cbaData['total_penghematan'] ?? $cbaData['total_benefit'] ?? 0);
            $annualBenefit = $totalBenefit / $econLife;
            $roiBasis = 'penghematan_bersih';
        } else {
            $annualBenefit = (float) ($cbaData['annual_benefit']
                ?? $cbaData['total_setelah_per_tahun']
                ?? $cbaData['total_biaya_baru']
                ?? 0);
            $totalBenefit = $annualBenefit * $econLife;
            $roiBasis = 'annual_benefit';
        }

        $roiTotal = $investasiAwal > 0
            ? (($totalBenefit - $investasiAwal) / $investasiAwal) * 100
            : 0.0;
        $roiTahunan = ($econLife > 0) ? $roiTotal / $econLife : 0.0;
        $payback = $annualBenefit > 0 ? $investasiAwal / $annualBenefit : (float) $econLife;
        $paybackYears = (int) floor($payback);
        $paybackMonths = (int) round(($payback - $paybackYears) * 12);
        if ($paybackMonths >= 12) {
            $paybackYears++;
            $paybackMonths = 0;
        }
        $paybackLabel = $paybackYears . ' Tahun' . ($paybackMonths > 0 ? ' ' . $paybackMonths . ' Bulan' : '');
        $bcr = $investasiAwal > 0 ? $totalBenefit / $investasiAwal : 0.0;

        $cbaData['investasi_awal']    = round($investasiAwal, 2);
        $cbaData['total_investasi']   = round($investasiAwal, 2);
        $cbaData['total_benefit']     = round($totalBenefit, 2);
        $cbaData['total_penghematan'] = round($totalBenefit, 2);
        $cbaData['annual_benefit']    = round($annualBenefit, 2);
        $cbaData['net_benefit']       = round($totalBenefit - $investasiAwal, 2);
        $cbaData['net_benefit_per_tahun'] = round($annualBenefit, 2);
        $cbaData['roi']                = round($roiTahunan, 2);
        $cbaData['roi_tahunan']        = round($roiTahunan, 2);
        $cbaData['roi_total']          = round($roiTotal, 2);
        $cbaData['payback']           = round($payback, 2);
        $cbaData['payback_label']     = $paybackLabel;
        $cbaData['bcr']               = round($bcr, 4);
        $cbaData['roi_basis']         = $roiBasis;


        $assetRequest->update([
            'cost_breakdown'    => $cbaData,
            'expected_cashflow'  => round($annualBenefit, 2),
        ]);

        InvestmentReport::updateOrCreate(
            ['asset_request_id' => $assetRequest->id],
            [
                'annual_cashflow' => round($annualBenefit, 2),
                'economic_life'   => $econLife,
                'roi'             => round($roiTotal, 2),
                'payback_period'  => round($payback, 2),
                'conclusion'      => ($roiTotal > 0 && $bcr >= 1) ? 'Layak' : 'Tidak Layak',
            ]
        );

        return response()->json([
            'success'     => true,
            'message'     => 'Data Cost-Benefit Analysis berhasil disimpan.',
            'net_benefit' => $cbaData['net_benefit'] ?? 0,
            'roi_tahunan' => $cbaData['roi_tahunan'] ?? 0,
            'roi_total'   => $cbaData['roi_total'] ?? 0,
        ]);
    }

    /**
     * Tampilkan halaman CBA Analysis standalone
     */
    public function showCba($id)
    {
        $assetRequest = AssetRequest::with(['category', 'staff', 'replacedAsset'])->findOrFail($id);

        // Deteksi tipe kategori
        $catName = strtolower($assetRequest->category->name ?? '');
        $catType = 'other';
        $catIcon = 'fa-box';

        if (str_contains($catName, 'cloud') || str_contains($catName, 'saas') || str_contains($catName, 'paas') || str_contains($catName, 'iaas')) {
            $catType = 'cloud';
            $catIcon = 'fa-cloud';
        } elseif (str_contains($catName, 'laptop') || str_contains($catName, 'notebook')) {
            $catType = 'laptop';
            $catIcon = 'fa-laptop';
        } elseif (str_contains($catName, 'pc') || str_contains($catName, 'komputer') || str_contains($catName, 'computer') || str_contains($catName, 'desktop')) {
            $catType = 'pc';
            $catIcon = 'fa-desktop';
        } elseif (str_contains($catName, 'server') || str_contains($catName, 'on premise') || str_contains($catName, 'on-premise')) {
            $catType = 'server';
            $catIcon = 'fa-server';
        } elseif (str_contains($catName, 'network') || str_contains($catName, 'jaringan') || str_contains($catName, 'router') || str_contains($catName, 'switch')) {
            $catType = 'network';
            $catIcon = 'fa-network-wired';
        } elseif (str_contains($catName, 'printer') || str_contains($catName, 'scanner') || str_contains($catName, 'fotokopi')) {
            $catType = 'printer';
            $catIcon = 'fa-print';
        } elseif (str_contains($catName, 'furniture') || str_contains($catName, 'meja') || str_contains($catName, 'kursi') || str_contains($catName, 'lemari')) {
            $catType = 'furniture';
            $catIcon = 'fa-chair';
        } elseif (str_contains($catName, 'kendaraan') || str_contains($catName, 'mobil') || str_contains($catName, 'motor') || str_contains($catName, 'vehicle')) {
            $catType = 'vehicle';
            $catIcon = 'fa-car';
        }

        $cba = $assetRequest->cost_breakdown ?? [];

        // Ambil aset historis dari master_assets berdasarkan kategori yang sama
        // Prioritaskan: aset yang dipilih staff sebagai replaced_asset, lalu aset lain sekategori
        $historicalAssets = \App\Models\MasterAsset::with('category')
            ->where('category_id', $assetRequest->category_id)
            ->whereIn('status', ['aktif', 'tidak_aktif'])
            ->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [$assetRequest->replaced_asset_id ?? 0])
            ->orderBy('kondisi')
            ->orderBy('nama_aset')
            ->get();

        // Aset yang dipilih staff sebagai pengganti (jika ada)
        $replacedAsset = $assetRequest->replacedAsset;

        return view('finance.requests.cba', compact(
            'assetRequest', 'catType', 'catIcon', 'cba',
            'historicalAssets', 'replacedAsset'
        ));
    }

    /**
     * Simpan hasil CBA Analysis dari halaman standalone
     */
    public function storeCbaAnalysis(Request $request, $id)
    {
        $assetRequest = AssetRequest::findOrFail($id);

        $request->validate([
            'total_biaya_baru'   => 'required|numeric|min:0',
            'total_penghematan'  => 'required|numeric',
            'cat_type'           => 'required|string',
        ]);

        $catType  = $request->cat_type;
        $econLife = (int) $request->input('umur_ekonomis_pc', $assetRequest->economic_life
            ?? round(($assetRequest->duration_months ?? 12) / 12, 1));
        $econLife = (int) max(1, $econLife);

        // ── Field spesifik per kategori ───────────────────────────────────────
        $fieldsByType = [
            'cloud'  => ['biaya_langganan','biaya_migrasi_setup','biaya_security_ssl','biaya_training_cloud',
                         'biaya_sub_baru_per_bulan','biaya_bw_baru_per_bulan','biaya_maint_baru_per_bulan'],
            'pc'     => ['harga_investasi_pc','biaya_maintenance_baru','biaya_listrik_pc','umur_ekonomis_pc'],
            'laptop' => ['harga_investasi_pc','biaya_maintenance_baru','biaya_listrik_pc','umur_ekonomis_pc'],
            'server' => ['biaya_instalasi_server','biaya_infrastruktur_server',
                         'biaya_listrik_server_baru','biaya_maintenance_server_baru'],
            'other'  => ['biaya_pengiriman_instalasi','biaya_pelatihan',
                         'biaya_maintenance_baru_other','biaya_operasional_baru_other'],
        ];

        $fields = $fieldsByType[$catType] ?? $fieldsByType['other'];

        // ── Tentukan investasi awal & biaya operasional per bulan ─────────────
        // Investasi Awal = harga perolehan satu kali (bukan termasuk biaya op)
        $investasiAwal = (float) round($assetRequest->estimated_price * (int) $assetRequest->quantity);
        if (in_array($catType, ['pc', 'laptop'])) {
            $investasiAwal = (float) round($request->input('harga_investasi_pc', $investasiAwal));
        }


        // Benefit/Thn memakai total penghematan selama umur ekonomis dibagi masa pakai.
        $penghematanBersihTotal   = (float) $request->total_penghematan;
        $penghematanBersihTahunan = $penghematanBersihTotal / max(1, $econLife);
        $annualBenefitForRoi      = $penghematanBersihTahunan;
        $roiBasis                 = 'penghematan_bersih';

        $benefitPerBulan = $annualBenefitForRoi / 12;
        $biayaOpPerBulan = 0.0;

        // ── Hitung server-side dengan rumus yang benar ────────────────────────
        $cba = \App\Services\CbaCalculator::calculateFromMonthly(
            $investasiAwal,
            $benefitPerBulan,
            $biayaOpPerBulan,
            $econLife
        );

        // ── Kumpulkan data CBA untuk disimpan ke cost_breakdown ───────────────
        // Logika kelayakan berdasarkan Payback Period vs Umur Ekonomis:
        // - Payback < Umur Ekonomis: LAYAK (modal kembali sebelum aset habis)
        // - Payback = Umur Ekonomis: IMPAS (modal kembali tepat di akhir masa pakai)
        // - Payback > Umur Ekonomis: TIDAK LAYAK (modal kembali setelah aset habis)
        $paybackMonths = $cba['payback_period'];
        $umurEkonomisBulan = $econLife * 12;
        $isPaybackLayak = $paybackMonths < $umurEkonomisBulan;
        $isRoiPositif = ($cba['roi_total'] ?? $cba['roi_percentage']) > 0;
        $isBcrLayak = ($cba['bcr'] ?? 0) >= 1;
        
        // Investasi layak jika: ROI positif DAN BCR >= 1 DAN Payback < Umur Ekonomis
        $statusKelayakan = ($isRoiPositif && $isBcrLayak && $isPaybackLayak) ? 'layak' : 'tidak_layak';
        
        $cbaData = [
            'cat_type'                 => $catType,
            'status_kelayakan'         => $statusKelayakan,
            'investasi_awal'           => $investasiAwal,
            'total_biaya_baru'         => (float) $request->total_biaya_baru,
            'total_investasi'          => $investasiAwal,
            'total_penghematan'        => $cba['total_benefit'],
            'total_benefit'            => $cba['total_benefit'],
            'total_setelah_per_bulan'  => (float) $request->input('total_setelah_per_bulan', 0),
            'total_setelah_per_tahun'  => (float) $request->input('total_setelah_per_tahun', 0),
            'net_benefit'              => $cba['total_benefit'] - $investasiAwal,
            'net_benefit_per_tahun'    => $cba['net_benefit_per_year'],
            'penghematan_bersih_total' => $penghematanBersihTotal,
            'penghematan_bersih_tahunan'=> $penghematanBersihTahunan,
            'annual_benefit'           => $cba['annual_benefit'],
            'annual_operational_cost'  => $cba['annual_operational_cost'],
            'roi_basis'                => $roiBasis,
            // ── Hasil perhitungan ──
            'roi'                      => $cba['roi_tahunan'] ?? $cba['roi_percentage'],
            'roi_tahunan'              => $cba['roi_tahunan'] ?? $cba['roi_percentage'],
            'roi_total'                => $cba['roi_total'] ?? $cba['roi_percentage'],
            'payback'                  => round($cba['payback_period'], 2),
            'payback_label'            => $cba['payback_label'],
            'bcr'                      => $cba['bcr'],
            'cba_notes'                => $request->cba_notes,
            'selected_hist_id'         => $request->selected_hist_id,
        ];

        // Tambahkan field spesifik kategori
        foreach ($fields as $field) {
            $cbaData[$field] = (float) $request->input($field, 0);
        }

        $assetRequest->update([
            'cost_breakdown'    => $cbaData,
            'expected_cashflow'  => $cba['annual_benefit'],
        ]);

        // Buat / perbarui Investment Report dengan hasil CBA terbaru.
        // Kesimpulan berdasarkan 3 kriteria: ROI positif, BCR >= 1, dan Payback < Umur Ekonomis
        $conclusion = ($isRoiPositif && $isBcrLayak && $isPaybackLayak) ? 'Layak' : 'Tidak Layak';
        
        \App\Models\InvestmentReport::updateOrCreate(
            ['asset_request_id' => $assetRequest->id],
            [
                'asset_request_id' => $assetRequest->id,
                'annual_cashflow' => $cba['annual_benefit'],
                'economic_life'   => $econLife,
                'roi'             => $cba['roi_total'] ?? $cba['roi_percentage'],
                'payback_period'  => round($cba['payback_period'], 2),
                'conclusion'      => $conclusion,
            ]
        );

        $roiTahunanLabel = number_format($cba['roi_tahunan'] ?? $cba['roi_percentage'], 2);
        $roiTotalLabel   = number_format($cba['roi_total'] ?? $cba['roi_percentage'], 2);
        $bcrLabel  = $cba['bcr'] !== null ? number_format($cba['bcr'], 2) : '—';
        $netBenefit = $cba['total_benefit'] - $cba['total_costs'];
        $netLabel  = $netBenefit >= 0 ? '+' : '';

        $redirect = redirect()
            ->route('finance.requests.show', $assetRequest->id)
            ->with('success',
                'Cost-Benefit Analysis berhasil disimpan! '
                . 'ROI Tahunan: ' . $roiTahunanLabel . '%, '
                . 'ROI Total: ' . $roiTotalLabel . '%, '
                . 'PBP: ' . $cba['payback_label'] . ', '
                . 'BCR: ' . $bcrLabel
            );

        if ($cbaData['status_kelayakan'] === 'tidak_layak') {
            $redirect = $redirect->with('warning',
                'CBA tersimpan, namun hasil analisis menunjukkan aset belum layak secara finansial. '
                . 'Keputusan akhir tetap dilakukan pada bagian Review Pengajuan.');
        }

        return $redirect;
    }

    public function financeIndex(Request $request)
    {
        $query = AssetRequest::with(['category', 'staff', 'investmentReport', 'fundDisbursement']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('asset_name', 'like', '%' . $request->search . '%')
                  ->orWhere('request_code', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $requests = $query->oldest()->paginate(15);
        $requests->appends($request->all());

        $pendingCount  = AssetRequest::where('status', 'finance_review')->count();
        $approvedCount = AssetRequest::where('status', 'approved')->count();
        $rejectedCount = AssetRequest::where('status', 'rejected')->count();
        $totalCount    = AssetRequest::count();

        $categories = Category::orderBy('name')->get();

        $pendingRequests = AssetRequest::with(['category', 'staff'])
            ->whereIn('status', ['submitted', 'finance_review'])
            ->oldest()
            ->get();

        return view('finance.requests.index', compact(
            'requests', 'pendingCount', 'approvedCount', 'rejectedCount',
            'totalCount', 'categories', 'pendingRequests'
        ));
    }

    public function financeShow($id)
    {
        $request = AssetRequest::with([
                'category', 'staff', 'replacedAsset.category', 'financeReview', 'investmentReport', 'managerApproval',
            ])
            ->findOrFail($id);

        if ($request->status === 'submitted') {
            $request->update(['status' => 'finance_review']);
            $request->refresh();
        }

        return view('finance.requests.show', compact('request'));
    }

    /**
     * Hitung ROI otomatis (quick-calculate tanpa input Finance).
     */
    public function calculateROI($id)
    {
        try {
            DB::beginTransaction();

            $assetRequest = AssetRequest::findOrFail($id);

            if ($assetRequest->investmentReport) {
                return back()->with('info', 'ROI sudah pernah dihitung untuk pengajuan ini.');
            }

            $totalInvestment = $assetRequest->quantity * $assetRequest->estimated_price;

            // expected_cashflow di DB = annual (monthly × 12)
            // Jika belum ada, estimasi dari investasi / economic_life (titik impas)
            $annualBenefit = $assetRequest->expected_cashflow > 0
                ? $assetRequest->expected_cashflow
                : ($assetRequest->economic_life > 0
                    ? $totalInvestment / $assetRequest->economic_life
                    : 0);

            if ($annualBenefit <= 0) {
                DB::rollBack();
                return back()->with('error', 'Data cashflow tidak valid untuk perhitungan ROI.');
            }

            $totalBenefit  = $annualBenefit * $assetRequest->economic_life;

            // Hitung Total Biaya (Investasi + Operasional)
            $cb = $assetRequest->cost_breakdown ?? [];
            $totalCost = $cb['total_investasi'] ?? $cb['total_biaya'] ?? 0;
            if (!$totalCost) {
                $isCloud = str_contains(strtolower($assetRequest->category->name ?? ''), 'cloud');
                if ($isCloud) {
                    $cbaCloudCostComponents = ((float)($cb['biaya_langganan_bulanan'] ?? 0) * 12)
                        + (float)($cb['biaya_setup_cloud'] ?? 0)
                        + (float)($cb['biaya_support_tahunan'] ?? 0);
                    $totalCost = $cbaCloudCostComponents * (int)($assetRequest->economic_life ?? 1);
                } else {
                    $totalCost = (float)($cb['biaya_pengiriman'] ?? 0)
                        + (float)($cb['biaya_setup'] ?? 0)
                        + (float)($cb['biaya_upgrade_awal'] ?? 0);
                }
                $totalCost += $totalInvestment;
            }

            // ROI Total = ((Total Penghematan - Harga Pembelian) / Harga Pembelian) * 100
            $roiTotal      = ($totalInvestment > 0) ? (($totalBenefit - $totalInvestment) / $totalInvestment) * 100 : 0.0;
            // ROI Tahunan = ROI Total / Umur Ekonomis
            $roiTahunan    = ($assetRequest->economic_life > 0) ? $roiTotal / $assetRequest->economic_life : 0.0;

            // Payback Period = Total Biaya / Manfaat Tahunan
            $paybackPeriod = $totalInvestment / $annualBenefit;

            // Update cost_breakdown array with calculated values
            $cb['roi'] = round($roiTahunan, 2);
            $cb['roi_tahunan'] = round($roiTahunan, 2);
            $cb['roi_total'] = round($roiTotal, 2);
            $cb['payback'] = round($paybackPeriod, 2);
            $cb['total_investasi'] = $totalInvestment;
            $cb['total_benefit'] = $totalBenefit;

            $assetRequest->update([
                'cost_breakdown' => $cb,
                'expected_cashflow' => round($annualBenefit, 2),
            ]);

            InvestmentReport::create([
                'asset_request_id' => $assetRequest->id,
                'annual_cashflow'  => $annualBenefit,
                'economic_life'    => $assetRequest->economic_life,
                'roi'              => round($roiTotal, 2),
                'payback_period'   => round($paybackPeriod, 2),
                'conclusion'       => ($roiTotal >= 0) ? 'Layak' : 'Tidak Layak',
            ]);

            DB::commit();

            return back()->with('success', 'ROI berhasil dihitung! ROI Tahunan: ' . number_format($roiTahunan, 2) . '%, ROI: ' . number_format($roiTotal, 2) . '%');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghitung ROI: ' . $e->getMessage());
        }
    }

    public function financeReview(Request $request, $id)
    {
        $validated = $request->validate([
            'decision' => 'required|in:accepted,rejected',
            'notes'    => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $assetRequest = AssetRequest::findOrFail($id);

            if (!in_array($assetRequest->status, ['submitted', 'finance_review'])) {
                return back()->with('error', 'Status pengajuan tidak valid untuk direview.');
            }

            \App\Models\FinanceReview::create([
                'asset_request_id' => $assetRequest->id,
                'finance_id'       => Auth::id(),
                'decision'         => $validated['decision'],
                'notes'            => $validated['notes'] ?? null,
                'reviewed_at'      => now(),
            ]);

            if ($validated['decision'] === 'rejected') {
                $assetRequest->update([
                    'status'              => 'rejected',
                    'finance_notes'       => $validated['notes'] ?? 'Ditolak oleh Finance.',
                    'finance_approved_at' => now(),
                ]);

                DB::commit();
                return redirect()->route('finance.requests.index')
                    ->with('success', 'Pengajuan berhasil ditolak.');
            }

            $assetRequest->update([
                'status'              => 'manager_review',
                'finance_notes'       => $validated['notes'] ?? 'Disetujui oleh Finance.',
                'finance_approved_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('finance.requests.index')
                ->with('success', 'Rekomendasi berhasil dikirim ke Manager!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
