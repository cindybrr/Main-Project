<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_ref',
        'keterangan',
        'tanggal',
        'source_type',
        'source_id',
        'fund_disbursement_id',
        'asset_request_id',
        'created_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // ── Relationships ──────────────────────────────────────

    public function lines()
    {
        return $this->hasMany(JournalEntryLine::class);
    }

    public function fundDisbursement()
    {
        return $this->belongsTo(FundDisbursement::class);
    }

    public function assetRequest()
    {
        return $this->belongsTo(AssetRequest::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Helpers ────────────────────────────────────────────

    public function totalDebit(): float
    {
        return (float) $this->lines()->where('posisi', 'debit')->sum('nominal');
    }

    public function totalKredit(): float
    {
        return (float) $this->lines()->where('posisi', 'kredit')->sum('nominal');
    }
}
