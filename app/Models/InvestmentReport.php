<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_request_id',
        'annual_cashflow',
        'economic_life',
        'roi',
        'payback_period',
        'conclusion',
    ];

    protected $casts = [
        'annual_cashflow' => 'decimal:2',
        'economic_life'   => 'integer',
        'roi'             => 'decimal:2',
        'payback_period'  => 'decimal:2',
    ];

    public function assetRequest()
    {
        return $this->belongsTo(AssetRequest::class);
    }

    public function getRoiTotalAttribute(): float
    {
        return (float) $this->roi;
    }

    public function getRoiTahunanAttribute(): float
    {
        return $this->economic_life > 0 ? (float) ($this->roi / $this->economic_life) : 0.0;
    }

    public function isFeasible(): bool
    {
        return $this->conclusion === 'Layak';
    }

    public function getRoiBadgeColor(): string
    {
        if ($this->roi >= 20) return 'success';
        if ($this->roi >= 10) return 'info';
        if ($this->roi >= 0)  return 'warning';
        return 'danger';
    }
}