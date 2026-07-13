<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();

            // Referensi transaksi sumber
            $table->string('no_ref', 30)->unique();
            $table->string('keterangan', 255);
            $table->date('tanggal');

            // Sumber transaksi (polymorphic-style)
            $table->string('source_type', 50)->default('disbursement');
            // 'disbursement' | 'approval'
            $table->unsignedBigInteger('source_id')->nullable();

            // Relasi ke FundDisbursement (nullable, hanya untuk disbursement)
            $table->foreignId('fund_disbursement_id')
                ->nullable()
                ->constrained('fund_disbursements')
                ->onDelete('set null');

            // Relasi ke AssetRequest
            $table->foreignId('asset_request_id')
                ->constrained('asset_requests')
                ->onDelete('cascade');

            // Dibuat oleh Finance
            $table->foreignId('created_by')
                ->constrained('users')
                ->onDelete('cascade');

            $table->timestamps();
        });

        // Tabel detail baris jurnal (debit/kredit per akun)
        Schema::create('journal_entry_lines', function (Blueprint $table) {
            $table->id();

            $table->foreignId('journal_entry_id')
                ->constrained('journal_entries')
                ->onDelete('cascade');

            // COA — bisa null jika COA belum diisi (fallback ke nama akun)
            $table->foreignId('chart_of_account_id')
                ->nullable()
                ->constrained('chart_of_accounts')
                ->onDelete('set null');

            $table->string('nama_akun', 100);   // snapshot nama akun saat transaksi
            $table->string('no_akun', 20);       // snapshot kode akun

            $table->enum('posisi', ['debit', 'kredit']);
            $table->decimal('nominal', 15, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_entry_lines');
        Schema::dropIfExists('journal_entries');
    }
};
