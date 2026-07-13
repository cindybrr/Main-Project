<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_evidences', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('asset_request_id')
                ->constrained('asset_requests')
                ->onDelete('cascade');
            
            $table->foreignId('staff_id') // Yang upload
                ->constrained('users')
                ->onDelete('cascade');
            
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type')->nullable(); // pdf, jpg, png
            $table->integer('file_size')->nullable(); // in bytes
            $table->text('description')->nullable();
            
            // Finance Review
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('reviewed_by')->nullable() // Finance yang review
                ->constrained('users')
                ->onDelete('set null');
            $table->text('review_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_evidences');
    }
};