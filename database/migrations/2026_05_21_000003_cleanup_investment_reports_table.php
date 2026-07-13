<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hapus kolom investment_reports yang tidak dipakai di view manapun.
 * Kolom yang dipertahankan: roi, payback_period, annual_cashflow, economic_life, conclusion, created_at
 */
return new class extends Migration
{
    private array $columns = [
        'finance_id',
        'initial_investment',
        'total_investment',
        'npv',
        'notes',
        'report_date',
    ];

    public function up(): void
    {
        Schema::table('investment_reports', function (Blueprint $table) {
            $existing = array_filter(
                $this->columns,
                fn($col) => Schema::hasColumn('investment_reports', $col)
            );

            if (!empty($existing)) {
                // Drop foreign key finance_id dulu sebelum drop kolom
                if (in_array('finance_id', $existing)) {
                    $table->dropForeign(['finance_id']);
                }
                $table->dropColumn(array_values($existing));
            }
        });
    }

    public function down(): void
    {
        Schema::table('investment_reports', function (Blueprint $table) {
            $table->foreignId('finance_id')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('initial_investment', 15, 2)->nullable();
            $table->decimal('total_investment', 15, 2)->nullable();
            $table->decimal('npv', 15, 2)->nullable();
            $table->text('notes')->nullable();
            $table->date('report_date')->nullable();
        });
    }
};
