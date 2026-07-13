<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChartOfAccount;
use App\Models\JournalEntryLine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BukuBesarController extends Controller
{
    public function index(Request $request)
    {
        // Daftar akun dari COA aktif
        $coaList  = ChartOfAccount::active()->orderBy('no_akun')->get();
        $akunList = $coaList->pluck('nama_akun', 'no_akun')->toArray();

        // Default ke akun pertama jika ada, kosong jika tidak ada COA
        $defaultAkun = $coaList->isNotEmpty() ? $coaList->first()->no_akun : '';
        $akunKode    = (string) $request->get('akun', $defaultAkun);
        $bulan       = (int) $request->get('bulan', now()->month);
        $tahun       = (int) $request->get('tahun', now()->year);

        $selectedCoa = $coaList->firstWhere('no_akun', $akunKode);
        $akunNama    = $selectedCoa ? $selectedCoa->nama_akun : 'Tidak Diketahui';

        $entries       = [];
        $totalDebit    = 0;
        $totalKredit   = 0;
        $saldoAwal     = $selectedCoa ? (float) $selectedCoa->saldo_awal : 0;
        $saldoAkhir    = 0;

        // Array untuk menyimpan saldo awal per bulan
        $saldoAwalPerBulan = [];

        // Hanya query jika ada akun yang dipilih
        if ($akunKode !== '') {
            // Hitung saldo awal untuk periode yang dipilih
            // Saldo awal = saldo_awal dari COA + semua transaksi sebelum bulan yang dipilih
            $transaksiBulanSebelumnya = JournalEntryLine::with(['journalEntry'])
                ->where('journal_entry_lines.no_akun', $akunKode)
                ->whereHas('journalEntry', function ($q) use ($bulan, $tahun) {
                    $q->where(function($query) use ($bulan, $tahun) {
                        $query->where('tanggal', '<', Carbon::create($tahun, $bulan, 1));
                    });
                })
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->select('journal_entry_lines.*')
                ->get();

            // Hitung total debit dan kredit dari transaksi sebelum bulan ini
            $debitSebelumnya = $transaksiBulanSebelumnya->where('posisi', 'debit')->sum('nominal');
            $kreditSebelumnya = $transaksiBulanSebelumnya->where('posisi', 'kredit')->sum('nominal');
            
            // Saldo awal untuk bulan yang dipilih
            $saldoAwal = $saldoAwal + $debitSebelumnya - $kreditSebelumnya;

            // Ambil lines untuk akun ini pada periode yang dipilih
            // Gunakan join agar bisa order by tanggal dari journal_entries
            $lines = JournalEntryLine::with(['journalEntry'])
                ->where('journal_entry_lines.no_akun', $akunKode)
                ->whereHas('journalEntry', function ($q) use ($bulan, $tahun) {
                    $q->whereMonth('tanggal', $bulan)
                      ->whereYear('tanggal', $tahun);
                })
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->orderBy('journal_entries.tanggal', 'asc')
                ->orderBy('journal_entries.id', 'asc')
                ->select('journal_entry_lines.*')
                ->get();

            // Group lines by month untuk menghitung saldo awal per bulan
            $groupedByMonth = $lines->groupBy(function ($line) {
                return Carbon::parse($line->journalEntry->tanggal)->format('Y-m');
            });

            // Susun entries dengan saldo berjalan (format T-account: saldo di sisi debit/kredit)
            $netSaldo = $saldoAwal; // positif = saldo di sisi debit, negatif = di sisi kredit

            foreach ($groupedByMonth as $yearMonth => $monthLines) {
                // Simpan saldo awal untuk bulan ini
                $saldoAwalPerBulan[$yearMonth] = $netSaldo;

                foreach ($monthLines as $line) {
                    $debit  = $line->posisi === 'debit'  ? (float) $line->nominal : 0;
                    $kredit = $line->posisi === 'kredit' ? (float) $line->nominal : 0;
                    $netSaldo += ($debit - $kredit);

                    $entries[] = [
                        'tanggal'      => $line->journalEntry->tanggal,
                        'no_ref'       => $line->journalEntry->no_ref,
                        'keterangan'   => $line->journalEntry->keterangan,
                        'debit'        => $debit,
                        'kredit'       => $kredit,
                        // Saldo dibagi ke sisi debit/kredit (T-account style)
                        'saldo_debit'  => $netSaldo > 0  ? $netSaldo  : 0,
                        'saldo_kredit' => $netSaldo < 0  ? abs($netSaldo) : 0,
                        'saldo_net'    => $netSaldo,
                    ];
                }
            }

            $totalDebit  = collect($entries)->sum('debit');
            $totalKredit = collect($entries)->sum('kredit');
            $saldoAkhir  = $saldoAwal + $totalDebit - $totalKredit;
        }

        // DATA UNTUK PRINT ALL ACCOUNTS
        $allAccountsData = $this->getAllAccountsData($bulan, $tahun, $coaList);

        $bulanList = collect(range(1, 12))->map(fn($m) => [
            'value' => $m,
            'label' => Carbon::create()->month($m)->translatedFormat('F'),
        ]);

        // Tahun list fixed: 2024-2030
        $tahunList = range(2024, 2030);

        return view('finance.buku-besar.index', compact(
            'akunList',
            'akunKode',
            'akunNama',
            'entries',
            'totalDebit',
            'totalKredit',
            'saldoAwal',
            'saldoAkhir',
            'bulan',
            'tahun',
            'bulanList',
            'tahunList',
            'saldoAwalPerBulan',
            'allAccountsData'
        ));
    }

    /**
     * Get data for all accounts (used in print view)
     */
    private function getAllAccountsData($bulan, $tahun, $coaList)
    {
        $allAccountsData = [];

        foreach ($coaList as $coa) {
            $akunKode = $coa->no_akun;
            $akunNama = $coa->nama_akun;
            $saldoAwal = (float) $coa->saldo_awal;

            // Hitung saldo awal untuk periode yang dipilih
            $transaksiBulanSebelumnya = JournalEntryLine::with(['journalEntry'])
                ->where('journal_entry_lines.no_akun', $akunKode)
                ->whereHas('journalEntry', function ($q) use ($bulan, $tahun) {
                    $q->where(function($query) use ($bulan, $tahun) {
                        $query->where('tanggal', '<', Carbon::create($tahun, $bulan, 1));
                    });
                })
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->select('journal_entry_lines.*')
                ->get();

            $debitSebelumnya = $transaksiBulanSebelumnya->where('posisi', 'debit')->sum('nominal');
            $kreditSebelumnya = $transaksiBulanSebelumnya->where('posisi', 'kredit')->sum('nominal');
            $saldoAwal = $saldoAwal + $debitSebelumnya - $kreditSebelumnya;

            // Ambil lines untuk akun ini pada periode yang dipilih
            $lines = JournalEntryLine::with(['journalEntry'])
                ->where('journal_entry_lines.no_akun', $akunKode)
                ->whereHas('journalEntry', function ($q) use ($bulan, $tahun) {
                    $q->whereMonth('tanggal', $bulan)
                      ->whereYear('tanggal', $tahun);
                })
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->orderBy('journal_entries.tanggal', 'asc')
                ->orderBy('journal_entries.id', 'asc')
                ->select('journal_entry_lines.*')
                ->get();

            // Skip accounts with no transactions in this period
            if ($lines->isEmpty()) {
                continue;
            }

            $entries = [];
            $netSaldo = $saldoAwal;

            foreach ($lines as $line) {
                $debit  = $line->posisi === 'debit'  ? (float) $line->nominal : 0;
                $kredit = $line->posisi === 'kredit' ? (float) $line->nominal : 0;
                $netSaldo += ($debit - $kredit);

                $entries[] = [
                    'tanggal'      => $line->journalEntry->tanggal,
                    'no_ref'       => $line->journalEntry->no_ref,
                    'keterangan'   => $line->journalEntry->keterangan,
                    'debit'        => $debit,
                    'kredit'       => $kredit,
                    'saldo'        => $netSaldo,
                ];
            }

            $allAccountsData[] = [
                'akun_kode' => $akunKode,
                'akun_nama' => $akunNama,
                'saldo_awal' => $saldoAwal,
                'entries' => $entries,
            ];
        }

        return $allAccountsData;
    }

    public function exportExcel(Request $request)
    {
        $coaList  = ChartOfAccount::active()->orderBy('no_akun')->get();
        $defaultAkun = $coaList->isNotEmpty() ? $coaList->first()->no_akun : '';
        $akunKode = (string) $request->get('akun', $defaultAkun);
        $bulan    = (int) $request->get('bulan', now()->month);
        $tahun    = (int) $request->get('tahun', now()->year);

        $selectedCoa = $coaList->firstWhere('no_akun', $akunKode);
        $akunNama    = $selectedCoa ? $selectedCoa->nama_akun : 'Tidak Diketahui';

        $entries     = [];
        $saldoAwal   = $selectedCoa ? (float) $selectedCoa->saldo_awal : 0;
        $totalDebit  = 0;
        $totalKredit = 0;
        $saldoAkhir  = 0;

        $saldoAwalPerBulan = [];

        if ($akunKode !== '') {
            // Hitung saldo awal untuk periode yang dipilih
            // Saldo awal = saldo_awal dari COA + semua transaksi sebelum bulan yang dipilih
            $transaksiBulanSebelumnya = JournalEntryLine::with(['journalEntry'])
                ->where('journal_entry_lines.no_akun', $akunKode)
                ->whereHas('journalEntry', function ($q) use ($bulan, $tahun) {
                    $q->where(function($query) use ($bulan, $tahun) {
                        $query->where('tanggal', '<', Carbon::create($tahun, $bulan, 1));
                    });
                })
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->select('journal_entry_lines.*')
                ->get();

            // Hitung total debit dan kredit dari transaksi sebelum bulan ini
            $debitSebelumnya = $transaksiBulanSebelumnya->where('posisi', 'debit')->sum('nominal');
            $kreditSebelumnya = $transaksiBulanSebelumnya->where('posisi', 'kredit')->sum('nominal');
            
            // Saldo awal untuk bulan yang dipilih
            $saldoAwal = $saldoAwal + $debitSebelumnya - $kreditSebelumnya;

            $lines = JournalEntryLine::with(['journalEntry'])
                ->where('journal_entry_lines.no_akun', $akunKode)
                ->whereHas('journalEntry', function ($q) use ($bulan, $tahun) {
                    $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
                })
                ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
                ->orderBy('journal_entries.tanggal', 'asc')
                ->orderBy('journal_entries.id', 'asc')
                ->select('journal_entry_lines.*')
                ->get();

            // Group lines by month untuk menghitung saldo awal per bulan
            $groupedByMonth = $lines->groupBy(function ($line) {
                return Carbon::parse($line->journalEntry->tanggal)->format('Y-m');
            });

            $saldoBerjalan = $saldoAwal;
            
            foreach ($groupedByMonth as $yearMonth => $monthLines) {
                // Simpan saldo awal untuk bulan ini
                $saldoAwalPerBulan[$yearMonth] = $saldoBerjalan;

                foreach ($monthLines as $line) {
                    $debit  = $line->posisi === 'debit'  ? (float) $line->nominal : 0;
                    $kredit = $line->posisi === 'kredit' ? (float) $line->nominal : 0;
                    $saldoBerjalan += ($debit - $kredit);
                    $entries[] = [
                        'tanggal'      => $line->journalEntry->tanggal,
                        'no_ref'       => $line->journalEntry->no_ref,
                        'keterangan'   => $line->journalEntry->keterangan,
                        'debit'        => $debit,
                        'kredit'       => $kredit,
                        'saldo_debit'  => $saldoBerjalan > 0  ? $saldoBerjalan  : 0,
                        'saldo_kredit' => $saldoBerjalan < 0  ? abs($saldoBerjalan) : 0,
                        'saldo_net'    => $saldoBerjalan,
                    ];
                }
            }

            $totalDebit  = collect($entries)->sum('debit');
            $totalKredit = collect($entries)->sum('kredit');
            $saldoAkhir  = $saldoAwal + $totalDebit - $totalKredit;
        }

        $periodeLabel = Carbon::create()->month((int)$bulan)->translatedFormat('F') . ' ' . $tahun;
        $filename     = 'Buku_Besar_' . str_replace([' ', '—', '/'], '_', $akunKode . '_' . $periodeLabel) . '.xls';

        $html  = '<html xmlns:o="urn:schemas-microsoft-com:office:office" ';
        $html .= 'xmlns:x="urn:schemas-microsoft-com:office:excel" ';
        $html .= 'xmlns="http://www.w3.org/TR/REC-html40">';
        $html .= '<head><meta charset="UTF-8"><style>';
        $html .= 'body{font-family:Arial,sans-serif;font-size:11pt;}';
        $html .= 'table{border-collapse:collapse;width:100%;}';
        $html .= 'th{background-color:#1e3a5f;color:white;padding:8px 10px;border:1px solid #ccc;font-size:11pt;}';
        $html .= 'td{padding:7px 10px;border:1px solid #ddd;font-size:10pt;}';
        $html .= '.title-row td{background-color:#1e3a5f;color:white;font-size:14pt;font-weight:bold;text-align:center;padding:12px;border:none;}';
        $html .= '.sub-row td{background-color:#2c5282;color:white;font-size:10pt;text-align:center;padding:6px;border:none;}';
        $html .= '.saldo-awal td{background-color:#eff6ff;font-weight:bold;color:#1e40af;}';
        $html .= '.total-row td{background-color:#f1f5f9;font-weight:bold;border-top:2px solid #1e3a5f;}';
        $html .= '.num{text-align:right;}';
        $html .= '</style></head><body><table>';

        $html .= '<tr class="title-row"><td colspan="6">BUKU BESAR</td></tr>';
        $html .= '<tr class="sub-row"><td colspan="6">Akun: ' . htmlspecialchars($akunKode . ' — ' . $akunNama) . '</td></tr>';
        $html .= '<tr class="sub-row"><td colspan="6">Periode: ' . $periodeLabel . '</td></tr>';
        $html .= '<tr class="sub-row"><td colspan="6">Diekspor: ' . now()->format('d M Y, H:i') . ' WIB</td></tr>';
        $html .= '<tr><td colspan="6" style="border:none;padding:4px;"></td></tr>';
        // Header dua baris: Saldo di-split Debit|Kredit
        $html .= '<tr>';
        $html .= '<th rowspan="2">Tanggal</th>';
        $html .= '<th rowspan="2">Keterangan</th>';
        $html .= '<th rowspan="2">Ref</th>';
        $html .= '<th rowspan="2" class="num">Debit (Rp)</th>';
        $html .= '<th rowspan="2" class="num">Kredit (Rp)</th>';
        $html .= '<th colspan="2" style="text-align:center;background-color:#3a6ea5;">Saldo</th>';
        $html .= '</tr>';
        $html .= '<tr>';
        $html .= '<th class="num">Debit</th>';
        $html .= '<th class="num">Kredit</th>';
        $html .= '</tr>';

        // Saldo Awal
        $html .= '<tr class="saldo-awal">';
        $html .= '<td colspan="5" style="font-style:italic;">Saldo Awal (Periode)</td>';
        $html .= '<td class="num">' . ($saldoAwal > 0 ? number_format($saldoAwal, 0, ',', '.') : '') . '</td>';
        $html .= '<td class="num">' . ($saldoAwal < 0 ? number_format(abs($saldoAwal), 0, ',', '.') : '') . '</td>';
        $html .= '</tr>';

        // Group by bulan
        $grouped = collect($entries)->groupBy(fn($e) => \Carbon\Carbon::parse($e['tanggal'])->format('Y-m'));

        foreach ($grouped as $yearMonth => $monthEntries) {
            $monthLabel = \Carbon\Carbon::createFromFormat('Y-m', $yearMonth)->translatedFormat('F Y');
            $saldoAwalBulan = $saldoAwalPerBulan[$yearMonth] ?? 0;
            
            $html .= '<tr style="background-color:#d6e8f5;font-weight:bold;">';
            $html .= '<td colspan="7">' . $monthLabel . '</td>';
            $html .= '</tr>';

            // Saldo Awal Bulan
            $html .= '<tr class="saldo-awal">';
            $html .= '<td colspan="5" style="font-style:italic;">Saldo Awal ' . $monthLabel . '</td>';
            $html .= '<td class="num">' . ($saldoAwalBulan > 0 ? number_format($saldoAwalBulan, 0, ',', '.') : '') . '</td>';
            $html .= '<td class="num">' . ($saldoAwalBulan < 0 ? number_format(abs($saldoAwalBulan), 0, ',', '.') : '') . '</td>';
            $html .= '</tr>';

            foreach ($monthEntries as $row) {
                $html .= '<tr>';
                $html .= '<td>' . Carbon::parse($row['tanggal'])->format('d/m/Y') . '</td>';
                $html .= '<td>' . htmlspecialchars($row['keterangan']) . '</td>';
                $html .= '<td>' . htmlspecialchars($row['no_ref']) . '</td>';
                $html .= '<td class="num">' . ($row['debit']  > 0 ? number_format($row['debit'],  0, ',', '.') : '') . '</td>';
                $html .= '<td class="num">' . ($row['kredit'] > 0 ? number_format($row['kredit'], 0, ',', '.') : '') . '</td>';
                $html .= '<td class="num">' . ($row['saldo_debit']  > 0 ? number_format($row['saldo_debit'],  0, ',', '.') : '') . '</td>';
                $html .= '<td class="num">' . ($row['saldo_kredit'] > 0 ? number_format($row['saldo_kredit'], 0, ',', '.') : '') . '</td>';
                $html .= '</tr>';
            }
        }

        $html .= '<tr class="total-row">';
        $html .= '<td colspan="3"><strong>TOTAL</strong></td>';
        $html .= '<td class="num"><strong>' . number_format($totalDebit,  0, ',', '.') . '</strong></td>';
        $html .= '<td class="num"><strong>' . number_format($totalKredit, 0, ',', '.') . '</strong></td>';
        $html .= '<td class="num"><strong>' . ($saldoAkhir > 0  ? number_format($saldoAkhir, 0, ',', '.')       : '') . '</strong></td>';
        $html .= '<td class="num"><strong>' . ($saldoAkhir < 0  ? number_format(abs($saldoAkhir), 0, ',', '.') : '') . '</strong></td>';
        $html .= '</tr></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
