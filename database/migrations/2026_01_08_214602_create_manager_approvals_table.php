<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Cek apakah tabel sudah ada
        if (Schema::hasTable('manager_approvals')) {
            Schema::table('manager_approvals', function (Blueprint $table) {
                // Tambah kolom status jika belum ada
                if (!Schema::hasColumn('manager_approvals', 'status')) {
                    $table->string('status', 50)->default('pending')->after('manager_id');
                }
                
                // Tambah kolom notes jika belum ada
                if (!Schema::hasColumn('manager_approvals', 'notes')) {
                    $table->text('notes')->nullable()->after('status');
                }
                
                // Tambah kolom reviewed_at jika belum ada
                if (!Schema::hasColumn('manager_approvals', 'reviewed_at')) {
                    $table->timestamp('reviewed_at')->nullable()->after('notes');
                }
            });
        } else {
            // Buat tabel baru jika belum ada
            Schema::create('manager_approvals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('asset_request_id')->constrained()->onDelete('cascade');
                $table->foreignId('manager_id')->constrained('users')->onDelete('cascade');
                $table->string('status', 50)->default('pending');
                $table->text('notes')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('manager_approvals')) {
            Schema::table('manager_approvals', function (Blueprint $table) {
                if (Schema::hasColumn('manager_approvals', 'status')) {
                    $table->dropColumn('status');
                }
                if (Schema::hasColumn('manager_approvals', 'notes')) {
                    $table->dropColumn('notes');
                }
                if (Schema::hasColumn('manager_approvals', 'reviewed_at')) {
                    $table->dropColumn('reviewed_at');
                }
            });
        }
    }
};