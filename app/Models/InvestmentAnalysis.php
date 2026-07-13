<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvestmentAnalysis extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'investment_analyses';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'asset_request_id',
        'economic_life',
        'acquisition_cost',
        'annual_net_profit',
        'roi_percentage',
        'payback_period',
        'is_feasible',
        'feasibility_reason',
        'analyzed_by',
        'analyzed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'economic_life' => 'integer',
        'acquisition_cost' => 'decimal:2',
        'annual_net_profit' => 'decimal:2',
        'roi_percentage' => 'decimal:2',
        'payback_period' => 'decimal:2',
        'is_feasible' => 'boolean',
        'analyzed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'economic_life' => 'integer',
            'acquisition_cost' => 'decimal:2',
            'annual_net_profit' => 'decimal:2',
            'roi_percentage' => 'decimal:2',
            'payback_period' => 'decimal:2',
            'is_feasible' => 'boolean',
            'analyzed_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke AssetRequest
     * Setiap analisis investasi milik satu asset request
     *
     * @return BelongsTo
     */
    public function assetRequest(): BelongsTo
    {
        return $this->belongsTo(AssetRequest::class, 'asset_request_id');
    }

    /**
     * Relasi ke User (Analyzer)
     * Setiap analisis dilakukan oleh satu user (finance)
     *
     * @return BelongsTo
     */
    public function analyzer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'analyzed_by');
    }

    /**
     * Scope untuk filter analisis yang layak (feasible)
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFeasible($query)
    {
        return $query->where('is_feasible', true);
    }

    /**
     * Scope untuk filter analisis yang tidak layak (not feasible)
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotFeasible($query)
    {
        return $query->where('is_feasible', false);
    }

    /**
     * Scope untuk filter berdasarkan asset request ID
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $assetRequestId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByAssetRequest($query, $assetRequestId)
    {
        return $query->where('asset_request_id', $assetRequestId);
    }

    /**
     * Scope untuk filter berdasarkan analyzer (user yang menganalisis)
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByAnalyzer($query, $userId)
    {
        return $query->where('analyzed_by', $userId);
    }

    /**
     * Scope untuk filter analisis dalam periode tertentu
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $startDate
     * @param string $endDate
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('analyzed_at', [$startDate, $endDate]);
    }

    /**
     * Accessor untuk format ROI dengan persen
     *
     * @return string
     */
    public function getFormattedRoiAttribute(): string
    {
        return number_format($this->roi_percentage, 2) . '%';
    }

    public function getRoiTotalAttribute(): float
    {
        return (float) ($this->roi_percentage * $this->economic_life);
    }

    public function getRoiTahunanAttribute(): float
    {
        return (float) $this->roi_percentage;
    }

    /**
     * Accessor untuk format Payback Period dengan tahun
     *
     * @return string
     */
    public function getFormattedPaybackPeriodAttribute(): string
    {
        return number_format($this->payback_period, 2) . ' tahun';
    }

    /**
     * Accessor untuk format Acquisition Cost dengan Rupiah
     *
     * @return string
     */
    public function getFormattedAcquisitionCostAttribute(): string
    {
        return 'Rp ' . number_format($this->acquisition_cost, 0, ',', '.');
    }

    /**
     * Accessor untuk format Annual Net Profit dengan Rupiah
     *
     * @return string
     */
    public function getFormattedAnnualNetProfitAttribute(): string
    {
        return 'Rp ' . number_format($this->annual_net_profit, 0, ',', '.');
    }

    /**
     * Accessor untuk status kelayakan dalam bahasa
     *
     * @return string
     */
    public function getFeasibilityStatusAttribute(): string
    {
        return $this->is_feasible ? 'Layak' : 'Tidak Layak';
    }

    /**
     * Accessor untuk badge color berdasarkan kelayakan
     *
     * @return string
     */
    public function getFeasibilityBadgeColorAttribute(): string
    {
        return $this->is_feasible ? 'success' : 'danger';
    }

    /**
     * Check apakah ROI memenuhi standar minimum (10%)
     *
     * @return bool
     */
    public function meetsMinimumRoi(): bool
    {
        return $this->roi_percentage >= 10;
    }

    /**
     * Check apakah analisis baru dibuat (dalam 24 jam terakhir)
     *
     * @return bool
     */
    public function isRecent(): bool
    {
        return $this->analyzed_at && $this->analyzed_at->diffInHours(now()) < 24;
    }

    /**
     * Get nama analyzer
     *
     * @return string
     */
    public function getAnalyzerNameAttribute(): string
    {
        return $this->analyzer ? $this->analyzer->name : 'Unknown';
    }

    /**
     * Boot method untuk model events
     */
    protected static function boot()
    {
        parent::boot();

        // Event ketika analisis dibuat
        static::creating(function ($analysis) {
            // Set analyzed_at jika belum diisi
            if (!$analysis->analyzed_at) {
                $analysis->analyzed_at = now();
            }
        });

        // Event sebelum hapus (soft delete)
        static::deleting(function ($analysis) {
            // Log atau proses tambahan sebelum hapus
            \Log::info('Investment Analysis deleted', [
                'id' => $analysis->id,
                'asset_request_id' => $analysis->asset_request_id,
            ]);
        });
    }
}