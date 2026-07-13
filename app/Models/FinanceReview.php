<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinanceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_request_id',
        'finance_id',
        'decision',
        'notes',
    ];

    protected $casts = [];

    // ═══════════════════════════════════════════
    // RELASI
    // ═══════════════════════════════════════════

    public function assetRequest()
    {
        return $this->belongsTo(AssetRequest::class);
    }

    public function finance()
    {
        return $this->belongsTo(User::class, 'finance_id');
    }

    // ═══════════════════════════════════════════
    // DECISION HELPERS
    // ═══════════════════════════════════════════

    public function isApproved(): bool
    {
        return $this->decision === 'accepted';
    }

    public function isRejected(): bool
    {
        return $this->decision === 'rejected';
    }

    public function getStatusLabel(): string
    {
        return match($this->decision) {
            'accepted' => 'Diterima Finance',
            'rejected' => 'Ditolak Finance',
            default    => ucfirst($this->decision),
        };
    }
}