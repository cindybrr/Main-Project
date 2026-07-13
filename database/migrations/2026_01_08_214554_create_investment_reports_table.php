<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investment_reports', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('asset_request_id')
                ->constrained('asset_requests')
                ->onDelete('cascade');
            
            $table->foreignId('finance_id')
                ->constrained('users')
                ->onDelete('cascade');
            
            // Investment Data
            $table->decimal('initial_investment', 15, 2);
            $table->decimal('annual_cashflow', 15, 2);
            $table->integer('economic_life');
            
            // Analysis Results
            $table->decimal('roi', 8, 2); // Return on Investment (%)
            $table->decimal('payback_period', 8, 2); // in years
            
            $table->text('conclusion'); // Feasible / Not Feasible
            $table->date('report_date');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_reports');
    }
};