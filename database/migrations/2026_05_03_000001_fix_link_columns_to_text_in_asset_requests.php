<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            $table->text('survey_link')->nullable()->change();
            $table->text('purchase_link')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            $table->string('survey_link', 500)->nullable()->change();
            $table->string('purchase_link', 500)->nullable()->change();
        });
    }
};
