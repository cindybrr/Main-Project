<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manager_approvals', function (Blueprint $table) {
            if (Schema::hasColumn('manager_approvals', 'reviewed_at')) {
                $table->dropColumn('reviewed_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('manager_approvals', function (Blueprint $table) {
            $table->timestamp('reviewed_at')->nullable();
        });
    }
};
