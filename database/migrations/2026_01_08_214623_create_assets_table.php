<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            
            // Relation to asset_requests
            $table->foreignId('asset_request_id')
                ->constrained('asset_requests')
                ->onDelete('cascade');
            
            $table->string('asset_code')->unique();
            $table->decimal('purchase_price', 15, 2);
            $table->date('purchase_date')->nullable();
            
            // Evidence file upload
            $table->string('evidence_file')->nullable();
            
            // Asset status
            $table->enum('status', ['active', 'disposed'])
                ->default('active');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};