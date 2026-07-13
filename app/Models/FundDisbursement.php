<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundDisbursement extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_request_id',
        'finance_id',
        'amount',
        'disbursement_date',
        'payment_method',
        'notes'
    ];

    protected $casts = [
        'disbursement_date' => 'date',
        'amount' => 'decimal:2'
    ];

    /**
     * Relasi ke AssetRequest
     */
    public function assetRequest()
    {
        return $this->belongsTo(AssetRequest::class);
    }

    /**
     * Relasi ke User (Finance yang mencairkan)
     */
    public function finance()
    {
        return $this->belongsTo(User::class, 'finance_id');
    }
}