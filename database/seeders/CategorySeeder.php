<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Hapus semua kategori lama
        DB::table('categories')->delete();

        // Reset auto increment
        DB::statement('ALTER TABLE categories AUTO_INCREMENT = 1');

        $now = now();

        DB::table('categories')->insert([
            [
                'name'        => 'PC',
                'description' => 'Personal Computer / Komputer Desktop',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Laptop',
                'description' => 'Laptop / Notebook',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Cloud Server',
                'description' => 'Server berbasis cloud / layanan cloud computing',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'name'        => 'Server on Premise',
                'description' => 'Server fisik yang dikelola secara lokal / on-premise',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);
    }
}
