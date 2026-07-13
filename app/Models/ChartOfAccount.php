<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartOfAccount extends Model
{
    use HasFactory;

    protected $table = 'chart_of_accounts';

    protected $fillable = [
        'no_akun',
        'nama_akun',
        'jenis_akun',
        'kelompok_akun',
        'saldo_awal',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Daftar jenis akun yang valid.
     */
    public static function jenisAkunList(): array
    {
        return ['Aset', 'Kewajiban', 'Ekuitas', 'Pendapatan', 'Beban'];
    }

    /**
     * Scope hanya akun aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
