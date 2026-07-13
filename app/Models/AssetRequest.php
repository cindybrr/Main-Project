<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

// Model Imports
use App\Models\User;
use App\Models\Category;
use App\Models\FinanceReview;
use App\Models\InvestmentReport;
use App\Models\ManagerApproval;
use App\Models\FundDisbursement;
use App\Models\Asset;
use App\Models\AssetEvidence;
use App\Models\InvestmentAnalysis;

class AssetRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'request_code',
        'staff_id',
        'category_id',

        // Basic Information
        'asset_name',
        'description',
        'quantity',
        'estimated_price',

        // Links & Media
        'survey_link',
        'purchase_link',
        'product_image',

        // Specifications
        'specifications',

        // Economic Life & Cashflow
        'economic_life',
        'duration_months',
        'expected_cashflow',
        'cost_breakdown',

        // Aset yang diganti
        'replaced_asset_id',

        // Priority & Urgency
        'priority',
        'urgency',
        'needed_date',

        // Alasan Pengajuan
        'procurement_purpose',
        'operational_issues',
        'operational_impact',
        'request_priority',
        'justification_notes',

        // Vendor
        'vendor_name',
        'vendor_contact',
        'vendor_address',

        // Alternatives
        'alternatives',
        'comparison_notes',

        // Rencana Metode Pembayaran
        'preferred_payment_method',
        'bank_name',
        'bank_account_number',
        'bank_account_name',

        // Approval
        'finance_notes',
        'finance_approved_at',
        'manager_notes',
        'manager_approved_at',
        'rejected_at',
        'rejection_reason',
        'status',
        'funded_at',
    ];

    protected $casts = [
        'quantity'                 => 'integer',
        'estimated_price'          => 'decimal:2',
        'economic_life'            => 'integer',
        'duration_months'          => 'integer',
        'expected_cashflow'        => 'decimal:2',
        'needed_date'              => 'date',
        'specifications'           => 'array',
        'alternatives'             => 'array',
        'operational_issues'       => 'array',
        'cost_breakdown'           => 'array',
        'finance_approved_at'      => 'datetime',
        'manager_approved_at'      => 'datetime',
        'rejected_at'              => 'datetime',
        'funded_at'                => 'datetime',
    ];

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function replacedAsset()
    {
        return $this->belongsTo(\App\Models\MasterAsset::class, 'replaced_asset_id');
    }

    public function financeReview()
    {
        return $this->hasOne(FinanceReview::class);
    }

    public function investmentReport()
    {
        return $this->hasOne(InvestmentReport::class);
    }

    public function managerApproval()
    {
        return $this->hasOne(ManagerApproval::class);
    }

    public function fundDisbursement()
    {
        return $this->hasOne(FundDisbursement::class);
    }

    public function asset()
    {
        return $this->hasOne(Asset::class);
    }

    /**
     * Asset evidences (hasMany karena bisa upload ulang jika ditolak)
     */
    public function evidences()
    {
        return $this->hasMany(AssetEvidence::class, 'asset_request_id');
    }

    public function investmentAnalysis()
    {
        return $this->hasOne(InvestmentAnalysis::class);
    }

    public function latestApprovedEvidence()
    {
        return $this->hasOne(AssetEvidence::class, 'asset_request_id')
            ->where('status', 'approved')
            ->latest();
    }

    public function latestPendingEvidence()
    {
        return $this->hasOne(AssetEvidence::class, 'asset_request_id')
            ->where('status', 'pending')
            ->latest();
    }

    // ==========================================
    // ACCESSORS & CALCULATIONS
    // ==========================================

    public function getProductImageUrlAttribute()
    {
        return $this->product_image
            ? Storage::url($this->product_image)
            : asset('images/no-image.png');
    }

    public function getTotalInvestmentAttribute()
    {
        return $this->quantity * $this->estimated_price;
    }

    // ==========================================
    // STATUS HELPERS
    // ==========================================

    public function getStatusLabel(): string
    {
        return match ($this->status) {
            'submitted'          => 'Baru Diajukan',
            'finance_review'     => 'Review Finance',
            'manager_review'     => 'Review Manager',
            'revision_required'  => 'Perlu Revisi',
            'approved'           => 'Disetujui',
            'rejected'           => 'Ditolak',
            'disbursed'          => 'Dana Dicairkan',
            'asset_created'      => 'Menunggu Verifikasi',
            'funded'             => 'Dana Dicairkan',
            default              => ucfirst($this->status),
        };
    }

    public function getStatusIcon(): string
    {
        return match ($this->status) {
            'submitted'          => 'fa-paper-plane',
            'finance_review'     => 'fa-search-dollar',
            'manager_review'     => 'fa-user-tie',
            'revision_required'  => 'fa-edit',
            'approved'           => 'fa-check-circle',
            'rejected'           => 'fa-times-circle',
            'disbursed'          => 'fa-money-bill-wave',
            'asset_created'      => 'fa-hourglass-half',
            'funded'             => 'fa-money-bill-wave',
            default              => 'fa-circle',
        };
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'submitted'          => 'badge-secondary',
            'finance_review'     => 'badge-warning',
            'manager_review'     => 'badge-info',
            'revision_required'  => 'badge-revision',
            'approved'           => 'badge-success',
            'rejected'           => 'badge-danger',
            'disbursed'          => 'badge-cyan',
            'asset_created'      => 'badge-info',
            'funded'             => 'badge-cyan',
            default              => 'badge-secondary',
        };
    }

    // ==========================================
    // EDIT / DELETE PERMISSIONS
    // ==========================================

    /**
     * Staff boleh edit jika status masih draft atau submitted
     * (termasuk setelah revisi dari Manager yang mengembalikan ke submitted)
     */
    public function canBeEdited(): bool
    {
        return in_array($this->status, ['draft', 'submitted']);
    }

    public function canBeDeleted(): bool
    {
        return in_array($this->status, ['draft', 'submitted']);
    }

    // ==========================================
    // BOOT
    // ==========================================

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($assetRequest) {
            if ($assetRequest->product_image) {
                Storage::disk('public')->delete($assetRequest->product_image);
            }
        });
    }
}
