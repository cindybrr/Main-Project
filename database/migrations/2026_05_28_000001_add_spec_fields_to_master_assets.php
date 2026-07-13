<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('master_assets', function (Blueprint $table) {
            if (!Schema::hasColumn('master_assets', 'processor')) {
                $table->string('processor')->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'ram')) {
                $table->string('ram')->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'storage')) {
                $table->string('storage')->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'kondisi_baterai')) {
                $table->string('kondisi_baterai')->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'biaya_maintenance')) {
                $table->decimal('biaya_maintenance', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'biaya_operasional')) {
                $table->decimal('biaya_operasional', 15, 2)->nullable();
            }

            // Server (on-premise)
            if (!Schema::hasColumn('master_assets', 'cpu_server')) {
                $table->string('cpu_server')->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'ram_server')) {
                $table->string('ram_server')->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'storage_server')) {
                $table->string('storage_server')->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'biaya_listrik')) {
                $table->decimal('biaya_listrik', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'biaya_maintenance_server')) {
                $table->decimal('biaya_maintenance_server', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'downtime_server')) {
                $table->unsignedInteger('downtime_server')->nullable()->comment('Jam per bulan');
            }
            if (!Schema::hasColumn('master_assets', 'kondisi_server')) {
                $table->string('kondisi_server')->nullable();
            }

            // Cloud
            if (!Schema::hasColumn('master_assets', 'nama_cloud_server')) {
                $table->string('nama_cloud_server')->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'vendor_cloud')) {
                $table->string('vendor_cloud')->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'paket_layanan')) {
                $table->string('paket_layanan')->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'tahun_mulai_cloud')) {
                $table->unsignedInteger('tahun_mulai_cloud')->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'biaya_subscription')) {
                $table->decimal('biaya_subscription', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'biaya_bandwidth')) {
                $table->decimal('biaya_bandwidth', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'biaya_maintenance_cloud')) {
                $table->decimal('biaya_maintenance_cloud', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('master_assets', 'downtime_cloud')) {
                $table->unsignedInteger('downtime_cloud')->nullable()->comment('Jam per bulan');
            }
            if (!Schema::hasColumn('master_assets', 'kondisi_cloud')) {
                $table->string('kondisi_cloud')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('master_assets', function (Blueprint $table) {
            $cols = [
                'processor','ram','storage','kondisi_baterai','biaya_maintenance','biaya_operasional',
                'cpu_server','ram_server','storage_server','biaya_listrik','biaya_maintenance_server','downtime_server','kondisi_server',
                'nama_cloud_server','vendor_cloud','paket_layanan','tahun_mulai_cloud','biaya_subscription','biaya_bandwidth','biaya_maintenance_cloud','downtime_cloud','kondisi_cloud'
            ];
            foreach ($cols as $c) {
                if (Schema::hasColumn('master_assets', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};
