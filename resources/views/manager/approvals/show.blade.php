@extends('layouts.app')

@section('title', 'Detail Pengajuan — Manager Review')

@section('page-title', 'Detail Pengajuan Aset')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
/* ── Reset & Base ──────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; }

body { font-family: 'DM Sans', sans-serif; background: #f0f2f7; }

.page-wrap {
    max-width: 1260px;
    margin: 0 auto;
    padding: 0 4px;
}

/* ── Back ────────────────────────────────────────────── */
.btn-back {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--bg-card); color: var(--text-secondary);
    border: 1.5px solid var(--pink-100);
    padding: 9px 18px; border-radius: var(--r-md);
    text-decoration: none; font-weight: 600; font-size: 13.5px;
    margin-bottom: 24px; transition: all .18s;
    box-shadow: 0 1px 4px rgba(240,25,125,.05);
}
.btn-back:hover { background: var(--bg-card); border-color: var(--border); color: var(--text-primary); }

/* ── Alerts ─────────────────────────────────────────── */
.alert { padding: 13px 18px; border-radius: var(--r-md); margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
.alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
.alert-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }

/* ══════════════════════════════════════════════════════
   HERO CARD — Identitas + Finance Scorecard Terpadu
   ══════════════════════════════════════════════════════ */
.hero-card {
    background: var(--bg-card);
    border-radius: 18px;
    box-shadow: 0 4px 24px rgba(0,0,0,.09);
    margin-bottom: 22px;
    overflow: hidden;
}

