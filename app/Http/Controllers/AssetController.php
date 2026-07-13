<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetRequest;
use App\Models\AssetEvidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class AssetController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | STAFF METHODS
    |--------------------------------------------------------------------------
    */

    /**
     * Display staff assets list
     */
    public function staffIndex()
    {
        $assets = Asset::with(['category', 'assetRequest.staff'])
            ->whereHas('assetRequest', function($query) {
                $query->where('staff_id', Auth::id());
            })
            ->latest()
            ->paginate(10);

        return view('staff.assets.index', compact('assets'));
    }

    /**
     * Show asset detail for staff
     */
    public function staffShow($id)
    {
        $asset = Asset::with(['category', 'assetRequest.staff'])
            ->findOrFail($id);

        return view('staff.assets.show', compact('asset'));
    }

    /**
     * Display staff evidence list
     */
    public function staffEvidenceIndex()
    {
        // Check if table exists, if not return empty view
        try {
            // Jika tabel belum dibuat, tampilkan pesan
            if (!Schema::hasTable('asset_evidencesss')) {
                $evidences = collect();
                return view('staff.evidence.index', compact('evidences'));
            }

            $evidences = AssetEvidence::with(['asset.assetRequest'])
                ->whereHas('asset.assetRequest', function($query) {
                    $query->where('staff_id', Auth::id());
                })
                ->latest()
                ->paginate(10);

            return view('staff.evidence.index', compact('evidences'));
        } catch (\Exception $e) {
            // Fallback if model or table doesn't exist
            $evidences = collect();
            return view('staff.evidence.index', compact('evidences'));
        }
    }

    /**
     * Show evidence detail for staff
     */
    public function staffEvidenceShow($id)
    {
        $evidence = AssetEvidence::with(['asset.assetRequest'])
            ->findOrFail($id);

        // Check if evidence belongs to staff
        if ($evidence->asset->assetRequest->staff_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        return view('staff.evidence.show', compact('evidence'));
    }

    /**
     * Show upload evidence form
     */
    public function showUploadEvidence($id)
    {
        $asset = Asset::with(['assetRequest'])
            ->findOrFail($id);

        // Check if asset belongs to staff
        if ($asset->assetRequest->staff_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        return view('staff.assets.evidence', compact('asset'));
    }

    /**
     * Store uploaded evidence
     */
    public function storeEvidence(Request $request, $id)
    {
        $request->validate([
            'evidence_type' => 'required|in:purchase,delivery,installation,usage',
            'evidence_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'description' => 'nullable|string|max:500'
        ]);

        try {
            DB::beginTransaction();

            $asset = Asset::findOrFail($id);

            // Check ownership
            if ($asset->assetRequest->staff_id !== Auth::id()) {
                abort(403, 'Unauthorized access');
            }

            // Upload file
            $file = $request->file('evidence_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('evidences', $fileName, 'public');

            // Create evidence record
            AssetEvidence::create([
                'asset_id' => $asset->id,
                'evidence_type' => $request->evidence_type,
                'file_path' => $filePath,
                'file_name' => $file->getClientOriginalName(),
                'description' => $request->description,
                'uploaded_by' => Auth::id(),
                'status' => 'pending'
            ]);

            DB::commit();

            return redirect()->route('staff.assets.index')
                ->with('success', 'Bukti pembelian aset berhasil diupload!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FINANCE METHODS
    |--------------------------------------------------------------------------
    */

    /**
     * Display finance assets list
     */
    public function financeIndex()
    {
        $assets = Asset::with(['category', 'assetRequest.staff'])
            ->latest()
            ->paginate(15);

        return view('finance.assets.index', compact('assets'));
    }

    /**
     * Show asset detail for finance
     */
    public function financeShow($id)
    {
        $asset = Asset::with(['category', 'assetRequest.staff', 'evidences'])
            ->findOrFail($id);

        return view('finance.assets.show', compact('asset'));
    }

    /**
     * Display evidence list for finance review
     */
    public function evidenceIndex()
    {
        $evidences = AssetEvidence::with(['asset.assetRequest.staff'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(15);

        return view('finance.evidence.index', compact('evidences'));
    }

    /**
     * Show evidence detail for finance
     */
    public function evidenceShow($id)
    {
        $evidence = AssetEvidence::with(['asset.assetRequest.staff', 'uploadedBy'])
            ->findOrFail($id);

        return view('finance.evidence.show', compact('evidence'));
    }

    /**
     * Approve evidence
     */
    public function evidenceApprove($id)
    {
        try {
            DB::beginTransaction();

            $evidence = AssetEvidence::findOrFail($id);

            $evidence->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now()
            ]);

            DB::commit();

            return back()->with('success', 'Bukti berhasil disetujui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reject evidence
     */
    public function evidenceReject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        try {
            DB::beginTransaction();

            $evidence = AssetEvidence::findOrFail($id);

            $evidence->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now()
            ]);

            DB::commit();

            return back()->with('success', 'Bukti berhasil ditolak!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MANAGER METHODS
    |--------------------------------------------------------------------------
    */

    /**
     * Display manager assets list (read-only)
     */
    public function managerIndex()
    {
        $assets = Asset::with(['assetRequest.staff', 'assetRequest.category'])
            ->latest()
            ->paginate(15);

        $assetStats = [
            'total'    => Asset::count(),
            'active'   => Asset::where('status', 'active')->count(),
            'disposed' => Asset::where('status', 'disposed')->count(),
            'value'    => Asset::sum('purchase_price'),
        ];

        return view('manager.assets.index', compact('assets', 'assetStats'));
    }

    /**
     * Show asset detail for manager
     */
    public function managerShow($id)
    {
        $asset = Asset::with([
            'assetRequest.staff',
            'assetRequest.category',
            'assetRequest.evidences.reviewer',
            'assetRequest.investmentReport',
            'assetRequest.managerApproval',
        ])
            ->findOrFail($id);

        return view('manager.assets.show', compact('asset'));
    }

    /*
    |--------------------------------------------------------------------------
    | COMMON METHODS
    |--------------------------------------------------------------------------
    */

    /**
     * Edit asset
     */
    public function edit($id)
    {
        $asset = Asset::with(['category', 'assetRequest'])
            ->findOrFail($id);

        $categories = \App\Models\Category::all();

        return view('finance.assets.edit', compact('asset', 'categories'));
    }

    /**
     * Update asset
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'asset_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:active,inactive,disposed',
            'condition' => 'required|in:good,fair,poor',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500'
        ]);

        try {
            DB::beginTransaction();

            $asset = Asset::findOrFail($id);

            $asset->update($request->only([
                'asset_name',
                'category_id',
                'status',
                'condition',
                'location',
                'notes'
            ]));

            DB::commit();

            return redirect()->route('finance.assets.index')
                ->with('success', 'Aset berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Delete asset
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $asset = Asset::findOrFail($id);
            $asset->delete();

            DB::commit();

            return back()->with('success', 'Aset berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Store asset from approved request
     */
    public function storeFromApprovedRequest($requestId)
    {
        try {
            DB::beginTransaction();

            $assetRequest = AssetRequest::findOrFail($requestId);

            if ($assetRequest->status !== 'approved') {
                return back()->with('error', 'Pengajuan belum disetujui!');
            }

            // Check if asset already exists
            if ($assetRequest->asset) {
                return back()->with('error', 'Aset sudah dibuat sebelumnya!');
            }

            $asset = Asset::create([
                'asset_request_id' => $assetRequest->id,
                'category_id' => $assetRequest->category_id,
                'asset_code' => $this->generateAssetCode($assetRequest),
                'asset_name' => $assetRequest->asset_name,
                'specifications' => $assetRequest->specifications,
                'purchase_price' => $assetRequest->estimated_price,
                'purchase_date' => now(),
                'status' => 'active',
                'condition' => 'good'
            ]);

            DB::commit();

            return back()->with('success', 'Aset berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Generate unique asset code
     */
    private function generateAssetCode($assetRequest)
    {
        $prefix = 'AST';
        $categoryCode = strtoupper(substr($assetRequest->category->name ?? 'OTH', 0, 3));
        $year = date('Y');
        $lastAsset = Asset::whereYear('created_at', $year)->latest('id')->first();
        $number = $lastAsset ? (intval(substr($lastAsset->asset_code, -4)) + 1) : 1;
        
        return sprintf('%s-%s-%s-%04d', $prefix, $categoryCode, $year, $number);
    }
}
