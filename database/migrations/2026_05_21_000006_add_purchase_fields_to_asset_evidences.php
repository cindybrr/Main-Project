<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_evidences', function (Blueprint $table) {
            // Tanggal pembelian aktual dari staff
            $table->date('purchase_date')
                ->nullable()
                ->after('description')
                ->comment('Tanggal pembelian aktual sesuai bukti');

            // Nominal pembelian aktual dari staff
            $table->decimal('actual_amount', 15, 2)
                ->nullable()
                ->after('purchase_date')
                ->comment('Nominal pembelian aktual sesuai bukti');
        });
    }

    public function down(): void
    {
        Schema::table('asset_evidences', function (Blueprint $table) {
            $table->dropColumn(['purchase_date', 'actual_amount']);
        });
    }
};
