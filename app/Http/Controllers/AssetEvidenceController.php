<?php

namespace App\Http\Controllers;

use App\Models\AssetEvidence;
use App\Models\AssetRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AssetEvidenceController extends Controller
{
/**
 * STAFF: Display all evidences
 */
public function index()
{
    $staffId = Auth::id();
    
    // Ambil semua count dalam satu query
    $statusCounts = AssetEvidence::where('staff_id', $staffId)
        ->selectRaw('status, count(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status');
    
    $pendingCount = $statusCounts->get('pending', 0);
    $approvedCount = $statusCounts->get('approved', 0);
    $rejectedCount = $statusCounts->get('rejected', 0);
    
    // Ambil data evidences dengan pagination
    $evidences = AssetEvidence::with(['assetRequest', 'reviewer'])
        ->where('staff_id', $staffId)
        ->latest()
        ->paginate(10);

    return view('staff.evidence.index', compact(
        'evidences',
        'pendingCount',
        'approvedCount',
        'rejectedCount'
    ));
}

    /**
     * STAFF: Show create form
     * Tampilkan aset dengan status 'disbursed' (dana sudah dicairkan, siap upload bukti)
     */
    public function create()
    {
        $assetRequests = AssetRequest::where('staff_id', Auth::id())
            ->whereIn('status', ['disbursed', 'funded']) // support kedua status
            ->where(function ($query) {
                $query->whereDoesntHave('evidences')
                    ->orWhereDoesntHave('evidences', function ($q) {
                        $q->whereIn('status', ['pending', 'approved']);
                    });
            })
            ->with(['category', 'fundDisbursement'])
            ->latest('funded_at')
            ->get();

        return view('staff.evidence.create', compact('assetRequests'));
    }

    /**
     * STAFF: Store evidence
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_request_id' => 'required|exists:asset_requests,id',
            'file'             => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'purchase_date'    => 'required|date|before_or_equal:today',
            'actual_amount'    => 'required|numeric|min:1',
            'description'      => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $assetRequest = AssetRequest::where('id', $validated['asset_request_id'])
                ->where('staff_id', Auth::id())
                ->whereIn('status', ['disbursed', 'funded'])
                ->firstOrFail();

            $existingEvidence = AssetEvidence::where('asset_request_id', $assetRequest->id)
                ->whereIn('status', ['pending', 'approved'])
                ->first();

            if ($existingEvidence) {
                DB::rollBack();
                return back()->withInput()
                    ->with('error', 'Aset ini sudah memiliki bukti yang sedang direview atau sudah disetujui.');
            }

            $file     = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('evidences', $fileName, 'public');

            AssetEvidence::create([
                'asset_request_id' => $assetRequest->id,
                'staff_id'         => Auth::id(),
                'file_name'        => $fileName,
                'file_path'        => $filePath,
                'file_type'        => $file->getClientOriginalExtension(),
                'file_size'        => $file->getSize(),
                'description'      => $validated['description'],
                'purchase_date'    => $validated['purchase_date'],
                'actual_amount'    => $validated['actual_amount'],
                'status'           => 'pending',
            ]);

            // Update status ke asset_created setelah bukti diupload
            $assetRequest->update(['status' => 'asset_created']);

            DB::commit();

            return redirect()->route('staff.evidence.index')
                ->with('success', 'Bukti pembelian berhasil diupload! Status: Menunggu Verifikasi Finance.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Gagal mengupload bukti: ' . $e->getMessage());
        }
    }

    /**
     * STAFF: Show single evidence
     */
    public function show(AssetEvidence $evidence)
    {
        // Check ownership
        if ($evidence->staff_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('staff.evidence.show', compact('evidence'));
    }

    /**
     * STAFF: Delete evidence — DINONAKTIFKAN
     * Hanya Finance yang berhak menghapus bukti melalui proses reject/revisi.
     */
    public function destroy(AssetEvidence $evidence)
    {
        abort(403, 'Penghapusan bukti tidak diizinkan. Hanya Finance yang berhak melakukan review.');
    }

    /**
     * STAFF: Download evidence file
     */
    public function download(AssetEvidence $evidence)
    {
        // Check ownership
        if ($evidence->staff_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return Storage::disk('public')->download($evidence->file_path, $evidence->file_name);
    }

    /**
     * STAFF: Show reupload form (only allowed when status = 'revision')
     */
    public function reuploadForm(AssetEvidence $evidence)
    {
        if ($evidence->staff_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if ($evidence->status !== 'revision') {
            return redirect()->route('staff.evidence.index')
                ->with('error', 'Upload ulang hanya tersedia untuk bukti yang diminta revisi.');
        }

        return view('staff.evidence.reupload', compact('evidence'));
    }

    /**
     * STAFF: Process reupload (replace file, reset status to pending)
     */
    public function reuploadStore(Request $request, AssetEvidence $evidence)
    {
        if ($evidence->staff_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if ($evidence->status !== 'revision') {
            return redirect()->route('staff.evidence.index')
                ->with('error', 'Upload ulang hanya tersedia untuk bukti yang diminta revisi.');
        }

        $request->validate([
            'file'          => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'purchase_date' => 'required|date|before_or_equal:today',
            'actual_amount' => 'required|numeric|min:1',
            'description'   => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            // Hapus file lama dari storage
            if (Storage::disk('public')->exists($evidence->file_path)) {
                Storage::disk('public')->delete($evidence->file_path);
            }

            // Simpan file baru
            $file     = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('evidences', $fileName, 'public');

            // Update record — reset ke pending, hapus catatan review lama
            $evidence->update([
                'file_name'     => $fileName,
                'file_path'     => $filePath,
                'file_type'     => $file->getClientOriginalExtension(),
                'file_size'     => $file->getSize(),
                'purchase_date' => $request->purchase_date,
                'actual_amount' => $request->actual_amount,
                'description'   => $request->description,
                'status'        => 'pending',
                'reviewed_by'   => null,
                'review_notes'  => null,
                'reviewed_at'   => null,
            ]);

            DB::commit();

            return redirect()->route('staff.evidence.index')
                ->with('success', 'Bukti berhasil diupload ulang. Status kembali ke Menunggu Verifikasi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Gagal upload ulang: ' . $e->getMessage());
        }
    }

    // ==========================================
    // FINANCE METHODS
    // ==========================================

    /**
     * FINANCE: Display all evidences for review (with search & status filter)
     */
    public function financeIndex(Request $request)
    {
        $query = AssetEvidence::with(['assetRequest', 'staff']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by search (asset name or request code)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('assetRequest', function ($q) use ($search) {
                $q->where('asset_name', 'like', "%{$search}%")
                  ->orWhere('request_code', 'like', "%{$search}%");
            });
        }

        $evidences = $query->oldest()->paginate(10)->withQueryString();

        $pendingCount  = AssetEvidence::where('status', 'pending')->count();
        $approvedCount = AssetEvidence::where('status', 'approved')->count();
        $rejectedCount = AssetEvidence::where('status', 'rejected')->count();

        // Pending evidences shown separately at the top (no pagination)
        $pendingEvidences = AssetEvidence::with(['assetRequest.category', 'staff'])
            ->where('status', 'pending')
            ->oldest()
            ->get();

        return view('finance.evidence.index', compact(
            'evidences',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'pendingEvidences'
        ));
    }

    /**
     * FINANCE: Show evidence detail
     */
    public function financeShow($id)
    {
        $evidence = AssetEvidence::with([
                'assetRequest.fundDisbursement',
                'assetRequest.category',
                'staff',
                'reviewer',
            ])
            ->findOrFail($id);

        return view('finance.evidence.show', compact('evidence'));
    }

    /**
     * FINANCE: Approve evidence
     * Trigger jurnal ke-2: Debit Aset Tetap / Kredit Uang Muka Pembelian Aset
     * Sekaligus set status AssetRequest → completed (dokumen terkunci)
     */
    public function approve(Request $request, $id)
    {
        $validated = $request->validate([
            'review_notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $evidence = AssetEvidence::with([
                'assetRequest.fundDisbursement',
                'assetRequest.category',
            ])->findOrFail($id);

            if ($evidence->status !== 'pending') {
                DB::rollBack();
                return back()->with('error', 'Bukti ini sudah direview sebelumnya.');
            }

            $assetRequest = $evidence->assetRequest;

            // ── 1. Approve evidence ──────────────────────────────────
            $evidence->update([
                'status'       => 'approved',
                'reviewed_by'  => Auth::id(),
                'review_notes' => $validated['review_notes'] ?? 'Bukti pembelian disetujui',
                'reviewed_at'  => now(),
            ]);

            // ── 2. Tentukan nominal riil dari actual_amount evidence, fallback ke FundDisbursement ──
            $disbursement = $assetRequest->fundDisbursement;
            $nominal      = $evidence->actual_amount
                ? (float) $evidence->actual_amount
                : ($disbursement
                    ? (float) $disbursement->amount
                    : (float) ($assetRequest->estimated_price * $assetRequest->quantity));

            // Tanggal jurnal dari tanggal beli aktual evidence
            $tanggalJurnal = $evidence->purchase_date
                ? $evidence->purchase_date->toDateString()
                : now()->toDateString();

            // ── 3. Resolve COA berdasarkan kategori ─────────────────
            $categoryName = strtolower($assetRequest->category->name ?? '');

            // COA Uang Muka Pembelian — digunakan sebagai Kredit pada jurnal ke-2
            // untuk menutup jurnal ke-1 (saat pencairan dana)
            $coaUangMuka = \App\Models\ChartOfAccount::where('no_akun', '114')->first()
                ?? \App\Models\ChartOfAccount::where('nama_akun', 'like', '%Uang Muka%')->first();

            if (str_contains($categoryName, 'cloud')) {
                // Cloud Server → Beban Sewa (D) / Uang Muka Pembelian (K)
                $coaDebit = \App\Models\ChartOfAccount::where('no_akun', '512')->first()
                    ?? \App\Models\ChartOfAccount::where('nama_akun', 'like', '%Beban Sewa%')->first();

                $coaKredit = $coaUangMuka;

                $keterangan = 'Beban Sewa Cloud Server: ' . $assetRequest->asset_name
                            . ' (' . $assetRequest->request_code . ')'
                            . ' [Jurnal Otomatis — Validasi Bukti]';
            } else {
                // PC / Laptop / Server on Premise → Aset Tetap (D) / Uang Muka Pembelian (K)
                $coaDebit = \App\Models\ChartOfAccount::where('no_akun', '121')->first()
                    ?? \App\Models\ChartOfAccount::where('kelompok_akun', 'Aset Tetap')->orderBy('no_akun')->first();

                $coaKredit = $coaUangMuka;

                $keterangan = 'Pengesahan Aset Tetap: ' . $assetRequest->asset_name
                            . ' (' . $assetRequest->request_code . ')'
                            . ' [Jurnal Otomatis — Validasi Bukti]';
            }

            if (!$coaDebit || !$coaKredit) {
                DB::rollBack();
                return back()->with('error', 'COA tidak ditemukan. Pastikan akun Aset Tetap (1-301), Beban Sewa (5-103), dan Uang Muka Pembelian Aset (1-201) sudah ada di master COA.');
            }

            // ── 4. Buat Jurnal Entry ke-2 ────────────────────────────
            $noRef = 'JU-EVD-' . str_pad($evidence->id, 5, '0', STR_PAD_LEFT);

            // Cegah duplikasi jika approve dipanggil dua kali
            $existingJournal = \App\Models\JournalEntry::where('no_ref', $noRef)->first();
            if ($existingJournal) {
                DB::rollBack();
                return back()->with('error', 'Jurnal untuk bukti ini sudah pernah dibuat (' . $noRef . ').');
            }

            $journalEntry = \App\Models\JournalEntry::create([
                'no_ref'               => $noRef,
                'keterangan'           => $keterangan,
                'tanggal'              => $tanggalJurnal,
                'source_type'          => 'approval',
                'source_id'            => $evidence->id,
                'fund_disbursement_id' => $disbursement?->id,
                'asset_request_id'     => $assetRequest->id,
                'created_by'           => Auth::id(),
            ]);

            // Baris Debit — Aset Tetap
            \App\Models\JournalEntryLine::create([
                'journal_entry_id'    => $journalEntry->id,
                'chart_of_account_id' => $coaDebit->id,
                'nama_akun'           => $coaDebit->nama_akun,
                'no_akun'             => $coaDebit->no_akun,
                'posisi'              => 'debit',
                'nominal'             => $nominal,
            ]);

            // Baris Kredit — Uang Muka Pembelian Aset (menutup jurnal ke-1)
            \App\Models\JournalEntryLine::create([
                'journal_entry_id'    => $journalEntry->id,
                'chart_of_account_id' => $coaKredit->id,
                'nama_akun'           => $coaKredit->nama_akun,
                'no_akun'             => $coaKredit->no_akun,
                'posisi'              => 'kredit',
                'nominal'             => $nominal,
            ]);

            // ── 5. Set status completed — dokumen terkunci ───────────
            $assetRequest->update(['status' => 'completed']);

            DB::commit();

            return redirect()
                ->route('finance.evidence.index')
                ->with('success',
                    'Bukti disetujui! Jurnal ' . $noRef . ' otomatis dicatat: '
                    . 'Debit ' . $coaDebit->nama_akun . ' (' . $coaDebit->no_akun . ')'
                    . ' / Kredit ' . $coaKredit->nama_akun . ' (' . $coaKredit->no_akun . ')'
                    . ' sebesar Rp ' . number_format($nominal, 0, ',', '.')
                    . '. Uang Muka Pembelian Aset telah ditutup. Status pengajuan: SELESAI.'
                );

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui bukti: ' . $e->getMessage());
        }
    }

    /**
     * FINANCE: Reject evidence
     */
    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'review_notes' => 'required|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $evidence = AssetEvidence::findOrFail($id);

            if ($evidence->status !== 'pending') {
                DB::rollBack();
                return back()->with('error', 'Bukti ini sudah direview sebelumnya.');
            }

            $evidence->update([
                'status' => 'rejected',
                'reviewed_by' => Auth::id(),
                'review_notes' => $validated['review_notes'],
                'reviewed_at' => now(),
            ]);

            // Set asset request back to funded so staff can re-upload
            $evidence->assetRequest->update([
                'status' => 'funded'
            ]);

            DB::commit();

            return redirect()
                ->route('finance.evidence.index')
                ->with('success', 'Bukti pembelian ditolak. Staff perlu mengupload ulang.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menolak bukti: ' . $e->getMessage());
        }
    }

    /**
     * FINANCE: Request revision on evidence
     * Bukti dikembalikan ke staff untuk diperbaiki/dilengkapi tanpa langsung ditolak.
     */
    public function revise(Request $request, $id)
    {
        $validated = $request->validate([
            'review_notes' => 'required|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $evidence = AssetEvidence::findOrFail($id);

            if ($evidence->status !== 'pending') {
                DB::rollBack();
                return back()->with('error', 'Bukti ini sudah direview sebelumnya.');
            }

            $evidence->update([
                'status'       => 'revision',
                'reviewed_by'  => Auth::id(),
                'review_notes' => $validated['review_notes'],
                'reviewed_at'  => now(),
            ]);

            // Kembalikan status aset agar staff bisa upload ulang
            $evidence->assetRequest->update([
                'status' => 'funded',
            ]);

            DB::commit();

            return redirect()
                ->route('finance.evidence.index')
                ->with('success', 'Permintaan revisi dikirim. Staff akan mengupload ulang bukti.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengirim permintaan revisi: ' . $e->getMessage());
        }
    }
}