<?php

namespace App\Http\Controllers;

use App\Models\AssetRequest;
use App\Models\ManagerApproval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ManagerApprovalController extends Controller
{
    /**
     * Monitor Pengajuan Tim — ringkasan status semua pengajuan
     */
    public function monitor(Request $request)
    {
        $query = AssetRequest::with([
            'staff',
            'category',
            'investmentReport',
            'investmentAnalysis',
        ]);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter staff
        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search nama aset
        if ($request->filled('search')) {
            $query->where('asset_name', 'like', '%' . $request->search . '%');
        }

        $requests = $query->oldest()->paginate(15);

        // Stats ringkasan
        $stats = [
            'total'          => AssetRequest::count(),
            'pending'        => AssetRequest::whereIn('status', ['submitted', 'finance_review'])->count(),
            'manager_review' => AssetRequest::where('status', 'manager_review')->count(),
            'approved'       => AssetRequest::whereIn('status', ['approved', 'disbursed', 'funded', 'asset_created', 'completed'])->count(),
            'rejected'       => AssetRequest::where('status', 'rejected')->count(),
            'revision'       => AssetRequest::where('status', 'revision_required')->count(),
        ];

        // Daftar staff & kategori untuk filter dropdown
        $staffList     = \App\Models\User::where('role', 'staff')->orderBy('name')->get();
        $categoryList  = \App\Models\Category::orderBy('name')->get();

        return view('manager.monitor', compact(
            'requests', 'stats', 'staffList', 'categoryList'
        ));
    }

    /**
     * Display manager dashboard with statistics
     */
    public function dashboard()
    {
        $total    = AssetRequest::count();

        // Menunggu review = semua yang masih di tangan Manager
        $pending  = AssetRequest::where('status', 'manager_review')->count();

        // Disetujui = approved + semua status setelah approved (disbursed, asset_created, completed)
        $approved = AssetRequest::whereIn('status', [
            'approved', 'disbursed', 'funded', 'asset_created', 'completed'
        ])->count();

        // Ditolak = rejected
        $rejected = AssetRequest::where('status', 'rejected')->count();

        // Revisi = revision_required
        $revision = AssetRequest::where('status', 'revision_required')->count();

        $recentRequests = AssetRequest::with(['category', 'staff'])
            ->where('status', 'manager_review')
            ->latest()
            ->take(5)
            ->get();

        $allRequests = AssetRequest::with(['category', 'staff'])
            ->latest()
            ->paginate(10, ['*'], 'history_page');

        return view('manager.dashboard', compact(
            'total', 'pending', 'approved', 'rejected', 'revision',
            'recentRequests', 'allRequests'
        ));
    }
    /**
     * Display listing of requests pending manager approval
     * ✅ Hanya tampilkan yang sudah di-review Finance
     */
    public function index(Request $request)
    {
        $query = AssetRequest::with(['category', 'staff', 'financeReview']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default: hanya yang sudah di-approve Finance
            $query->where('status', 'manager_review');
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $query->where('asset_name', 'like', '%' . $request->search . '%');
        }

        $requests = $query->oldest()->paginate(10);

        $pendingCount  = AssetRequest::where('status', 'manager_review')->count();
        $approvedCount = AssetRequest::where('status', 'approved')->count();
        $rejectedCount = AssetRequest::where('status', 'rejected')->count();
        $totalCount    = AssetRequest::count();

        return view('manager.approvals.index', compact(
            'requests',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'totalCount'
        ));
    }

    /**
     * Show detailed view of a specific request
     */
    public function show($id)
    {
        $request = AssetRequest::with([
            'category',
            'staff',
            'replacedAsset.category',
            'financeReview.finance',
            'managerApproval',
            'investmentReport',
        ])->findOrFail($id);

        return view('manager.approvals.show', compact('request'));
    }

    /**
     * Handle approval or rejection decision
     * ✅ Manager adalah approval FINAL
     */
    public function decision(Request $request, $id)
    {
        $request->validate([
            'decision' => 'required|in:approved,rejected',
            'notes'    => 'nullable|string|max:1000'
        ]);

        try {
            DB::beginTransaction();

            $assetRequest = AssetRequest::findOrFail($id);

            if ($assetRequest->status !== 'manager_review') {
                return back()->with(
                    'error',
                    'Pengajuan tidak dapat diproses. Status saat ini: ' . $assetRequest->status
                );
            }

            $decision = $request->decision;
            $notes = $request->notes ??
                ($decision === 'approved'
                    ? 'Disetujui oleh Manager'
                    : 'Ditolak oleh Manager');

            // ✅ Manager approval adalah FINAL
            $assetRequest->update([
                'status'              => $decision, // approved atau rejected
                'manager_approved_at' => now(),
                'manager_notes'       => $notes
            ]);

            ManagerApproval::create([
                'asset_request_id' => $assetRequest->id,
                'manager_id'       => Auth::id(),
                'status'           => $decision,
                'notes'            => $notes,
            ]);

            DB::commit();

            $message = $decision === 'approved' 
                ? 'Pengajuan berhasil disetujui! Status: APPROVED (Final)' 
                : 'Pengajuan berhasil ditolak!';

            return redirect()
                ->route('manager.approvals.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Minta Revisi — kembalikan ke staff/finance dengan catatan wajib
     */
    public function requestRevision(Request $request, $id)
    {
        $request->validate([
            'revision_notes'  => 'required|string|min:10|max:2000',
            'revision_target' => 'required|in:staff,finance',
            'revision_items'  => 'nullable|array',
            'revision_items.*'=> 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            $assetRequest = AssetRequest::findOrFail($id);

            if ($assetRequest->status !== 'manager_review') {
                return back()->with('error', 'Pengajuan tidak dapat diminta revisi. Status saat ini: ' . $assetRequest->status);
            }

            $target = $request->revision_target;
            $notes  = $request->revision_notes;
            $items  = $request->revision_items ?? [];

            // Tentukan status tujuan berdasarkan target
            // - Finance: kembali ke finance_review (data Staff tidak berubah)
            // - Staff  : kembali ke submitted (Staff edit → Finance review ulang)
            $newStatus = $target === 'finance' ? 'finance_review' : 'submitted';

            // Bangun catatan lengkap untuk riwayat
            $itemLabels = [
                'roi'         => 'Perhitungan ROI',
                'payback'     => 'Payback Period',
                'harga'       => 'Harga Unit',
                'spesifikasi' => 'Spesifikasi Barang',
                'dokumen'     => 'Dokumen Pendukung',
                'coa'         => 'Akun COA / Jurnal',
                'vendor'      => 'Data Vendor',
                'justifikasi' => 'Justifikasi Pengajuan',
            ];
            $itemsStr = !empty($items)
                ? ' | Bagian: ' . implode(', ', array_map(fn($k) => $itemLabels[$k] ?? $k, $items))
                : '';

            $fullNotes = '[REVISI → ' . strtoupper($target) . '] ' . $notes . $itemsStr;

            // Update status pengajuan
            $assetRequest->update([
                'status'              => $newStatus,
                'manager_notes'       => $fullNotes,
                'manager_approved_at' => now(),
                // Reset finance review jika target staff (perlu review ulang dari awal)
                'finance_approved_at' => $target === 'staff' ? null : $assetRequest->finance_approved_at,
                'finance_notes'       => $target === 'staff' ? null : $assetRequest->finance_notes,
            ]);

            // Hapus finance review lama jika target staff (agar Finance bisa review ulang)
            if ($target === 'staff') {
                $assetRequest->financeReview()->delete();
                $assetRequest->investmentReport()->delete();
            }

            // Catat di riwayat manager_approvals
            ManagerApproval::create([
                'asset_request_id' => $assetRequest->id,
                'manager_id'       => Auth::id(),
                'status'           => 'revision_required',
                'notes'            => $fullNotes,
            ]);

            DB::commit();

            $targetLabel = $target === 'finance' ? 'Tim Finance' : 'Staff Pengaju';
            return redirect()
                ->route('manager.approvals.index')
                ->with('success', "Permintaan revisi berhasil dikirim ke {$targetLabel}. Pengajuan dikembalikan untuk diperbaiki.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Quick Approve
     */
    public function approve($id)
    {
        try {
            DB::beginTransaction();

            $assetRequest = AssetRequest::findOrFail($id);

            if ($assetRequest->status !== 'manager_review') {
                return back()->with('error', 'Status tidak valid.');
            }

            $notes = request('notes') ?? 'Disetujui oleh Manager';

            $assetRequest->update([
                'status'              => 'approved', // ✅ Final status
                'manager_approved_at' => now(),
                'manager_notes'       => $notes
            ]);

            ManagerApproval::create([
                'asset_request_id' => $assetRequest->id,
                'manager_id'       => Auth::id(),
                'status'           => 'approved',
                'notes'            => $notes,
            ]);

            DB::commit();

            return redirect()
                ->route('manager.approvals.index')
                ->with('success', 'Pengajuan berhasil disetujui! Status: APPROVED (Final)');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Quick Reject
     */
    public function reject($id)
    {
        try {
            DB::beginTransaction();

            $assetRequest = AssetRequest::findOrFail($id);

            if ($assetRequest->status !== 'manager_review') {
                return back()->with('error', 'Status tidak valid.');
            }

            $notes = request('notes') ?? 'Ditolak oleh Manager';

            $assetRequest->update([
                'status'              => 'rejected',
                'manager_approved_at' => now(),
                'manager_notes'       => $notes
            ]);

            ManagerApproval::create([
                'asset_request_id' => $assetRequest->id,
                'manager_id'       => Auth::id(),
                'status'           => 'rejected',
                'notes'            => $notes,
            ]);

            DB::commit();

            return redirect()
                ->route('manager.approvals.index')
                ->with('success', 'Pengajuan berhasil ditolak!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
