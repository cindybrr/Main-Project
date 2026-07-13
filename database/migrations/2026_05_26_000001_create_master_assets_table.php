<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_assets', function (Blueprint $table) {
            $table->id();

            $table->string('kode_aset')->unique()->comment('Kode unik aset, contoh: AST-PC-2022-0001');
            $table->string('nama_aset');
            $table->foreignId('category_id')
                ->constrained('categories')
                ->onDelete('restrict');

            $table->string('merk')->nullable()->comment('Merek / brand perangkat');
            $table->string('model')->nullable()->comment('Model / tipe perangkat');
            $table->string('serial_number')->nullable()->unique();

            $table->decimal('harga_perolehan', 15, 2)->nullable();
            $table->date('tanggal_perolehan')->nullable();
            $table->unsignedInteger('umur_ekonomis')->nullable()->comment('Tahun');

            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $table->enum('status', ['aktif', 'tidak_aktif', 'dihapuskan'])->default('aktif');

            $table->string('lokasi')->nullable()->comment('Lokasi / ruangan aset');
            $table->string('pengguna')->nullable()->comment('Nama pengguna / PIC aset');
            $table->text('keterangan')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('category_id');
        });

        // Tambah kolom replaced_asset_id ke asset_requests
        Schema::table('asset_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('asset_requests', 'replaced_asset_id')) {
                $table->foreignId('replaced_asset_id')
                    ->nullable()
                    ->after('category_id')
                    ->constrained('master_assets')
                    ->onDelete('set null')
                    ->comment('Aset lama yang akan diganti');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            if (Schema::hasColumn('asset_requests', 'replaced_asset_id')) {
                $table->dropForeign(['replaced_asset_id']);
                $table->dropColumn('replaced_asset_id');
            }
        });

        Schema::dropIfExists('master_assets');
    }
};
