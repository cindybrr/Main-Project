<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            // JSON untuk menyimpan rincian biaya yang diisi Finance
            $table->json('cost_breakdown')->nullable()
                ->after('expected_cashflow')
                ->comment('Rincian biaya CBA yang diisi Finance (JSON)');
        });
    }

    public function down(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            $table->dropColumn('cost_breakdown');
        });
    }
};
