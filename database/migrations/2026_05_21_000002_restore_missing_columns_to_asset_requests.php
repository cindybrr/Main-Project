<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('asset_requests', 'urgency')) {
                $table->enum('urgency', ['not_urgent', 'normal', 'urgent', 'very_urgent'])
                    ->default('normal')
                    ->after('priority');
            }

            if (!Schema::hasColumn('asset_requests', 'comparison_notes')) {
                $table->text('comparison_notes')
                    ->nullable()
                    ->after('alternatives');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            if (Schema::hasColumn('asset_requests', 'urgency')) {
                $table->dropColumn('urgency');
            }
            if (Schema::hasColumn('asset_requests', 'comparison_notes')) {
                $table->dropColumn('comparison_notes');
            }
        });
    }
};
