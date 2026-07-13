<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_code')->unique();

            // ── Foreign Keys ──────────────────────────────────────────────
            $table->foreignId('staff_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->foreignId('category_id')
                ->constrained('categories')
                ->onDelete('cascade');

            // ── Informasi Dasar Aset ──────────────────────────────────────
            $table->string('asset_name');
            $table->text('description')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('estimated_price', 15, 2);
            $table->unsignedInteger('economic_life')->nullable();

            $table->text('purpose')->nullable();
            $table->text('justification')->nullable();

            // ── Vendor ────────────────────────────────────────────────────
            $table->string('vendor_name')->nullable();
            $table->string('vendor_contact')->nullable();
            $table->text('vendor_address')->nullable();
            $table->string('vendor_notes')->nullable();

            // ── Produk & Media ────────────────────────────────────────────
            $table->string('survey_link')->nullable();
            $table->string('purchase_link')->nullable();
            $table->string('product_image')->nullable();
            $table->json('additional_images')->nullable();

            // ── Spesifikasi ───────────────────────────────────────────────
            $table->json('specifications')->nullable();

            // ── Rencana Penggunaan ────────────────────────────────────────
            $table->text('usage_plan')->nullable();
            $table->date('needed_date')->nullable();
            $table->unsignedInteger('estimated_usage_hours')->nullable();

            // ── Biaya Operasional ─────────────────────────────────────────
            $table->decimal('maintenance_cost_annual', 15, 2)->nullable();
            $table->decimal('operational_cost_annual', 15, 2)->nullable();
            $table->text('cost_notes')->nullable();

            // ── Prioritas & Urgensi ───────────────────────────────────────
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('urgency', ['not_urgent', 'normal', 'urgent', 'very_urgent'])->default('normal');
            $table->text('urgency_reason')->nullable();

            // ── Alternatif & Perbandingan ─────────────────────────────────
            $table->json('alternatives')->nullable();
            $table->text('comparison_notes')->nullable();
            $table->text('why_this_product')->nullable();

            // ── Flag Analisis Investasi ───────────────────────────────────
            $table->boolean('requires_investment_analysis')->default(false);
            $table->boolean('has_investment_analysis')->default(false);

            // ── Alur Persetujuan Finance ──────────────────────────────────
            $table->text('finance_notes')->nullable();
            $table->timestamp('finance_approved_at')->nullable();

            // ── Alur Persetujuan Manager ──────────────────────────────────
            $table->text('manager_notes')->nullable();
            $table->timestamp('manager_approved_at')->nullable();

            // ── Penolakan ─────────────────────────────────────────────────
            $table->foreignId('rejected_by')->nullable()
                ->constrained('users')
                ->onDelete('set null');
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();

            // ── Status ────────────────────────────────────────────────────
            $table->enum('status', [
                'draft',
                'submitted',
                'manager_review',
                'finance_review',
                'approved',
                'rejected',
                'funded',
                'completed',
            ])->default('draft');

            $table->timestamps();
            $table->softDeletes();

            // ── Index ─────────────────────────────────────────────────────
            $table->index('status');
            $table->index('staff_id');
            $table->index('category_id');
            $table->index('created_at');
            $table->index('needed_date');
            $table->index('requires_investment_analysis');
            $table->index('has_investment_analysis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_requests');
    }
};