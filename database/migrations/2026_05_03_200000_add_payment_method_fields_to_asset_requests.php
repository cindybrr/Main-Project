<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            // Rencana metode pembayaran dari Staff
            $table->enum('preferred_payment_method', ['transfer', 'cash', 'check'])
                ->nullable()
                ->after('vendor_notes')
                ->comment('Rencana metode pembayaran yang dipilih Staff');

            // Detail rekening (hanya untuk transfer)
            $table->string('bank_name', 100)->nullable()
                ->after('preferred_payment_method')
                ->comment('Nama bank tujuan transfer');

            $table->string('bank_account_number', 50)->nullable()
                ->after('bank_name')
                ->comment('Nomor rekening tujuan transfer');

            $table->string('bank_account_name', 150)->nullable()
                ->after('bank_account_number')
                ->comment('Nama pemilik rekening');
        });
    }

    public function down(): void
    {
        Schema::table('asset_requests', function (Blueprint $table) {
            $table->dropColumn([
                'preferred_payment_method',
                'bank_name',
                'bank_account_number',
                'bank_account_name',
            ]);
        });
    }
};
