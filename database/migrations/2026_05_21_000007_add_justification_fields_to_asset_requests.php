<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            $table->string('procurement_purpose')->nullable()
                ->after('urgency')
                ->comment('Tujuan pengadaan aset');

            $table->json('operational_issues')->nullable()
                ->after('procurement_purpose')
                ->comment('Kendala operasional saat ini (multiple)');

            $table->string('operational_impact')->nullable()
                ->after('operational_issues')
                ->comment('Dampak operasional jika tidak dipenuhi');

            $table->string('request_priority')->nullable()
                ->after('operational_impact')
                ->comment('Tingkat prioritas: tinggi, sedang, rendah');

            $table->text('justification_notes')->nullable()
                ->after('request_priority')
                ->comment('Deskripsi tambahan alasan pengajuan');
        });
    }

    public function down(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            $table->dropColumn([
                'procurement_purpose',
                'operational_issues',
                'operational_impact',
                'request_priority',
                'justification_notes',
            ]);
        });
    }
};
