<?php

namespace App\Http\Controllers;

use App\Models\AssetRequest;
use App\Models\FundDisbursement;
use App\Models\Asset;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PaymentController extends Controller
{
    // ─────────────────────────────────────────────────────────
    // Dashboard
    // ─────────────────────────────────────────────────────────
    public function dashboard()
    {
        $approved = AssetRequest::where('status', 'approved')->count();
        $funded   = AssetRequest::whereIn('status', ['funded', 'disbursed', 'asset_created'])->count();

        return view('finance.dashboard', compact('approved', 'funded'));
    }

    // ─────────────────────────────────────────────────────────
    // Daftar Pembayaran Aset (hanya status approved)
    // ─────────────────────────────────────────────────────────
    public function index()
    {
        $pendingPayments = AssetRequest::with(['category', 'staff', 'managerApproval'])
            ->where('status', 'approved')
            ->latest('manager_approved_at')
            ->get();

        $completedPayments = FundDisbursement::with(['assetRequest.category', 'assetRequest.staff', 'finance'])
            ->oldest()
            ->limit(20)
            ->get();

        $totalDisbursed = FundDisbursement::sum('amount');
        $countApproved  = $pendingPayments->count();
        $countPaid      = FundDisbursement::count();

        return view('finance.payment.index', compact(
            'pendingPayments',
            'completedPayments',
            'totalDisbursed',
            'countApproved',
            'countPaid'
        ));
    }

    // ─────────────────────────────────────────────────────────
    // Form konfirmasi pencairan
    // ─────────────────────────────────────────────────────────
    public function showDisburse($id)
    {
        $assetRequest = AssetRequest::with(['category', 'staff', 'managerApproval'])
            ->findOrFail($id);

        if ($assetRequest->status !== 'approved') {
            return redirect()->route('finance.payment.index')
                ->with('error', 'Pengajuan ini belum disetujui Manager atau sudah dicairkan.');
        }

        // Ambil COA aktif untuk pilihan akun
        $coaAset      = ChartOfAccount::active()->where('jenis_akun', 'Aset')->orderBy('no_akun')->get();
        $coaKewajiban = ChartOfAccount::active()->where('jenis_akun', 'Kewajiban')->orderBy('no_akun')->get();
        $coaAll       = ChartOfAccount::active()->orderBy('no_akun')->get();

        return view('finance.payment.confirm', compact(
            'assetRequest', 'coaAset', 'coaKewajiban', 'coaAll'
        ));
    }

    // ─────────────────────────────────────────────────────────
    // Proses pencairan + auto-journal
    // ─────────────────────────────────────────────────────────
    public function processDisburse(Request $request, $id)
    {
        // Validasi dasar
        $validated = $request->validate([
            'amount'            => 'required|numeric|min:1',
            'disbursement_date' => 'required|date',
            'payment_method'    => 'required|in:transfer,cash',
            'notes'             => 'nullable|string|max:500',
            'auto_journal'      => 'nullable|boolean',
            'coa_debit_id'      => 'nullable|exists:chart_of_accounts,id',
            'coa_kredit_id'     => 'nullable|exists:chart_of_accounts,id',
        ]);

        $isAuto = $request->boolean('auto_journal');

        // Validasi COA: wajib pilih manual jika tidak auto
        if (!$isAuto) {
            if (empty($validated['coa_debit_id']) || empty($validated['coa_kredit_id'])) {
                return back()
                    ->withInput()
                    ->withErrors(['coa' => 'Silakan pilih akun manual atau centang opsi otomatis.']);
            }
        }

        try {
            DB::beginTransaction();

            $assetRequest = AssetRequest::findOrFail($id);

            if ($assetRequest->status !== 'approved') {
                return back()->with('error', 'Pengajuan ini tidak dapat dicairkan. Status: ' . $assetRequest->status);
            }

            // 1. Buat FundDisbursement
            $disbursement = FundDisbursement::create([
                'asset_request_id'  => $assetRequest->id,
                'finance_id'        => Auth::id(),
                'amount'            => $validated['amount'],
                'disbursement_date' => $validated['disbursement_date'],
                'payment_method'    => $validated['payment_method'],
                'notes'             => $validated['notes'] ?? null,
            ]);

            // 2. Buat Asset record
            $asset = Asset::create([
                'asset_request_id' => $assetRequest->id,
                'asset_code'       => $this->generateAssetCode($assetRequest),
                'purchase_price'   => $validated['amount'],
                'purchase_date'    => $validated['disbursement_date'],
                'status'           => 'active',
            ]);

            // 3. Update status AssetRequest
            $assetRequest->update([
                'status'    => 'disbursed',
                'funded_at' => now(),
            ]);

            // 4. Tentukan COA — auto atau manual
            if ($isAuto) {
                // Cari akun "Uang Muka Pembelian" (debit) dan "Kas" (kredit)
                $coaDebit  = ChartOfAccount::where('no_akun', '114')->first()
                          ?? ChartOfAccount::where('nama_akun', 'like', '%Uang Muka%')->first()
                          ?? ChartOfAccount::where('jenis_akun', 'Aset')->orderBy('no_akun')->first();

                $coaKredit = ChartOfAccount::where('no_akun', '111')->first()
                          ?? ChartOfAccount::where('nama_akun', 'like', '%Kas%')->first()
                          ?? ChartOfAccount::where('jenis_akun', 'Aset')->orderBy('no_akun')->first();
            } else {
                $coaDebit  = ChartOfAccount::findOrFail($validated['coa_debit_id']);
                $coaKredit = ChartOfAccount::findOrFail($validated['coa_kredit_id']);
            }

            // 5. Buat Jurnal Entry
            $noRef = 'JU-PAY-' . str_pad($disbursement->id, 5, '0', STR_PAD_LEFT);

            $journalEntry = JournalEntry::create([
                'no_ref'               => $noRef,
                'keterangan'           => 'Pembayaran Aset: ' . $assetRequest->asset_name . ' (' . $assetRequest->request_code . ')'
                                        . ($isAuto ? ' [Jurnal Otomatis]' : ''),
                'tanggal'              => $validated['disbursement_date'],
                'source_type'          => 'disbursement',
                'source_id'            => $disbursement->id,
                'fund_disbursement_id' => $disbursement->id,
                'asset_request_id'     => $assetRequest->id,
                'created_by'           => Auth::id(),
            ]);

            // Baris Debit
            JournalEntryLine::create([
                'journal_entry_id'    => $journalEntry->id,
                'chart_of_account_id' => $coaDebit->id,
                'nama_akun'           => $coaDebit->nama_akun,
                'no_akun'             => $coaDebit->no_akun,
                'posisi'              => 'debit',
                'nominal'             => $validated['amount'],
            ]);

            // Baris Kredit
            JournalEntryLine::create([
                'journal_entry_id'    => $journalEntry->id,
                'chart_of_account_id' => $coaKredit->id,
                'nama_akun'           => $coaKredit->nama_akun,
                'no_akun'             => $coaKredit->no_akun,
                'posisi'              => 'kredit',
                'nominal'             => $validated['amount'],
            ]);

            DB::commit();

            $modeLabel = $isAuto ? 'otomatis (Uang Muka Pembelian Aset / Kas)' : 'manual';
            return redirect()->route('finance.payment.index')
                ->with('success', "Pembayaran berhasil! Aset dibuat (kode: {$asset->asset_code}) dan jurnal {$noRef} dicatat [{$modeLabel}].");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────────────────
    private function generateAssetCode(AssetRequest $assetRequest): string
    {
        $prefix       = 'AST';
        $categoryCode = strtoupper(substr($assetRequest->category->name ?? 'OTH', 0, 3));
        $year         = date('Y');
        $lastAsset    = Asset::whereYear('created_at', $year)->latest('id')->first();
        $number       = $lastAsset ? (intval(substr($lastAsset->asset_code, -4)) + 1) : 1;

        return sprintf('%s-%s-%s-%04d', $prefix, $categoryCode, $year, $number);
    }

    public function finalApprove($id)
    {
        try {
            DB::beginTransaction();
            $assetRequest = AssetRequest::findOrFail($id);
            if ($assetRequest->status !== 'finance_review') {
                return back()->with('error', 'Pengajuan ini tidak dapat disetujui.');
            }
            $assetRequest->update(['status' => 'approved', 'finance_approved_at' => now()]);
            DB::commit();
            return back()->with('success', 'Pengajuan berhasil disetujui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
