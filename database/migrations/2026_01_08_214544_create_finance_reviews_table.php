<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finance_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asset_request_id')
                ->constrained('asset_requests')
                ->onDelete('cascade');

            $table->foreignId('finance_id')
                ->constrained('users')
                ->onDelete('cascade');

            // Keputusan Finance
            $table->enum('decision', ['approved', 'rejected']);
            $table->text('notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            // ── Hasil Kalkulasi ROI & Payback Period ──────────────
            $table->decimal('roi_percentage', 8, 2)->nullable();
            $table->decimal('payback_period_years', 8, 2)->nullable();
            $table->integer('payback_period_months')->nullable();

            // ── Verdict & Rekomendasi untuk Manager ───────────────
            $table->enum('verdict', ['layak', 'tidak_layak'])->nullable();
            $table->text('recommendation')->nullable();

            // ── Audit Trail Input Kalkulator ───────────────────────
            $table->decimal('annual_benefit', 15, 2)->nullable();
            $table->integer('economic_life_years')->nullable();

            $table->timestamps();

            // One request, one finance review
            $table->unique('asset_request_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_reviews');
    }
};