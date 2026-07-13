<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL ENUM cannot be modified with Blueprint directly,
        // so we use a raw ALTER TABLE to add 'revision' to the enum.
        DB::statement("ALTER TABLE `asset_evidences` MODIFY COLUMN `status` ENUM('pending', 'approved', 'rejected', 'revision') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        // Revert back to original three values (data with 'revision' will be lost)
        DB::statement("ALTER TABLE `asset_evidences` MODIFY COLUMN `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending'");
    }
};
