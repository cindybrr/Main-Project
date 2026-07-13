<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_request_id',
        'asset_code',
        'purchase_price',
        'purchase_date',
        'evidence_file',
        'status',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'purchase_date'  => 'date',
    ];

    /* =====================
     |  RELATIONSHIPS
     |=====================*/

    // Asset berasal dari satu pengajuan
    public function assetRequest()
    {
        return $this->belongsTo(AssetRequest::class);
    }

    // Asset memiliki satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
        // default Laravel: category_id di tabel assets
    }

    // Bukti pembelian disimpan per pengajuan aset, bukan langsung per aset.
    public function evidences()
    {
        return $this->hasMany(AssetEvidence::class, 'asset_request_id', 'asset_request_id');
    }

    /* =====================
     |  STATUS HELPER
     |=====================*/

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isDisposed(): bool
    {
        return $this->status === 'disposed';
    }
}
