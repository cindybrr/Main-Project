<?php

namespace App\Http\Controllers;

use App\Models\MasterAsset;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterAssetController extends Controller
{
    public function index(Request $request)
    {
        $query = MasterAsset::with('category');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($sq) use ($q) {
                $sq->where('nama_aset',   'like', "%{$q}%")
                   ->orWhere('kode_aset', 'like', "%{$q}%")
                   ->orWhere('merk',      'like', "%{$q}%")
                   ->orWhere('pengguna',  'like', "%{$q}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $assets     = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $stats = [
            'total'       => MasterAsset::count(),
            'aktif'       => MasterAsset::where('status', 'aktif')->count(),
            'tidak_aktif' => MasterAsset::where('status', 'tidak_aktif')->count(),
            'rusak'       => MasterAsset::whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])->count(),
        ];

        return view('finance.master-assets.index', compact('assets', 'categories', 'stats'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('finance.master-assets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_aset'         => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'merk'              => 'nullable|string|max:100',
            'model'             => 'nullable|string|max:100',
            'serial_number'     => 'nullable|string|max:100|unique:master_assets,serial_number',
            'harga_perolehan'   => 'nullable|numeric|min:0',
            'tanggal_perolehan' => 'nullable|date',
            'umur_ekonomis'     => 'nullable|integer|min:1|max:50',
            'kondisi'           => 'required|in:baik,rusak_ringan,rusak_berat',
            'status'            => 'required|in:aktif,tidak_aktif,dihapuskan',
            'lokasi'            => 'nullable|string|max:255',
            'pengguna'          => 'nullable|string|max:255',
            'keterangan'        => 'nullable|string|max:1000',
            // common specs
            'processor'         => 'nullable|string|max:255',
            'ram'               => 'nullable|string|max:255',
            'storage'           => 'nullable|string|max:255',
            'kondisi_baterai'   => 'nullable|string|max:100',
            'biaya_maintenance' => 'nullable|numeric|min:0',
            'biaya_operasional' => 'nullable|numeric|min:0',
            // server
            'cpu_server'                => 'nullable|string|max:255',
            'ram_server'                => 'nullable|string|max:255',
            'storage_server'            => 'nullable|string|max:255',
            'biaya_listrik'             => 'nullable|numeric|min:0',
            'biaya_maintenance_server'  => 'nullable|numeric|min:0',
            'downtime_server'           => 'nullable|integer|min:0',
            'kondisi_server'            => 'nullable|string|max:100',
            // cloud
            'nama_cloud_server'         => 'nullable|string|max:255',
            'vendor_cloud'              => 'nullable|string|max:255',
            'paket_layanan'             => 'nullable|string|max:255',
            'tahun_mulai_cloud'         => 'nullable|integer|min:2000|max:2100',
            'biaya_subscription'        => 'nullable|numeric|min:0',
            'biaya_bandwidth'           => 'nullable|numeric|min:0',
            'biaya_maintenance_cloud'   => 'nullable|numeric|min:0',
            'downtime_cloud'            => 'nullable|integer|min:0',
            'kondisi_cloud'             => 'nullable|string|max:100',
            // ── Biaya Sebelum Investasi ────────────────────────────────
            'biaya_service_pc_lama'         => 'nullable|numeric|min:0',
            'biaya_listrik_pc'              => 'nullable|numeric|min:0',
            'biaya_transport_kerja_lambat'  => 'nullable|numeric|min:0',
            'biaya_kerugian_downtime'       => 'nullable|numeric|min:0',
            'biaya_listrik_pendingin_cloud' => 'nullable|numeric|min:0',
            'biaya_maintenance_lama_cloud'  => 'nullable|numeric|min:0',
            'biaya_gaji_admin_it'           => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $category  = Category::findOrFail($validated['category_id']);            $kodeAset  = MasterAsset::generateKode($category->name);

            MasterAsset::create(array_merge($validated, [
                'kode_aset'  => $kodeAset,
                'created_by' => Auth::id(),
            ]));

            DB::commit();

            return redirect()
                ->route('finance.master-assets.index')
                ->with('success', "Aset <strong>{$validated['nama_aset']}</strong> berhasil ditambahkan dengan kode <strong>{$kodeAset}</strong>.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $asset = MasterAsset::with(['category', 'creator', 'assetRequests.staff'])->findOrFail($id);
        return view('finance.master-assets.show', compact('asset'));
    }

    public function edit($id)
    {
        $asset      = MasterAsset::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('finance.master-assets.edit', compact('asset', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $asset = MasterAsset::findOrFail($id);

        $validated = $request->validate([
            'nama_aset'         => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'merk'              => 'nullable|string|max:100',
            'model'             => 'nullable|string|max:100',
            'serial_number'     => 'nullable|string|max:100|unique:master_assets,serial_number,' . $id,
            'harga_perolehan'   => 'nullable|numeric|min:0',
            'tanggal_perolehan' => 'nullable|date',
            'umur_ekonomis'     => 'nullable|integer|min:1|max:50',
            'kondisi'           => 'required|in:baik,rusak_ringan,rusak_berat',
            'status'            => 'required|in:aktif,tidak_aktif,dihapuskan',
            'lokasi'            => 'nullable|string|max:255',
            'pengguna'          => 'nullable|string|max:255',
            'keterangan'        => 'nullable|string|max:1000',
            // common specs
            'processor'         => 'nullable|string|max:255',
            'ram'               => 'nullable|string|max:255',
            'storage'           => 'nullable|string|max:255',
            'kondisi_baterai'   => 'nullable|string|max:100',
            'biaya_maintenance' => 'nullable|numeric|min:0',
            'biaya_operasional' => 'nullable|numeric|min:0',
            // server
            'cpu_server'                => 'nullable|string|max:255',
            'ram_server'                => 'nullable|string|max:255',
            'storage_server'            => 'nullable|string|max:255',
            'biaya_listrik'             => 'nullable|numeric|min:0',
            'biaya_maintenance_server'  => 'nullable|numeric|min:0',
            'downtime_server'           => 'nullable|integer|min:0',
            'kondisi_server'            => 'nullable|string|max:100',
            // cloud
            'nama_cloud_server'         => 'nullable|string|max:255',
            'vendor_cloud'              => 'nullable|string|max:255',
            'paket_layanan'             => 'nullable|string|max:255',
            'tahun_mulai_cloud'         => 'nullable|integer|min:2000|max:2100',
            'biaya_subscription'        => 'nullable|numeric|min:0',
            'biaya_bandwidth'           => 'nullable|numeric|min:0',
            'biaya_maintenance_cloud'   => 'nullable|numeric|min:0',
            'downtime_cloud'            => 'nullable|integer|min:0',
            'kondisi_cloud'             => 'nullable|string|max:100',
            // ── Biaya Sebelum Investasi ────────────────────────────────
            'biaya_service_pc_lama'         => 'nullable|numeric|min:0',
            'biaya_listrik_pc'              => 'nullable|numeric|min:0',
            'biaya_transport_kerja_lambat'  => 'nullable|numeric|min:0',
            'biaya_kerugian_downtime'       => 'nullable|numeric|min:0',
            'biaya_listrik_pendingin_cloud' => 'nullable|numeric|min:0',
            'biaya_maintenance_lama_cloud'  => 'nullable|numeric|min:0',
            'biaya_gaji_admin_it'           => 'nullable|numeric|min:0',
        ]);

        try {
            $asset->update($validated);
            return redirect()
                ->route('finance.master-assets.index')
                ->with('success', 'Data aset berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $asset = MasterAsset::findOrFail($id);

        if ($asset->assetRequests()->count() > 0) {
            return back()->with('error', 'Aset tidak dapat dihapus karena sudah digunakan di pengajuan.');
        }

        $asset->delete();
        return back()->with('success', 'Aset berhasil dihapus.');
    }

    /**
     * API endpoint (lama) — dipakai internal finance
     */
    public function apiList(Request $request)
    {
        $assets = MasterAsset::with('category')
            ->where('status', 'aktif')
            ->when($request->filled('category_id'), fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->filled('q'), fn($q) => $q->where(function ($sq) use ($request) {
                $sq->where('nama_aset', 'like', '%' . $request->q . '%')
                   ->orWhere('kode_aset', 'like', '%' . $request->q . '%');
            }))
            ->orderBy('nama_aset')
            ->limit(100)
            ->get(['id', 'kode_aset', 'nama_aset', 'merk', 'model', 'kondisi', 'serial_number',
                   'lokasi', 'pengguna', 'harga_perolehan', 'tanggal_perolehan', 'umur_ekonomis', 'category_id']);

        // Sertakan nama kategori di response
        $assets->each(function ($a) {
            $a->category_name = $a->category->name ?? null;
        });

        return response()->json($assets);
    }

    /**
     * API untuk staff — dropdown "aset yang akan diganti" di form pengajuan.
     * Mengembalikan data lengkap + computed fields untuk info card di form.
     * Hanya aset aktif yang ditampilkan.
     */
    public function apiForStaff(Request $request)
    {
        $assets = MasterAsset::with('category')
            ->where('status', 'aktif')
            ->when(
                $request->filled('category_id'),
                fn($q) => $q->where('category_id', $request->category_id)
            )
            ->when(
                $request->filled('q'),
                fn($q) => $q->where(function ($sq) use ($request) {
                    $sq->where('nama_aset', 'like', '%' . $request->q . '%')
                       ->orWhere('kode_aset', 'like', '%' . $request->q . '%');
                })
            )
            ->orderBy('nama_aset')
            ->limit(100)
            ->get([
                'id', 'kode_aset', 'nama_aset', 'merk', 'model',
                'serial_number', 'kondisi', 'status', 'category_id',
                'lokasi', 'pengguna', 'harga_perolehan',
                'tanggal_perolehan', 'umur_ekonomis', 'keterangan',
                // common specs
                'processor','ram','storage','kondisi_baterai','biaya_maintenance','biaya_operasional',
                // server
                'cpu_server','ram_server','storage_server','biaya_listrik','biaya_maintenance_server','downtime_server','kondisi_server',
                // cloud
                'nama_cloud_server','vendor_cloud','paket_layanan','tahun_mulai_cloud','biaya_subscription','biaya_bandwidth','biaya_maintenance_cloud','downtime_cloud','kondisi_cloud',
            ])
            ->map(function ($a) {
                $kondisiLabel = match ($a->kondisi) {
                    'baik'         => 'Baik',
                    'rusak_ringan' => 'Rusak Ringan',
                    'rusak_berat'  => 'Rusak Berat',
                    default        => ucfirst($a->kondisi),
                };

                $kondisiColor = match ($a->kondisi) {
                    'baik'         => '#16a34a',
                    'rusak_ringan' => '#d97706',
                    'rusak_berat'  => '#dc2626',
                    default        => '#64748b',
                };

                $kondisiBg = match ($a->kondisi) {
                    'baik'         => '#dcfce7',
                    'rusak_ringan' => '#fef3c7',
                    'rusak_berat'  => '#fee2e2',
                    default        => '#f1f5f9',
                };

                $tahunPerolehan = $a->tanggal_perolehan
                    ? Carbon::parse($a->tanggal_perolehan)->format('Y')
                    : null;

                $usiaAset = $a->tanggal_perolehan
                    ? Carbon::parse($a->tanggal_perolehan)->diffInYears(now()) . ' tahun'
                    : null;

                // Hitung sisa umur ekonomis
                $sisaUmur = null;
                if ($a->umur_ekonomis && $a->tanggal_perolehan) {
                    $usiaAngka = Carbon::parse($a->tanggal_perolehan)->diffInYears(now());
                    $sisa      = $a->umur_ekonomis - $usiaAngka;
                    $sisaUmur  = $sisa > 0 ? $sisa . ' tahun' : 'Habis / Melewati umur ekonomis';
                }

                return [
                    'id'                => $a->id,
                    'kode_aset'         => $a->kode_aset,
                    'nama_aset'         => $a->nama_aset,
                    'merk'              => $a->merk,
                    'model'             => $a->model,
                    'serial_number'     => $a->serial_number,
                    'kondisi'           => $a->kondisi,
                    'kondisi_label'     => $kondisiLabel,
                    'kondisi_color'     => $kondisiColor,
                    'kondisi_bg'        => $kondisiBg,
                    'status'            => $a->status,
                    'lokasi'            => $a->lokasi,
                    'pengguna'          => $a->pengguna,
                    'harga_perolehan'   => $a->harga_perolehan,
                    'harga_label'       => $a->harga_perolehan
                        ? 'Rp ' . number_format($a->harga_perolehan, 0, ',', '.')
                        : null,
                    'tanggal_perolehan' => $a->tanggal_perolehan,
                    'tahun_perolehan'   => $tahunPerolehan,
                    'umur_ekonomis'     => $a->umur_ekonomis,
                    'usia_aset'         => $usiaAset,
                    'sisa_umur'         => $sisaUmur,
                    'keterangan'        => $a->keterangan,
                    'category'          => $a->category ? [
                        'id'   => $a->category->id,
                        'name' => $a->category->name,
                    ] : null,
                    // specs: prefer common fields, fallback to server/cloud variants
                    'processor' => $a->processor ?? $a->cpu_server ?? null,
                    'ram'       => $a->ram ?? $a->ram_server ?? null,
                    'storage'   => $a->storage ?? $a->storage_server ?? null,
                    'kondisi_baterai' => $a->kondisi_baterai ?? null,
                    'biaya_maintenance' => $a->biaya_maintenance ?? $a->biaya_maintenance_server ?? $a->biaya_maintenance_cloud ?? null,
                    'biaya_operasional' => $a->biaya_operasional ?? $a->biaya_subscription ?? null,
                    'biaya_listrik'     => $a->biaya_listrik ?? null,
                    'downtime_server'   => $a->downtime_server ?? null,
                    'downtime_cloud'    => $a->downtime_cloud ?? null,
                    'vendor_cloud'      => $a->vendor_cloud ?? null,
                    'paket_layanan'     => $a->paket_layanan ?? null,
                    'tahun_mulai_cloud' => $a->tahun_mulai_cloud ?? null,
                    'nama_cloud_server' => $a->nama_cloud_server ?? null,
                    'kondisi_server'    => $a->kondisi_server ?? $a->kondisi_cloud ?? null,
                ];
            });

        return response()->json($assets);
    }
}