<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah 'revision_required' ke enum status asset_requests
        DB::statement("
            ALTER TABLE asset_requests
            MODIFY COLUMN status ENUM(
                'draft',
                'submitted',
                'finance_review',
                'manager_review',
                'revision_required',
                'approved',
                'rejected',
                'disbursed',
                'funded',
                'asset_created',
                'completed'
            ) NOT NULL DEFAULT 'draft'
        ");

        // Tambah 'revision_required' ke enum status manager_approvals
        // (kolom status di manager_approvals adalah VARCHAR, tidak perlu alter enum)
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE asset_requests
            MODIFY COLUMN status ENUM(
                'draft',
                'submitted',
                'finance_review',
                'manager_review',
                'approved',
                'rejected',
                'disbursed',
                'funded',
                'asset_created',
                'completed'
            ) NOT NULL DEFAULT 'draft'
        ");
    }
};
