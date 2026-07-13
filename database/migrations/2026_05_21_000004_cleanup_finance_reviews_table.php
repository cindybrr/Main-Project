<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hapus kolom finance_reviews yang tidak dipakai di view manapun.
 * Kolom yang dipertahankan: asset_request_id, finance_id, decision, notes, created_at
 */
return new class extends Migration
{
    private array $columns = [
        'reviewed_at',
        'roi_percentage',
        'payback_period_years',
        'payback_period_months',
        'verdict',
        'recommendation',
        'annual_benefit',
        'economic_life_years',
    ];

    public function up(): void
    {
        Schema::table('finance_reviews', function (Blueprint $table) {
            $existing = array_filter(
                $this->columns,
                fn($col) => Schema::hasColumn('finance_reviews', $col)
            );

            if (!empty($existing)) {
                $table->dropColumn(array_values($existing));
            }
        });
    }

    public function down(): void
    {
        Schema::table('finance_reviews', function (Blueprint $table) {
            $table->timestamp('reviewed_at')->nullable();
            $table->decimal('roi_percentage', 8, 2)->nullable();
            $table->decimal('payback_period_years', 8, 2)->nullable();
            $table->integer('payback_period_months')->nullable();
            $table->string('verdict')->nullable();
            $table->text('recommendation')->nullable();
            $table->decimal('annual_benefit', 15, 2)->nullable();
            $table->integer('economic_life_years')->nullable();
        });
    }
};
