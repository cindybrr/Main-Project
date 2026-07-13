<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Migration: Update Schema for Finance Workflow
 *
 * Perubahan yang dilakukan:
 *
 * 1. asset_requests
 *    - Tambah status 'disbursed' ke enum (menggantikan 'funded')
 *    - Tambah kolom funded_at (timestamp pencairan)
 *    - Tambah kolom expected_cashflow (dipakai kalkulator ROI inline)
 *
 * 2. finance_reviews
 *    - Ubah enum decision dari 'approved|rejected' → 'accepted|rejected'
 *      (konsisten dengan nilai yang dikirim form)
 *
 * 3. investment_reports
 *    - Buat kolom report_date nullable (tidak selalu diisi saat auto-calculate)
 *    - Tambah kolom total_investment jika belum ada
 *
 * 4. users
 *    - Tambah nilai 'admin' ke enum role
 */
return new class extends Migration
{
    public function up(): void
    {
        // ══════════════════════════════════════════════════════════════
        // 1. asset_requests — status enum + kolom baru
        // ══════════════════════════════════════════════════════════════
        Schema::table('asset_requests', function (Blueprint $table) {

            // Kolom expected_cashflow untuk kalkulator ROI inline
            if (!Schema::hasColumn('asset_requests', 'expected_cashflow')) {
                $table->decimal('expected_cashflow', 15, 2)
                    ->nullable()
                    ->after('economic_life')
                    ->comment('Proyeksi manfaat/penghematan tahunan (input kalkulator ROI)');
            }

            // Kolom funded_at — dicatat saat dana dicairkan
            if (!Schema::hasColumn('asset_requests', 'funded_at')) {
                $table->timestamp('funded_at')
                    ->nullable()
                    ->after('manager_approved_at')
                    ->comment('Timestamp saat dana dicairkan');
            }
        });

        // Ubah enum status asset_requests agar mencakup 'disbursed'
        // MySQL: ALTER COLUMN enum tidak bisa via Blueprint langsung, pakai raw SQL
        DB::statement("
            ALTER TABLE asset_requests
            MODIFY COLUMN status ENUM(
                'draft',
                'submitted',
                'finance_review',
                'manager_review',
                'approved',
                'rejected',
                'disbursed',
                'funded',
                'asset_created',
                'completed'
            ) NOT NULL DEFAULT 'draft'
        ");

        // ══════════════════════════════════════════════════════════════
        // 2. finance_reviews — ubah enum decision: approved → accepted
        // ══════════════════════════════════════════════════════════════
        // Migrasi data lama dulu (jika ada 'approved' → ubah ke 'accepted')
        DB::statement("
            UPDATE finance_reviews
            SET decision = 'accepted'
            WHERE decision = 'approved'
        ");

        // Ubah enum
        DB::statement("
            ALTER TABLE finance_reviews
            MODIFY COLUMN decision ENUM('accepted', 'rejected') NOT NULL
        ");

        // ══════════════════════════════════════════════════════════════
        // 3. investment_reports — report_date nullable + total_investment
        // ══════════════════════════════════════════════════════════════
        Schema::table('investment_reports', function (Blueprint $table) {

            // total_investment — Investasi Awal (harga × qty)
            if (!Schema::hasColumn('investment_reports', 'total_investment')) {
                $table->decimal('total_investment', 15, 2)
                    ->nullable()
                    ->after('economic_life')
                    ->comment('Total investasi awal = harga × jumlah unit');
            }

            // npv — Net Present Value (opsional)
            if (!Schema::hasColumn('investment_reports', 'npv')) {
                $table->decimal('npv', 15, 2)
                    ->nullable()
                    ->after('payback_period')
                    ->comment('Net Present Value (opsional)');
            }

            // notes — catatan tambahan
            if (!Schema::hasColumn('investment_reports', 'notes')) {
                $table->text('notes')
                    ->nullable()
                    ->after('conclusion');
            }
        });

        // Buat report_date nullable via raw SQL
        DB::statement("
            ALTER TABLE investment_reports
            MODIFY COLUMN report_date DATE NULL
        ");

        // ══════════════════════════════════════════════════════════════
        // 4. users — tambah 'admin' ke enum role jika belum ada
        // ══════════════════════════════════════════════════════════════
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM('staff', 'finance', 'manager', 'admin') NOT NULL DEFAULT 'staff'
        ");

        // ══════════════════════════════════════════════════════════════
        // 5. Index tambahan untuk performa query dashboard
        // ══════════════════════════════════════════════════════════════
        Schema::table('asset_requests', function (Blueprint $table) {
            // Index untuk filter dashboard finance (status + finance_approved_at)
            if (!$this->indexExists('asset_requests', 'idx_ar_finance_approved')) {
                $table->index('finance_approved_at', 'idx_ar_finance_approved');
            }
        });

        Schema::table('fund_disbursements', function (Blueprint $table) {
            // Index untuk join di jurnal & buku besar
            if (!$this->indexExists('fund_disbursements', 'idx_fd_disbursement_date')) {
                $table->index('disbursement_date', 'idx_fd_disbursement_date');
            }
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            // Index untuk filter per periode
            if (!$this->indexExists('journal_entries', 'idx_je_tanggal')) {
                $table->index('tanggal', 'idx_je_tanggal');
            }
            if (!$this->indexExists('journal_entries', 'idx_je_source')) {
                $table->index(['source_type', 'source_id'], 'idx_je_source');
            }
        });

        Schema::table('journal_entry_lines', function (Blueprint $table) {
            // Index untuk filter buku besar per akun
            if (!$this->indexExists('journal_entry_lines', 'idx_jel_no_akun')) {
                $table->index('no_akun', 'idx_jel_no_akun');
            }
        });
    }

    public function down(): void
    {
        // Kembalikan enum status asset_requests (tanpa disbursed & asset_created)
        DB::statement("
            ALTER TABLE asset_requests
            MODIFY COLUMN status ENUM(
                'draft',
                'submitted',
                'finance_review',
                'manager_review',
                'approved',
                'rejected',
                'funded',
                'completed'
            ) NOT NULL DEFAULT 'draft'
        ");

        // Kembalikan enum decision finance_reviews
        DB::statement("
            UPDATE finance_reviews SET decision = 'approved' WHERE decision = 'accepted'
        ");
        DB::statement("
            ALTER TABLE finance_reviews
            MODIFY COLUMN decision ENUM('approved', 'rejected') NOT NULL
        ");

        // Kembalikan report_date NOT NULL
        DB::statement("
            ALTER TABLE investment_reports
            MODIFY COLUMN report_date DATE NOT NULL
        ");

        // Hapus kolom tambahan
        Schema::table('asset_requests', function (Blueprint $table) {
            if (Schema::hasColumn('asset_requests', 'expected_cashflow')) {
                $table->dropColumn('expected_cashflow');
            }
            if (Schema::hasColumn('asset_requests', 'funded_at')) {
                $table->dropColumn('funded_at');
            }
        });

        Schema::table('investment_reports', function (Blueprint $table) {
            if (Schema::hasColumn('investment_reports', 'total_investment')) {
                $table->dropColumn('total_investment');
            }
            if (Schema::hasColumn('investment_reports', 'npv')) {
                $table->dropColumn('npv');
            }
            if (Schema::hasColumn('investment_reports', 'notes')) {
                $table->dropColumn('notes');
            }
        });

        // Kembalikan role enum
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM('staff', 'finance', 'manager') NOT NULL DEFAULT 'staff'
        ");
    }

    /**
     * Cek apakah index sudah ada di tabel.
     */
    private function indexExists(string $table, string $indexName): bool
    {
        $indexes = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
        return !empty($indexes);
    }
};
