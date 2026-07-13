<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('master_assets', function (Blueprint $table) {
            // ── PC: Biaya Sebelum Investasi ────────────────────────────
            if (!Schema::hasColumn('master_assets', 'biaya_service_pc_lama')) {
                $table->decimal('biaya_service_pc_lama', 15, 2)->nullable()
                    ->comment('Service PC lama per bulan');
            }
            // biaya_listrik sudah ada (server), PC pakai biaya_listrik_pc tersendiri
            if (!Schema::hasColumn('master_assets', 'biaya_listrik_pc')) {
                $table->decimal('biaya_listrik_pc', 15, 2)->nullable()
                    ->comment('Biaya listrik PC per bulan');
            }

            // ── Laptop: Biaya Sebelum Investasi ───────────────────────
            if (!Schema::hasColumn('master_assets', 'biaya_transport_kerja_lambat')) {
                $table->decimal('biaya_transport_kerja_lambat', 15, 2)->nullable()
                    ->comment('Transport & kerja lambat per bulan');
            }

            // ── Server: Biaya Sebelum Investasi ───────────────────────
            if (!Schema::hasColumn('master_assets', 'biaya_kerugian_downtime')) {
                $table->decimal('biaya_kerugian_downtime', 15, 2)->nullable()
                    ->comment('Kerugian downtime server per bulan');
            }
            // biaya_maintenance_server sudah ada (dipakai sebagai Maintenance)

            // ── Cloud: Biaya Sebelum Investasi ────────────────────────
            if (!Schema::hasColumn('master_assets', 'biaya_listrik_pendingin_cloud')) {
                $table->decimal('biaya_listrik_pendingin_cloud', 15, 2)->nullable()
                    ->comment('Listrik & pendingin cloud per bulan');
            }
            if (!Schema::hasColumn('master_assets', 'biaya_maintenance_lama_cloud')) {
                $table->decimal('biaya_maintenance_lama_cloud', 15, 2)->nullable()
                    ->comment('Maintenance lama cloud per bulan');
            }
            if (!Schema::hasColumn('master_assets', 'biaya_gaji_admin_it')) {
                $table->decimal('biaya_gaji_admin_it', 15, 2)->nullable()
                    ->comment('Gaji admin IT per bulan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('master_assets', function (Blueprint $table) {
            $cols = [
                'biaya_service_pc_lama',
                'biaya_listrik_pc',
                'biaya_transport_kerja_lambat',
                'biaya_kerugian_downtime',
                'biaya_listrik_pendingin_cloud',
                'biaya_maintenance_lama_cloud',
                'biaya_gaji_admin_it',
            ];
            foreach ($cols as $c) {
                if (Schema::hasColumn('master_assets', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};