/* Header strip */
.hero-header {
    background: var(--text-primary);
    padding: 28px 32px 22px;
    display: flex; align-items: flex-start; justify-content: space-between;
    gap: 20px; flex-wrap: wrap;
}
.hero-title-wrap { flex: 1 1 0; min-width: 200px; }
.hero-asset-name {
    font-size: 22px; font-weight: 800; color: white; margin: 0 0 6px;
    letter-spacing: -.3px; line-height: 1.25;
}
.hero-meta {
    display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-top: 10px;
}
.hero-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;
    letter-spacing: .02em;
}
.hero-badge.status-pending     { background: rgba(251,191,36,.2); color: #fcd34d; border: 1px solid rgba(251,191,36,.35); }
.hero-badge.status-approved    { background: rgba(16,185,129,.2); color: #6ee7b7; border: 1px solid rgba(16,185,129,.35); }
.hero-badge.status-rejected    { background: rgba(239,68,68,.2);  color: #fca5a5; border: 1px solid rgba(239,68,68,.35); }
.hero-badge.cat    { background: rgba(148,163,184,.15); color: var(--text-muted); border: 1px solid rgba(148,163,184,.3); }
.hero-badge.prio-high   { background: rgba(239,68,68,.2);  color: #fca5a5; }
.hero-badge.prio-medium { background: rgba(245,158,11,.2); color: #fcd34d; }
.hero-badge.prio-low    { background: rgba(16,185,129,.2); color: #6ee7b7; }

.hero-id-chip {
    background: rgba(240,25,125,.25); color: var(--pink-200);
    padding: 4px 12px; border-radius: 20px; font-size: 12px;
    font-family: 'DM Mono', monospace; font-weight: 500;
    border: 1px solid rgba(240,25,125,.4);
}

.hero-date-info { text-align: right; min-width: 160px; }
.hero-date-info .label { font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 4px; }
.hero-date-info .value { font-size: 14px; color: var(--pink-200); font-weight: 500; }

/* ── Four-quadrant body ────────────────────────────── */
.hero-body {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    border-top: 1px solid var(--border-light);
}
@media (max-width: 900px) {
    .hero-body { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 580px) {
    .hero-body { grid-template-columns: 1fr; }
    .hero-header { flex-direction: column; }
    .hero-date-info { text-align: left; }
}

.hero-quad {
    padding: 22px 24px;
    border-right: 1px solid var(--pink-50);
    position: relative;
}
.hero-quad:last-child { border-right: none; }
.hero-quad::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
}
.hero-quad.q-admin::after    { background: rgba(240,25,125,.08); }
.hero-quad.q-capex::after    { background: #ff6fab; }
.hero-quad.q-roi::after      { background: #10b981; }
.hero-quad.q-payback::after  { background: #f59e0b; }
.hero-quad.q-bcr::after      { background: #06b6d4; }

.quad-label {
    font-size: 11px; font-weight: 700; color: var(--text-muted);
    text-transform: uppercase; letter-spacing: .07em; margin-bottom: 12px;
    display: flex; align-items: center; gap: 6px;
}
.quad-label i { font-size: 10px; }

/* Admin quadrant */
.admin-info-row {
    display: flex; align-items: center; gap: 10px;
    padding: 7px 0; border-bottom: 1px solid #fff8fb;
}
.admin-info-row:last-child { border-bottom: none; }
.ail { font-size: 12px; color: var(--text-muted); font-weight: 600; min-width: 72px; }
.aiv { font-size: 13px; color: var(--text-primary); font-weight: 600; }

/* Metric quads */
.metric-big {
    font-size: 32px; font-weight: 800; letter-spacing: -.5px;
    line-height: 1; margin-bottom: 6px;
}
.metric-sub { font-size: 12.5px; color: var(--text-muted); margin-bottom: 8px; }
.metric-chip {
    display: inline-block; font-size: 11px; font-weight: 700;
    padding: 3px 10px; border-radius: var(--r-lg);
}
.chip-good  { background: #d1fae5; color: #065f46; }
.chip-ok    { background: var(--bg-page); color: var(--text-secondary); }
.chip-risky { background: #fee2e2; color: #991b1b; }
.chip-warn  { background: #fef3c7; color: #92400e; }

.capex-big  { color: var(--text-secondary); }
.roi-big    { color: #065f46; }
.payback-big { color: #92400e; }
.bcr-big    { color: #155e75; }
.chip-cyan  { background: #cffafe; color: #155e75; }

/* Finance-not-yet overlay */
.metric-pending {
    font-size: 22px; font-weight: 700; color: var(--pink-200);
    display: flex; align-items: center; gap: 8px; padding: 10px 0;
}

/* ══════════════════════════════════════════════════════
   FINANCE VERDICT CARD
   ══════════════════════════════════════════════════════ */
.verdict-strip {
    margin-bottom: 22px;
    border-radius: var(--r-lg);
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,.07);
}
.verdict-strip.v-layak       { border-left: 6px solid #10b981; }
.verdict-strip.v-tidak_layak { border-left: 6px solid #ef4444; }
.verdict-strip.v-perlu_review { border-left: 6px solid #f59e0b; }
.verdict-strip.v-pending      { border-left: 6px solid var(--text-muted); }

.verdict-inner {
    background: var(--bg-card);
    display: grid;
    grid-template-columns: auto 1fr auto;
    gap: 0; align-items: stretch;
}
@media (max-width: 700px) {
    .verdict-inner { grid-template-columns: 1fr; }
}

.verdict-icon-col {
    padding: 22px 24px;
    display: flex; align-items: center; justify-content: center;
    min-width: 90px;
}
.verdict-icon {
    width: 52px; height: 52px; border-radius: var(--r-lg);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
}
.v-layak .verdict-icon       { background: #d1fae5; color: #059669; }
.v-tidak_layak .verdict-icon { background: #fee2e2; color: #dc2626; }
.v-perlu_review .verdict-icon { background: #fef3c7; color: #d97706; }
.v-pending .verdict-icon      { background: var(--bg-card); color: var(--text-muted); }

.verdict-content { padding: 20px 8px 20px 0; }
.verdict-title {
    font-size: 13px; font-weight: 700; color: var(--text-muted);
    text-transform: uppercase; letter-spacing: .07em; margin-bottom: 4px;
}
.verdict-label {
    font-size: 18px; font-weight: 800; margin-bottom: 8px;
}
.v-layak .verdict-label       { color: #059669; }
.v-tidak_layak .verdict-label { color: #dc2626; }
.v-perlu_review .verdict-label { color: #d97706; }
.v-pending .verdict-label      { color: var(--text-muted); }

.verdict-rec {
    font-size: 14px; color: var(--text-secondary); line-height: 1.65;
    max-width: 640px;
}
.verdict-rec.empty { color: var(--text-muted); font-style: italic; }

.verdict-meta-col {
    padding: 20px 24px;
    border-left: 1px solid var(--pink-50);
    display: flex; flex-direction: column; justify-content: center; gap: 6px;
    min-width: 190px;
}
.vmeta-row { font-size: 12.5px; color: var(--text-muted); }
.vmeta-row strong { color: var(--text-primary); }

/* Finance notes callout */
.finance-notes-box {
    background: var(--bg-card); border: 1px solid var(--border);
    border-radius: var(--r-md); padding: 14px 18px;
    margin-top: 12px; font-size: 13.5px; color: var(--text-secondary); line-height: 1.65;
}
.finance-notes-box .fnotes-label {
    font-size: 11px; font-weight: 700; color: var(--text-muted);
    text-transform: uppercase; letter-spacing: .07em;
    margin-bottom: 6px; display: flex; align-items: center; gap: 5px;
}

/* ══════════════════════════════════════════════════════
   TWO-COLUMN MAIN
   ══════════════════════════════════════════════════════ */
.main-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 22px;
    align-items: start;
}
@media (max-width: 980px) {
    .main-grid { grid-template-columns: 1fr; }
}

/* ── Generic card ───────────────────────────────────── */
.card {
    background: var(--bg-card); border-radius: var(--r-lg);
    padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,.07);
    margin-bottom: 18px;
}
.card-head {
    font-size: 13px; font-weight: 700; color: var(--text-muted);
    text-transform: uppercase; letter-spacing: .07em;
    padding-bottom: 14px; margin-bottom: 18px;
    border-bottom: 1.5px solid var(--pink-50);
    display: flex; align-items: center; gap: 8px;
}
.card-head i { font-size: 13px; }

/* ── Info row ───────────────────────────────────────── */
.info-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 10px 0; border-bottom: 1px solid #fff8fb;
    gap: 12px;
}
.info-row:last-child { border-bottom: none; }
.il { font-size: 13px; font-weight: 500; color: var(--text-muted); flex-shrink: 0; }
.iv { font-size: 13.5px; color: var(--text-primary); font-weight: 600; text-align: right; }

/* ── Spec text ──────────────────────────────────────── */
.spec-body {
    font-size: 14px; color: var(--text-secondary); line-height: 1.75;
    white-space: pre-wrap;
}

/* ══════════════════════════════════════════════════════
   APPROVAL PANEL (Right column)
   ══════════════════════════════════════════════════════ */

/* Waiting box */
.waiting-box {
    background: #fffbeb; border: 2px dashed #f59e0b;
    border-radius: var(--r-lg); padding: 32px 20px; text-align: center;
}
.waiting-box .wb-icon { font-size: 40px; color: #f59e0b; margin-bottom: 14px; }
.waiting-box h4 { font-size: 16px; font-weight: 700; color: #92400e; margin-bottom: 8px; }
.waiting-box p  { font-size: 13px; color: #b45309; line-height: 1.6; }

/* Approval form panel */
.approval-panel {
    background: var(--text-primary);
    border-radius: var(--r-lg); padding: 26px;
    box-shadow: 0 6px 24px rgba(15,23,42,.25);
    margin-bottom: 18px;
}
.ap-head {
    font-size: 14px; font-weight: 700; color: var(--pink-100);
    margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
}
.form-group { margin-bottom: 16px; }
.form-group label {
    display: block; font-size: 12px; font-weight: 700;
    color: var(--text-muted); text-transform: uppercase; letter-spacing: .07em;
    margin-bottom: 7px;
}
.form-ctrl {
    width: 100%; padding: 11px 14px;
    background: rgba(255,255,255,.07); border: 1.5px solid rgba(255,255,255,.12);
    border-radius: 9px; color: var(--pink-100); font-size: 14px;
    font-family: 'DM Sans', sans-serif;
    transition: border-color .18s, background .18s;
}
.form-ctrl:focus { outline: none; border-color: var(--text-secondary); background: rgba(240,25,125,.1); }
.form-ctrl::placeholder { color: rgba(148,163,184,.6); }
.form-ctrl option { color: var(--text-primary); background: var(--bg-card); }
textarea.form-ctrl { resize: vertical; min-height: 100px; }

.action-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 20px; }
.btn {
    padding: 12px 16px; border: none; border-radius: 9px;
    font-weight: 700; font-size: 14px; font-family: 'DM Sans', sans-serif;
    cursor: pointer; transition: all .18s;
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    text-decoration: none;
}
.btn-approve { background: #10b981; color: white; }
.btn-approve:hover { background: #059669; transform: translateY(-2px); box-shadow: 0 6px 16px rgba(16,185,129,.4); color: white; }
.btn-cancel  { background: rgba(255,255,255,.1); color: var(--text-muted); }
.btn-cancel:hover  { background: rgba(255,255,255,.15); color: var(--pink-100); }

/* Quick actions */
.quick-card {
    background: var(--bg-card); border-radius: var(--r-lg); padding: 22px;
    box-shadow: 0 2px 10px rgba(0,0,0,.07);
    margin-bottom: 18px;
}
.quick-head {
    font-size: 11px; font-weight: 700; color: var(--text-muted);
    text-transform: uppercase; letter-spacing: .08em;
    margin-bottom: 14px; display: flex; align-items: center; gap: 6px;
}
.btn-qa-approve {
    width: 100%; margin-bottom: 8px; padding: 12px;
    background: #10b981; color: white; border: none; border-radius: 9px;
    font-weight: 700; font-size: 14px; cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    display: flex; align-items: center; justify-content: center; gap: 7px;
    transition: all .18s;
}
.btn-qa-approve:hover { background: #059669; transform: translateY(-2px); }
.btn-qa-reject {
    width: 100%; padding: 12px;
    background: #fee2e2; color: #dc2626; border: 1.5px solid #fca5a5;
    border-radius: 9px; font-weight: 700; font-size: 14px; cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    display: flex; align-items: center; justify-content: center; gap: 7px;
    transition: all .18s;
}
.btn-qa-reject:hover { background: #ef4444; color: white; border-color: #ef4444; }
.qa-note { font-size: 11.5px; color: var(--text-muted); margin-top: 12px; line-height: 1.6; }

/* Already reviewed */
.reviewed-banner {
    background: var(--text-primary); border-radius: var(--r-lg);
    padding: 28px 22px; text-align: center; color: white;
    margin-bottom: 18px;
}
.rb-icon { font-size: 46px; opacity: .7; margin-bottom: 12px; }
.rb-title { font-size: 17px; font-weight: 700; margin-bottom: 8px; }
.rb-status { font-size: 14px; opacity: .8; }
.rb-status strong { color: #34d399; }
.rb-status.rej strong { color: #f87171; }
.rb-date { font-size: 12px; color: var(--text-muted); margin-top: 10px; }

/* ── Timeline ───────────────────────────────────────── */
.timeline { padding: 4px 0; }
.tl-step {
    display: flex; gap: 14px; padding-bottom: 20px;
    position: relative;
}
.tl-step:last-child { padding-bottom: 0; }
.tl-left { display: flex; flex-direction: column; align-items: center; width: 32px; flex-shrink: 0; }
.tl-dot {
    width: 32px; height: 32px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700; flex-shrink: 0;
}
.tl-dot.done  { background: #d1fae5; color: #059669; }
.tl-dot.active { background: var(--bg-page); color: var(--text-secondary); }
.tl-dot.pending { background: var(--bg-card); color: var(--text-muted); }
.tl-dot.reject  { background: #fee2e2; color: #dc2626; }
.tl-line {
    width: 2px; flex: 1; background: var(--bg-card); margin-top: 4px;
    min-height: 24px;
}
.tl-line.done { background: #10b981; }
.tl-content { padding-top: 4px; padding-bottom: 4px; }
.tl-title { font-size: 13.5px; font-weight: 700; color: var(--text-primary); margin-bottom: 3px; }
.tl-date  { font-size: 12px; color: var(--text-muted); }
.tl-extra { font-size: 12px; color: var(--text-muted); margin-top: 4px; line-height: 1.5; font-style: italic; }

/* ── Responsive ────────────────────────────────────── */
@media (max-width: 700px) {
    .verdict-meta-col { border-left: none; border-top: 1px solid var(--border-light); }
    .action-grid { grid-template-columns: 1fr; }
}
</style>
@endsection

@section('content')
<div class="page-wrap">

    <a href="{{ route('manager.approvals.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pengajuan
    </a>

    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    {{-- ════════════════════════════════════════════════════
         HERO CARD: Identitas Pengajuan + Executive Scorecard
         ════════════════════════════════════════════════════ --}}
    @php
        $report       = $request->investmentReport;
        $finReview    = $request->financeReview;
        $finDone      = !is_null($request->finance_approved_at) && !is_null($finReview);
        $cba          = $request->cost_breakdown ?? [];

        // ── Hitung ulang dengan rumus yang benar ────────────────────────────
        $capex        = $request->estimated_price * $request->quantity;

        if ($report) {
            $annualRaw = (float) $report->annual_cashflow;
            $lifeR     = (int)   $report->economic_life;

            // Koreksi data lama: annual_cashflow mungkin tersimpan sebagai bulanan
            if ($lifeR > 0 && ($annualRaw * $lifeR) < ($capex * 0.05) && (($annualRaw * 12) * $lifeR) >= ($capex * 0.05)) {
                $annualR = $annualRaw * 12;
            } else {
                $annualR = $annualRaw;
            }

            // Biaya operasional untuk ROI standalone = 0
            // annual_operational_cost dari CBA sudah tercermin dalam annual_cashflow (penghematan bersih)
            // Menggunakannya kembali sebagai biaya operasional akan double-count
            $annualOpR    = 0.0;
            $totalBenR    = $annualR * $lifeR;
            $totalCostR   = $cba['total_investasi'] ?? $cba['total_biaya'] ?? 0;
            if (!$totalCostR) {
                $isCloud = str_contains(strtolower($request->category->name ?? ''), 'cloud');
                if ($isCloud) {
                    $cbaCloudCostComponents = ((float)($cba['biaya_langganan_bulanan'] ?? 0) * 12)
                        + (float)($cba['biaya_setup_cloud'] ?? 0)
                        + (float)($cba['biaya_support_tahunan'] ?? 0);
                    $totalCostR = $cbaCloudCostComponents * (int)($request->economic_life ?? 1);
                } else {
                    $totalCostR = (float)($cba['biaya_pengiriman'] ?? 0)
                        + (float)($cba['biaya_setup'] ?? 0)
                        + (float)($cba['biaya_upgrade_awal'] ?? 0);
                }
                $totalCostR += $capex;
            }

            // ROI= (Total Benefit - Investasi Awal) / Investasi Awal * 100%
            $roiTotal     = ($capex > 0) ? (($totalBenR - $capex) / $capex) * 100 : 0;
            $roiTahunan   = ($capex > 0 && $lifeR > 0) ? ((($totalBenR - $capex) / $lifeR) / $capex) * 100 : 0;

            // Payback = Investasi Awal / Benefit Rata-Rata per Tahun
            $netPerYrR    = $annualR - $annualOpR;
            $payback      = $netPerYrR > 0 ? $capex / $netPerYrR : 0;

            // BCR = Total Benefit / Harga Pembelian
            $bcr          = $capex > 0 ? $totalBenR / $capex : 0;

            // Simpan BCR dari cost_breakdown jika lebih akurat
            if (!empty($cba['bcr']) && (float) $cba['bcr'] > 0) {
                $bcr = (float) $cba['bcr'];
            }

            // Kesimpulan berdasarkan kalkulasi baru
            $conclusion   = ($roiTotal > 0 && $bcr >= 1) ? 'Layak' : 'Tidak Layak';
        } else {
            $roiTotal = null; $roiTahunan = null; $payback = null; $bcr = null; $conclusion = null;
            $annualR = 0; $lifeR = 0;
        }

        // Format payback: X Tahun Y Bulan
        $pbpTahun = $payback !== null && $payback > 0 ? (int) floor($payback) : null;
        $pbpBulan = $pbpTahun !== null ? (int) round(($payback - $pbpTahun) * 12) : null;
        if ($pbpBulan !== null && $pbpBulan >= 12) { $pbpTahun++; $pbpBulan = 0; }
        $pbpStr   = ($pbpTahun !== null)
            ? trim(($pbpTahun > 0 ? $pbpTahun . ' Thn' : '') . ($pbpBulan > 0 ? ' ' . $pbpBulan . ' Bln' : ''))
            : null;
        if (!$pbpStr && $pbpTahun === 0) $pbpStr = '< 1 Thn';

        // ROI classification
        $roiClass  = $report === null ? 'ok' : ($roiTotal >= 20 ? 'good' : ($roiTotal >= 0 ? 'ok' : 'risky'));
        $roiLabel  = $report === null ? '—' : ($roiTotal >= 20 ? 'ROI Sangat Baik' : ($roiTotal >= 0 ? 'ROI Cukup' : 'ROI Negatif'));

        // Payback classification
        $paybackClass = 'chip-ok';
        if ($payback !== null) {
            $paybackClass = $payback <= 2 ? 'chip-good' : ($payback <= 4 ? 'chip-ok' : 'chip-risky');
        }

        // Verdict dari financeReview.decision + conclusion
        $verdictClass = 'v-pending';
        if ($finDone) {
            if ($finReview->decision === 'accepted' && $conclusion === 'Layak') {
                $verdictClass = 'v-layak';
            } elseif ($finReview->decision === 'rejected' || $conclusion === 'Tidak Layak') {
                $verdictClass = 'v-tidak_layak';
            } else {
                $verdictClass = 'v-perlu_review';
            }
        }

        $statusBadgeClass = match($request->status) {
            'approved'      => 'status-approved',
            'rejected'      => 'status-rejected',
            default         => 'status-pending',
        };

        $statusLabel = match($request->status) {
            'manager_review' => 'Menunggu Approval Manager',
            'finance_review' => 'Menunggu Review Finance',
            'approved'       => 'Disetujui',
            'rejected'       => 'Ditolak',
            'disbursed'      => 'Dana Dicairkan',
            default          => ucfirst($request->status),
        };

        $prioClass = match($request->priority ?? 'medium') {
            'high'   => 'prio-high',
            'low'    => 'prio-low',
            default  => 'prio-medium',
        };
    @endphp

    <div class="hero-card">

        {{-- Header Strip --}}
        <div class="hero-header">
            <div class="hero-title-wrap">
                <div class="hero-asset-name">{{ $request->asset_name }}</div>
                <div class="hero-meta">
                    <span class="hero-id-chip">#{{ $request->id }}</span>
                    <span class="hero-badge {{ $statusBadgeClass }}">
                        <i class="fas fa-circle" style="font-size:7px;"></i>
                        {{ $statusLabel }}
                    </span>
                    <span class="hero-badge cat">
                        <i class="fas fa-tag"></i>
                        {{ $request->category->name ?? 'Umum' }}
                    </span>
                    <span class="hero-badge {{ $prioClass }}">
                        <i class="fas fa-flag"></i>
                        {{ ucfirst($request->priority ?? 'Medium') }}
                    </span>
                    @if($finDone)
                    <span class="hero-badge" style="background:rgba(240,25,125,.25); color:var(--pink-200); border:1px solid rgba(240,25,125,.4);">
                        <i class="fas fa-check-circle"></i> Finance Reviewed
                    </span>
                    @endif
                </div>
            </div>
            <div class="hero-date-info">
                <div class="label">Tanggal Pengajuan</div>
                <div class="value">{{ $request->created_at?->format('d M Y') ?? '—' }}</div>
                <div class="label" style="margin-top:10px;">Jam</div>
                <div class="value">{{ $request->created_at?->format('H:i') ?? '—' }} WIB</div>
            </div>
        </div>

        {{-- Four-Quadrant Body --}}
        <div class="hero-body">

            {{-- Q1: Data Administratif --}}
            <div class="hero-quad q-admin">
                <div class="quad-label"><i class="fas fa-user-circle"></i> Pengaju & Detail</div>
                <div class="admin-info-row">
                    <span class="ail">Nama</span>
                    <span class="aiv">{{ $request->staff->name ?? 'N/A' }}</span>
                </div>
                <div class="admin-info-row">
                    <span class="ail">Email</span>
                    <span class="aiv" style="font-size:12px;">{{ $request->staff->email ?? 'N/A' }}</span>
                </div>
                <div class="admin-info-row">
                    <span class="ail">Kategori</span>
                    <span class="aiv">{{ $request->category->name ?? 'Umum' }}</span>
                </div>
            </div>

            {{-- Q2: Total Nilai Investasi (CAPEX) --}}
            <div class="hero-quad q-capex">
                <div class="quad-label"><i class="fas fa-coins"></i> Total Nilai Investasi</div>
                <div class="metric-big capex-big">
                    Rp{{ number_format($capex, 0, ',', '.') }}
                </div>
                <div class="metric-sub">{{ number_format($capex, 0, ',', '.') }}</div>
                <span class="metric-chip {{ $capex >= 500_000_000 ? 'chip-warn' : 'chip-ok' }}">
                    {{ $capex >= 500_000_000 ? 'High-Value Asset' : 'Standard CAPEX' }}
                </span>
            </div>

            {{-- Q3: ROI --}}
            <div class="hero-quad q-roi">
                <div class="quad-label"><i class="fas fa-percentage"></i> Return on Investment</div>
                @if($finDone && $roiTotal !== null)
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <div>
                            <div class="metric-big roi-big" style="font-size: 24px; color: #065f46;">
                                {{ number_format($roiTotal, 1, ',', '.') }}%
                            </div>
                            <div class="metric-sub" style="margin-bottom: 0;">Masa Pakai (Lifespan)</div>
                        </div>
                        <div style="border-top: 1px solid var(--border-light); padding-top: 8px;">
                            <div class="metric-big roi-big" style="font-size: 20px; color: #059669;">
                                {{ number_format($roiTahunan, 1, ',', '.') }}%
                            </div>
                            <div class="metric-sub" style="margin-bottom: 0;">Tahunan (Annual)</div>
                        </div>
                    </div>
                @else
                    <div class="metric-pending"><i class="fas fa-hourglass-half"></i> Belum dihitung</div>
                    <div class="metric-sub" style="margin-top:4px;">Menunggu tim Finance mengisi kalkulasi ROI</div>
                @endif
            </div>

            {{-- Q4: Payback Period --}}
            <div class="hero-quad q-payback">
                <div class="quad-label"><i class="fas fa-clock"></i> Payback Period</div>
                @if($finDone && $payback !== null && $payback > 0)
                    <div class="metric-big payback-big">
                        {{ $pbpTahun }}<span style="font-size:16px; font-weight:500;"> Thn</span>
                        @if($pbpBulan > 0)<span style="font-size:18px;"> {{ $pbpBulan }}</span><span style="font-size:14px; font-weight:500;"> Bln</span>@endif
                    </div>
                    <div class="metric-sub">{{ number_format($payback, 2) }} tahun (desimal)</div>
                    <span class="metric-chip {{ $paybackClass }}">
                        {{ $payback <= 2 ? 'Cepat (< 2 thn)' : ($payback <= 4 ? 'Wajar (2–4 thn)' : 'Panjang (> 4 thn)') }}
                    </span>
                @elseif($finDone && $payback !== null && $payback <= 0)
                    <div class="metric-big payback-big" style="font-size:24px; color:#dc2626;">Tidak Tercapai</div>
                    <div class="metric-sub" style="margin-top:4px;">Penghematan tahunan ≤ 0, modal tidak kembali</div>
                    <span class="metric-chip chip-risky">Tidak Layak</span>
                @else
                    <div class="metric-pending"><i class="fas fa-hourglass-half"></i> Belum dihitung</div>
                    <div class="metric-sub" style="margin-top:4px;">Akan diisi oleh tim Finance</div>
                @endif
            </div>

            {{-- Q5: BCR (Benefit-Cost Ratio) --}}
            <div class="hero-quad q-bcr">
                <div class="quad-label"><i class="fas fa-balance-scale"></i> Benefit-Cost Ratio</div>
                @if($finDone && $bcr !== null)
                    <div class="metric-big bcr-big">{{ number_format($bcr, 2, ',', '.') }}</div>
                    <div class="metric-sub">Total Manfaat ÷ Total Biaya</div>
                    <span class="metric-chip {{ $bcr >= 1 ? 'chip-good' : 'chip-risky' }}">
                        {{ $bcr >= 1 ? 'Manfaat &gt; Biaya' : 'Manfaat &lt; Biaya' }}
                    </span>
                @else
                    <div class="metric-pending"><i class="fas fa-hourglass-half"></i> Belum dihitung</div>
                    <div class="metric-sub" style="margin-top:4px;">Akan diisi oleh tim Finance</div>
                @endif
            </div>

        </div>
    </div>
    {{-- END Hero Card --}}


    {{-- ════════════════════════════════════════════════════
         FINANCE VERDICT STRIP
         ════════════════════════════════════════════════════ --}}
    <div class="verdict-strip {{ $verdictClass }}">
        <div class="verdict-inner">

            <div class="verdict-icon-col">
                <div class="verdict-icon">
                    @if($verdictClass === 'v-layak')
                        <i class="fas fa-shield-alt"></i>
                    @elseif($verdictClass === 'v-tidak_layak')
                        <i class="fas fa-times-circle"></i>
                    @elseif($verdictClass === 'v-perlu_review')
                        <i class="fas fa-exclamation-triangle"></i>
                    @else
                        <i class="fas fa-hourglass-half"></i>
                    @endif
                </div>
            </div>

            <div class="verdict-content">
                <div class="verdict-title">
                    <i class="fas fa-gavel"></i> Verdict & Rekomendasi Finance
                </div>
                <div class="verdict-label">
                    @if($verdictClass === 'v-layak')       LAYAK DISETUJUI
                    @elseif($verdictClass === 'v-tidak_layak') TIDAK LAYAK
                    @elseif($verdictClass === 'v-perlu_review') PERLU PERTIMBANGAN
                    @else — Menunggu Review Finance
                    @endif
                </div>

                {{-- Rekomendasi otomatis berdasarkan data nyata --}}
                @if($finDone && $report)
                    <div class="verdict-rec">
                        @if($finReview->decision === 'accepted')
                            Tim Finance <strong>merekomendasikan</strong> pengajuan ini untuk disetujui.
                            Investasi dinilai <strong>{{ $conclusion }}</strong> dengan ROI
                            <strong>{{ number_format($roiTotal, 2) }}%</strong>, ROI Tahunan
                            <strong>{{ number_format($roiTahunan, 2) }}%</strong>, BCR
                            <strong>{{ $bcr !== null ? number_format($bcr, 2) : '—' }}</strong>, dan estimasi pengembalian modal
                            dalam <strong>{{ $pbpStr ?? number_format($payback, 2) . ' tahun' }}</strong>.
                        @else
                            Tim Finance <strong>tidak merekomendasikan</strong> pengajuan ini.
                            @if($conclusion === 'Tidak Layak')
                                Investasi dinilai tidak layak secara finansial (ROI: {{ number_format($roiTotal, 2) }}%, ROI Tahunan: {{ number_format($roiTahunan, 2) }}%, BCR: {{ $bcr !== null ? number_format($bcr, 2) : '—' }}).
                            @endif
                        @endif
                    </div>
                @elseif(!$finDone)
                    <div class="verdict-rec empty">Rekomendasi dari Tim Finance akan tampil di sini setelah analisis finansial selesai.</div>
                @endif

                @if($request->finance_notes)
                <div class="finance-notes-box">
                    <div class="fnotes-label"><i class="fas fa-sticky-note"></i> Catatan Finance</div>
                    {{ $request->finance_notes }}
                </div>
                @endif
            </div>

            <div class="verdict-meta-col">
                @if($finDone)
                    <div class="vmeta-row">
                        <i class="fas fa-user-shield" style="width:14px; color:var(--text-muted);"></i>
                        Reviewed by<br>
                        <strong>{{ $finReview->finance->name ?? 'Tim Finance' }}</strong>
                    </div>
                    <div class="vmeta-row" style="margin-top:10px;">
                        <i class="fas fa-calendar-check" style="width:14px; color:var(--text-muted);"></i>
                        Tanggal Review<br>
                        <strong>{{ $request->finance_approved_at->format('d M Y, H:i') }}</strong>
                    </div>
                    @if($roiTotal !== null)
                    <div class="vmeta-row" style="margin-top:10px;">
                        <i class="fas fa-chart-bar" style="width:14px; color:var(--text-muted);"></i>
                        ROI/ Tahunan<br>
                        <strong>{{ number_format($roiTotal, 1) }}% / {{ number_format($roiTahunan, 1) }}%</strong>
                    </div>
                    <div class="vmeta-row" style="margin-top:6px;">
                        <i class="fas fa-clock" style="width:14px; color:var(--text-muted);"></i>
                        Payback Period<br>
                        <strong>{{ $pbpStr ?? '—' }}</strong>
                    </div>
                    @endif
                    @if($bcr !== null)
                    <div class="vmeta-row" style="margin-top:10px;">
                        <i class="fas fa-balance-scale" style="width:14px; color:var(--text-muted);"></i>
                        BCR<br>
                        <strong>{{ number_format($bcr, 2) }}</strong>
                    </div>
                    @endif
                @else
                    <div class="vmeta-row" style="color:var(--text-muted); text-align:center; padding:10px 0;">
                        <i class="fas fa-clock" style="font-size:24px; margin-bottom:8px; display:block;"></i>
                        Menunggu Finance menyelesaikan analisis
                    </div>
                @endif
            </div>

        </div>
    </div>
    {{-- END Verdict Strip --}}


    {{-- ════════════════════════════════════════════════════
         MAIN 2-COLUMN GRID
         ════════════════════════════════════════════════════ --}}
    <div class="main-grid">

        {{-- ─────────────── LEFT COLUMN ─────────────── --}}
        <div>

            {{-- Informasi Pengajuan Lengkap --}}
            <div class="card">
                <div class="card-head"><i class="fas fa-info-circle"></i> Informasi Pengajuan</div>
                <div class="info-row">
                    <span class="il">ID</span>
                    <span class="iv" style="font-family:'DM Mono',monospace;">#{{ $request->id }}</span>
                </div>
                <div class="info-row">
                    <span class="il">Nama Aset</span>
                    <span class="iv"><strong>{{ $request->asset_name }}</strong></span>
                </div>
                <div class="info-row">
                    <span class="il">Kategori</span>
                    <span class="iv">{{ $request->category->name ?? 'Umum' }}</span>
                </div>
                <div class="info-row">
                    <span class="il">Prioritas</span>
                    <span class="iv">
                        <span style="font-weight:700; color: {{ $request->priority === 'high' ? '#dc2626' : ($request->priority === 'low' ? '#10b981' : '#f59e0b') }}">
                            <i class="fas fa-flag"></i> {{ ucfirst($request->priority ?? 'Medium') }}
                        </span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="il">Estimasi CAPEX</span>
                    <span class="iv" style="color:var(--pink-500); font-size:15px;">
                        Rp {{ number_format($capex, 0, ',', '.') }}
                    </span>
                </div>
                <div class="info-row">
                    <span class="il">Status</span>
                    <span class="iv">{{ $statusLabel }}</span>
                </div>
                <div class="info-row">
                    <span class="il">Tgl. Pengajuan</span>
                    <span class="iv">{{ $request->created_at?->format('d M Y, H:i') ?? '—' }}</span>
                </div>
            </div>

            {{-- Informasi Pengaju --}}
            <div class="card">
                <div class="card-head"><i class="fas fa-user"></i> Informasi Pengaju</div>
                <div class="info-row">
                    <span class="il">Nama</span>
                    <span class="iv">{{ $request->staff->name ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="il">Email</span>
                    <span class="iv" style="font-size:13px;">{{ $request->staff->email ?? 'N/A' }}</span>
                </div>

            @include('partials.asset-spec-comparison', ['assetRequest' => $request])

            {{-- Spesifikasi & Justifikasi --}}
            @if($request->specifications || $request->justification || $request->purpose)
            <div class="card">
                <div class="card-head"><i class="fas fa-list-ul"></i> Spesifikasi & Justifikasi</div>

                {{-- Tujuan Penggunaan --}}
                @if($request->purpose)
                <div style="margin-bottom:16px;">
                    <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:6px;">
                        <i class="fas fa-bullseye" style="color:#f59e0b;"></i> Tujuan Penggunaan
                    </div>
                    <p style="font-size:14px;color:var(--text-secondary);line-height:1.7;margin:0;padding:12px 14px;background:#fffbeb;border-radius:8px;border-left:3px solid #f59e0b;">
                        {{ $request->purpose }}
                    </p>
                </div>
                @endif

                {{-- Justifikasi --}}
                @if($request->justification)
                <div style="margin-bottom:16px;">
                    <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:6px;">
                        <i class="fas fa-comment-dots" style="color:var(--pink-500);"></i> Justifikasi Pengajuan
                    </div>
                    <p style="font-size:14px;color:var(--text-secondary);line-height:1.7;margin:0;padding:12px 14px;background:var(--bg-card);border-radius:8px;border-left:3px solid var(--pink-500);">
                        {{ $request->justification }}
                    </p>
                </div>
                @endif

                {{-- Spesifikasi Teknis --}}
                @if($request->specifications)
                <div>
                    <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;">
                        <i class="fas fa-microchip" style="color:#0891b2;"></i> Spesifikasi Teknis
                    </div>
                    @php
                        $specs = $request->specifications;
                        // Bisa berupa array of {key,value} atau array asosiatif
                        if (is_string($specs)) {
                            $specs = json_decode($specs, true) ?? [];
                        }
                    @endphp
                    @if(is_array($specs) && count($specs) > 0)
                        <div style="border:1px solid var(--border);border-radius:8px;overflow:hidden;">
                            @foreach($specs as $idx => $spec)
                                @php
                                    // Support format [{key,value}] dan {key:value}
                                    if (is_array($spec)) {
                                        $specKey = $spec['key'] ?? (array_key_first($spec) ?? $idx);
                                        $specVal = $spec['value'] ?? (reset($spec) ?? '');
                                    } else {
                                        $specKey = $idx;
                                        $specVal = $spec;
                                    }
                                @endphp
                                <div style="display:flex;padding:10px 14px;border-bottom:1px solid var(--border-light);font-size:13px;{{ $loop->last ? 'border-bottom:none;' : '' }}{{ $loop->even ? 'background:#fff8fb;' : '' }}">
                                    <span style="flex:0 0 40%;color:var(--text-muted);font-weight:600;">{{ $specKey }}</span>
                                    <span style="flex:1;color:var(--text-primary);">{{ $specVal }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p style="color:var(--text-muted);font-size:13px;">Tidak ada spesifikasi teknis.</p>
                    @endif
                </div>
                @endif

            </div>
            @endif

        </div>
        {{-- END Left Column --}}

        {{-- ─────────────── RIGHT COLUMN ─────────────── --}}
        <div>

            {{-- Timeline Progres Pengajuan --}}
            <div class="card">
                <div class="card-head"><i class="fas fa-stream"></i> Timeline Progres</div>
                <div class="timeline">

                    {{-- Step 1: Staff --}}
                    <div class="tl-step">
                        <div class="tl-left">
                            <div class="tl-dot done">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="tl-line done"></div>
                        </div>
                        <div class="tl-content">
                            <div class="tl-title">Pengajuan Staff</div>
                            <div class="tl-date">{{ $request->created_at?->format('d M Y, H:i') ?? '—' }}</div>
                            <div class="tl-extra">Oleh: {{ $request->staff->name ?? 'N/A' }}</div>
                        </div>
                    </div>

                    {{-- Step 2: Finance --}}
                    <div class="tl-step">
                        <div class="tl-left">
                            <div class="tl-dot {{ $finDone ? 'done' : 'pending' }}">
                                <i class="fas fa-calculator"></i>
                            </div>
                            @if($request->manager_approved_at)
                                <div class="tl-line done"></div>
                            @else
                                <div class="tl-line {{ $finDone ? 'done' : '' }}"></div>
                            @endif
                        </div>
                        <div class="tl-content">
                            <div class="tl-title">Review Finance</div>
                            @if($finDone)
                                <div class="tl-date">{{ $request->finance_approved_at->format('d M Y, H:i') }} WIB</div>
                                <div class="tl-extra">
                                    Oleh: {{ $finReview->finance->name ?? 'Tim Finance' }}
                                    &bull; Keputusan: <strong>{{ $finReview->decision === 'accepted' ? 'Diterima' : 'Ditolak' }}</strong>
                                </div>
                                @if($roiTotal !== null)
                                <div class="tl-extra">
                                    ROI: <strong style="color:#059669;">{{ number_format($roiTotal, 2) }}%</strong>
                                    &bull; Payback: <strong style="color:var(--pink-500);">{{ $pbpStr ?? number_format($payback, 2) . ' thn' }}</strong>
                                    &bull; <strong style="color:{{ $conclusion === 'Layak' ? '#059669' : '#dc2626' }};">{{ $conclusion }}</strong>
                                </div>
                                @endif
                                @if($request->finance_notes)
                                <div class="tl-extra">"{{ Str::limit($request->finance_notes, 80) }}"</div>
                                @endif
                            @else
                                <div class="tl-date" style="color:#f59e0b;">Belum diproses</div>
                            @endif
                        </div>
                    </div>

                    {{-- Step 3: Manager --}}
                    <div class="tl-step">
                        <div class="tl-left">
                            <div class="tl-dot {{ $request->manager_approved_at ? ($request->status === 'rejected' ? 'reject' : 'done') : 'active' }}">
                                <i class="fas fa-user-tie"></i>
                            </div>
                        </div>
                        <div class="tl-content">
                            <div class="tl-title">Review Manager</div>
                            @if($request->manager_approved_at)
                                <div class="tl-date">{{ $request->manager_approved_at->format('d M Y, H:i') }}</div>
                                @php
                                    $managerDecision = $request->status === 'rejected' ? 'rejected' : 'approved';
                                @endphp
                                <div class="tl-extra" style="color: {{ $managerDecision === 'approved' ? '#059669' : '#dc2626' }}; font-style:normal; font-weight:600;">
                                    {{ $managerDecision === 'approved' ? 'DISETUJUI' : 'DITOLAK' }}
                                </div>
                                @if($request->manager_notes)
                                <div class="tl-extra">"{{ Str::limit($request->manager_notes, 80) }}"</div>
                                @endif
                            @else
                                <div class="tl-date" style="color:#ff6fab;">Status saat ini</div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

            {{-- Panel Aksi Manager --}}
            @if($request->status === 'manager_review')
            <div class="card" style="border:2px solid var(--pink-100);">
                <div class="card-head"><i class="fas fa-gavel"></i> Keputusan Manager</div>
                <form action="{{ route('manager.approvals.decision', $request->id) }}" method="POST" onsubmit="return confirmApproval(event)">
                    @csrf
                    <div style="margin-bottom:14px;">
                        <label style="display:block;font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;">Pilih Keputusan</label>
                        <select name="decision" id="decision" required
                                style="width:100%;padding:10px 14px;border:2px solid var(--border);border-radius:9px;font-size:14px;font-weight:600;background:white;color:var(--text-primary);cursor:pointer;outline:none;transition:border 0.2s;"
                                onfocus="this.style.borderColor='var(--pink-400)'" onblur="this.style.borderColor='var(--border)'">
                            <option value="">— Pilih Keputusan —</option>
                            <option value="approved">✅ Setujui Pengajuan</option>
                            <option value="rejected">❌ Tolak Pengajuan</option>
                        </select>
                    </div>
                    <div style="margin-bottom:16px;">
                        <label style="display:block;font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;">Catatan <span style="font-weight:400;text-transform:none;">(opsional)</span></label>
                        <textarea name="notes" rows="3"
                                  placeholder="Tambahkan catatan atau alasan keputusan..."
                                  style="width:100%;padding:10px 14px;border:2px solid var(--border);border-radius:9px;font-size:13px;resize:vertical;font-family:inherit;outline:none;transition:border 0.2s;box-sizing:border-box;"
                                  onfocus="this.style.borderColor='var(--pink-400)'" onblur="this.style.borderColor='var(--border)'"></textarea>
                    </div>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                        <button type="submit"
                                style="flex:1;padding:12px 18px;background:linear-gradient(135deg,#10b981,#059669);color:white;border:none;border-radius:9px;font-weight:700;font-size:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all 0.2s;min-width:120px;"
                                onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 16px rgba(16,185,129,.4)'"
                                onmouseout="this.style.transform='';this.style.boxShadow=''">
                            <i class="fas fa-check"></i> Kirim Keputusan
                        </button>
                        <button type="button" onclick="openRevisionModal()"
                                style="flex:1;padding:12px 18px;background:linear-gradient(135deg,#f59e0b,#d97706);color:white;border:none;border-radius:9px;font-weight:700;font-size:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all 0.2s;min-width:120px;"
                                onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 16px rgba(245,158,11,.4)'"
                                onmouseout="this.style.transform='';this.style.boxShadow=''">
                            <i class="fas fa-edit"></i> Minta Revisi
                        </button>
                    </div>
                </form>
            </div>
            @endif

        </div>
        {{-- END Right Column --}}

    </div>
    {{-- END Main Grid --}}

</div>

<script>
function confirmApproval(event) {
    var val = document.getElementById('decision').value;
    if (!val) { event.preventDefault(); alert('Silakan pilih keputusan terlebih dahulu!'); return false; }
    var msg = val === 'approved' ? 'Apakah Anda yakin ingin MENYETUJUI pengajuan ini?' : 'Apakah Anda yakin ingin MENOLAK pengajuan ini?';
    return confirm(msg);
}

// ── Modal Revisi ──────────────────────────────────────────
function openRevisionModal() {
    document.getElementById('revisionModal').style.display = 'flex';
    setTimeout(function() { document.getElementById('revision_notes').focus(); }, 120);
    highlightTarget();
    updateContextBox();
}
function closeRevisionModal() {
    document.getElementById('revisionModal').style.display = 'none';
}
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeRevisionModal(); });

function updateCharCount(el) {
    var count = document.getElementById('revCharCount');
    if (count) count.textContent = el.value.length + ' / 2000';
    var err = document.getElementById('revisionError');
    if (err && el.value.length >= 10) err.style.display = 'none';
}

function validateRevision() {
    var notes  = document.getElementById('revision_notes').value.trim();
    var target = document.querySelector('input[name="revision_target"]:checked');
    var err    = document.getElementById('revisionError');
    if (!target) { alert('Pilih tujuan revisi terlebih dahulu.'); return false; }
    if (notes.length < 10) {
        if (err) err.style.display = 'block';
        document.getElementById('revision_notes').focus();
        return false;
    }
    var targetLabel = target.value === 'finance'
        ? 'Tim Finance (kembali ke Finance Review)'
        : 'Staff Pengaju (kembali ke tahap awal, lalu Finance Review ulang)';
    return confirm('Kirim permintaan revisi ke ' + targetLabel + '?\n\nPengajuan akan dikembalikan untuk diperbaiki.');
}

function highlightTarget() {
    var staffLabel   = document.getElementById('targetStaffLabel');
    var financeLabel = document.getElementById('targetFinanceLabel');
    var staffRadio   = document.querySelector('input[name="revision_target"][value="staff"]');
    if (!staffLabel || !financeLabel) return;
    if (staffRadio && staffRadio.checked) {
        staffLabel.style.borderColor   = '#f59e0b'; staffLabel.style.background   = '#fffbeb'; staffLabel.style.boxShadow   = '0 0 0 3px rgba(245,158,11,0.15)';
        financeLabel.style.borderColor = '#ffe0ee'; financeLabel.style.background = 'white';   financeLabel.style.boxShadow = 'none';
    } else {
        financeLabel.style.borderColor = '#ff6fab'; financeLabel.style.background = '#fff0f6'; financeLabel.style.boxShadow = '0 0 0 3px rgba(240,25,125,0.15)';
        staffLabel.style.borderColor   = '#ffe0ee'; staffLabel.style.background   = 'white';   staffLabel.style.boxShadow   = 'none';
    }
    updateContextBox();
}

function updateContextBox() {
    var staffRadio = document.querySelector('input[name="revision_target"][value="staff"]');
    var isStaff    = staffRadio && staffRadio.checked;
    var boxStaff   = document.getElementById('ctxStaff');
    var boxFinance = document.getElementById('ctxFinance');
    if (boxStaff)   boxStaff.style.display   = isStaff ? 'flex' : 'none';
    if (boxFinance) boxFinance.style.display  = isStaff ? 'none' : 'flex';
}

document.addEventListener('DOMContentLoaded', function() { highlightTarget(); updateContextBox(); });
</script>

{{-- ══════════════════════════════════════════════════════
     MODAL: Minta Revisi — Targeting Revision
     ══════════════════════════════════════════════════════ --}}
<div id="revisionModal"
     style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.65);z-index:99999;align-items:center;justify-content:center;padding:16px;box-sizing:border-box;"
     onclick="if(event.target===this)closeRevisionModal()">
    <div style="background:white;border-radius:18px;width:100%;max-width:580px;max-height:92vh;overflow-y:auto;box-shadow:0 24px 80px rgba(0,0,0,0.35);">

        {{-- Header --}}
        <div style="background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);padding:22px 26px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:5;">
            <div style="display:flex;align-items:center;gap:12px;color:white;">
                <div style="width:42px;height:42px;background:rgba(255,255,255,0.2);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;"><i class="fas fa-edit"></i></div>
                <div>
                    <div style="font-weight:800;font-size:17px;">Minta Revisi</div>
                    <div style="font-size:12px;opacity:0.85;">Tentukan tujuan & catatan perbaikan yang diperlukan</div>
                </div>
            </div>
            <button onclick="closeRevisionModal()" style="background:rgba(255,255,255,0.2);border:none;color:white;width:34px;height:34px;border-radius:50%;cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center;transition:background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.35)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">×</button>
        </div>

        <form action="{{ route('manager.approvals.revision', $request->id) }}" method="POST">
            @csrf
            <div style="padding:26px;">

                {{-- 1. Tujuan Revisi --}}
                <div style="margin-bottom:22px;">
                    <label style="display:block;font-weight:700;font-size:13px;color:var(--text-primary);margin-bottom:10px;">
                        <i class="fas fa-crosshairs" style="color:#f59e0b;margin-right:5px;"></i>
                        Tujuan Revisi <span style="color:#ef4444;">*</span>
                    </label>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

                        {{-- Finance --}}
                        <label id="targetFinanceLabel" style="display:flex;flex-direction:column;gap:8px;padding:16px;border:2px solid var(--pink-100);border-radius:12px;cursor:pointer;transition:all 0.2s;background:white;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <input type="radio" name="revision_target" value="finance" style="accent-color:#ff6fab;width:16px;height:16px;flex-shrink:0;" onchange="highlightTarget()">
                                <div style="width:34px;height:34px;background:var(--pink-100);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-calculator" style="color:var(--pink-500);font-size:14px;"></i></div>
                                <div>
                                    <div style="font-weight:700;font-size:13px;color:var(--text-primary);">Finance</div>
                                    <div style="font-size:11px;color:var(--text-muted);">ROI & Akuntansi</div>
                                </div>
                            </div>
                            <div style="font-size:11px;color:var(--text-muted);line-height:1.5;padding-left:26px;">
                                Kembali ke <strong>Finance Review</strong>.<br>Data awal Staff tidak berubah.
                            </div>
                        </label>

                        {{-- Staff --}}
                        <label id="targetStaffLabel" style="display:flex;flex-direction:column;gap:8px;padding:16px;border:2px solid #f59e0b;border-radius:12px;cursor:pointer;transition:all 0.2s;background:#fffbeb;box-shadow:0 0 0 3px rgba(245,158,11,0.15);">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <input type="radio" name="revision_target" value="staff" checked style="accent-color:#f59e0b;width:16px;height:16px;flex-shrink:0;" onchange="highlightTarget()">
                                <div style="width:34px;height:34px;background:#fef3c7;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-user-edit" style="color:#d97706;font-size:14px;"></i></div>
                                <div>
                                    <div style="font-weight:700;font-size:13px;color:var(--text-primary);">Staff</div>
                                    <div style="font-size:11px;color:var(--text-muted);">Spesifikasi & Harga</div>
                                </div>
                            </div>
                            <div style="font-size:11px;color:var(--text-muted);line-height:1.5;padding-left:26px;">
                                Kembali ke <strong>tahap awal</strong>.<br>Setelah update → Finance Review ulang.
                            </div>
                        </label>
                    </div>

                    {{-- Context: Staff --}}
                    <div id="ctxStaff" style="display:flex;gap:10px;align-items:flex-start;background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:12px 14px;margin-top:12px;font-size:12px;color:#92400e;">
                        <i class="fas fa-route" style="margin-top:1px;flex-shrink:0;"></i>
                        <div><strong>Alur setelah revisi Staff:</strong> Staff edit pengajuan → Status kembali ke <em>Submitted</em> → Finance Review ulang → Manager Review kembali.</div>
                    </div>
                    {{-- Context: Finance --}}
                    <div id="ctxFinance" style="display:none;gap:10px;align-items:flex-start;background:var(--bg-card);border:1px solid var(--pink-200);border-radius:10px;padding:12px 14px;margin-top:12px;font-size:12px;color:var(--pink-500);">
                        <i class="fas fa-route" style="margin-top:1px;flex-shrink:0;"></i>
                        <div><strong>Alur setelah revisi Finance:</strong> Finance perbarui analisis ROI/COA → Status kembali ke <em>Manager Review</em> secara otomatis.</div>
                    </div>
                </div>

                {{-- 2. Catatan Revisi --}}
                <div style="margin-bottom:20px;">
                    <label style="display:block;font-weight:700;font-size:13px;color:var(--text-primary);margin-bottom:7px;">
                        <i class="fas fa-comment-alt" style="color:#f59e0b;margin-right:5px;"></i>
                        Catatan Revisi <span style="color:#ef4444;">*</span>
                        <span style="font-weight:400;color:var(--text-muted);font-size:12px;"> — wajib diisi, min. 10 karakter</span>
                    </label>
                    <textarea id="revision_notes" name="revision_notes" required minlength="10" maxlength="2000" rows="5"
                              style="width:100%;padding:12px 14px;border:2px solid var(--pink-100);border-radius:10px;font-size:14px;font-family:inherit;resize:vertical;transition:all 0.2s;box-sizing:border-box;line-height:1.6;"
                              onfocus="this.style.borderColor='#f59e0b';this.style.boxShadow='0 0 0 3px rgba(245,158,11,0.15)'"
                              onblur="this.style.borderColor='#ffe0ee';this.style.boxShadow='none'"
                              oninput="updateCharCount(this)"
                              placeholder="Jelaskan secara spesifik apa yang perlu diperbaiki.&#10;&#10;Contoh: &quot;Tolong cari pembanding vendor lain yang lebih murah agar ROI bisa naik ke 20%.&quot;"></textarea>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:5px;">
                        <span id="revisionError" style="font-size:12px;color:#ef4444;display:none;"><i class="fas fa-exclamation-circle"></i> Catatan revisi wajib diisi (min. 10 karakter)</span>
                        <span style="font-size:11px;color:var(--text-muted);margin-left:auto;" id="revCharCount">0 / 2000</span>
                    </div>
                </div>

                {{-- 3. Checklist Bagian yang Salah --}}
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:12px;padding:16px 18px;">
                    <div style="font-weight:700;font-size:13px;color:var(--text-primary);margin-bottom:12px;display:flex;align-items:center;gap:7px;">
                        <i class="fas fa-tasks" style="color:var(--text-muted);"></i>
                        Bagian yang Perlu Diperbaiki
                        <span style="font-weight:400;color:var(--text-muted);font-size:11px;">(opsional)</span>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                        @php
                            $checkItems = [
                                'roi'         => ['icon'=>'fa-percentage',   'label'=>'Perhitungan ROI',       'color'=>'#f0197d'],
                                'payback'     => ['icon'=>'fa-clock',        'label'=>'Payback Period',        'color'=>'#f0197d'],
                                'harga'       => ['icon'=>'fa-tag',          'label'=>'Harga Unit',            'color'=>'#059669'],
                                'spesifikasi' => ['icon'=>'fa-list-ul',      'label'=>'Spesifikasi Barang',    'color'=>'#d97706'],
                                'dokumen'     => ['icon'=>'fa-file-alt',     'label'=>'Dokumen Pendukung',     'color'=>'#dc2626'],
                                'coa'         => ['icon'=>'fa-book-open',    'label'=>'Akun COA / Jurnal',     'color'=>'#0891b2'],
                                'vendor'      => ['icon'=>'fa-store',        'label'=>'Data Vendor',           'color'=>'#f0197d'],
                                'justifikasi' => ['icon'=>'fa-comment-dots', 'label'=>'Justifikasi Pengajuan', 'color'=>'#a85677'],
                            ];
                        @endphp
                        @foreach($checkItems as $key => $item)
                        <label style="display:flex;align-items:center;gap:8px;padding:8px 10px;border:1px solid var(--border);border-radius:8px;cursor:pointer;transition:background 0.15s;font-size:13px;color:var(--text-primary);background:white;"
                               onmouseover="this.style.background='#fff8fb'" onmouseout="this.style.background='white'">
                            <input type="checkbox" name="revision_items[]" value="{{ $key }}" style="accent-color:{{ $item['color'] }};width:15px;height:15px;flex-shrink:0;">
                            <i class="fas {{ $item['icon'] }}" style="color:{{ $item['color'] }};font-size:12px;width:14px;text-align:center;flex-shrink:0;"></i>
                            {{ $item['label'] }}
                        </label>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- Footer --}}
            <div style="padding:16px 26px;border-top:1px solid var(--pink-50);display:flex;gap:10px;justify-content:flex-end;background:var(--bg-card);position:sticky;bottom:0;">
                <button type="button" onclick="closeRevisionModal()"
                        style="padding:11px 22px;background:var(--bg-card);color:var(--text-secondary);border:2px solid var(--pink-100);border-radius:9px;font-weight:600;cursor:pointer;font-size:14px;transition:all 0.2s;"
                        onmouseover="this.style.background='#ffe0ee'" onmouseout="this.style.background='#fff0f6'">
                    Batal
                </button>
                <button type="submit" onclick="return validateRevision()"
                        style="padding:11px 24px;background:linear-gradient(135deg,#f59e0b,#d97706);color:white;border:none;border-radius:9px;font-weight:700;cursor:pointer;font-size:14px;display:flex;align-items:center;gap:8px;transition:all 0.2s;"
                        onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(245,158,11,0.45)'"
                        onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <i class="fas fa-paper-plane"></i> Kirim Permintaan Revisi
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
