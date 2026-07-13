<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class MasterAsset extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_assets';

    protected $fillable = [
        'kode_aset',
        'nama_aset',
        'category_id',
        'merk',
        'model',
        'serial_number',
        'harga_perolehan',
        'tanggal_perolehan',
        'umur_ekonomis',
        'kondisi',
        'status',
        'lokasi',
        'pengguna',
        'keterangan',
        // common specs
        'processor', 'ram', 'storage', 'kondisi_baterai', 'biaya_maintenance', 'biaya_operasional',
        // server
        'cpu_server','ram_server','storage_server','biaya_listrik','biaya_maintenance_server','downtime_server','kondisi_server',
        // cloud
        'nama_cloud_server','vendor_cloud','paket_layanan','tahun_mulai_cloud','biaya_subscription','biaya_bandwidth','biaya_maintenance_cloud','downtime_cloud','kondisi_cloud',
        // ── Biaya Sebelum Investasi per kategori ──────────────────────
        // PC
        'biaya_service_pc_lama', 'biaya_listrik_pc',
        // Laptop
        'biaya_transport_kerja_lambat',
        // Server
        'biaya_kerugian_downtime',
        // Cloud
        'biaya_listrik_pendingin_cloud', 'biaya_maintenance_lama_cloud', 'biaya_gaji_admin_it',
        'created_by',
    ];

    protected $casts = [
        'harga_perolehan'              => 'decimal:2',
        'tanggal_perolehan'            => 'date',
        'umur_ekonomis'                => 'integer',
        'biaya_maintenance'            => 'decimal:2',
        'biaya_operasional'            => 'decimal:2',
        'biaya_listrik'                => 'decimal:2',
        'biaya_maintenance_server'     => 'decimal:2',
        'biaya_subscription'           => 'decimal:2',
        'biaya_bandwidth'              => 'decimal:2',
        'biaya_maintenance_cloud'      => 'decimal:2',
        'downtime_server'              => 'integer',
        'downtime_cloud'               => 'integer',
        'tahun_mulai_cloud'            => 'integer',
        // Biaya Sebelum Investasi
        'biaya_service_pc_lama'        => 'decimal:2',
        'biaya_listrik_pc'             => 'decimal:2',
        'biaya_transport_kerja_lambat' => 'decimal:2',
        'biaya_kerugian_downtime'      => 'decimal:2',
        'biaya_listrik_pendingin_cloud'=> 'decimal:2',
        'biaya_maintenance_lama_cloud' => 'decimal:2',
        'biaya_gaji_admin_it'          => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assetRequests()
    {
        return $this->hasMany(AssetRequest::class, 'replaced_asset_id');
    }

    // Label kondisi
    public function getKondisiLabelAttribute(): string
    {
        return match($this->kondisi) {
            'baik'         => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat'  => 'Rusak Berat',
            default        => ucfirst($this->kondisi),
        };
    }

    // Label status
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'aktif'       => 'Aktif',
            'tidak_aktif' => 'Tidak Aktif',
            'dihapuskan'  => 'Dihapuskan',
            default       => ucfirst($this->status),
        };
    }

    // Generate kode aset otomatis
    public static function generateKode(string $categoryName): string
    {
        $prefix = 'AST-' . strtoupper(substr($categoryName, 0, 3)) . '-' . date('Y');

        $lastSequence = DB::table('master_assets')
            ->where('kode_aset', 'like', $prefix . '-%')
            ->selectRaw('MAX(CAST(RIGHT(kode_aset, 4) AS UNSIGNED)) as max_seq')
            ->value('max_seq');

        $seq = $lastSequence ? intval($lastSequence) + 1 : 1;
        return $prefix . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
