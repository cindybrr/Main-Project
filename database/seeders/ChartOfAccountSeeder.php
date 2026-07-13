<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChartOfAccount;

class ChartOfAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            // Aset Lancar (100 series)
            ['no_akun' => '111', 'nama_akun' => 'Kas',                          'jenis_akun' => 'Aset',      'kelompok_akun' => 'Aset Lancar'],
            ['no_akun' => '112', 'nama_akun' => 'Bank',                         'jenis_akun' => 'Aset',      'kelompok_akun' => 'Aset Lancar'],
            ['no_akun' => '113', 'nama_akun' => 'Piutang Usaha',                'jenis_akun' => 'Aset',      'kelompok_akun' => 'Aset Lancar'],
            ['no_akun' => '114', 'nama_akun' => 'Uang Muka Pembelian',          'jenis_akun' => 'Aset',      'kelompok_akun' => 'Aset Lancar'],
            
            // Aset Tetap (120 series)
            ['no_akun' => '121', 'nama_akun' => 'Aset Tetap',                   'jenis_akun' => 'Aset',      'kelompok_akun' => 'Aset Tetap'],
            ['no_akun' => '122', 'nama_akun' => 'Peralatan Kantor',             'jenis_akun' => 'Aset',      'kelompok_akun' => 'Aset Tetap'],
            ['no_akun' => '123', 'nama_akun' => 'Kendaraan',                    'jenis_akun' => 'Aset',      'kelompok_akun' => 'Aset Tetap'],
            ['no_akun' => '124', 'nama_akun' => 'Akumulasi Penyusutan',         'jenis_akun' => 'Aset',      'kelompok_akun' => 'Aset Tetap'],
            
            // Kewajiban (200 series)
            ['no_akun' => '211', 'nama_akun' => 'Utang Usaha',                  'jenis_akun' => 'Kewajiban', 'kelompok_akun' => 'Kewajiban Lancar'],
            ['no_akun' => '212', 'nama_akun' => 'Utang Pengadaan Aset',         'jenis_akun' => 'Kewajiban', 'kelompok_akun' => 'Kewajiban Lancar'],
            
            // Ekuitas (300 series)
            ['no_akun' => '311', 'nama_akun' => 'Modal',                        'jenis_akun' => 'Ekuitas',   'kelompok_akun' => 'Ekuitas'],
            ['no_akun' => '312', 'nama_akun' => 'Laba Ditahan',                 'jenis_akun' => 'Ekuitas',   'kelompok_akun' => 'Ekuitas'],
            
            // Pendapatan (400 series)
            ['no_akun' => '411', 'nama_akun' => 'Pendapatan Usaha',             'jenis_akun' => 'Pendapatan','kelompok_akun' => 'Pendapatan Operasional'],
            ['no_akun' => '412', 'nama_akun' => 'Pendapatan Lain-lain',         'jenis_akun' => 'Pendapatan','kelompok_akun' => 'Pendapatan Non-Operasional'],
            
            // Beban (500 series)
            ['no_akun' => '511', 'nama_akun' => 'Beban Pengadaan Aset',         'jenis_akun' => 'Beban',     'kelompok_akun' => 'Beban Operasional'],
            ['no_akun' => '512', 'nama_akun' => 'Beban Sewa',                    'jenis_akun' => 'Beban',     'kelompok_akun' => 'Beban Operasional'],
            ['no_akun' => '513', 'nama_akun' => 'Beban Penyusutan Aset',        'jenis_akun' => 'Beban',     'kelompok_akun' => 'Beban Operasional'],
        ];

        foreach ($accounts as $account) {
            ChartOfAccount::firstOrCreate(
                ['no_akun' => $account['no_akun']],
                array_merge($account, ['is_active' => true])
            );
        }
    }
}
