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
        Schema::create('investment_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_request_id')
                ->constrained('asset_requests')
                ->onDelete('cascade');
            
            // Data Input
            $table->integer('economic_life'); // Umur ekonomis (tahun)
            $table->decimal('acquisition_cost', 15, 2); // Harga perolehan
            $table->decimal('annual_net_profit', 15, 2); // Keuntungan bersih per tahun
            
            // Hasil Perhitungan
            $table->decimal('roi_percentage', 10, 2); // ROI dalam persen
            $table->decimal('payback_period', 10, 2); // PBP dalam tahun
            
            // Status Kelayakan
            $table->boolean('is_feasible')->default(false); // Layak atau tidak
            $table->text('feasibility_reason')->nullable(); // Alasan kelayakan
            
            // Tracking
            $table->foreignId('analyzed_by')
                ->constrained('users')
                ->onDelete('cascade');
            $table->timestamp('analyzed_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Index untuk performa
            $table->index('asset_request_id');
            $table->index('is_feasible');
            $table->index('analyzed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investment_analyses');
    }
};