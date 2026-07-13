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
        Schema::table('asset_requests', function (Blueprint $table) {
            // Add finance columns if not exists
            if (!Schema::hasColumn('asset_requests', 'finance_notes')) {
                $table->text('finance_notes')->nullable()->after('status');
            }
            
            if (!Schema::hasColumn('asset_requests', 'finance_approved_at')) {
                $table->timestamp('finance_approved_at')->nullable()->after('finance_notes');
            }
            
            // Add manager columns if not exists
            if (!Schema::hasColumn('asset_requests', 'manager_notes')) {
                $table->text('manager_notes')->nullable()->after('finance_approved_at');
            }
            
            if (!Schema::hasColumn('asset_requests', 'manager_approved_at')) {
                $table->timestamp('manager_approved_at')->nullable()->after('manager_notes');
            }
            
            // Add priority if not exists
            if (!Schema::hasColumn('asset_requests', 'priority')) {
                $table->enum('priority', ['low', 'medium', 'high'])->default('medium')->after('status');
            }
            
            // Add rejected columns if not exists
            if (!Schema::hasColumn('asset_requests', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('manager_approved_at');
            }
            
            if (!Schema::hasColumn('asset_requests', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('rejected_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            $columns = [
                'finance_notes',
                'finance_approved_at',
                'manager_notes',
                'manager_approved_at',
                'priority',
                'rejected_at',
                'rejection_reason'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('asset_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};