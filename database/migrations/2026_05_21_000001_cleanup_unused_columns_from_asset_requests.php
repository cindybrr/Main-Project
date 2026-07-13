<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hapus kolom-kolom yang tidak digunakan di form pengajuan aset.
 * Kolom yang dihapus tidak ada di view create/edit staff.
 */
return new class extends Migration
{
    // Kolom yang akan dihapus
    private array $columns = [
        'purpose',
        'justification',
        'usage_plan',
        'estimated_usage_hours',
        'maintenance_cost_annual',
        'operational_cost_annual',
        'cost_notes',
        'urgency_reason',
        'why_this_product',
        'requires_investment_analysis',
        'has_investment_analysis',
        'additional_images',
        'vendor_notes',
    ];

    public function up(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            // Drop index yang mungkin ada sebelum drop kolom
            if (Schema::hasColumn('asset_requests', 'requires_investment_analysis')) {
                $table->dropIndex(['requires_investment_analysis']);
            }
            if (Schema::hasColumn('asset_requests', 'has_investment_analysis')) {
                $table->dropIndex(['has_investment_analysis']);
            }

            // Drop kolom yang tidak dipakai
            $existing = array_filter(
                $this->columns,
                fn($col) => Schema::hasColumn('asset_requests', $col)
            );

            if (!empty($existing)) {
                $table->dropColumn(array_values($existing));
            }
        });
    }

    public function down(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            $table->text('purpose')->nullable()->after('description');
            $table->text('justification')->nullable()->after('purpose');
            $table->text('usage_plan')->nullable()->after('needed_date');
            $table->unsignedInteger('estimated_usage_hours')->nullable()->after('usage_plan');
            $table->decimal('maintenance_cost_annual', 15, 2)->nullable()->after('estimated_usage_hours');
            $table->decimal('operational_cost_annual', 15, 2)->nullable()->after('maintenance_cost_annual');
            $table->text('cost_notes')->nullable()->after('operational_cost_annual');
            $table->text('urgency_reason')->nullable()->after('urgency');
            $table->text('why_this_product')->nullable()->after('comparison_notes');
            $table->boolean('requires_investment_analysis')->default(false)->after('why_this_product');
            $table->boolean('has_investment_analysis')->default(false)->after('requires_investment_analysis');
            $table->json('additional_images')->nullable()->after('product_image');
            $table->string('vendor_notes')->nullable()->after('vendor_address');
        });
    }
};
