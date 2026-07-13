<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JournalEntry;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class JurnalUmumController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->get('bulan', now()->month);
        $tahun = (int) $request->get('tahun', now()->year);

        // Ambil semua journal entries beserta lines-nya
        $entries = JournalEntry::with(['lines.chartOfAccount', 'assetRequest', 'createdBy'])
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        // Susun baris jurnal (flat: satu baris per line)
        $jurnalEntries = collect();

        foreach ($entries as $entry) {
            $lines = $entry->lines;
            $lineCount = $lines->count();

            // Hitung apakah entry ini balance (total debit == total kredit)
            $entryDebit  = $lines->where('posisi','debit')->sum(fn($l)  => round((float)$l->nominal));
            $entryKredit = $lines->where('posisi','kredit')->sum(fn($l) => round((float)$l->nominal));
            $isBalance   = $entryDebit > 0 && $entryDebit === $entryKredit;

            foreach ($lines as $idx => $line) {
                $jurnalEntries->push([
                    'tanggal'      => $entry->tanggal,
                    'no_ref'       => $entry->no_ref,
                    'keterangan'   => $entry->keterangan,
                    'no_akun'      => $line->no_akun,
                    'nama_akun'    => $line->nama_akun,
                    'posisi'       => $line->posisi,
                    'debit'        => $line->posisi === 'debit'  ? round((float)$line->nominal) : 0,
                    'kredit'       => $line->posisi === 'kredit' ? round((float)$line->nominal) : 0,
                    'source_type'  => $entry->source_type,
                    // grouping helpers
                    'is_first_line'=> $idx === 0,
                    'rowspan'      => $lineCount,
                    'is_balance'   => $isBalance,
                ]);
            }
        }

        $totalDebit  = $jurnalEntries->sum('debit');
        $totalKredit = $jurnalEntries->sum('kredit');

        $bulanList = collect(range(1, 12))->map(fn($m) => [
            'value' => $m,
            'label' => Carbon::create()->month($m)->translatedFormat('F'),
        ]);

        // Tahun list fixed: 2024-2030
        $tahunList = range(2024, 2030);

        return view('finance.jurnal-umum.index', compact(
            'jurnalEntries',
            'totalDebit',
            'totalKredit',
            'bulan',
            'tahun',
            'bulanList',
            'tahunList'
        ));
    }

    public function exportExcel(Request $request)
    {
        $bulan = (int) $request->get('bulan', now()->month);
        $tahun = (int) $request->get('tahun', now()->year);

        $entries = JournalEntry::with(['lines.chartOfAccount'])
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $jurnalEntries = collect();
        foreach ($entries as $entry) {
            foreach ($entry->lines as $line) {
                $jurnalEntries->push([
                    'tanggal'   => $entry->tanggal,
                    'no_ref'    => $entry->no_ref,
                    'no_akun'   => $line->no_akun,
                    'nama_akun' => $line->nama_akun,
                    'debit'     => $line->posisi === 'debit'  ? (float) $line->nominal : 0,
                    'kredit'    => $line->posisi === 'kredit' ? (float) $line->nominal : 0,
                ]);
            }
        }

        $totalDebit   = $jurnalEntries->sum('debit');
        $totalKredit  = $jurnalEntries->sum('kredit');
        $periodeLabel = Carbon::create()->month((int)$bulan)->translatedFormat('F') . ' ' . $tahun;
        $filename     = 'Jurnal_Umum_' . str_replace(' ', '_', $periodeLabel) . '.xls';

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
        $html .= '.total-row td{background-color:#f1f5f9;font-weight:bold;border-top:2px solid #1e3a5f;}';
        $html .= '.num{text-align:right;}';
        $html .= '</style></head><body><table>';

        $html .= '<tr class="title-row"><td colspan="6">JURNAL UMUM</td></tr>';
        $html .= '<tr class="sub-row"><td colspan="6">Periode: ' . $periodeLabel . '</td></tr>';
        $html .= '<tr class="sub-row"><td colspan="6">Diekspor: ' . now()->format('d M Y, H:i') . ' WIB</td></tr>';
        $html .= '<tr><td colspan="6" style="border:none;padding:4px;"></td></tr>';
        $html .= '<tr><th>Tanggal</th><th>Kode Akun</th><th>Keterangan</th><th>Reff</th><th class="num">Debit (Rp)</th><th class="num">Kredit (Rp)</th></tr>';

        foreach ($jurnalEntries as $row) {
            $html .= '<tr>';
            $html .= '<td>' . Carbon::parse($row['tanggal'])->format('d/m/Y') . '</td>';
            $html .= '<td style="font-family:monospace;font-weight:bold;">' . htmlspecialchars($row['no_akun'] ?? '') . '</td>';
            $html .= '<td>' . htmlspecialchars($row['nama_akun'] ?? $row['akun'] ?? '') . '</td>';
            $html .= '<td>' . htmlspecialchars($row['no_ref']) . '</td>';
            $html .= '<td class="num">' . ($row['debit']  > 0 ? number_format($row['debit'],  0, ',', '.') : '') . '</td>';
            $html .= '<td class="num">' . ($row['kredit'] > 0 ? number_format($row['kredit'], 0, ',', '.') : '') . '</td>';
            $html .= '</tr>';
        }

        $html .= '<tr class="total-row">';
        $html .= '<td colspan="4"><strong>TOTAL</strong></td>';
        $html .= '<td class="num"><strong>' . number_format($totalDebit,  0, ',', '.') . '</strong></td>';
        $html .= '<td class="num"><strong>' . number_format($totalKredit, 0, ',', '.') . '</strong></td>';
        $html .= '</tr></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
