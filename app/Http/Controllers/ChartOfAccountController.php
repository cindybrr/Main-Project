<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChartOfAccount;

class ChartOfAccountController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->get('search');
        $jenis      = $request->get('jenis');
        $kelompok   = $request->get('kelompok');

        $query = ChartOfAccount::query()->orderBy('no_akun');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('no_akun', 'like', "%{$search}%")
                  ->orWhere('nama_akun', 'like', "%{$search}%");
            });
        }

        if ($jenis) {
            $query->where('jenis_akun', $jenis);
        }

        if ($kelompok) {
            $query->where('kelompok_akun', 'like', "%{$kelompok}%");
        }

        $accounts   = $query->paginate(15)->withQueryString();
        $jenisList  = ChartOfAccount::jenisAkunList();
        $kelompokList = ChartOfAccount::select('kelompok_akun')
            ->distinct()
            ->orderBy('kelompok_akun')
            ->pluck('kelompok_akun');

        return view('finance.coa.index', compact(
            'accounts', 'jenisList', 'kelompokList', 'search', 'jenis', 'kelompok'
        ));
    }

    public function create()
    {
        $jenisList = ChartOfAccount::jenisAkunList();
        return view('finance.coa.create', compact('jenisList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_akun'       => 'required|string|max:20|unique:chart_of_accounts,no_akun',
            'nama_akun'     => 'required|string|max:100',
            'jenis_akun'    => 'required|in:Aset,Kewajiban,Ekuitas,Pendapatan,Beban',
            'kelompok_akun' => 'required|string|max:100',
            'saldo_awal'    => 'nullable|numeric|min:0',
            'keterangan'    => 'nullable|string',
            'is_active'     => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['saldo_awal'] = $validated['saldo_awal'] ?? 0;

        ChartOfAccount::create($validated);

        return redirect()->route('finance.coa.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(ChartOfAccount $coa)
    {
        $jenisList = ChartOfAccount::jenisAkunList();
        return view('finance.coa.edit', compact('coa', 'jenisList'));
    }

    public function update(Request $request, ChartOfAccount $coa)
    {
        $validated = $request->validate([
            'no_akun'       => 'required|string|max:20|unique:chart_of_accounts,no_akun,' . $coa->id,
            'nama_akun'     => 'required|string|max:100',
            'jenis_akun'    => 'required|in:Aset,Kewajiban,Ekuitas,Pendapatan,Beban',
            'kelompok_akun' => 'required|string|max:100',
            'saldo_awal'    => 'nullable|numeric|min:0',
            'keterangan'    => 'nullable|string',
            'is_active'     => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $coa->update($validated);

        return redirect()->route('finance.coa.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(ChartOfAccount $coa)
    {
        $coa->delete();

        return redirect()->route('finance.coa.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
