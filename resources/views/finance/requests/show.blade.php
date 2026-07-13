@extends('layouts.app')

@section('title', 'Detail Pengajuan - Finance')

@section('page-title', 'Detail Pengajuan Aset')

@section('styles')
<style>
    /* ─── Base / Breadcrumb ─────────────────────────────── */
    .breadcrumb {
        background-color: transparent;
        padding: 0;
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
        align-items: center;
        font-size: 14px;
    }
    .breadcrumb-item { color: var(--text-muted); }
    .breadcrumb-item a { color: var(--primary-color); text-decoration: none; transition: color 0.2s ease; }
    .breadcrumb-item a:hover { color: var(--secondary-color); }
    .breadcrumb-item.active { color: var(--text-dark); font-weight: 500; }
    .breadcrumb-item + .breadcrumb-item::before { content: '/'; margin-right: 10px; color: var(--pink-200); }

    /* ─── Layout ──────────────────────────────────────────── */
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 20px;
    }

    /* ─── Cards ───────────────────────────────────────────── */
    .detail-card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .detail-card-header {
        padding: 16px 22px;
        border-bottom: 1px solid var(--border);
        background-color: var(--bg-card);
    }
    .detail-card-header h5 {
        margin: 0;
        font-weight: 700;
        font-size: 14px;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .detail-card-body { padding: 22px; }

    /* ─── Info Table ──────────────────────────────────────── */
    .info-table { width: 100%; }
    .info-table tr { border-bottom: 1px solid var(--border-light); }
    .info-table tr:last-child { border-bottom: none; }
    .info-table th { padding: 12px 0; font-weight: 600; color: var(--text-secondary); width: 220px; vertical-align: top; }
    .info-table td { padding: 12px 0; color: var(--text-dark); }

    /* ─── Status Badges ───────────────────────────────────── */
    .status-badge {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 20px; border-radius: 20px;
        font-size: 14px; font-weight: 600;
    }
    .badge-secondary { background: var(--bg-card); color: var(--text-secondary); }
    .badge-warning   { background: #fef3c7; color: #92400e; }
    .badge-info      { background: var(--bg-page); color: var(--pink-600); }
    .badge-success   { background: #d1fae5; color: #065f46; }
    .badge-danger    { background: #fee2e2; color: #991b1b; }
    .badge-cyan      { background: #cffafe; color: #155e75; }
    .badge-green     { background: #dcfce7; color: #14532d; }

    /* ─── Action Card ─────────────────────────────────────── */
    .action-card {
        background: var(--bg-card);
        color: var(--text-primary);
        border-radius: var(--r-lg);
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
    }
    .action-card h5 {
        margin: 0 0 16px 0;
        display: flex; align-items: center; gap: 10px;
        font-size: 14px; font-weight: 700; color: var(--text-primary);
    }
    .action-card h5 i { color: var(--text-secondary); }

    .btn-analyze-main {
        background: var(--pink-600);
        color: white;
        border: none; padding: 12px 20px; border-radius: var(--r-md);
        font-weight: 700; width: 100%; cursor: pointer;
        transition: all 0.2s ease;
        display: flex; align-items: center; justify-content: center; gap: 10px;
        font-size: 13.5px; margin-bottom: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .btn-analyze-main:disabled {
        background: var(--bg-page);
        color: var(--text-muted);
        cursor: not-allowed;
        border: 1px solid var(--border);
    }
    .btn-analyze-main:not(:disabled):hover {
        background: var(--pink-700);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(200,0,94,.25);
    }

    .btn-back {
        background: transparent; color: var(--text-secondary);
        border: 1px solid var(--border); padding: 9px 18px;
        border-radius: var(--r-md); font-weight: 500; text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
        transition: all 0.2s ease; font-size: 13px;
    }
    .btn-back:hover { background: var(--bg-page); color: var(--text-primary); border-color: var(--border); }

    /* ─── Lock Notice ─────────────────────────────────────── */
    .lock-notice {
        background: var(--bg-page);
        border: 1px solid var(--border);
        border-radius: var(--r-md); padding: 10px 14px; margin-top: 8px;
        font-size: 12px; display: flex; align-items: center; gap: 8px;
        color: var(--text-muted);
        transition: all 0.2s ease;
    }
    .lock-notice.hidden { display: none; }
    .lock-progress { display: flex; gap: 6px; margin-top: 8px; }
    .lock-dot {
        height: 4px; flex: 1; border-radius: 3px;
        background: var(--border);
        transition: background 0.4s ease;
    }
    .lock-dot.filled { background: var(--pink-600); }

    /* ─── Sidebar Calculator Card ─────────────────────────── */
    .qc-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        margin-bottom: 16px; overflow: hidden;
    }
    .qc-card-header {
        padding: 14px 18px; font-weight: 700; font-size: 13px;
        display: flex; align-items: center; gap: 8px;
        border-bottom: 1px solid var(--border);
        background: var(--bg-card); color: var(--text-primary);
    }
    .qc-btn {
        width: 100%; padding: 14px 16px;
        border: none; border-radius: 0;
        font-size: 14px; font-weight: 700; cursor: pointer;
        display: flex; align-items: center; gap: 12px;
        transition: all 0.2s; text-align: left;
        border-bottom: 1px solid var(--border-light); background: var(--bg-card);
    }
    .qc-btn:last-child { border-bottom: none; }
    .qc-btn .qc-icon {
        width: 40px; height: 40px; border-radius: var(--r-md);
        display: flex; align-items: center; justify-content: center;
        font-size: 17px; flex-shrink: 0;
    }
    .qc-btn .qc-text { flex: 1; text-align: left; }
    .qc-btn .qc-text .qc-title { display: block; font-size: 14px; font-weight: 700; }
    .qc-btn .qc-text .qc-sub   { display: block; font-size: 11px; font-weight: 400; margin-top: 2px; }
    .qc-btn .qc-text .qc-live  { display: none; font-size: 12px; font-weight: 700; margin-top: 4px; }
    .qc-badge {
        font-size: 11px; font-weight: 700; padding: 4px 10px;
        border-radius: 20px; flex-shrink: 0; white-space: nowrap; transition: all 0.3s ease;
    }
    .qc-badge.pending   { background: var(--bg-card); color: var(--text-muted); }
    .qc-badge.done-roi  { background: var(--bg-page); color: var(--text-secondary); }
    .qc-badge.done-pbp  { background: var(--bg-page); color: var(--pink-600); }
    .qc-badge.done-bcr  { background: #cffafe; color: #155e75; }
    .qc-badge.done-good { background: #d1fae5; color: #065f46; }
    .qc-badge.done-bad  { background: #fee2e2; color: #991b1b; }
    .qc-btn-roi { color: var(--pink-600); }
    .qc-btn-roi .qc-icon { background: var(--bg-card); color: var(--pink-600); }
    .qc-btn-roi:hover { background: var(--bg-page); }
    .qc-btn-pbp { color: var(--pink-600); }
    .qc-btn-pbp .qc-icon { background: var(--bg-card); color: var(--pink-700); }
    .qc-btn-pbp:hover { background: var(--bg-page); }
    .qc-btn-bcr { color: #0369a1; }
    .qc-btn-bcr .qc-icon { background: #e0f2fe; color: #0284c7; }
    .qc-btn-bcr:hover { background: #f0f9ff; }
    
    /* Disabled state untuk button tanpa CBA */
    .qc-btn[data-cba-exists="0"] {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .qc-btn[data-cba-exists="0"]:hover {
        background: var(--bg-card);
    }

    /* ─── Live Result Card ─────────────────────────────────── */
    .live-result-card {
        background: var(--bg-card); border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
        margin-bottom: 16px; overflow: hidden;
        border: 1px solid var(--border);
        display: none;
    }
    .live-result-card.visible { display: block; }
    .live-result-header {
        padding: 12px 18px; font-weight: 700; font-size: 13px;
        display: flex; align-items: center; gap: 8px;
        border-bottom: 1px solid var(--border);
        background: var(--bg-card); color: var(--text-primary);
    }
    .live-result-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 18px; font-size: 13px;
        border-bottom: 1px solid var(--border-light);
    }
    .live-result-row:last-child { border-bottom: none; }
    .lr-key { color: var(--text-muted); font-weight: 500; }
    .lr-val { font-weight: 700; color: var(--text-primary); }
    .live-pill {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 10px; border-radius: 20px;
        font-size: 11px; font-weight: 700;
    }
    .live-pill.green  { background:#d1fae5; color:#065f46; }
    .live-pill.red    { background:#fee2e2; color:#991b1b; }
    .live-pill.purple { background:var(--bg-page); color:var(--pink-600); }
    .live-pill.cyan   { background:#cffafe; color:#155e75; }

    /* ─── DAI live rows ───────────────────────────────────── */
    @keyframes flashUpdate {
        0%   { background: #fef9c3; }
        100% { background: transparent; }
    }
    .flash-anim { animation: flashUpdate 1s ease; }

    /* ─── Mini Modal ──────────────────────────────────────── */
    .mini-modal-overlay {
        display: none; position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.55); z-index: 10000;
        align-items: center; justify-content: center;
        padding: 16px; box-sizing: border-box;
    }
    .mini-modal-overlay.active { display: flex; }
    .mini-modal {
        background: var(--bg-card); border-radius: var(--r-lg);
        width: 100%; max-width: 560px;
        max-height: 90vh; overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.25);
    }
    .mini-modal-header {
        padding: 16px 20px; border-radius: var(--r-lg) var(--r-lg) 0 0;
        display: flex; justify-content: space-between; align-items: center;
        position: sticky; top: 0; z-index: 5;
        border-bottom: 1px solid var(--border);
    }
    .mini-modal-header.blue   { background: var(--bg-card); color: var(--text-primary); }
    .mini-modal-header.purple { background: var(--bg-card); color: var(--text-primary); }
    .mini-modal-header.cyan   { background: var(--bg-card); color: var(--text-primary); }
    .mini-modal-header h5 { margin:0; font-size:15px; font-weight:700; display:flex; align-items:center; gap:8px; }
    .mini-modal-body { padding: 22px; }
    .mini-modal-footer {
        padding: 14px 20px; border-top: 1px solid var(--border);
        display: flex; justify-content: flex-end; gap: 10px;
    }

    /* ─── Main Review Modal ───────────────────────────────── */
    .modal-overlay {
        display: none; position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.55); z-index: 9999;
        align-items: center; justify-content: center;
        padding: 16px; box-sizing: border-box;
    }
    .modal-overlay.active { display: flex; }
    .modal-content {
        background: var(--bg-card); border-radius: var(--r-lg);
        width: 100%; max-width: 820px;
        max-height: 92vh; overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.25);
    }
    .modal-header {
        background: var(--bg-card);
        color: var(--text-primary);
        padding: 16px 22px;
        border-radius: var(--r-lg) var(--r-lg) 0 0;
        display: flex; justify-content: space-between; align-items: center;
        position: sticky; top: 0; z-index: 10;
        border-bottom: 1px solid var(--border);
    }
    .modal-header h5 { margin: 0; display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 700; }

    /* Step Bar */
    .step-bar {
        display: flex; align-items: center;
        padding: 14px 22px; background: var(--bg-card);
        border-bottom: 1px solid var(--border);
    }
    .step-item { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: var(--text-muted); }
    .step-item.active { color: var(--pink-600); }
    .step-item.done   { color: #10b981; }
    .step-num {
        width: 24px; height: 24px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700;
        background: var(--bg-page); color: var(--text-muted);
        border: 1px solid var(--border); flex-shrink: 0;
    }
    .step-item.active .step-num { background: var(--pink-600); color: white; border-color: var(--pink-600); }
    .step-item.done   .step-num { background: #10b981; color: white; border-color: #10b981; }
    .step-divider { flex: 1; height: 1px; background: var(--border); margin: 0 10px; }
    .step-divider.done { background: #10b981; }

    .btn-close {
        background: var(--bg-page); border: 1px solid var(--border); color: var(--text-secondary);
        font-size: 16px; cursor: pointer;
        width: 30px; height: 30px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        transition: background 0.15s;
    }
    .btn-close:hover { background: var(--border); color: var(--text-primary); }

    /* Step Panels */
    .step-panel { display: none; }
    .step-panel.active { display: block; }
    .modal-body { padding: 24px 25px; }

    /* Form */
    .form-group { margin-bottom: 18px; }
    .form-label { display: block; font-weight: 600; margin-bottom: 7px; color: var(--text-primary); font-size: 14px; }
    .form-select, .form-textarea, .form-input-modal {
        width: 100%; padding: 9px 13px;
        border: 1.5px solid var(--border); border-radius: var(--r-md);
        font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px;
        transition: border-color 0.15s; box-sizing: border-box;
        color: var(--text-primary); background: var(--bg-card);
    }
    .form-select:focus, .form-textarea:focus, .form-input-modal:focus {
        outline: none; border-color: var(--text-secondary);
        box-shadow: 0 0 0 3px rgba(240,25,125,0.08);
    }
    .form-textarea { resize: vertical; min-height: 90px; }
    .input-rp { position: relative; }
    .input-rp span {
        position: absolute; left: 12px; top: 50%;
        transform: translateY(-50%); color: var(--text-muted);
        font-weight: 600; font-size: 13px; pointer-events: none;
    }
    .input-rp input { padding-left: 40px; }

    /* Breakdown */
    .breakdown-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 9px 14px; font-size: 13px;
        border-bottom: 1px solid var(--border-light);
    }
    .breakdown-row:last-child { border-bottom: none; }
    .breakdown-row .bk-key { color: var(--text-muted); }
    .breakdown-row .bk-val { font-weight: 700; color: var(--text-primary); }
    .breakdown-row.total-row { background: var(--bg-card); }
    .breakdown-row.total-row .bk-key { color: var(--text-secondary); font-weight: 700; }
    .breakdown-row.total-row .bk-val { color: var(--text-secondary); font-size: 14px; }

    /* Payback Table */
    .payback-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .payback-table th { background: var(--bg-card); padding: 8px 10px; text-align: left; font-weight: 700; color: var(--text-secondary); border-bottom: 1px solid var(--border); }
    .payback-table td { padding: 7px 10px; border-bottom: 1px solid var(--border-light); }
    .payback-table tr.breakeven-row { background: #fef9c3; font-weight: 700; }
    .payback-table tr.recovered-row { background: var(--bg-card); }

    /* ROI Result inside modal */
    .roi-result-box {
        border-radius: var(--r-lg); overflow: hidden;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    }
    .roi-result-header {
        padding: 28px 24px; text-align: center; color: white;
        transition: background 0.4s ease;
    }
    .roi-result-tag  { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:1.5px; opacity:.75; margin-bottom:8px; }
    .roi-result-pct  { font-size:64px; font-weight:900; line-height:1; letter-spacing:-2px; text-shadow:0 2px 8px rgba(0,0,0,0.2); }
    .roi-result-verdict {
        margin-top:10px; display:inline-flex; align-items:center; gap:6px;
        background:rgba(255,255,255,0.15); padding:6px 16px; border-radius:20px;
        font-size:13px; font-weight:700; color:white;
    }
    .roi-result-sub { font-size:12px; color:rgba(255,255,255,0.65); margin-top:8px; }

    /* ROI Conclusion */
    .roi-conclusion {
        border-radius: var(--r-md); padding: 14px 18px;
        display: flex; align-items: center; gap: 12px;
        font-weight: 700; font-size: 14px; margin-bottom: 18px;
    }
    .roi-conclusion.layak { background:#d1fae5; color:#065f46; border:2px solid #6ee7b7; }
    .roi-conclusion.tolak { background:#fee2e2; color:#991b1b; border:2px solid #fca5a5; }
    .roi-conclusion i { font-size: 22px; }

    /* Buttons */
    .btn-calc {
        width: 100%; padding: 11px;
        border: none; border-radius: var(--r-md);
        font-size: 13.5px; font-weight: 700; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: all 0.2s; margin-bottom: 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .btn-calc:hover { transform: translateY(-1px); }
    .btn-calc:disabled { opacity: 0.5; cursor: not-allowed; transform: none !important; box-shadow: none !important; }
    .btn-calc.blue   { background: var(--pink-600); color: white; }
    .btn-calc.blue:hover:not(:disabled)   { background: var(--pink-700); box-shadow: 0 4px 12px rgba(200,0,94,.25); }
    .btn-calc.purple { background: var(--pink-600); color: white; }
    .btn-calc.purple:hover:not(:disabled) { background: var(--pink-700); box-shadow: 0 4px 12px rgba(200,0,94,.25); }

    .btn-next-step {
        width: 100%; padding: 12px;
        background: var(--pink-600);
        color: white; border: none; border-radius: var(--r-md);
        font-size: 14px; font-weight: 700; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: all 0.2s; font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .btn-next-step:hover { background: var(--pink-700); transform: translateY(-1px); }

    /* Decision options */
    .decision-roi-summary {
        background: var(--bg-page); border: 1px solid var(--border);
        border-radius: var(--r-md); padding: 14px 16px; margin-bottom: 16px;
        display: flex; align-items: center; gap: 14px;
    }
    .decision-roi-summary.bad { background:#fff1f2; border-color:#fecdd3; }
    .decision-option {
        border: 1.5px solid var(--border); border-radius: var(--r-md);
        padding: 13px 15px; margin-bottom: 10px; cursor: pointer;
        transition: all 0.2s; display: flex; align-items: center; gap: 12px;
    }
    .decision-option:hover { border-color: var(--text-muted); background: var(--bg-page); }
    .decision-option.selected-accept { border-color: var(--text-secondary); background: var(--bg-card); }
    .decision-option.selected-reject { border-color: #ef4444; background: #fff1f2; }
    .decision-option input[type=radio] { display: none; }
    .decision-icon { width:38px; height:38px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:17px; flex-shrink:0; }
    .icon-accept { background: #ecfdf5; color: #059669; }
    .icon-reject { background: #fee2e2; color: #991b1b; }

    /* Modal Footer */
    .modal-footer {
        padding: 16px 22px; border-top: 1px solid var(--border);
        display: flex; gap: 10px; justify-content: space-between; align-items: center;
    }
    .btn-secondary {
        background: var(--bg-card); color: var(--text-secondary);
        border: 1px solid var(--border); padding: 9px 18px;
        border-radius: var(--r-md); font-weight: 600; cursor: pointer;
        transition: all 0.15s; display: flex; align-items: center; gap: 6px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .btn-secondary:hover { background: var(--bg-page); color: var(--text-primary); }
    .btn-submit {
        background: var(--pink-600); color: white;
        border: none; padding: 9px 22px; border-radius: var(--r-md);
        font-weight: 600; cursor: pointer;
        display: flex; align-items: center; gap: 8px;
        transition: background 0.15s; font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .btn-submit:hover:not(:disabled) { 
        background: var(--pink-700); 
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(240,25,125,0.3);
    }
    .btn-submit:disabled { 
        background: var(--text-muted); 
        cursor: not-allowed; 
        opacity: 0.6;
    }
    .btn-submit:not(:disabled) {
        cursor: pointer !important;
    }

    /* Toggle table button */
    .rmc-detail-toggle {
        width: 100%; padding: 8px 14px;
        border: 1px solid var(--border); border-radius: var(--r-md);
        font-size: 13px; font-weight: 600; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 7px;
        transition: all 0.15s; background: var(--bg-card);
        color: var(--text-secondary); font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .rmc-detail-toggle:hover { background: var(--bg-page); color: var(--text-primary); }
    .rmc-detail-toggle.purple{ border-color: var(--border); color: var(--pink-600); }
    .rmc-detail-toggle.purple:hover{ background: var(--bg-card); }
    .rmc-detail-panel { display: none; margin-top: 10px; border-radius: var(--r-md); overflow: hidden; border: 1px solid var(--border); }
    .rmc-detail-panel.open { display: block; }

    /* Rumus info box */
    .formula-box {
        background: #ffffff; border: 1px solid var(--border);
        border-radius: var(--r-lg); padding: 16px 18px; margin-bottom: 20px;
    }
    .formula-box-title {
        font-size: 12px; font-weight: 700; color: var(--text-secondary);
        text-transform: uppercase; letter-spacing: .4px; margin-bottom: 12px;
    }
    .formula-line {
        font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Plus Jakarta Sans", sans-serif;
        font-size: 14px; font-weight: 500; color: var(--text-primary);
        line-height: 1.8; margin-bottom: 8px;
    }

    /* BCR Interpretation */
    .bcr-interp {
        border-radius: var(--r-md); padding: 12px 16px; margin-top: 12px;
        display: flex; align-items: flex-start; gap: 10px;
        font-size: 13px; font-weight: 600;
    }
    .bcr-interp.great  { background: #d1fae5; color: #065f46; border: 1.5px solid #6ee7b7; }
    .bcr-interp.good   { background: var(--bg-card); color: var(--text-secondary); border: 1.5px solid var(--border); }
    .bcr-interp.break  { background: #fef3c7; color: #92400e; border: 1.5px solid #fde68a; }
    .bcr-interp.bad    { background: #fee2e2; color: #991b1b; border: 1.5px solid #fca5a5; }
    .bcr-interp i      { font-size: 20px; flex-shrink: 0; margin-top: 1px; }

    /* Responsive */
    @media (max-width: 992px) {
        .detail-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .info-table th { width: 100%; display: block; }
        .info-table td { display: block; padding-top: 0; }
    }
</style>
@endsection

@section('content')
@if($request->investmentReport)
    @php
        $invR       = $request->estimated_price * $request->quantity;
        $annualBenRaw = (float) $request->investmentReport->annual_cashflow;
        $lifeR      = (int) $request->investmentReport->economic_life;
        $annualBenR = $annualBenRaw;
        $totalBenR  = $annualBenR * $lifeR;
        $cbaR       = $request->cost_breakdown ?? [];
        $annualOpR  = 0.0;
        $totalCostR = $cbaR['total_investasi'] ?? $cbaR['total_biaya'] ?? 0;
        if (!$totalCostR) {
            $isCloud = str_contains(strtolower($request->category->name ?? ''), 'cloud');
            if ($isCloud) {
                $cbaCloudCostComponents = ((float)($cbaR['biaya_langganan_bulanan'] ?? 0) * 12)
                    + (float)($cbaR['biaya_setup_cloud'] ?? 0)
                    + (float)($cbaR['biaya_support_tahunan'] ?? 0);
                $totalCostR = $cbaCloudCostComponents * $lifeR;
            } else {
                $totalCostR = (float)($cbaR['biaya_pengiriman'] ?? 0)
                    + (float)($cbaR['biaya_setup'] ?? 0)
                    + (float)($cbaR['biaya_upgrade_awal'] ?? 0);
            }
            $totalCostR += $invR;
        }

        // LOAD DIRECTLY FROM SAVED POP-UP CALCULATION (INVESTMENT REPORT)
        $roiTotalR  = (float) $request->investmentReport->roi;
        $roiR       = $roiTotalR;
        $roiTahunanR = (float) $request->investmentReport->roi_tahunan;
        $paybackR   = (float) $request->investmentReport->payback_period;
        
        $pbpYr      = (int) floor($paybackR);
        $pbpMo      = (int) round(($paybackR - $pbpYr) * 12);
        if ($pbpMo >= 12) { $pbpYr++; $pbpMo = 0; }
        
        if ($pbpYr === 0 && $pbpMo === 0) {
            $paybackLbl = '0 Bulan';
        } elseif ($pbpYr === 0) {
            $paybackLbl = $pbpMo . ' Bulan';
        } elseif ($pbpMo === 0) {
            $paybackLbl = $pbpYr . ' Tahun';
        } else {
            $paybackLbl = $pbpYr . ' Tahun ' . $pbpMo . ' Bulan';
        }

        if (!empty($cbaR['bcr']) && (float) $cbaR['bcr'] > 0) {
            $bcrR   = (float) $cbaR['bcr'];
        } else {
            $bcrR   = $invR > 0 ? $totalBenR / $invR : 0;
        }
    @endphp
@else
    @php
        $totalCostR = 0;
        $roiR = 0;
        $roiTotalR = 0;
        $paybackLbl = '—';
        $bcrR = 0;
    @endphp
@endif
{{-- ── Breadcrumb ── --}}
<nav class="breadcrumb">
    <div class="breadcrumb-item"><a href="{{ route('finance.dashboard') }}">Dashboard</a></div>
    <div class="breadcrumb-item"><a href="{{ route('finance.requests.index') }}">Review Pengajuan</a></div>
    <div class="breadcrumb-item active">Detail</div>
</nav>

{{-- ── Page Header ── --}}
<div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:30px;">
    <div>
        <h3 style="font-weight:700;margin-bottom:5px;">Detail Pengajuan Aset</h3>
        <p style="color:var(--text-muted);margin:0;font-family:"Courier New',monospace;">{{ $request->request_code }}</p>
    </div>
    <div style="display:flex;gap:10px;align-items:center;">
        <a href="{{ route('finance.requests.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('finance.requests.index') }}"
           style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));color:white;border-radius:8px;font-weight:600;font-size:14px;text-decoration:none;transition:all 0.2s;"
           onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 12px rgba(200,0,94,0.35)'"
           onmouseout="this.style.transform='';this.style.boxShadow=''">
            <i class="fas fa-check-circle"></i> Selesai
        </a>
    </div>
</div>

<div class="detail-grid">

{{-- ══════════════════ LEFT COLUMN ══════════════════ --}}
<div>

    {{-- Status Badge --}}
    <div class="detail-card">
        <div class="detail-card-body">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <h5 style="margin:0;font-weight:600;">Status Pengajuan</h5>
                <span class="status-badge {{ $request->getStatusBadgeClass() }}">
                    <i class="fas {{ $request->getStatusIcon() }}"></i>
                    {{ $request->getStatusLabel() }}
                </span>
            </div>
        </div>
    </div>

    {{-- Asset Information --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h5><i class="fas fa-box" style="color:var(--info-color);"></i> Informasi Aset</h5>
        </div>
        <div class="detail-card-body">
            <table class="info-table">
                <tr>
                    <th>Nama Aset</th>
                    <td><strong>{{ $request->asset_name }}</strong></td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td><span style="padding:6px 12px;border-radius:20px;display:inline-block;background:var(--pink-100);color:var(--text-secondary);">{{ $request->category->name }}</span></td>
                </tr>
                <tr>
                    <th>Jumlah</th>
                    <td>{{ $request->quantity }} unit</td>
                </tr>
                <tr>
                    <th>Estimasi Harga</th>
                    <td><strong style="color:var(--success-color);font-size:18px;">Rp {{ number_format($request->estimated_price, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <th>Total Nilai (Investasi Awal)</th>
                    <td><strong style="color:var(--primary-color);">Rp {{ number_format($request->estimated_price * $request->quantity, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <th>Tujuan Penggunaan</th>
                    <td>{{ $request->purpose }}</td>
                </tr>
                <tr>
                    <th>Staff Pengaju</th>
                    <td>{{ $request->staff->name }}</td>
                </tr>
                <tr>
                    <th>Tanggal Pengajuan</th>
                    <td>{{ $request->created_at->format('d M Y, H:i') }} WIB</td>
                </tr>
                @if($request->preferred_payment_method)
                <tr>
                    <th>Rencana Pembayaran</th>
                    <td>
                        <span style="font-weight:700;">
                            @if($request->preferred_payment_method === 'transfer') Transfer Bank
                            @elseif($request->preferred_payment_method === 'cash') Tunai
                            @else {{ ucfirst($request->preferred_payment_method) }}
                            @endif
                        </span>
                        @if($request->preferred_payment_method === 'transfer' && $request->bank_name)
                        <div style="margin-top:6px;background:var(--bg-card);border:1px solid var(--pink-200);border-radius:8px;padding:10px 12px;font-size:13px;">
                            <div style="display:grid;grid-template-columns:auto 1fr;gap:4px 12px;">
                                <span style="color:var(--text-muted);font-weight:600;">Bank</span>
                                <span style="font-weight:700;">{{ $request->bank_name }}</span>
                                <span style="color:var(--text-muted);font-weight:600;">No. Rek</span>
                                <span style="font-family:monospace;font-weight:700;color:var(--pink-500);font-size:14px;">{{ $request->bank_account_number }}</span>
                                <span style="color:var(--text-muted);font-weight:600;">Atas Nama</span>
                                <span style="font-weight:700;">{{ $request->bank_account_name }}</span>
                            </div>
                        </div>
                        @endif
                    </td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    @include('partials.asset-spec-comparison', ['assetRequest' => $request])

    {{-- Data Analisis Investasi (live-updated) --}}
    <div class="detail-card" id="daiCard">
        <div class="detail-card-header">
            <h5>
                <i class="fas fa-chart-line" style="color:var(--info-color);"></i>
                Data Analisis Investasi
                <span id="daiLiveBadge" style="display:none;margin-left:auto;font-size:11px;font-weight:600;background:#fef9c3;color:#854d0e;padding:3px 10px;border-radius:20px;border:1px solid #fde68a;">
                    Diperbarui dari Kalkulator
                </span>
            </h5>
        </div>
        <div class="detail-card-body">
            <table class="info-table">
                <tr>
                    <th>Estimasi Masa Pakai</th>
                    <td id="dai_life"><strong>{{ $request->economic_life }} Tahun</strong></td>
                </tr>

                @if($request->investmentReport)
                <tr>
                    <th>Benefit  / Bulan</th>
                    <td>
                        <strong style="color:#0369a1;">
                            Rp {{ number_format($request->investmentReport->annual_cashflow / 12, 0, ',', '.') }}
                        </strong>
                        <small style="color:var(--text-muted);display:block;margin-top:2px;">
                            (Tahunan: Rp {{ number_format($request->investmentReport->annual_cashflow, 0, ',', '.') }})
                        </small>
                    </td>
                </tr>
                <tr>
                    <th>Total Benefit</th>
                    <td>
                        @php
                            $totalBenefitSaved = $request->investmentReport->annual_cashflow * $request->investmentReport->economic_life;
                        @endphp
                        <strong style="color:var(--pink-500);">
                            Rp {{ number_format($totalBenefitSaved, 0, ',', '.') }}
                        </strong>
                        <small style="color:var(--text-muted);display:block;margin-top:2px;">
                            (Rp {{ number_format($request->investmentReport->annual_cashflow / 12, 0, ',', '.') }}/bln × 12 × {{ $request->investmentReport->economic_life }} thn)
                        </small>
                    </td>
                </tr>
                <tr>
                    <th>ROI (Hasil Kalkulasi)</th>
                    <td id="dai_roi">
                        @php
                            $daiCapex  = $request->estimated_price * $request->quantity;
                            $daiAnnual = (float) $request->investmentReport->annual_cashflow;
                            $daiLife   = (int) $request->investmentReport->economic_life;
                            if ($daiLife > 0 && $daiCapex > 0 && ($daiAnnual * $daiLife) < ($daiCapex * 0.05)
                                && (($daiAnnual * 12) * $daiLife) >= ($daiCapex * 0.05)) {
                                $daiAnnual = $daiAnnual * 12;
                            }
                            $daiTotalBen = $daiAnnual * $daiLife;

                            $daiCba = $request->cost_breakdown ?? [];
                            $daiTotalCost = $daiCba['total_investasi'] ?? $daiCba['total_biaya'] ?? 0;
                            if (!$daiTotalCost) {
                                $catNameCba  = strtolower($request->category->name ?? '');
                                $isCloud     = str_contains($catNameCba, 'cloud');
                                if ($isCloud) {
                                    $cbaCloudCostComponents = ((float)($daiCba['biaya_langganan_bulanan'] ?? 0) * 12)
                                        + (float)($daiCba['biaya_setup_cloud'] ?? 0)
                                        + (float)($daiCba['biaya_support_tahunan'] ?? 0);
                                    $daiTotalCost = $cbaCloudCostComponents * $daiLife;
                                } else {
                                    $daiTotalCost = (float)($daiCba['biaya_pengiriman'] ?? 0)
                                        + (float)($daiCba['biaya_setup'] ?? 0)
                                        + (float)($daiCba['biaya_upgrade_awal'] ?? 0);
                                }
                                $daiTotalCost += $daiCapex;
                            }

                            $daiRoiTotal = ($daiCapex > 0) ? (($daiTotalBen - $daiCapex) / $daiCapex) * 100 : 0;
                            $daiRoiTahunan = $daiLife > 0 ? $daiRoiTotal / $daiLife : 0;
                        @endphp
                        <div style="font-size: 16px; font-weight: 800; color: {{ $daiRoiTotal >= 0 ? '#059669' : '#dc2626' }};">
                            ROI: {{ number_format($daiRoiTotal, 2, ',', '.') }}%
                        </div>
                        <div style="font-size: 14px; font-weight: 700; color: {{ $daiRoiTahunan >= 10 ? '#059669' : '#dc2626' }}; margin-top: 4px;">
                            ROI Tahunan: {{ number_format($daiRoiTahunan, 2, ',', '.') }}%
                        </div>
                        <small style="color:var(--text-muted);display:block;margin-top:6px;">
                            ROI= (Total Benefit − Investasi Awal) ÷ Investasi Awal × 100%
                            <br>
                            ROI Tahunan = ROI÷ Umur Ekonomis (Standar Min: 10%)
                        </small>
                    </td>
                </tr>
                <tr>
                    <th>Payback Period (Hasil Kalkulasi)</th>
                    <td id="dai_pbp">
                        @php
                            $pbpY = floor($request->investmentReport->payback_period);
                            $pbpM = round(($request->investmentReport->payback_period - $pbpY) * 12);
                            if ($pbpM === 12) { $pbpY++; $pbpM = 0; }
                        @endphp
                        <strong style="color:var(--pink-500);">
                            {{ $pbpY > 0 ? $pbpY . ' Tahun' : '' }}{{ $pbpM > 0 ? ' ' . $pbpM . ' Bulan' : '' }}
                        </strong>
                        <small style="color:var(--text-muted);">({{ number_format($request->investmentReport->payback_period, 2) }} tahun desimal)</small>
                    </td>
                </tr>
                <tr>
                    <th>BCR (Hasil Kalkulasi)</th>
                    <td id="dai_bcr">
                        @php
                            $bcrSaved   = $daiCapex > 0 ? $daiTotalBen / $daiCapex : 0;
                        @endphp
                        <strong style="color:{{ $bcrSaved >= 1 ? '#0284c7' : '#dc2626' }};font-size:16px;">
                            {{ number_format($bcrSaved, 2) }}
                        </strong>
                        <small style="color:var(--text-muted);display:block;margin-top:2px;">
                            = Total Benefit ÷ Investasi Awal
                            <span style="display:inline-flex;align-items:center;gap:4px;margin-left:6px;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:700;background:{{ $bcrSaved >= 1 ? '#d1fae5' : '#fee2e2' }};color:{{ $bcrSaved >= 1 ? '#065f46' : '#991b1b' }};">
                                {{ $bcrSaved >= 1 ? 'Menguntungkan' : 'Tidak Menguntungkan' }}
                            </span>
                        </small>
                    </td>
                </tr>
                <tr>
                    <th>Kesimpulan Kelayakan</th>
                    <td id="dai_conclusion">
                        <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;background:{{ $request->investmentReport->conclusion === 'Layak' ? '#d1fae5' : '#fee2e2' }};color:{{ $request->investmentReport->conclusion === 'Layak' ? '#065f46' : '#991b1b' }};">
                            <i class="fas fa-{{ $request->investmentReport->conclusion === 'Layak' ? 'check-circle' : 'times-circle' }}"></i>
                            {{ $request->investmentReport->conclusion }}
                        </span>
                    </td>
                </tr>
                @else
                <tr id="dai_monthly_row" style="display:none;">
                    <th>Benefit  / Bulan</th>
                    <td id="dai_monthly"><strong>—</strong></td>
                </tr>
                <tr id="dai_total_benefit_row" style="display:none;">
                    <th>Total Benefit</th>
                    <td id="dai_total_benefit"><strong>—</strong></td>
                </tr>
                <tr id="dai_roi_row" style="display:none;">
                    <th>ROI (Hasil Kalkulator)</th>
                    <td id="dai_roi"><strong>—</strong></td>
                </tr>
                <tr id="dai_pbp_row" style="display:none;">
                    <th>Payback Period (Hasil Kalkulator)</th>
                    <td id="dai_pbp"><strong>—</strong></td>
                </tr>
                <tr id="dai_bcr_row" style="display:none;">
                    <th>BCR (Hasil Kalkulator)</th>
                    <td id="dai_bcr"><strong>—</strong></td>
                </tr>
                <tr id="dai_conclusion_row" style="display:none;">
                    <th>Kesimpulan Kelayakan</th>
                    <td id="dai_conclusion"><strong>—</strong></td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    {{-- ══ COST-BENEFIT ANALYSIS (Finance Only) ══ --}}
    @php
        $catNameCba  = strtolower($request->category->name ?? '');
        $isPC        = str_contains($catNameCba, 'pc');
        $isLaptop    = str_contains($catNameCba, 'laptop');
        $isServer    = str_contains($catNameCba, 'server on') || str_contains($catNameCba, 'on premise') || str_contains($catNameCba, 'on-premise');
        $isCloud     = str_contains($catNameCba, 'cloud');
        $showCba     = $isPC || $isLaptop || $isServer || $isCloud;
        $cba         = $request->cost_breakdown ?? [];

        // Ringkasan CBA — selalu didefinisikan agar form CBA (yang tetap tampil
        // meski CBA belum diisi) tidak memicu "Undefined variable".
        $purchasePrice = $request->estimated_price * $request->quantity;

        $cbaTotalBiaya = $cba['total_investasi'] ?? $cba['total_biaya'] ?? 0;
        if (!$cbaTotalBiaya) {
            if ($isCloud) {
                $cbaCloudCostComponents = (($cba['biaya_langganan_bulanan'] ?? 0) * 12)
                    + ($cba['biaya_setup_cloud'] ?? 0)
                    + ($cba['biaya_support_tahunan'] ?? 0);
                $cbaTotalBiaya = $cbaCloudCostComponents * ($request->economic_life ?? 1);
            } else {
                $cbaTotalBiaya = ($cba['biaya_pengiriman'] ?? 0)
                    + ($cba['biaya_setup'] ?? 0)
                    + ($cba['biaya_upgrade_awal'] ?? 0);
            }
            $cbaTotalBiaya += $purchasePrice;
        }

        $cbaTotalBenefit  = $cba['total_penghematan'] ?? $cba['total_benefit'] ?? 0;
        $cbaAnnualBenefit = $cba['annual_benefit'] ?? ($cbaTotalBenefit / max(1, ($request->economic_life ?? 1)));

        $cbaBcr           = $cba['bcr'] ?? ($cbaTotalBiaya > 0 ? round(max(0, $cbaTotalBenefit) / $cbaTotalBiaya, 2) : 0);

        // Biaya Operasional untuk modal ROI & BCR:
        // DEFAULT = 0 agar Finance mengisi manual sesuai kebutuhan.
        // Biaya operasional di CBA (total_setelah_per_tahun) adalah biaya aset baru
        // yang SUDAH tercermin dalam perhitungan benefit, bukan biaya terpisah.
        $cbaOpsPerYear  = 0;
        $cbaOpsLifetime = 0;
    @endphp

    @if($showCba && in_array($request->status, ['submitted','finance_review','manager_review','approved','disbursed','funded','asset_created','completed']))
    <div class="detail-card" id="cbaCard" style="border-top:3px solid var(--pink-500);">
        <div class="detail-card-header">
            <h5>
                <i class="fas fa-balance-scale" style="color:var(--pink-500);"></i>
                Cost-Benefit Analysis
                @if(!empty($cba))
                    <span style="margin-left:8px;font-size:11px;font-weight:700;background:#d1fae5;color:#065f46;padding:3px 10px;border-radius:20px;">
                        <i class="fas fa-check-circle"></i> Tersimpan
                    </span>
                @else
                    <span style="margin-left:8px;font-size:11px;font-weight:700;background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:20px;">
                        <i class="fas fa-pencil-alt"></i> Belum Diisi
                    </span>
                @endif
            </h5>
            @if(in_array($request->status, ['submitted','finance_review']))
            <div style="display:flex;gap:8px;align-items:center;">
                <a href="{{ route('finance.requests.cba', $request->id) }}"
                   style="padding:7px 16px;background:linear-gradient(135deg,#f0197d,var(--pink-600));color:white;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:6px;transition:all .2s;"
                   onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 12px rgba(240,25,125,.4)'"
                   onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <i class="fas fa-balance-scale"></i>
                    {{ empty($cba) ? 'Isi CBA' : 'Edit CBA' }}
                </a>
                <button type="button" id="cbaToggleBtn"
                        onclick="toggleCbaForm()"
                        style="padding:7px 14px;background:white;color:var(--pink-500);border:2px solid var(--pink-500);border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:5px;">
                    <i class="fas fa-edit"></i> Quick Edit
                </button>
            </div>
            @endif
        </div>
        <div class="detail-card-body">

            @if(!empty($cba))
            <div id="cbaDisplay">
                @php
                    $purchasePrice = $request->estimated_price * $request->quantity;
                    $cbaTotalBiaya = $cba['total_investasi'] ?? $cba['total_biaya'] ?? 0;
                    if (!$cbaTotalBiaya) {
                        if ($isCloud) {
                            $cbaCloudCostComponents = (($cba['biaya_langganan_bulanan'] ?? 0) * 12)
                                + ($cba['biaya_setup_cloud'] ?? 0)
                                + ($cba['biaya_support_tahunan'] ?? 0);
                            $cbaTotalBiaya = $cbaCloudCostComponents * ($request->economic_life ?? 1);
                        } else {
                            $cbaTotalBiaya = ($cba['biaya_pengiriman'] ?? 0)
                                + ($cba['biaya_setup'] ?? 0)
                                + ($cba['biaya_upgrade_awal'] ?? 0);
                        }
                        $cbaTotalBiaya += $purchasePrice;
                    }
                    $cbaTotalBenefit = $cba['total_penghematan'] ?? $cba['total_benefit'] ?? 0;
                    $cbaAnnualBenefit = $cba['annual_benefit'] ?? ($cbaTotalBenefit / max(1, ($request->economic_life ?? 1)));

                    $cbaBcr = $cba['bcr'] ?? ($cbaTotalBiaya > 0 ? round(max(0, $cbaTotalBenefit) / $cbaTotalBiaya, 2) : 0);
                @endphp
                @if($isCloud)
                @php
                    $monthlyCost = $cba['biaya_langganan_bulanan'] ?? 0;
                    $setupCost   = $cba['biaya_setup_cloud'] ?? 0;
                    $supportCost = $cba['biaya_support_tahunan'] ?? 0;
                    $operationalAnnualCost = ($monthlyCost * 12) + $supportCost + $setupCost;
                    $operationalLifetimeCost = $operationalAnnualCost * ($request->economic_life ?? 1);
                    $cbaTotalBiaya = $purchasePrice + $operationalLifetimeCost;
                @endphp
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                    <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:16px;">
                        <div style="font-size:11px;font-weight:700;color:#0369a1;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;"><i class="fas fa-cloud"></i> Rincian Biaya Investasi</div>
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:5px 0;border-bottom:1px solid #e0f2fe;">
                            <span style="color:var(--text-muted);">Harga Pembelian Aset</span>
                            <span style="font-weight:600;color:var(--pink-500);">Rp {{ number_format($purchasePrice, 0, ',', '.') }}</span>
                        </div>
                        @foreach(['biaya_langganan_bulanan'=>'Biaya Langganan/Bulan','biaya_setup_cloud'=>'Biaya Setup Awal','biaya_support_tahunan'=>'Biaya Support/Tahun'] as $key => $label)
                        @if(!empty($cba[$key]))
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:5px 0;border-bottom:1px solid #e0f2fe;">
                            <span style="color:var(--text-muted);">{{ $label }}</span>
                            <span style="font-weight:600;">Rp {{ number_format($cba[$key], 0, ',', '.') }}</span>
                        </div>
                        @endif
                        @endforeach
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:8px 0;border-bottom:1px solid #e0f2fe;font-weight:700;color:var(--text-primary);">
                            <span>Total Biaya Operasional Tahunan</span>
                            <span>Rp {{ number_format($operationalAnnualCost, 0, ',', '.') }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:8px 0;border-bottom:1px solid #e0f2fe;font-weight:700;color:var(--text-primary);">
                            <span>Total Biaya Operasional ({{ $request->economic_life }} thn)</span>
                            <span>Rp {{ number_format($operationalLifetimeCost, 0, ',', '.') }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:8px 0 0;font-weight:700;color:#c2410c;">
                            <span>Total Biaya Investasi</span>
                            <span>Rp {{ number_format($cbaTotalBiaya, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:16px;">
                        <div style="font-size:11px;font-weight:700;color:#065f46;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;"><i class="fas fa-chart-line"></i> Manfaat</div>
                        @foreach(['hemat_infrastruktur_tahunan'=>'Hemat Infrastruktur/Tahun','hemat_it_staff_tahunan'=>'Hemat IT Staff/Tahun','efisiensi_operasional'=>'Efisiensi Operasional/Tahun'] as $key => $label)
                        @if(!empty($cba[$key]))
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:5px 0;border-bottom:1px solid #dcfce7;">
                            <span style="color:var(--text-muted);">{{ $label }}</span>
                            <span style="font-weight:600;color:#059669;">Rp {{ number_format($cba[$key], 0, ',', '.') }}</span>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
                @else
                @php $purchasePrice = $request->estimated_price * $request->quantity; @endphp
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                    <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:16px;">
                        <div style="font-size:11px;font-weight:700;color:#c2410c;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;"><i class="fas fa-minus-circle"></i> Rincian Biaya Investasi</div>
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:5px 0;border-bottom:1px solid #fed7aa;">
                            <span style="color:var(--text-muted);">Harga Investasi</span>
                            <span style="font-weight:600;color:var(--pink-500);">Rp {{ number_format($purchasePrice, 0, ',', '.') }}</span>
                        </div>
                        @foreach(['biaya_pengiriman'=>'Biaya Pengiriman & Logistik','biaya_setup'=>'Biaya Setup & Instalasi','biaya_upgrade_awal'=>'Biaya Upgrade Awal'] as $key => $label)
                        @if(!empty($cba[$key]))
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:5px 0;border-bottom:1px solid #fed7aa;">
                            <span style="color:var(--text-muted);">{{ $label }}</span>
                            <span style="font-weight:600;color:#c2410c;">Rp {{ number_format($cba[$key], 0, ',', '.') }}</span>
                        </div>
                        @endif
                        @endforeach
                        @php
                            $opsPerTahun  = (float)($cba['total_setelah_per_tahun'] ?? 0);
                            $opsLifetime  = $opsPerTahun > 0
                                ? $opsPerTahun * ($request->economic_life ?? 1)
                                : max(0, $cbaTotalBiaya - $purchasePrice);
                        @endphp
                        @if($opsLifetime > 0)
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:5px 0;border-bottom:1px solid #fed7aa;">
                            <span style="color:var(--text-muted);">
                                Biaya Operasional ({{ $request->economic_life }} thn)
                                @if($opsPerTahun > 0)
                                <br><span style="font-size:11px;color:#9a3412;">Rp {{ number_format($opsPerTahun, 0, ',', '.') }}/thn × {{ $request->economic_life }} thn</span>
                                @endif
                            </span>
                            <span style="font-weight:600;color:#c2410c;">Rp {{ number_format($opsLifetime, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:8px 0 0;font-weight:700;color:#c2410c;">
                            <span>Total Biaya Investasi</span><span>Rp {{ number_format($cbaTotalBiaya, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:16px;">
                        <div style="font-size:11px;font-weight:700;color:#065f46;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;"><i class="fas fa-plus-circle"></i> Rincian Manfaat</div>
                        @foreach(['hemat_servis_tahunan'=>'Hemat Servis/Tahun','efisiensi_kerja_tahunan'=>'Efisiensi Kerja/Tahun','nilai_sisa_perangkat_lama'=>'Nilai Sisa Perangkat Lama'] as $key => $label)
                        @if(!empty($cba[$key]))
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:5px 0;border-bottom:1px solid #dcfce7;">
                            <span style="color:var(--text-muted);">{{ $label }}</span>
                            <span style="font-weight:600;color:#059669;">Rp {{ number_format($cba[$key], 0, ',', '.') }}</span>
                        </div>
                        @endif
                        @endforeach
                        <div style="display:flex;justify-content:space-between;font-size:13px;padding:8px 0 0;font-weight:700;color:#059669;">
                            <span>Total Penghematan Selama Umur Ekonomis</span><span>{{ $cbaTotalBenefit >= 0 ? '' : '-' }}Rp {{ number_format(abs($cbaTotalBenefit), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @endif

            </div>
            @else
            <div id="cbaDisplay" style="text-align:center;padding:30px 20px;color:var(--text-muted);">
                <i class="fas fa-balance-scale" style="font-size:40px;margin-bottom:12px;display:block;opacity:.4;"></i>
                <p style="margin:0;font-size:14px;">Belum ada data Cost-Benefit Analysis.<br>Klik <strong>"Isi CBA"</strong> untuk mengisi rincian biaya dan manfaat.</p>
            </div>
            @endif

            @if(in_array($request->status, ['submitted','finance_review']))
            <div id="cbaForm" style="display:none;margin-top:20px;border-top:2px solid var(--pink-100);padding-top:20px;">
                @if($isCloud)
                <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:16px;margin-bottom:18px;">
                    <div style="font-size:11px;font-weight:700;color:#0369a1;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;"><i class="fas fa-user-tie"></i> Data dari Staff (Read-Only)</div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px;">
                        <div style="background:white;border:1px solid #e0f2fe;border-radius:8px;padding:12px;">
                            <div style="font-size:10px;font-weight:700;color:#0369a1;text-transform:uppercase;margin-bottom:4px;">Nama Layanan</div>
                            <div style="font-size:14px;font-weight:700;color:#0c4a6e;">{{ $request->asset_name }}</div>
                        </div>
                        <div style="background:white;border:1px solid #e0f2fe;border-radius:8px;padding:12px;">
                            <div style="font-size:10px;font-weight:700;color:#0369a1;text-transform:uppercase;margin-bottom:4px;">Estimasi Biaya/Bulan</div>
                            <div style="font-size:14px;font-weight:700;color:#0c4a6e;">Rp {{ number_format($request->estimated_price, 0, ',', '.') }}</div>
                        </div>
                        <div style="background:white;border:1px solid #e0f2fe;border-radius:8px;padding:12px;">
                            <div style="font-size:10px;font-weight:700;color:#0369a1;text-transform:uppercase;margin-bottom:4px;">Durasi Langganan</div>
                            <div style="font-size:14px;font-weight:700;color:#0c4a6e;">{{ $request->duration_months ?? ($request->economic_life * 12) }} Bulan</div>
                        </div>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#c2410c;margin-bottom:12px;display:flex;align-items:center;gap:7px;"><i class="fas fa-minus-circle" style="background:#f97316;color:white;padding:5px;border-radius:6px;font-size:11px;"></i>Biaya Cloud</div>
                        @foreach(['biaya_langganan_bulanan'=>['Biaya Langganan/Bulan','Contoh: 500000'],'biaya_setup_cloud'=>['Biaya Setup Awal','Contoh: 2000000'],'biaya_support_tahunan'=>['Biaya Support/Tahun','Contoh: 1000000']] as $key => [$label, $ph])
                        <div style="margin-bottom:12px;">
                            <label style="font-size:12px;font-weight:600;color:var(--text-primary);display:block;margin-bottom:5px;">{{ $label }}</label>
                            <div style="position:relative;"><span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:12px;font-weight:600;">Rp</span>
                            <input type="number" id="cba_{{ $key }}" min="0" step="1" placeholder="{{ $ph }}" value="{{ $cba[$key] ?? '' }}" oninput="calcCba()" style="width:100%;padding:8px 10px 8px 36px;border:1.5px solid var(--pink-100);border-radius:7px;font-size:13px;box-sizing:border-box;"></div>
                        </div>
                        @endforeach
                    </div>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#065f46;margin-bottom:12px;display:flex;align-items:center;gap:7px;"><i class="fas fa-plus-circle" style="background:#10b981;color:white;padding:5px;border-radius:6px;font-size:11px;"></i>Manfaat / Penghematan</div>
                        @foreach(['hemat_listrik_ac_tahunan'=>['Hemat Listrik & AC/Tahun','Contoh: 3000000'],'hemat_maintenance_hardware_tahunan'=>['Hemat Maintenance Hardware/Tahun','Contoh: 5000000'],'reduksi_biaya_downtime'=>['Reduksi Biaya Downtime/Tahun','Contoh: 2000000']] as $key => [$label, $ph])
                        <div style="margin-bottom:12px;">
                            <label style="font-size:12px;font-weight:600;color:var(--text-primary);display:block;margin-bottom:5px;">{{ $label }}</label>
                            <div style="position:relative;"><span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:12px;font-weight:600;">Rp</span>
                            <input type="number" id="cba_{{ $key }}" min="0" step="1" placeholder="{{ $ph }}" value="{{ $cba[$key] ?? '' }}" oninput="calcCba()" style="width:100%;padding:8px 10px 8px 36px;border:1.5px solid var(--pink-100);border-radius:7px;font-size:13px;box-sizing:border-box;"></div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#c2410c;margin-bottom:12px;display:flex;align-items:center;gap:7px;"><i class="fas fa-minus-circle" style="background:#f97316;color:white;padding:5px;border-radius:6px;font-size:11px;"></i>Rincian Biaya Tambahan</div>
                        <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:8px;padding:12px;margin-bottom:10px;font-size:12px;color:#92400e;"><i class="fas fa-info-circle"></i> Harga dasar aset sudah diisi Staff: <strong>Rp {{ number_format($request->estimated_price * $request->quantity, 0, ',', '.') }}</strong></div>
                        @foreach(['biaya_pengiriman'=>['Biaya Pengiriman & Logistik','Contoh: 500000'],'biaya_setup'=>['Biaya Setup & Instalasi','Contoh: 1000000'],'biaya_upgrade_awal'=>['Biaya Upgrade Awal','Contoh: 2000000']] as $key => [$label, $ph])
                        <div style="margin-bottom:12px;">
                            <label style="font-size:12px;font-weight:600;color:var(--text-primary);display:block;margin-bottom:5px;">{{ $label }}</label>
                            <div style="position:relative;"><span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:12px;font-weight:600;">Rp</span>
                            <input type="number" id="cba_{{ $key }}" min="0" step="1" placeholder="{{ $ph }}" value="{{ $cba[$key] ?? '' }}" oninput="calcCba()" style="width:100%;padding:8px 10px 8px 36px;border:1.5px solid var(--pink-100);border-radius:7px;font-size:13px;box-sizing:border-box;"></div>
                        </div>
                        @endforeach
                    </div>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#065f46;margin-bottom:12px;display:flex;align-items:center;gap:7px;"><i class="fas fa-plus-circle" style="background:#10b981;color:white;padding:5px;border-radius:6px;font-size:11px;"></i>Manfaat / Penghematan</div>
                        @foreach(['hemat_servis_tahunan'=>['Penghematan Biaya Servis/Tahun','Contoh: 3000000'],'efisiensi_kerja_tahunan'=>['Nilai Efisiensi Produktivitas/Tahun','Contoh: 5000000'],'nilai_sisa_perangkat_lama'=>['Nilai Sisa Perangkat Lama','Contoh: 1500000']] as $key => [$label, $ph])
                        <div style="margin-bottom:12px;">
                            <label style="font-size:12px;font-weight:600;color:var(--text-primary);display:block;margin-bottom:5px;">{{ $label }}</label>
                            <div style="position:relative;"><span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:12px;font-weight:600;">Rp</span>
                            <input type="number" id="cba_{{ $key }}" min="0" step="1" placeholder="{{ $ph }}" value="{{ $cba[$key] ?? '' }}" oninput="calcCba()" style="width:100%;padding:8px 10px 8px 36px;border:1.5px solid var(--pink-100);border-radius:7px;font-size:13px;box-sizing:border-box;"></div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                <div id="cbaResult" style="background:var(--bg-card);border:1.5px solid var(--pink-100);border-radius:10px;padding:16px;margin-bottom:16px;">
                    <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;"><i class="fas fa-calculator"></i> Hasil Kalkulasi Otomatis</div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;">
                        <div style="background:white;border:1px solid var(--border);border-radius:8px;padding:12px;text-align:center;">
                            <div style="font-size:10px;font-weight:700;color:var(--pink-500);text-transform:uppercase;margin-bottom:4px;">Harga Pembelian Aset</div>
                            <div id="cba_purchase_price_display" style="font-size:16px;font-weight:800;color:var(--pink-500);">Rp {{ number_format($request->estimated_price * $request->quantity, 0, ',', '.') }}</div>
                        </div>
                        <div style="background:white;border:1px solid #fee2e2;border-radius:8px;padding:12px;text-align:center;">
                            <div style="font-size:10px;font-weight:700;color:#991b1b;text-transform:uppercase;margin-bottom:4px;">Total Biaya</div>
                            <div id="cba_total_biaya_display" style="font-size:16px;font-weight:800;color:#dc2626;">Rp {{ number_format($cbaTotalBiaya, 0, ',', '.') }}</div>
                        </div>
                        <div style="background:white;border:1px solid #d1fae5;border-radius:8px;padding:12px;text-align:center;">
                            <div style="font-size:10px;font-weight:700;color:#065f46;text-transform:uppercase;margin-bottom:4px;">Manfaat/Tahun</div>
                            <div id="cba_annual_benefit_display" style="font-size:16px;font-weight:800;color:#059669;">Rp {{ number_format($cbaAnnualBenefit, 0, ',', '.') }}</div>
                        </div>
                        <div style="background:white;border:1px solid var(--border);border-radius:8px;padding:12px;text-align:center;">
                            <div style="font-size:10px;font-weight:700;color:var(--pink-500);text-transform:uppercase;margin-bottom:4px;">Total Manfaat ({{ $request->economic_life }} thn)</div>
                            <div id="cba_total_benefit_display" style="font-size:16px;font-weight:800;color:var(--pink-500);">Rp {{ number_format($cbaTotalBenefit, 0, ',', '.') }}</div>
                        </div>
                        <div style="background:white;border:1px solid #d1fae5;border-radius:8px;padding:12px;text-align:center;">
                            <div style="font-size:10px;font-weight:700;color:var(--pink-500);text-transform:uppercase;margin-bottom:4px;">BCR</div>
                            <div id="cba_bcr_display" style="font-size:16px;font-weight:800;color:var(--pink-500);">{{ number_format($cbaBcr, 2, ',', '.') }}</div>
                        </div>

                    </div>
                </div>
                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" onclick="toggleCbaForm()" style="padding:9px 18px;background:white;color:var(--text-muted);border:1.5px solid var(--pink-100);border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">Batal</button>
                    <button type="button" onclick="saveCba()" style="padding:9px 22px;background:linear-gradient(135deg,#f0197d,var(--pink-600));color:white;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:7px;"><i class="fas fa-save"></i> Simpan CBA</button>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif
    {{-- ══ END CBA ══ --}}



    {{-- Finance Review --}}
    @if($request->financeReview)
    <div class="detail-card" style="border-left:4px solid #ff6fab;">
        <div class="detail-card-header">
            <h5><i class="fas fa-user-check" style="color:#ff6fab;"></i> Riwayat Review Finance</h5>
        </div>
        <div class="detail-card-body">
            <div style="display:flex;align-items:center;gap:12px;padding:14px 16px;border-radius:10px;margin-bottom:16px;background:{{ $request->financeReview->decision === 'accepted' ? '#fff0f6' : '#fff1f2' }};border:1px solid {{ $request->financeReview->decision === 'accepted' ? '#ffb3d1' : '#fecdd3' }};">
                <i class="fas fa-{{ $request->financeReview->decision === 'accepted' ? 'check-circle' : 'times-circle' }}" style="font-size:22px;color:{{ $request->financeReview->decision === 'accepted' ? '#f0197d' : '#dc2626' }};"></i>
                <div>
                    <div style="font-weight:700;color:{{ $request->financeReview->decision === 'accepted' ? '#f0197d' : '#991b1b' }};font-size:15px;">
                        {{ $request->financeReview->decision === 'accepted' ? 'Diterima — Diteruskan ke Manager' : 'Ditolak' }}
                    </div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">
                        Oleh {{ $request->financeReview->finance->name ?? '-' }}
                        &bull; {{ $request->financeReview->created_at->format('d M Y, H:i') }} WIB
                    </div>
                </div>
            </div>
            @if($request->investmentReport)
            <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:8px;padding:14px 16px;margin-bottom:14px;">
                <div style="font-size:11px;font-weight:700;color:#0369a1;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;"><i class="fas fa-calculator"></i> Hasil Kalkulasi saat Review</div>
                <div style="display:grid;grid-template-columns:repeat(5, 1fr);gap:10px;text-align:center;">
                    <div><div style="font-size:11px;color:var(--text-muted);font-weight:600;margin-bottom:3px;">ROI</div><div style="font-size:18px;font-weight:800;color:{{ $roiR >= 0 ? '#059669' : '#dc2626' }};">{{ number_format($roiR, 2) }}%</div></div>
                    <div><div style="font-size:11px;color:var(--text-muted);font-weight:600;margin-bottom:3px;">ROI Tahunan</div><div style="font-size:18px;font-weight:800;color:{{ ($request->investmentReport->roi_tahunan ?? 0) >= 10 ? '#059669' : '#dc2626' }};">{{ number_format($request->investmentReport->roi_tahunan ?? 0, 2) }}%</div></div>
                    @php
                        $invFR      = $request->estimated_price * $request->quantity;
                        $annualFR   = $request->investmentReport->annual_cashflow;
                        $lifeFR     = $request->investmentReport->economic_life;
                        $benFR      = $annualFR * $lifeFR;
                        // BCR = Total Benefit / Investasi Awal
                        $bcrFR      = $invFR > 0 ? $benFR / $invFR : 0;
                        // Payback = Investasi Awal / Benefit Tahunan
                        $paybackFR  = $annualFR > 0 ? $invFR / $annualFR : $request->investmentReport->payback_period;
                        $pbpFRyr    = (int) floor($paybackFR);
                        $pbpFRmo    = (int) round(($paybackFR - $pbpFRyr) * 12);
                        if ($pbpFRmo >= 12) { $pbpFRyr++; $pbpFRmo = 0; }
                        $paybackFRlabel = $pbpFRyr . ' Thn' . ($pbpFRmo > 0 ? ' ' . $pbpFRmo . ' Bln' : '');
                    @endphp
                    <div><div style="font-size:11px;color:var(--text-muted);font-weight:600;margin-bottom:3px;">Payback Period</div><div style="font-size:16px;font-weight:800;color:var(--pink-500);">{{ $paybackFRlabel }}</div></div>
                    <div><div style="font-size:11px;color:var(--text-muted);font-weight:600;margin-bottom:3px;">BCR</div><div style="font-size:18px;font-weight:800;color:{{ $bcrFR >= 1 ? '#0284c7' : '#dc2626' }};">{{ number_format($bcrFR, 2) }}</div></div>
                    <div><div style="font-size:11px;color:var(--text-muted);font-weight:600;margin-bottom:3px;">Kesimpulan</div><div style="font-size:15px;font-weight:800;color:{{ $request->investmentReport->conclusion === 'Layak' ? '#059669' : '#dc2626' }};">{{ $request->investmentReport->conclusion }}</div></div>
                </div>
            </div>
            @endif
            @if($request->financeReview->notes)
            <div style="background:var(--bg-card);border-radius:8px;padding:12px 14px;border:1px solid var(--border);">
                <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">Catatan Finance</div>
                <p style="color:var(--text-secondary);font-size:14px;margin:0;line-height:1.6;">{{ $request->financeReview->notes }}</p>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Manager Approval --}}
    @if($request->managerApproval)
    <div class="detail-card" style="border-left:4px solid {{ $request->managerApproval->status === 'approved' ? '#10b981' : '#ef4444' }};">
        <div class="detail-card-header">
            <h5><i class="fas fa-user-tie" style="color:var(--warning-color);"></i> Keputusan Manager</h5>
        </div>
        <div class="detail-card-body">
            <div style="display:flex;align-items:center;gap:12px;padding:14px 16px;border-radius:10px;margin-bottom:{{ $request->managerApproval->notes ? '14px' : '0' }};background:{{ $request->managerApproval->status === 'approved' ? '#f0fdf4' : '#fff1f2' }};border:1px solid {{ $request->managerApproval->status === 'approved' ? '#bbf7d0' : '#fecdd3' }};">
                <i class="fas fa-{{ $request->managerApproval->status === 'approved' ? 'check-circle' : 'times-circle' }}" style="font-size:22px;color:{{ $request->managerApproval->status === 'approved' ? '#10b981' : '#dc2626' }};"></i>
                <div>
                    <div style="font-weight:700;color:{{ $request->managerApproval->status === 'approved' ? '#065f46' : '#991b1b' }};font-size:15px;">{{ $request->managerApproval->status === 'approved' ? 'Disetujui' : 'Ditolak' }}</div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">{{ $request->managerApproval->created_at->format('d M Y, H:i') }} WIB</div>
                </div>
            </div>
            @if($request->managerApproval->notes)
            <div style="background:var(--bg-card);border-radius:8px;padding:12px 14px;border:1px solid var(--border);">
                <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">Catatan Manager</div>
                <p style="color:var(--text-secondary);font-size:14px;margin:0;line-height:1.6;">{{ $request->managerApproval->notes }}</p>
            </div>
            @endif
        </div>
    </div>
    @endif

</div>{{-- /left column --}}

{{-- ══════════════════ RIGHT COLUMN ══════════════════ --}}
<div>

    {{-- Action Card --}}
    <div class="action-card">
        <h5><i class="fas fa-clipboard-check"></i> Review Pengajuan</h5>

        @if(in_array($request->status, ['submitted', 'finance_review']) && !$request->financeReview)
        <button class="btn-analyze-main" id="btnOpenReview" onclick="openReviewModal()"
            {{ $request->investmentReport ? '' : 'disabled' }}>
            <i class="fas fa-search-dollar"></i>
            Analisis &amp; Beri Keputusan
        </button>

        @if($request->investmentReport)
        <div id="lockNotice" class="hidden" style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);border-radius:8px;padding:10px 14px;margin-top:8px;font-size:12px;display:flex;align-items:center;gap:8px;color:rgba(255,255,255,0.9);">
            <i class="fas fa-check-circle" style="flex-shrink:0;color:var(--pink-300);"></i>
            <div id="lockHint">Kalkulasi ROI &amp; Payback Period sudah selesai. Siap untuk review.</div>
        </div>
        @else
        <div class="lock-notice" id="lockNotice">
            <i class="fas fa-lock" style="flex-shrink:0;"></i>
            <div>
                <div style="font-size:12px;font-weight:600;margin-bottom:4px;">Selesaikan kalkulasi untuk melanjutkan</div>
                <div class="lock-progress">
                    <div class="lock-dot" id="dot_roi" title="ROI"></div>
                    <div class="lock-dot" id="dot_pbp" title="Payback Period"></div>
                    <div class="lock-dot" id="dot_bcr" title="BCR"></div>
                </div>
                <div style="font-size:10px;margin-top:4px;opacity:0.75;" id="lockHint">Hitung ROI, Payback Period &amp; BCR terlebih dahulu</div>
            </div>
        </div>
        @endif
        @endif

        @if($request->financeReview)
        <div style="background:white;color:var(--primary-color);padding:15px;border-radius:8px;">
            <i class="fas fa-check-circle"></i> Pengajuan sudah direview oleh Finance.
        </div>
        @endif

        @if($request->status == 'approved')
        <div style="background:white;color:var(--primary-color);padding:15px;border-radius:8px;margin-top:10px;">
            <i class="fas fa-user-tie"></i> Menunggu proses pencairan dana.
        </div>
        @endif

        @if($request->status == 'rejected')
        <div style="background:white;color:var(--danger-color);padding:15px;border-radius:8px;margin-top:10px;">
            <i class="fas fa-times-circle"></i> Pengajuan ditolak.
        </div>
        @endif
    </div>

    {{-- Calculator Buttons --}}
    <div class="qc-card">
        <div class="qc-card-header">
            <i class="fas fa-calculator" style="color:var(--pink-500);"></i>
            Kalkulator Analisis Investasi
            @if($request->investmentReport)
                <span style="margin-left:auto;background:#d1fae5;color:#065f46;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                    <i class="fas fa-check-circle"></i> Ada Data Tersimpan
                </span>
            @endif
        </div>

        @if($request->investmentReport)
        {{-- Summary card — diisi JS secara realtime --}}
        <div id="qcSummaryCard" style="padding:20px 18px;background:var(--bg-card);border-bottom:1px solid var(--border);">
            <div style="display:grid;grid-template-columns:1fr 1fr 1.2fr 1fr;gap:8px;text-align:center;align-items:center;">
                <div style="border-right:1px solid var(--border-light);padding-right:4px;">
                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:6px;">ROI</div>
                    <div id="qcRoiVal" style="font-size:15px;font-weight:800;line-height:1;color:var(--text-muted);white-space:nowrap;">—</div>
                </div>
                <div style="border-right:1px solid var(--border-light);padding-right:4px;padding-left:4px;">
                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:6px;">ROI THN</div>
                    <div id="qcRoiTahunanVal" style="font-size:15px;font-weight:800;line-height:1;color:var(--text-muted);white-space:nowrap;">—</div>
                </div>
                <div style="border-right:1px solid var(--border-light);padding-right:4px;padding-left:4px;">
                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:6px;">PAYBACK</div>
                    <div id="qcPbpVal" style="font-size:12px;font-weight:800;color:var(--pink-600);line-height:1.2;word-break:break-word;">—</div>
                </div>
                <div style="padding-left:4px;">
                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--text-muted);margin-bottom:6px;">BCR</div>
                    <div id="qcBcrVal" style="font-size:15px;font-weight:800;line-height:1;color:var(--text-muted);white-space:nowrap;">—</div>
                </div>
            </div>
            <div id="qcChips" style="margin-top:14px;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                <div id="qcChipLayak" style="padding:8px 12px;border-radius:999px;background:var(--bg-card);color:var(--text-muted);font-size:12px;font-weight:700;">—</div>
                <div id="qcChipDate" style="padding:8px 12px;border-radius:999px;background:var(--bg-card);color:var(--text-secondary);font-size:12px;font-weight:600;">
                    @if($request->investmentReport) {{ $request->investmentReport->created_at->format('d M Y') }} @endif
                </div>
                <div id="qcChipBcr" style="padding:8px 12px;border-radius:999px;background:var(--bg-card);color:var(--text-muted);font-size:12px;font-weight:700;">BCR —</div>
                <div style="font-size:11px;color:var(--text-muted);margin-left:4px;" id="qcHint">
                    <i class="fas fa-info-circle"></i> Hitung untuk melihat hasil
                </div>
            </div>
        </div>
        @endif

        {{-- Tombol hanya aktif jika CBA sudah disimpan --}}
        @php
            $cbaExists = !empty($request->cost_breakdown) && (
                isset($request->cost_breakdown['total_biaya']) || 
                isset($request->cost_breakdown['total_investasi']) ||
                isset($request->cost_breakdown['roi'])
            );
        @endphp

        <button type="button" class="qc-btn qc-btn-roi" id="btnRoi" 
                data-cba-exists="{{ $cbaExists ? '1' : '0' }}"
                onclick="handleRoiClick()">
            <div class="qc-icon"><i class="fas fa-percent"></i></div>
            <div class="qc-text">
                <span class="qc-title">Hitung ROI</span>
                <span class="qc-sub" id="sideRoiSub">
                    @if($request->investmentReport)
                        MP: {{ number_format($roiTotalR ?? 0, 2, ',', '.') }}% | Thn: {{ number_format($request->investmentReport->roi_tahunan ?? 0, 2, ',', '.') }}%
                    @else
                        {{ $cbaExists ? 'Belum dihitung' : 'Isi CBA terlebih dahulu' }}
                    @endif
                </span>
            </div>
            <span class="qc-badge {{ $request->investmentReport ? 'done-good' : 'pending' }}" id="sideRoiBadge">
                {{ $request->investmentReport ? number_format($roiTotalR ?? 0, 2) . '%' : 'Belum' }}
            </span>
        </button>

        <button type="button" class="qc-btn qc-btn-pbp" id="btnPbp" 
                data-cba-exists="{{ $cbaExists ? '1' : '0' }}"
                onclick="handlePbpClick()">
            <div class="qc-icon"><i class="fas fa-clock"></i></div>
            <div class="qc-text">
                <span class="qc-title">Hitung Payback</span>
                <span class="qc-sub" id="sidePbpSub">
                    {{ $cbaExists ? 'Klik untuk menghitung' : 'Isi CBA terlebih dahulu' }}
                </span>
            </div>
            <span class="qc-badge {{ $request->investmentReport ? 'done-pbp' : 'pending' }}" id="sidePbpBadge">
                {{ $request->investmentReport ? ($paybackLbl ?? '—') : 'Belum' }}
            </span>
        </button>

        <button type="button" class="qc-btn qc-btn-bcr" id="btnBcr" 
                data-cba-exists="{{ $cbaExists ? '1' : '0' }}"
                onclick="handleBcrClick()">
            <div class="qc-icon"><i class="fas fa-balance-scale"></i></div>
            <div class="qc-text">
                <span class="qc-title">Hitung BCR</span>
                <span class="qc-sub" id="sideBcrSub">
                    {{ $cbaExists ? 'Klik untuk menghitung' : 'Isi CBA terlebih dahulu' }}
                </span>
            </div>
            <span class="qc-badge {{ $request->investmentReport ? 'done-bcr' : 'pending' }}" id="sideBcrBadge">
                {{ $request->investmentReport ? number_format($bcrR ?? 0, 2) : 'Belum' }}
            </span>
        </button>
    </div>

    {{-- Pembayaran (approved) --}}
    @if($request->status === 'approved')
    <div class="qc-card" style="border:2px solid var(--pink-500);">
        <div class="qc-card-header" style="background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));color:white;border-bottom:none;">
            <i class="fas fa-money-check-alt"></i>
            <span style="font-weight:700;">Pembayaran Aset</span>
            <span style="margin-left:auto;background:rgba(255,255,255,0.25);padding:2px 10px;border-radius:20px;font-size:11px;font-weight:700;">Disetujui Manager</span>
        </div>
        <div style="padding:16px;">
            <p style="font-size:13px;color:var(--text-primary);margin:0 0 12px;">Pengajuan ini telah disetujui Manager dan siap untuk diproses pembayaran.</p>
            <a href="{{ route('finance.payment.disburse', $request->id) }}"
               style="display:flex;align-items:center;justify-content:center;gap:8px;padding:13px;background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));color:white;text-decoration:none;border-radius:8px;font-weight:700;font-size:14px;transition:all 0.2s;"
               onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(200,0,94,0.4)'"
               onmouseout="this.style.transform='';this.style.boxShadow=''">
                <i class="fas fa-money-check-alt"></i> Proses Pembayaran
            </a>
        </div>
    </div>
    @endif

    {{-- Live Result Summary Card --}}
    <div class="live-result-card" id="liveResultCard">
        <div class="live-result-header">
            <i class="fas fa-chart-bar"></i>
            Hasil Kalkulasi
            <span style="margin-left:auto;font-size:10px;font-weight:600;background:rgba(240,25,125,0.12);padding:2px 8px;border-radius:20px;color:var(--pink-500);">LIVE</span>
        </div>
        <div class="live-result-row">
            <span class="lr-key"><i class="fas fa-coins" style="color:#0369a1;margin-right:5px;"></i>Benefit /Bln</span>
            <span class="lr-val" id="lr_monthly">—</span>
        </div>
        <div class="live-result-row">
            <span class="lr-key"><i class="fas fa-percent" style="color:var(--pink-500);margin-right:5px;"></i>ROI</span>
            <span class="lr-val" id="lr_roi_total">—</span>
        </div>
        <div class="live-result-row">
            <span class="lr-key"><i class="fas fa-percent" style="color:var(--pink-500);margin-right:5px;"></i>ROI Tahunan</span>
            <span class="lr-val" id="lr_roi_tahunan">—</span>
        </div>
        <div class="live-result-row">
            <span class="lr-key"><i class="fas fa-clock" style="color:var(--pink-500);margin-right:5px;"></i>Payback Period</span>
            <span class="lr-val" id="lr_pbp">—</span>
        </div>
        <div class="live-result-row">
            <span class="lr-key"><i class="fas fa-balance-scale" style="color:#0284c7;margin-right:5px;"></i>BCR</span>
            <span class="lr-val" id="lr_bcr">{{ isset($cba['bcr']) ? number_format($cba['bcr'], 2, ',', '.') : '—' }}</span>
        </div>
        <div class="live-result-row">
            <span class="lr-key"><i class="fas fa-gavel" style="color:var(--text-primary);margin-right:5px;"></i>Kesimpulan</span>
            <span class="lr-val" id="lr_conclusion">—</span>
        </div>
    </div>

</div>{{-- /right column --}}
</div>{{-- /detail-grid --}}


{{-- ══════════════ MINI MODAL: ROI ══════════════ --}}
<div class="mini-modal-overlay" id="roiModal">
    <div class="mini-modal" style="max-width:700px;">
        <div class="mini-modal-header" style="background:linear-gradient(135deg,#3b82f6,#2563eb);color:white;border:none;">
            <h5><i class="fas fa-percent"></i> Kalkulator Kelayakan Investasi (ROI)</h5>
            <button type="button" class="btn-close" onclick="closeRoiModal()" style="background:rgba(255,255,255,0.2);color:white;border:none;">×</button>
        </div>
        <div class="mini-modal-body" style="padding:20px 24px;">

            {{-- Hidden Inputs --}}
            <input type="hidden" id="roi_base_cost" value="{{ (int)($request->estimated_price * $request->quantity) }}">
            <input type="hidden" id="roi_investment" value="{{ (int)($request->estimated_price * $request->quantity) }}">
            <input type="hidden" id="roi_cba_total_investment" value="{{ (float)($cba['total_investasi'] ?? 0) }}">
            <input type="hidden" id="roi_cba_total_savings" value="{{ (float)($cba['total_penghematan'] ?? 0) }}">
            <input type="hidden" id="roi_cba_total_after_month" value="{{ (float)($cba['total_setelah_per_bulan'] ?? 0) }}">
            <input type="hidden" id="roi_cba_total_after_year" value="{{ (float)($cba['total_setelah_per_tahun'] ?? 0) }}">
            <input type="hidden" id="roi_cba_life" value="{{ (int)($request->economic_life) }}">

            {{-- BAGIAN ATAS: Summary Input - 2 Kotak Berdampingan --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
                {{-- Kotak Kiri: Investasi Aset --}}
                <div style="background:linear-gradient(135deg,#fee2e2,#fecaca);border:2px solid#fca5a5;border-radius:12px;padding:20px;text-align:center;">
                    <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">
                        <i class="fas fa-shopping-cart"></i> Investasi Awal
                    </div>
                    <div id="roi_summary_investment" style="font-size:32px;font-weight:900;color:#dc2626;line-height:1;">Rp 15.000.000</div>
                    <div style="font-size:11px;color:#991b1b;margin-top:6px;">Harga Pembelian Aset</div>
                </div>
                {{-- Kotak Kanan: Total Manfaat --}}
                <div style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);border:2px solid#6ee7b7;border-radius:12px;padding:20px;text-align:center;">
                    <div style="font-size:11px;font-weight:700;color:#065f46;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">
                        <i class="fas fa-chart-line"></i> Total Benefit
                    </div>
                    <div id="roi_summary_benefit" style="font-size:32px;font-weight:900;color:#059669;line-height:1;">Rp 11.160.000</div>
                    <div style="font-size:11px;color:#065f46;margin-top:6px;">Benefit Selama Masa Pakai</div>
                </div>
            </div>

            {{-- BAGIAN TENGAH: Rumus & Matematika Transparan --}}
            <div style="background:#f8fafc;border:2px solid #e2e8f0;border-radius:12px;padding:20px;margin-bottom:24px;">
                <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.8px;margin-bottom:14px;text-align:center;">
                    <i class="fas fa-function"></i> RUMUS PERHITUNGAN ROI
                </div>

                {{-- Rumus ROI--}}
                <div style="background:white;border:1px solid #cbd5e1;border-radius:8px;padding:14px;margin-bottom:12px;">
                    <div style="font-size:13px;color:#475569;margin-bottom:6px;font-weight:600;">ROI:</div>
                    <div style="font-size:15px;font-weight:700;color:#1e293b;line-height:1.6;">
                        ROI = <span style="color:#8b5cf6;">((Total Benefit - Investasi Awal) / Investasi Awal)</span> × 100%
                    </div>
                </div>

                {{-- Rumus ROI Tahunan --}}
                <div style="background:white;border:1px solid #cbd5e1;border-radius:8px;padding:14px;">
                    <div style="font-size:13px;color:#475569;margin-bottom:6px;font-weight:600;">ROI Tahunan:</div>
                    <div style="font-size:15px;font-weight:700;color:#1e293b;line-height:1.6;">
                        ROI Tahunan = <span style="color:#10b981;">ROI Total/ Masa Pakai (Tahun)</span>
                    </div>
                </div>
            </div>

            {{-- BAGIAN BAWAH: Hasil Akhir (2 ROI Side by Side) --}}
            <div id="roiMiniHeader" style="border-radius:14px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,0.12);margin-bottom:24px;">
                <div style="background:linear-gradient(135deg,#10b981,#059669);padding:28px 24px;color:white;">
                    <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:1.5px;opacity:0.9;margin-bottom:16px;text-align:center;">
                        HASIL ROI
                    </div>
                    {{-- FIX: grid-template-columns diubah dari "1fr 1fr" menjadi "1fr auto 1fr"
                         supaya 3 elemen (ROI, garis pembatas, ROI Tahunan) muat dalam 3 kolom.
                         Sebelumnya hanya ada 2 kolom untuk 3 elemen, sehingga ROI Tahunan
                         terlempar ke baris baru (numpuk ke bawah). --}}
                    <div style="display:grid;grid-template-columns:1fr auto 1fr;gap:20px;margin-bottom:16px;align-items:center;">
                        <div style="text-align:center;">
                            <div style="font-size:11px;font-weight:600;opacity:0.85;margin-bottom:8px;text-transform:uppercase;letter-spacing:1px;">ROI</div>
                            <div id="roi_res_pct" style="font-size:42px;font-weight:900;line-height:1;text-shadow:0 4px 16px rgba(0,0,0,0.25);">—</div>
                        </div>
                        <div style="border-left:1px solid rgba(255,255,255,0.3);align-self:stretch;"></div>
                        <div style="text-align:center;">
                            <div style="font-size:11px;font-weight:600;opacity:0.85;margin-bottom:8px;text-transform:uppercase;letter-spacing:1px;">ROI Tahunan</div>
                            <div id="roi_res_tahunan_pct" style="font-size:42px;font-weight:900;line-height:1;text-shadow:0 4px 16px rgba(0,0,0,0.25);">—</div>
                        </div>
                    </div>
                    <div style="text-align:center;">
                        <div id="roi_res_verdict" style="display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,0.25);padding:10px 20px;border-radius:30px;font-size:15px;font-weight:700;">
                            <i class="fas fa-check-circle"></i> <span>LAYAK</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Input Section --}}
            <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;padding:20px;margin-bottom:16px;">
               

                <div class="form-group" style="margin-bottom:14px;">
                    
                    <div class="input-rp">
                        <span>Rp</span>
                        @php
    $cbaMonthly = 0;
    if (!empty($cba)) {
        $cbaTotalBen = $cba['total_penghematan'] ?? $cba['total_benefit'] ?? 0;
        if ($cbaTotalBen > 0) {
            $cbaMonthly = (int)($cbaTotalBen / 12);
        }
    }
    $defaultMonthly = $cbaMonthly > 0 ? $cbaMonthly : (int)($request->expected_cashflow / 12);
@endphp
                        <input type="number" id="roi_cashflow" class="form-input-modal" 
                               value="{{ $defaultMonthly }}" 
                               min="1" step="1000" placeholder="Otomatis dari CBA"

                               style="background-color:#f0f9ff;cursor:not-allowed;"
                               oninput="onRoiInput()">
                    </div>
                    <div style="font-size:11px;color:#0369a1;margin-top:4px;">
                        <i class="fas fa-info-circle"></i> Nilai otomatis dari Penghematan/Thn ÷ 12 (tidak dapat diubah)
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:14px; display:none;">
                    <label class="form-label" style="font-size:13px;color:#374151;margin-bottom:6px;">🔧 Biaya Operasional (Total) <span style="color:#ef4444;">*</span></label>
                    
                    <div style="font-size:11px;color:#6b7280;margin-top:4px;">Total biaya operasional selama masa pakai (dari CBA per tahun × umur ekonomis)</div>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" style="font-size:13px;color:#374151;margin-bottom:6px;">📅 Estimasi Masa Pakai <span style="color:#ef4444;">*</span></label>
                    <div style="position:relative;">
                        <input type="number" id="roi_life" class="form-input-modal" value="{{ (int)$request->economic_life }}" min="1" max="50" step="1" placeholder="5" oninput="onRoiInput()" style="padding-right:70px;">
                        <span style="position:absolute;right:14px;top:50%;transform:translateY(-50%);color:#6b7280;font-weight:600;font-size:13px;pointer-events:none;">Tahun</span>
                    </div>
                </div>
            </div>

            <div id="roi_high_warning" style="display:none;margin-top:12px;background:#fefce8;border:1.5px solid #fde047;border-radius:10px;padding:12px 16px;display:flex;align-items:flex-start;gap:10px;">
                <i class="fas fa-exclamation-triangle" style="color:#ca8a04;font-size:16px;flex-shrink:0;margin-top:1px;"></i>
                <div>
                    <div style="font-weight:700;color:#854d0e;font-size:13px;margin-bottom:3px;">ROI sangat tinggi — Periksa kembali data</div>
                    <div style="font-size:12px;color:#92400e;">Pastikan nilai penghematan sudah sesuai. ROI di atas 300% jarang terjadi.</div>
                </div>
            </div>
        </div>
        <div class="mini-modal-footer" style="padding:16px 24px;">
            <button type="button" class="btn-secondary" onclick="closeRoiModal()"><i class="fas fa-times"></i> Tutup</button>
            <button type="button" id="btnApplyRoi" class="btn-submit" onclick="applyRoiResult()" style="background:linear-gradient(135deg,#10b981,#059669);padding:11px 24px;font-weight:700;" disabled>
                <i class="fas fa-save"></i> Simpan ROI
            </button>
        </div>
    </div>
</div>

{{-- ══════════════ MINI MODAL: Payback Period ══════════════ --}}
<div class="mini-modal-overlay" id="pbpModal">
    <div class="mini-modal">
        <div class="mini-modal-header purple">
            <h5><i class="fas fa-clock"></i> Kalkulator Payback Period</h5>
            <button type="button" class="btn-close" onclick="closePbpModal()">×</button>
        </div>
        <div class="mini-modal-body">
            <p style="color:var(--text-muted);font-size:13px;margin:0 0 18px 0;">Estimasi waktu yang dibutuhkan untuk mengembalikan seluruh modal investasi awal.</p>

            <div style="background:var(--bg-card);border:1px solid #d8b4fe;border-radius:10px;padding:14px 18px;margin-bottom:18px;display:flex;align-items:center;gap:14px;">
                <div style="background:var(--pink-500);color:white;width:40px;height:40px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-lock" style="font-size:14px;"></i>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:700;color:var(--pink-600);text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">Investasi Awal — Otomatis dari Data Aset</div>
                    <div style="font-size:20px;font-weight:900;color:#3b0764;">Rp {{ number_format($request->estimated_price * $request->quantity, 0, ',', '.') }}</div>
                    <div style="font-size:11px;color:var(--pink-600);margin-top:2px;">{{ $request->quantity }} unit × Rp {{ number_format($request->estimated_price, 0, ',', '.') }}</div>
                </div>
                <input type="hidden" id="pbp_investment" value="{{ (int)($request->estimated_price * $request->quantity) }}">
            </div>

            {{-- BAGIAN ATAS: Summary Input - 2 Kotak Berdampingan --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
                {{-- Kotak Kiri: Investasi Awal --}}
                <div style="background:linear-gradient(135deg,#fce7f3,#fbcfe8);border:2px solid#f9a8d4;border-radius:12px;padding:20px;text-align:center;">
                    <div style="font-size:11px;font-weight:700;color:#831843;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">
                        <i class="fas fa-coins"></i> Investasi Awal
                    </div>
                    <div style="font-size:32px;font-weight:900;color:var(--pink-600);line-height:1;">
                        Rp {{ number_format($request->estimated_price * $request->quantity, 0, ',', '.') }}
                    </div>
                    <div style="font-size:11px;color:#831843;margin-top:6px;">Investasi yang Harus Dikembalikan</div>
                </div>
                {{-- Kotak Kanan: Manfaat Tahunan --}}
                <div style="background:linear-gradient(135deg,#ddd6fe,#c4b5fd);border:2px solid#a78bfa;border-radius:12px;padding:20px;text-align:center;">
                    <div style="font-size:11px;font-weight:700;color:#4c1d95;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">
                        <i class="fas fa-chart-bar"></i> Benefit Tahunan
                    </div>
                    <div id="pbp_summary_annual" style="font-size:32px;font-weight:900;color:#7c3aed;line-height:1;">Rp 5.000.000</div>
                    <div style="font-size:11px;color:#4c1d95;margin-top:6px;">Benefit per Tahun</div>
                </div>
            </div>

            {{-- BAGIAN TENGAH: Rumus & Matematika Transparan --}}
            <div style="background:#f8fafc;border:2px solid #e2e8f0;border-radius:12px;padding:20px;margin-bottom:24px;">
                <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.8px;margin-bottom:14px;text-align:center;">
                    <i class="fas fa-function"></i> RUMUS PERHITUNGAN PAYBACK PERIOD
                </div>
                
                {{-- Rumus --}}
                <div style="background:white;border:1px solid #cbd5e1;border-radius:8px;padding:14px;text-align:center;">
                    <div style="font-size:15px;font-weight:700;color:#1e293b;line-height:1.6;">
                        PBP = <span style="color:var(--pink-600);">Investasi Awal</span> / <span style="color:#7c3aed;">Benefit Tahunan</span>
                    </div>
                </div>
            </div>

            {{-- BAGIAN BAWAH: Hasil Akhir --}}
            <div style="border-radius:14px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,0.12);margin-bottom:20px;">
                <div style="background:linear-gradient(135deg,#f0197d,var(--pink-600));padding:28px 24px;text-align:center;color:white;">
                    <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:1.5px;opacity:0.9;margin-bottom:10px;">
                        HASIL PAYBACK PERIOD
                    </div>
                    <div id="pbp_res_yr" style="font-size:56px;font-weight:900;line-height:1;text-shadow:0 4px 16px rgba(0,0,0,0.25);">—</div>
                    <div id="pbp_res_mo" style="font-size:14px;color:rgba(255,255,255,0.8);margin-top:10px;">Modal kembali dalam berapa lama?</div>
                </div>
            </div>

            {{-- Tabel Simulasi Tahunan (Selalu Muncul) --}}
            <div style="border:1px solid var(--pink-200);border-radius:10px;overflow:hidden;margin-bottom:20px;">
                <div style="background:var(--pink-100);padding:12px 16px;border-bottom:1px solid var(--pink-200);">
                    <div style="font-size:13px;font-weight:700;color:var(--pink-700);">
                        <i class="fas fa-table"></i> Tabel Estimasi Payback
                    </div>
                </div>
                <table class="payback-table" style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr style="background:var(--pink-50);">
                            <th style="padding:10px;text-align:left;font-size:12px;color:var(--pink-700);font-weight:600;">Tahun</th>
                            <th style="padding:10px;text-align:right;font-size:12px;color:var(--pink-700);font-weight:600;">Manfaat Tahunan</th>
                            <th style="padding:10px;text-align:right;font-size:12px;color:var(--pink-700);font-weight:600;">Saldo Kumulatif</th>
                            <th style="padding:10px;text-align:center;font-size:12px;color:var(--pink-700);font-weight:600;">Status</th>
                        </tr>
                    </thead>
                    <tbody id="pbpMiniTableBody"></tbody>
                </table>
            </div>

            {{-- Form Input Section --}}
            <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;padding:20px;margin-top:20px;">
                
                
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" style="font-size:13px;color:#374151;margin-bottom:6px;">
                        💰 Benefit / Manfaat Bersih per Bulan <span style="color:#ef4444;">*</span>
                        <span style="font-size:11px;font-weight:400;color:var(--pink-500);margin-left:8px;"><i class="fas fa-link"></i> Tersinkron dengan ROI</span>
                    </label>
                    <div class="input-rp">
                        <span>Rp</span>
                        <input type="number" id="pbp_cashflow" class="form-input-modal" value="{{ (int)($request->expected_cashflow / 12) }}" min="1" step="1000" oninput="onPbpInput()">
                    </div>
                    <div style="margin-top:6px;font-size:11px;color:var(--pink-600);background:var(--bg-card);border:1px solid #d8b4fe;border-radius:6px;padding:6px 10px;">
                        <i class="fas fa-info-circle"></i>
                        Manfaat Tahunan = Benefit /Bln × 12 = <strong id="pbp_annual_preview">—</strong>
                    </div>
                </div>
            </div>

            <input type="hidden" id="pbp_investment" value="{{ (int)($request->estimated_price * $request->quantity) }}">
        </div>
        <div class="mini-modal-footer">
            <button type="button" class="btn-secondary" onclick="closePbpModal()">Tutup</button>
            <button type="button" id="btnApplyPbp" class="btn-submit" onclick="applyPbpResult()" style="background:var(--pink-500);padding:11px 24px;" disabled>
                <i class="fas fa-check"></i> Simpan &amp; Terapkan Hasil
            </button>
        </div>
    </div>
</div>


{{-- ══════════════ MINI MODAL: BCR ══════════════ --}}
<div class="mini-modal-overlay" id="bcrModal">
    <div class="mini-modal" style="max-width:600px;">
        <div class="mini-modal-header cyan">
            <h5><i class="fas fa-balance-scale"></i> Kalkulator Benefit-Cost Ratio (BCR)</h5>
            <button type="button" class="btn-close" onclick="closeBcrModal()">×</button>
        </div>
        <div class="mini-modal-body">
            {{-- Info Banner --}}
            <div style="background:#e0f2fe;border-left:4px solid #0284c7;padding:12px 16px;margin-bottom:20px;border-radius:6px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <i class="fas fa-info-circle" style="color:#0369a1;font-size:18px;"></i>
                    <div style="flex:1;">
                        <div style="font-size:12px;font-weight:700;color:#0c4a6e;margin-bottom:3px;">
                            Investasi Awal Sudah Otomatis
                        </div>
                        <div style="font-size:11px;color:#075985;line-height:1.5;">
                            Nilai investasi awal (Rp {{ number_format($request->estimated_price * $request->quantity, 0, ',', '.') }}) diambil dari pengajuan staff. Anda hanya perlu mengisi <strong>Benefit per Bulan</strong> dan <strong>Masa Pakai</strong>.
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" id="bcr_investment" value="{{ (int)($request->estimated_price * $request->quantity) }}">
            <input type="hidden" id="bcr_extra_cost" value="0">

            {{-- BAGIAN ATAS: Summary Input (2 Kotak Berdampingan) --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
                {{-- Kotak Kiri: Total Biaya --}}
                <div style="background:linear-gradient(135deg,#fee2e2,#fecaca);border:2px solid#fca5a5;border-radius:12px;padding:20px;text-align:center;">
                    <div style="font-size:11px;font-weight:700;color:#991b1b;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">
                        <i class="fas fa-coins"></i> Total Biaya
                    </div>
                    <div id="bcr_summary_cost" style="font-size:32px;font-weight:900;color:#dc2626;line-height:1;">
                        Rp {{ number_format($request->estimated_price * $request->quantity, 0, ',', '.') }}
                    </div>
                    <div style="font-size:11px;color:#991b1b;margin-top:6px;">
                        Investasi Awal
                        <i class="fas fa-lock" style="margin-left:4px;" title="Otomatis dari pengajuan staff"></i>
                    </div>
                </div>
                {{-- Kotak Kanan: Total Manfaat --}}
                <div style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);border:2px solid#6ee7b7;border-radius:12px;padding:20px;text-align:center;">
                    <div style="font-size:11px;font-weight:700;color:#065f46;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">
                        <i class="fas fa-chart-line"></i> Total Benefit
                    </div>
                    <div id="bcr_summary_benefit" style="font-size:32px;font-weight:900;color:#059669;line-height:1;">Rp 0</div>
                    <div style="font-size:11px;color:#065f46;margin-top:6px;">Manfaat Selama Masa Pakai</div>
                </div>
            </div>

            {{-- BAGIAN TENGAH: Rumus (TETAP/TIDAK BERUBAH) --}}
            <div style="background:#f8fafc;border:2px solid #e2e8f0;border-radius:12px;padding:20px;margin-bottom:24px;">
                <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.8px;margin-bottom:14px;text-align:center;">
                    <i class="fas fa-function"></i> RUMUS PERHITUNGAN BCR
                </div>
                
                <div style="background:white;border:1px solid #cbd5e1;border-radius:8px;padding:14px;text-align:center;">
                    <div style="font-size:15px;font-weight:700;color:#1e293b;line-height:1.6;">
                        BCR = <span style="color:#059669;">Total Benefit</span> / <span style="color:#dc2626;">Investasi Awal</span>
                    </div>
                    <div style="font-size:12px;color:#64748b;margin-top:8px;font-style:italic;">
                        BCR ≥ 1 → Menguntungkan  |  BCR < 1 → Tidak Menguntungkan
                    </div>
                </div>
            </div>

            {{-- BAGIAN BAWAH: Hasil Akhir --}}
            <div id="bcrResultHeader" style="border-radius:14px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,0.12);margin-bottom:24px;">
                <div style="background:linear-gradient(135deg,#0ea5e9,#0284c7);padding:28px 24px;text-align:center;color:white;">
                    <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:1.5px;opacity:0.9;margin-bottom:10px;">
                        HASIL BCR
                    </div>
                    <div id="bcr_res_val" style="font-size:72px;font-weight:900;line-height:1;text-shadow:0 4px 16px rgba(0,0,0,0.25);">—</div>
                    <div id="bcr_res_verdict" style="margin-top:16px;display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,0.25);padding:10px 20px;border-radius:30px;font-size:15px;font-weight:700;">
                        <i class="fas fa-calculator"></i> <span>Masukkan data</span>
                    </div>
                </div>
            </div>

            {{-- Form Input Section --}}
            <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;padding:20px;">
                
                
                <div class="form-group" style="margin-bottom:14px;">

                    <div class="input-rp">
                        @php
                            $cbaMonthlyBcr = 0;
                            if (!empty($cba)) {
                                $cbaTotalBenBcr = $cba['total_penghematan'] ?? $cba['total_benefit'] ?? 0;
                                $ecoLifeBcr = $request->economic_life ?? 1;
                                if ($cbaTotalBenBcr > 0 && $ecoLifeBcr > 0) {
                                    $cbaMonthlyBcr = (int)(($cbaTotalBenBcr / $ecoLifeBcr) / 12);
                                }
                            }
                            $defaultMonthlyBcr = $cbaMonthlyBcr > 0 ? $cbaMonthlyBcr : (int)($request->expected_cashflow / 12);
                        @endphp
                        <input type="number" id="bcr_cashflow" class="form-input-modal" 
                               value="{{ $defaultMonthlyBcr }}" 
                               min="1" step="1000"
                               readonly
                               style="background-color:#f0f9ff;cursor:not-allowed;"
                               oninput="onBcrInput()">
                    </div>
                   
                    <div style="margin-top:6px;font-size:11px;color:#0369a1;background:#f0f9ff;border:1px solid #bae6fd;border-radius:6px;padding:6px 10px;">
                        <i class="fas fa-info-circle"></i>
                        Manfaat Tahunan = per Bulan × 12 = <strong id="bcr_annual_preview">—</strong>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" style="font-size:13px;color:#374151;margin-bottom:6px;">📅 Estimasi Masa Pakai <span style="color:#ef4444;">*</span></label>
                    <div style="position:relative;">
                        <input type="number" id="bcr_life" class="form-input-modal" value="{{ (int)$request->economic_life }}" min="1" max="50" step="1" placeholder="5" oninput="onBcrInput()" style="padding-right:70px;">
                        <span style="position:absolute;right:14px;top:50%;transform:translateY(-50%);color:#6b7280;font-weight:600;font-size:13px;pointer-events:none;">Tahun</span>
                    </div>
                </div>
            </div>

            {{-- Info Helper - Field sudah auto-fill --}}
            <div style="background:#d1fae5;border:2px solid#6ee7b7;border-radius:10px;padding:14px 16px;margin-top:16px;display:flex;align-items:start;gap:12px;">
                <i class="fas fa-check-circle" style="color:#059669;font-size:20px;margin-top:2px;"></i>
                <div style="flex:1;">
                    <div style="font-weight:700;color:#065f46;font-size:13px;margin-bottom:4px;">✅ Semua Data Sudah Otomatis Terisi</div>
                    <div style="font-size:12px;color:#047857;line-height:1.6;">
                        <strong>Benefit per Bulan</strong> dan <strong>Masa Pakai</strong> sudah diisi dari data pengajuan staff.<br>
                        <em>Investasi Awal juga sudah otomatis.</em><br>
                        <strong>Tombol Simpan sudah aktif!</strong> Anda bisa langsung klik atau edit nilai jika perlu.
                    </div>
                </div>
            </div>
        </div>
        <div class="mini-modal-footer">
            <button type="button" class="btn-secondary" onclick="closeBcrModal()"><i class="fas fa-times"></i> Tutup</button>
            <button 
                type="button" 
                id="btnApplyBcr" 
                class="btn-submit" 
                onclick="applyBcrResult()" 
                style="background:#0284c7;padding:11px 24px;" 
                disabled
                title="Isi Benefit per Bulan dan Masa Pakai untuk mengaktifkan tombol"
            >
                <i class="fas fa-check"></i> Simpan &amp; Terapkan Hasil
            </button>
        </div>
    </div>
</div>


{{-- ══════════════ MAIN MODAL: 2-Step Review ══════════════ --}}
<div class="modal-overlay" id="reviewModal">
    <div class="modal-content">
        <div class="modal-header">
            <h5><i class="fas fa-chart-line"></i> Analisis &amp; Keputusan Finance</h5>
            <button type="button" class="btn-close" onclick="closeReviewModal()">×</button>
        </div>

        <div class="step-bar">
            <div class="step-item active" id="stepItem1">
                <div class="step-num">1</div><span>Ringkasan ROI</span>
            </div>
            <div class="step-divider" id="stepDiv1"></div>
            <div class="step-item" id="stepItem2">
                <div class="step-num">2</div><span>Keputusan</span>
            </div>
        </div>

        {{-- Step 1 --}}
        <div class="step-panel active" id="panel1">
            <div class="modal-body">
                <p style="color:var(--text-muted);font-size:13px;margin:0 0 18px 0;">Ringkasan hasil kalkulasi ROI, Payback Period, dan BCR.</p>

                <div class="formula-box" style="margin-bottom:16px;">
                    <div class="formula-box-title"><i class="fas fa-function"></i> Rumus yang Digunakan</div>
                    <div class="formula-line">Total Benefit = Benefit /Bln × 12 × Masa Pakai</div>
                    <div class="formula-line">ROI= (Total Benefit − Investasi Awal) ÷ Investasi Awal × 100%</div>
                    <div class="formula-line">Payback = Investasi Awal ÷ Benefit Tahunan</div>
                    <div class="formula-line">BCR = Total Benefit ÷ Investasi Awal &nbsp;(≥ 1 = Menguntungkan)</div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(4, 1fr);gap:10px;margin-bottom:18px;">
                    <div style="border:2px solid var(--pink-200);border-radius:12px;overflow:hidden;">
                        <div style="background:linear-gradient(135deg,#f0197d,var(--pink-500));padding:16px;text-align:center;color:white;">
                            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;opacity:.8;margin-bottom:6px;">ROI</div>
                            <div id="sum_roi_big" style="font-size:24px;font-weight:900;line-height:1;margin-top:6px;">—</div>
                        </div>
                        <div style="padding:10px 14px;background:white;">
                            <div style="font-size:11px;color:var(--text-muted);word-break:break-all;">Benefit Total: <strong id="sum_net">—</strong></div>
                            <div style="font-size:11px;color:var(--text-muted);margin-top:3px;word-break:break-all;">Total Benefit: <strong id="sum_total">—</strong></div>
                        </div>
                    </div>
                    <div style="border:2px solid var(--pink-200);border-radius:12px;overflow:hidden;">
                        <div style="background:linear-gradient(135deg,#f0197d,var(--pink-500));padding:16px;text-align:center;color:white;">
                            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;opacity:.8;margin-bottom:6px;">ROI Tahunan</div>
                            <div id="sum_roi_tahunan_big" style="font-size:24px;font-weight:900;line-height:1;margin-top:6px;">—</div>
                        </div>
                        <div style="padding:10px 14px;background:white;">
                            <div style="font-size:11px;color:var(--text-muted);">Standar Min: <strong>10%</strong></div>
                            <div style="font-size:11px;color:var(--text-muted);margin-top:3px;">Status: <strong id="sum_roi_tahunan_status">—</strong></div>
                        </div>
                    </div>
                    <div style="border:2px solid var(--pink-200);border-radius:12px;overflow:hidden;">
                        <div style="background:linear-gradient(135deg,#f0197d,var(--pink-600));padding:16px;text-align:center;color:white;">
                            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;opacity:.8;margin-bottom:6px;">Payback Period</div>
                            <div id="sum_pbp_big" style="font-size:28px;font-weight:900;line-height:1;">—</div>
                        </div>
                        <div style="padding:10px 14px;background:white;">
                            <div style="font-size:12px;color:var(--text-muted);">Benefit /Bln: <strong id="sum_monthly">—</strong></div>
                            <div style="font-size:12px;color:var(--text-muted);margin-top:3px;">Manfaat/Tahun: <strong id="sum_annual">—</strong></div>
                        </div>
                    </div>
                    <div style="border:2px solid #bae6fd;border-radius:12px;overflow:hidden;">
                        <div style="background:linear-gradient(135deg,#0ea5e9,#0284c7);padding:16px;text-align:center;color:white;">
                            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;opacity:.8;margin-bottom:6px;">BCR</div>
                            <div id="sum_bcr_big" style="font-size:36px;font-weight:900;line-height:1;">—</div>
                        </div>
                        <div style="padding:10px 14px;background:white;">
                            <div style="font-size:12px;color:var(--text-muted);">Total Biaya: <strong id="sum_bcr_cost">—</strong></div>
                            <div style="font-size:12px;color:var(--text-muted);margin-top:3px;">Total Manfaat: <strong id="sum_bcr_benefit">—</strong></div>
                        </div>
                    </div>
                </div>
                <div class="roi-conclusion layak" id="sumConclusion">
                    <i class="fas fa-check-circle" id="sumConcIcon"></i>
                    <div>
                        <div id="sumConcText" style="font-size:15px;">Investasi LAYAK dilakukan</div>
                        <small id="sumConcSub" style="font-weight:400;opacity:.8;">—</small>
                    </div>
                </div>
                <button class="btn-next-step" onclick="goToStep2()">
                    <i class="fas fa-arrow-right"></i> Lanjut ke Keputusan
                </button>
            </div>
        </div>

        {{-- Step 2 --}}
        <div class="step-panel" id="panel2">
            <form action="{{ route('finance.requests.review', $request->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="decision-roi-summary" id="decisionSummary">
                        <i class="fas fa-chart-bar" style="font-size:28px;color:var(--pink-500);"></i>
                        <div>
                            <div style="font-weight:700;font-size:14px;color:#065f46;">Hasil Analisis Investasi</div>
                            <div style="font-size:13px;color:var(--text-primary);margin-top:4px;">
                                ROI: <strong id="ds_roi">—</strong> &nbsp;|&nbsp;
                                Payback: <strong id="ds_pbp">—</strong> &nbsp;|&nbsp;
                                BCR: <strong id="ds_bcr">—</strong> &nbsp;|&nbsp;
                                Kesimpulan: <strong id="ds_conclusion">—</strong>
                            </div>
                        </div>
                    </div>

                    <label class="form-label">Keputusan Finance <span style="color:#ef4444;">*</span></label>

                    <div class="decision-option" id="opt_accept" onclick="selectDecision('accepted')">
                        <input type="radio" name="decision" value="accepted" id="dec_accept">
                        <div class="decision-icon icon-accept"><i class="fas fa-check"></i></div>
                        <div>
                            <div style="font-weight:700;color:#065f46;">Terima Pengajuan</div>
                            <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Pengajuan diterima &amp; diteruskan ke Manager untuk persetujuan final</div>
                        </div>
                    </div>

                    <div class="decision-option" id="opt_reject" onclick="selectDecision('rejected')">
                        <input type="radio" name="decision" value="rejected" id="dec_reject">
                        <div class="decision-icon icon-reject"><i class="fas fa-times"></i></div>
                        <div>
                            <div style="font-weight:700;color:#991b1b;">Tolak Pengajuan</div>
                            <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Pengajuan ditolak berdasarkan hasil analisis investasi</div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top:18px;">
                        <label class="form-label">Catatan <span style="color:var(--text-muted);font-weight:400;">(opsional)</span></label>
                        <textarea name="notes" class="form-textarea" placeholder="Tambahkan catatan atau alasan keputusan..."></textarea>
                    </div>

                    <div style="background:var(--pink-100);padding:13px 16px;border-radius:8px;color:var(--pink-500);font-size:13px;">
                        <i class="fas fa-info-circle"></i>
                        Jika diterima, pengajuan akan diteruskan ke Manager untuk persetujuan final.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="goToStep1Review()">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </button>
                    <button type="submit" class="btn-submit" id="btnSubmit" disabled>
                        <i class="fas fa-paper-plane"></i> Kirim Rekomendasi ke Manager
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection


@section('scripts')
<script>
// Alert function untuk CBA required
function alertCbaRequired() {
    alert('⚠️ Silakan isi dan simpan Cost-Benefit Analysis (CBA) terlebih dahulu!\n\n' +
          'Klik tombol "Analisis Investasi (CBA)" untuk mengisi data CBA.');
    return false;
}

// Button click handlers dengan validasi CBA
function handleRoiClick() {
    var btn = document.getElementById('btnRoi');
    var cbaExists = btn && btn.getAttribute('data-cba-exists') === '1';
    if (cbaExists) {
        openRoiModal();
    } else {
        alertCbaRequired();
    }
}

function handlePbpClick() {
    var btn = document.getElementById('btnPbp');
    var cbaExists = btn && btn.getAttribute('data-cba-exists') === '1';
    if (cbaExists) {
        openPbpModal();
    } else {
        alertCbaRequired();
    }
}

function handleBcrClick() {
    var btn = document.getElementById('btnBcr');
    var cbaExists = btn && btn.getAttribute('data-cba-exists') === '1';
    if (cbaExists) {
        openBcrModal();
    } else {
        alertCbaRequired();
    }
}

// ╔══════════════════════════════════════════════════════════════════╗
// ║  RUMUS YANG BENAR:                                               ║
// ║  ROI     = (Total Benefit - Total Biaya) / Investasi Awal × 100% ║
// ║  Payback = Investasi Awal / Net Benefit per Tahun                ║
// ║            Net/Thn = Benefit/Thn - Biaya Operasional/Thn         ║
// ║  BCR     = Total Benefit / Total Biaya                           ║
// ║            (Total Biaya = Investasi Awal + Total Biaya Op)        ║
// ╚══════════════════════════════════════════════════════════════════╝

var INVESTMENT      = Number('{{ (int)($request->estimated_price * $request->quantity) }}') || 0;
var CASHFLOW_ANNUAL = Number('{{ (int)$request->expected_cashflow }}') || 0;
var CASHFLOW_MONTHLY = Math.round(CASHFLOW_ANNUAL / 12);
var ECON_LIFE       = Number('{{ (int)$request->economic_life }}') || 0;
var HAS_INVESTMENT_REPORT = {{ $request->investmentReport ? 'true' : 'false' }};

var roiResult = null;
var pbpResult = null;
var bcrResult = null;
var sharedMonthly = CASHFLOW_MONTHLY;

// Pre-populate jika investmentReport sudah ada
@if($request->investmentReport)
(function() {
    var inv          = {{ (int)($request->estimated_price * $request->quantity) }};
    var annual       = {{ (int)$request->investmentReport->annual_cashflow }};
    var life         = {{ (int)$request->investmentReport->economic_life }};
    var monthly      = Math.round(annual / 12);
    var totalBenefit = annual * life;
    var totalCost    = inv;
    var net          = totalBenefit - inv;
    
    var roiTotal     = {{ (float)$request->investmentReport->roi }};
    var roiTahunan   = {{ (float)$request->investmentReport->roi_tahunan }};
    var roi          = roiTotal;
    var isLayak      = roiTahunan >= 10;
    var payback      = {{ (float)$request->investmentReport->payback_period }};
    var bcr          = {{ (float)($request->cost_breakdown['bcr'] ?? 0) }};
    if (bcr <= 0 && inv > 0) {
        bcr = totalBenefit / inv;
    }

    roiResult = { roi, roiTahunan, roiTotal, net, total: totalBenefit, totalCost, annual, monthly, life, inv, isLayak };
    pbpResult = { payback, monthly, annual, inv };
    bcrResult = { bcr, total_benefit: totalBenefit, total_cost: totalCost, monthly, annual, life, inv, extra_cost: 0, isLayak: bcr >= 1 };
    sharedMonthly = monthly;
})();
@endif

// (Inisialisasi dijalankan di DOMContentLoaded di bagian INIT bawah)
function fmtRp(n) {
    var abs = Math.abs(n || 0), pre = n < 0 ? '-Rp' : 'Rp';
    return pre + Math.round(abs).toLocaleString('id-ID');
}
function fmtPayback(d) {
    if (!d || d >= 9999) return '> Umur Ekonomis';
    var y = Math.floor(d), m = Math.round((d - y) * 12);
    if (m >= 12) { y++; m = 0; }
    if (y === 0 && m === 0) return '0 Bulan';
    if (y === 0) return m + ' Bulan';
    if (m === 0) return y + ' Tahun';
    return y + ' Tahun ' + m + ' Bulan';
}
// Alias untuk konsistensi
function formatPayback(d) { return fmtPayback(d); }
function setText(id, html) { var el = document.getElementById(id); if (el) el.innerHTML = html; }
function flashCell(id) {
    var el = document.getElementById(id); if (!el) return;
    el.classList.remove('flash-anim'); void el.offsetWidth; el.classList.add('flash-anim');
}

// ══════════════════════════════════════════════════════
// RUMUS INTI
// Rumus yang benar:
//   ROI= (Total Benefit - Investasi Awal) / Investasi Awal × 100%
//   BCR            = Total Benefit / Investasi Awal
//   Payback Period = Investasi Awal / Benefit Tahunan
// ══════════════════════════════════════════════════════
function computeROI(baseCost, implCost, annualBenefit, life) {
    // Gunakan Total Penghematan dari CBA (sudah total selama umur ekonomis) jika tersedia
    var cbaTotalBenefit = {{ $cbaTotalBenefit ?? 0 }};
    
    // Jika ada CBA data, gunakan langsung (sudah total). Jika tidak, hitung dari annualBenefit
    var totalBenefit     = cbaTotalBenefit > 0 ? cbaTotalBenefit : (annualBenefit * life);
    var annual           = life > 0 ? (totalBenefit / life) : annualBenefit;
    var net              = totalBenefit - baseCost;
    var roiTotal         = baseCost > 0 ? (net / baseCost) * 100 : 0;
    var roiTahunan       = life > 0 ? roiTotal / life : 0;
    return { 
        annual, 
        totalBenefit, 
        net, 
        roi: roiTotal, 
        roiTahunan, 
        roiTotal, 
        isLayak: roiTotal > 0 
    };
}

function computePBP(investasiAwal, monthly, opMonthly) {
    var annual = monthly * 12;
    return annual > 0 ? (investasiAwal / annual) : 9999;
}

function computeBCR(totalBenefit, investasiAwal) {
    return investasiAwal > 0 ? (totalBenefit / investasiAwal) : 0;
}

function buildPaybackRows(investasi, monthly, life) {
    var annual = monthly * 12;
    var cumulative = -investasi;
    var html = '';
    
    // Tahun 0
    html += '<tr>' +
            '<td>Tahun 0</td>' +
            '<td>—</td>' +
            '<td style="color:#dc2626;font-weight:700;">' + fmtRp(cumulative) + '</td>' +
            '<td style="color:#dc2626;font-weight:700;"><i class="fas fa-arrow-down"></i> Investasi Awal</td>' +
            '</tr>';
            
    for (var y = 1; y <= life; y++) {
        var prevCumulative = cumulative;
        cumulative += annual;
        
        var isBreakeven = (prevCumulative < 0 && cumulative >= 0);
        var trClass = isBreakeven ? 'class="breakeven-row"' : (cumulative >= 0 ? 'class="recovered-row"' : '');
        
        var statusText = '';
        if (cumulative < 0) {
            statusText = '<span style="color:#dc2626;font-weight:600;"><i class="fas fa-undo"></i> Dalam Pemulihan</span>';
        } else if (isBreakeven) {
            statusText = '<span style="color:#ca8a04;font-weight:800;"><i class="fas fa-check-double"></i> Impas (Payback)</span>';
        } else {
            statusText = '<span style="color:#059669;font-weight:600;"><i class="fas fa-check-circle"></i> Net Profit</span>';
        }
        
        var cumulativeText = cumulative >= 0 
            ? '<span style="color:#059669;font-weight:700;">+' + fmtRp(cumulative) + '</span>' 
            : '<span style="color:#dc2626;font-weight:700;">' + fmtRp(cumulative) + '</span>';
            
        html += '<tr ' + trClass + '>' +
                '<td>Tahun ' + y + '</td>' +
                '<td>' + fmtRp(annual) + '</td>' +
                '<td>' + cumulativeText + '</td>' +
                '<td>' + statusText + '</td>' +
                '</tr>';
    }
    return html;
}
function updateSideBadges() {
    // ROI badge & subtext
    var roiBadge = document.getElementById('sideRoiBadge');
    var roiSub = document.getElementById('sideRoiSub');
    if (roiBadge) {
        if (roiResult) {
            roiBadge.textContent = roiResult.roiTotal.toFixed(2) + '%';
            roiBadge.className = 'qc-badge done-good';
            if (roiSub) {
                roiSub.textContent = 'MP: ' + roiResult.roiTotal.toFixed(2).replace('.', ',') + '% | Thn: ' + roiResult.roiTahunan.toFixed(2).replace('.', ',') + '%';
            }
        } else {
            roiBadge.textContent = 'Belum';
            roiBadge.className = 'qc-badge pending';
        }
    }

    // Payback badge & subtext
    var pbpBadge = document.getElementById('sidePbpBadge');
    var pbpSub = document.getElementById('sidePbpSub');
    if (pbpBadge) {
        if (pbpResult) {
            pbpBadge.textContent = fmtPayback(pbpResult.payback);
            pbpBadge.className = 'qc-badge done-pbp';
            if (pbpSub) {
                pbpSub.textContent = 'Payback Period: ' + fmtPayback(pbpResult.payback);
            }
        } else {
            pbpBadge.textContent = 'Belum';
            pbpBadge.className = 'qc-badge pending';
        }
    }

    // BCR badge & subtext
    var bcrBadge = document.getElementById('sideBcrBadge');
    var bcrSub = document.getElementById('sideBcrSub');
    if (bcrBadge) {
        if (bcrResult) {
            bcrBadge.textContent = bcrResult.bcr.toFixed(2);
            bcrBadge.className = 'qc-badge done-bcr';
            if (bcrSub) {
                bcrSub.textContent = 'Benefit-Cost Ratio: ' + bcrResult.bcr.toFixed(2);
            }
        } else {
            bcrBadge.textContent = 'Belum';
            bcrBadge.className = 'qc-badge pending';
        }
    }
}

function updateLock() {
    var btn = document.getElementById('btnOpenReview');
    var dotRoi = document.getElementById('dot_roi');
    var dotPbp = document.getElementById('dot_pbp');
    var dotBcr = document.getElementById('dot_bcr');
    var hint = document.getElementById('lockHint');
    var notice = document.getElementById('lockNotice');

    var hasRoi = !!roiResult;
    var hasPbp = !!pbpResult;
    var hasBcr = !!bcrResult;

    if (dotRoi) {
        if (hasRoi) dotRoi.classList.add('filled');
        else dotRoi.classList.remove('filled');
    }
    if (dotPbp) {
        if (hasPbp) dotPbp.classList.add('filled');
        else dotPbp.classList.remove('filled');
    }
    if (dotBcr) {
        if (hasBcr) dotBcr.classList.add('filled');
        else dotBcr.classList.remove('filled');
    }

    var allCalculated = hasRoi && hasPbp && hasBcr;
    if (btn) {
        btn.disabled = !allCalculated;
    }

    if (notice) {
        if (allCalculated) {
            notice.className = 'lock-notice hidden';
            notice.style.display = 'none';
        } else {
            notice.className = 'lock-notice';
            notice.style.display = 'flex';
            
            var missing = [];
            if (!hasRoi) missing.push('ROI');
            if (!hasPbp) missing.push('Payback Period');
            if (!hasBcr) missing.push('BCR');
            if (hint) {
                hint.textContent = 'Hitung ' + missing.join(', ') + ' terlebih dahulu';
            }
        }
    }
}

function updateQcSummary() {
    if (!roiResult || !pbpResult || !bcrResult) return;

    var roiValEl = document.getElementById('qcRoiVal');
    var pbpValEl = document.getElementById('qcPbpVal');
    var bcrValEl = document.getElementById('qcBcrVal');
    var chipLayakEl = document.getElementById('qcChipLayak');
    var chipBcrEl = document.getElementById('qcChipBcr');
    var hintEl = document.getElementById('qcHint');

    var roiTahunanValEl = document.getElementById('qcRoiTahunanVal');
    if (roiValEl) {
        roiValEl.textContent = roiResult.roiTotal.toFixed(2) + '%';
        roiValEl.style.color = roiResult.roiTotal >= 0 ? '#059669' : '#dc2626';
    }
    if (roiTahunanValEl) {
        roiTahunanValEl.textContent = roiResult.roiTahunan.toFixed(2) + '%';
        roiTahunanValEl.style.color = roiResult.roiTahunan >= 10 ? '#059669' : '#dc2626';
    }
    if (pbpValEl) {
        pbpValEl.textContent = fmtPayback(pbpResult.payback);
    }
    if (bcrValEl) {
        bcrValEl.textContent = bcrResult.bcr.toFixed(2);
        bcrValEl.style.color = bcrResult.isLayak ? '#0284c7' : '#dc2626';
    }

    var isLayak = roiResult.isLayak && bcrResult.isLayak;
    
    // Tambahkan logika Payback vs Umur Ekonomis
    // Payback < Umur Ekonomis = Layak
    var umurEkonomisBulan = roiResult.life * 12;
    var isPaybackLayak = pbpResult.payback < roiResult.life; // payback dalam tahun, life dalam tahun
    
    // Investasi layak jika: ROI positif DAN BCR >= 1 DAN Payback < Umur Ekonomis
    isLayak = isLayak && isPaybackLayak;

    if (chipLayakEl) {
        chipLayakEl.textContent = isLayak ? 'Layak dilakukan' : 'Tidak layak';
        chipLayakEl.style.background = isLayak ? '#d1fae5' : '#fee2e2';
        chipLayakEl.style.color = isLayak ? '#065f46' : '#991b1b';
    }

    if (chipBcrEl) {
        chipBcrEl.textContent = 'BCR ' + bcrResult.bcr.toFixed(2);
        chipBcrEl.style.background = bcrResult.isLayak ? '#e0f2fe' : '#fee2e2';
        chipBcrEl.style.color = bcrResult.isLayak ? '#0369a1' : '#991b1b';
    }

    if (hintEl) {
        hintEl.style.display = 'none';
    }
}

function updateDAICard() {
    var badge = document.getElementById('daiLiveBadge');
    if (badge) badge.style.display = 'inline-flex';

    if (roiResult) {
        var mr = document.getElementById('dai_monthly_row'), me = document.getElementById('dai_monthly');
        if (mr) mr.style.display = '';
        if (me) me.innerHTML = '<strong style="color:#0369a1;">' + fmtRp(roiResult.monthly) + ' / bln</strong><small style="color:var(--text-muted);display:block;margin-top:2px;">(Tahunan: ' + fmtRp(roiResult.annual) + ')</small>';

        var tbr = document.getElementById('dai_total_benefit_row'), tbe = document.getElementById('dai_total_benefit');
        if (tbr) tbr.style.display = '';
        if (tbe) tbe.innerHTML = '<strong style="color:var(--pink-500);">' + fmtRp(roiResult.total) + '</strong><small style="color:var(--text-muted);display:block;margin-top:2px;">(' + fmtRp(roiResult.monthly) + '/bln × 12 × ' + roiResult.life + ' thn)</small>';

        var roiRow = document.getElementById('dai_roi_row'), roiEl = document.getElementById('dai_roi');
        if (roiRow) roiRow.style.display = '';
        if (roiEl) roiEl.innerHTML = '<div style="font-size: 16px; font-weight: 800; color:' + (roiResult.roiTotal >= 0 ? '#059669' : '#dc2626') + ';">ROI: ' + roiResult.roiTotal.toFixed(2) + '%</div>' +
                                      '<div style="font-size: 14px; font-weight: 700; color:' + (roiResult.roiTahunan >= 10 ? '#059669' : '#dc2626') + '; margin-top: 4px;">ROI Tahunan: ' + roiResult.roiTahunan.toFixed(2) + '%</div>';

        var concRow = document.getElementById('dai_conclusion_row'), concEl = document.getElementById('dai_conclusion');
        if (concRow) concRow.style.display = '';
        if (concEl) {
            var col = roiResult.isLayak ? '#065f46' : '#991b1b';
            var bg  = roiResult.isLayak ? '#d1fae5' : '#fee2e2';
            var ic  = roiResult.isLayak ? 'check-circle' : 'times-circle';
            concEl.innerHTML = '<span style="display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;background:' + bg + ';color:' + col + ';"><i class="fas fa-' + ic + '"></i>' + (roiResult.isLayak ? 'Layak' : 'Tidak Layak') + '</span>';
        }
    }

    if (pbpResult) {
        var pbpRow = document.getElementById('dai_pbp_row'), pbpEl = document.getElementById('dai_pbp');
        if (pbpRow) pbpRow.style.display = '';
        if (pbpEl) pbpEl.innerHTML = '<strong style="color:var(--pink-500);">' + fmtPayback(pbpResult.payback) + '</strong><small style="color:var(--text-muted);">(' + pbpResult.payback.toFixed(2) + ' tahun)</small>';
    }

    if (bcrResult) {
        var bcrRow = document.getElementById('dai_bcr_row'), bcrEl = document.getElementById('dai_bcr');
        if (bcrRow) bcrRow.style.display = '';
        if (bcrEl) {
            var bcrColor  = bcrResult.bcr >= 1 ? '#0284c7' : '#dc2626';
            var bcrLabel  = bcrResult.bcr >= 1 ? 'Menguntungkan' : 'Tidak Menguntungkan';
            var bcrBg     = bcrResult.bcr >= 1 ? '#d1fae5' : '#fee2e2';
            var bcrTextC  = bcrResult.bcr >= 1 ? '#065f46' : '#991b1b';
            bcrEl.innerHTML = '<strong style="color:' + bcrColor + ';font-size:16px;">' + bcrResult.bcr.toFixed(2) + '</strong>'
                + '<small style="color:var(--text-muted);display:block;margin-top:2px;">= Total Benefit ÷ Investasi Awal '
                + '<span style="display:inline-flex;align-items:center;gap:3px;margin-left:4px;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:700;background:' + bcrBg + ';color:' + bcrTextC + ';">' + bcrLabel + '</span></small>';
        }
    }

    ['dai_monthly','dai_total_benefit','dai_roi','dai_pbp','dai_bcr','dai_conclusion'].forEach(flashCell);
}

function updateLiveResultCard() {
    var card = document.getElementById('liveResultCard'); if (!card) return;
    card.classList.add('visible');
    if (roiResult) {
        setText('lr_monthly',    '<span class="live-pill" style="background:#e0f2fe;color:#0369a1;">' + fmtRp(roiResult.monthly) + '/bln</span>');
        setText('lr_roi_total',   '<span class="live-pill ' + (roiResult.roiTotal >= 0 ? 'green' : 'red') + '">' + roiResult.roiTotal.toFixed(2) + '%</span>');
        setText('lr_roi_tahunan', '<span class="live-pill ' + (roiResult.roiTahunan >= 10 ? 'green' : 'red') + '">' + roiResult.roiTahunan.toFixed(2) + '%</span>');
        // Kesimpulan = ROI positif DAN BCR >= 1 DAN Payback < Umur Ekonomis
        var isPaybackLayak = pbpResult && pbpResult.payback < roiResult.life;
        var liveIsLayak = roiResult.isLayak && (!bcrResult || bcrResult.bcr >= 1) && isPaybackLayak;
        setText('lr_conclusion', '<span class="live-pill ' + (liveIsLayak ? 'green' : 'red') + '">' + (liveIsLayak ? 'Layak' : 'Tidak Layak') + '</span>');
    }
    if (pbpResult) setText('lr_pbp', '<span class="live-pill purple">' + fmtPayback(pbpResult.payback) + '</span>');
    if (bcrResult) setText('lr_bcr', '<span class="live-pill cyan">' + bcrResult.bcr.toFixed(2) + (bcrResult.bcr >= 1 ? '' : '') + '</span>');
    else {
        var bcrFromCba = window._cbaCalc && typeof window._cbaCalc.bcr === 'number' ? window._cbaCalc.bcr : null;
        if (bcrFromCba !== null) setText('lr_bcr', '<span class="live-pill" style="background:var(--pink-100);color:var(--pink-500);">' + bcrFromCba.toFixed(2) + '</span>');
    }
}

// ══════════════════════════════════════════════════════
// ROI MINI MODAL
// ══════════════════════════════════════════════════════
function openRoiModal() {
    var cfEl       = document.getElementById('roi_cashflow');
    var liEl       = document.getElementById('roi_life');
    var implEl     = document.getElementById('roi_impl_cost');
    var baseCostVal = parseFloat(document.getElementById('roi_base_cost').value) || 0;
    var cbaTotalInv = parseFloat(document.getElementById('roi_cba_total_investment').value) || 0;
    var cbaTotalSav = parseFloat(document.getElementById('roi_cba_total_savings').value)    || 0;
    var cbaLife     = parseInt(document.getElementById('roi_cba_life').value)               || 0;
    var cbaTotalAfterYearEl  = document.getElementById('roi_cba_total_after_year');
    var cbaTotalAfterMonthEl = document.getElementById('roi_cba_total_after_month');
    var cbaTotalAfterYear  = cbaTotalAfterYearEl ? parseFloat(cbaTotalAfterYearEl.value)  || 0 : 0;
    var cbaTotalAfterMonth = cbaTotalAfterMonthEl ? parseFloat(cbaTotalAfterMonthEl.value) || 0 : 0;

    var cbaTotalCost = (window._cbaCalc && typeof window._cbaCalc.total_biaya === 'number')
        ? window._cbaCalc.total_biaya
        : cbaTotalInv;

    // ── Biaya Operasional default = 0, Finance isi manual ──
    // Tidak auto-fill dari CBA karena total_setelah_per_tahun adalah biaya aset baru
    // yang sudah tercermin dalam benefit, bukan biaya operasional terpisah.
    var lifeForCalc = cbaLife > 0 ? cbaLife : CBA_ECON_LIFE;

    // PRIORITAS: Auto-fill dari CBA jika ada data penghematan
    if (cbaTotalSav > 0 && lifeForCalc > 0) {
        // Hitung monthly dari total penghematan
        var monthlyFromCBA = Math.round(cbaTotalSav / (lifeForCalc * 12));
        if (cfEl) cfEl.value = monthlyFromCBA;
        if (liEl) liEl.value = lifeForCalc;
        console.log('ROI Modal: Using CBA data - Total:', cbaTotalSav, 'Life:', lifeForCalc, 'Monthly:', monthlyFromCBA);
    } else if (cbaLife > 0 && cbaTotalCost > 0) {
        if (implEl) implEl.value = Math.round(cbaTotalAfterYear * cbaLife);
        if (cfEl && cbaTotalSav > 0) cfEl.value = Math.round(cbaTotalSav / (cbaLife * 12));
        if (liEl) liEl.value = cbaLife;
    } else if (cbaTotalInv > 0 && cbaLife > 0) {
        if (implEl) implEl.value = Math.round(cbaTotalAfterYear * cbaLife);
        if (cfEl && cbaTotalSav > 0) cfEl.value = Math.round(cbaTotalSav / (cbaLife * 12));
        if (liEl) liEl.value = cbaLife;
    } else {
        if (implEl && cbaTotalAfterYear > 0) implEl.value = Math.round(cbaTotalAfterYear * ECON_LIFE);
        if (cfEl && !cfEl.value) cfEl.value = sharedMonthly || CASHFLOW_MONTHLY || '';
        if (liEl && !liEl.value) liEl.value = ECON_LIFE;
    }

    if (implEl && (implEl.value === '0' || !implEl.value)) {
        var implFromCba = CBA_IS_CLOUD ? getCbaVal('biaya_setup_cloud')
            : getCbaVal('biaya_pengiriman') + getCbaVal('biaya_setup') + getCbaVal('biaya_upgrade_awal');
        if (implFromCba > 0) implEl.value = Math.round(implFromCba);
    }

    document.getElementById('roiModal').classList.add('active');
    onRoiInput();
}
function closeRoiModal() { document.getElementById('roiModal').classList.remove('active'); }

function onRoiInput() {
    var baseCost = parseFloat(document.getElementById('roi_base_cost').value)  || 0;
    var inv      = baseCost; // Investasi Awal only
    var monthly  = parseFloat(document.getElementById('roi_cashflow').value)   || 0;  // Input per bulan
    var annual   = monthly * 12;  // Konversi ke per tahun
    var life     = parseInt(document.getElementById('roi_life').value)         || 0;

    var invEl = document.getElementById('roi_investment');
    if (invEl) invEl.value = Math.round(inv);

    var prevInvEl = document.getElementById('roi_total_inv_preview');
    if (prevInvEl) prevInvEl.textContent = fmtRp(inv);

    var prevBaseEl = document.getElementById('roi_inv_base_preview');
    if (prevBaseEl) prevBaseEl.textContent = fmtRp(baseCost);

    var prevEl = document.getElementById('roi_annual_preview');
    if (prevEl) prevEl.textContent = annual > 0 ? fmtRp(annual) + ' / thn' : '—';

    var btnApply = document.getElementById('btnApplyRoi');

    if (!inv || !monthly || !life) {
        if (btnApply) btnApply.disabled = true;
        setText('roi_res_pct', '—');
        setText('roi_res_tahunan_pct', '—');
        setText('roi_res_verdict', '<i class="fas fa-calculator"></i> Masukkan data untuk menghitung');
        // Update summary boxes
        setText('roi_summary_investment', 'Rp 0');
        setText('roi_summary_benefit', 'Rp 0');
        var wEl = document.getElementById('roi_high_warning'); if (wEl) wEl.style.display = 'none';
        return;
    }

    var r = computeROI(baseCost, 0, annual, life);
    var hdr = document.getElementById('roiMiniHeader');
    if (r.roi >= 20) hdr.querySelector('div').style.background = 'linear-gradient(135deg,#10b981,#059669)';
    else if (r.roi >= 0) hdr.querySelector('div').style.background = 'linear-gradient(135deg,#f59e0b,#d97706)';
    else hdr.querySelector('div').style.background = 'linear-gradient(135deg,#ef4444,#dc2626)';

    setText('roi_res_pct', r.roiTotal.toFixed(2) + '%');
    setText('roi_res_tahunan_pct', r.roiTahunan.toFixed(2) + '%');
    
    // Update verdict
    var verdictText = r.roiTahunan >= 10 ? '<i class="fas fa-check-circle"></i> <span>LAYAK</span>' : '<i class="fas fa-times-circle"></i> <span>TIDAK LAYAK</span>';
    document.getElementById('roi_res_verdict').innerHTML = verdictText;

    // Update summary boxes
    setText('roi_summary_investment', fmtRp(inv));
    setText('roi_summary_benefit', fmtRp(r.totalBenefit));

    if (btnApply) btnApply.disabled = false;

    var warnEl = document.getElementById('roi_high_warning'); if (warnEl) warnEl.style.display = r.roi > 300 ? 'flex' : 'none';

    // Sync ke PBP & BCR (simpan monthly untuk konsistensi UI)
    sharedMonthly = monthly;
    var pbpCf = document.getElementById('pbp_cashflow'); if (pbpCf) pbpCf.value = monthly;
    var bcrCf = document.getElementById('bcr_cashflow'); if (bcrCf) bcrCf.value = monthly;
    var bcrLi = document.getElementById('bcr_life'); if (bcrLi) bcrLi.value = life;
    if (pbpResult) { pbpResult.monthly = monthly; pbpResult.annual = annual; onPbpInput(true); }
}

function applyRoiResult() {
    var inv     = parseFloat(document.getElementById('roi_base_cost').value) || 0;
    var monthly = parseFloat(document.getElementById('roi_cashflow').value)   || 0;
    var life    = parseInt(document.getElementById('roi_life').value)         || 0;
    if (!inv || !monthly || !life) return;

    var annual  = monthly * 12;  // Konversi monthly ke annual
    var r       = computeROI(inv, 0, annual, life);
    var payback = computePBP(inv, annual, 0);
    var bcr     = computeBCR(r.totalBenefit, inv);
    roiResult   = { roi: r.roi, roiTahunan: r.roiTahunan, roiTotal: r.roiTotal, net: r.net, total: r.totalBenefit, totalCost: inv, annual: r.annual, monthly, life, inv, isLayak: r.isLayak };
    sharedMonthly = monthly;

    if (!bcrResult) {
        bcrResult = { bcr, total_benefit: r.totalBenefit, total_cost: inv, monthly, annual: r.annual, life, inv, extra_cost: 0, isLayak: bcr >= 1 };
    }

    var pbpCf = document.getElementById('pbp_cashflow'); if (pbpCf) pbpCf.value = monthly;

    saveCalculationToServer({
        annual_cashflow: annual,  // Simpan annual (monthly × 12)
        economic_life:   life,
        roi:             r.roi,
        roi_tahunan:     r.roiTahunan,
        roi_total:       r.roiTotal,
        payback_period:  payback,
        conclusion:      r.isLayak ? 'Layak' : 'Tidak Layak',
        benefit_per_bulan:           monthly,
        biaya_operasional_per_bulan: 0,
    }, function(ok) { if (ok) refreshDAIFromServer(); });

    updateSideBadges(); updateLock(); updateDAICard(); updateLiveResultCard(); updateQcSummary();
    closeRoiModal();
}

// ══════════════════════════════════════════════════════
// PBP MINI MODAL
// ══════════════════════════════════════════════════════
function openPbpModal() {
    var cfEl = document.getElementById('pbp_cashflow');
    if (cfEl) cfEl.value = sharedMonthly || CASHFLOW_MONTHLY || '';
    document.getElementById('pbpModal').classList.add('active');
    onPbpInput();
}
function closePbpModal() { document.getElementById('pbpModal').classList.remove('active'); }

function onPbpInput(silent) {
    var inv     = parseFloat(document.getElementById('pbp_investment').value) || 0;
    var monthly = parseFloat(document.getElementById('pbp_cashflow').value)   || 0;
    var annual  = monthly * 12;

    var prevEl = document.getElementById('pbp_annual_preview');
    if (prevEl) prevEl.textContent = monthly > 0 ? fmtRp(monthly * 12) + ' / thn' : '—';

    // Update summary boxes
    var summaryAnnual = document.getElementById('pbp_summary_annual');
    if (summaryAnnual) summaryAnnual.textContent = fmtRp(annual);

    var btnApply = document.getElementById('btnApplyPbp');
    if (!inv || !monthly) { 
        if (btnApply) btnApply.disabled = true; 
        setText('pbp_res_yr', '—'); 
        setText('pbp_res_mo', 'Masukkan data untuk menghitung'); 
        setText('pbpMiniTableBody', ''); 
        if (summaryAnnual) summaryAnnual.textContent = 'Rp 0';
        return; 
    }

    var payback = computePBP(inv, monthly, 0);
    var life    = roiResult ? roiResult.life : ECON_LIFE;
    var y = Math.floor(payback), m = Math.round((payback - y) * 12);
    if (m >= 12) { y++; m = 0; }
    setText('pbp_res_yr', y + (m > 0 ? ' Thn ' + m + ' Bln' : ' Tahun'));
    setText('pbp_res_mo', 'Modal kembali dalam ' + (y + (m > 0 ? ' tahun ' + m + ' bulan' : ' tahun')));
    setText('pbpMiniTableBody', buildPaybackRows(inv, monthly, life));

    if (!silent) {
        sharedMonthly = monthly;
        var roiCf = document.getElementById('roi_cashflow'); if (roiCf) roiCf.value = monthly;
        var bcrCf = document.getElementById('bcr_cashflow'); if (bcrCf) bcrCf.value = monthly;
        if (roiResult) { roiResult.monthly = monthly; roiResult.annual = monthly * 12; onRoiInput(); }
    }
    if (btnApply) btnApply.disabled = false;
}

function applyPbpResult() {
    var inv     = parseFloat(document.getElementById('pbp_investment').value) || 0;
    var monthly = parseFloat(document.getElementById('pbp_cashflow').value)   || 0;
    if (!inv || !monthly) return;

    var payback = computePBP(inv, monthly, 0);
    var annual  = monthly * 12;
    var life    = roiResult ? roiResult.life : ECON_LIFE;
    var r       = computeROI(inv, 0, monthly, life);
    var bcr     = computeBCR(r.totalBenefit, inv);
    pbpResult   = { payback, monthly, annual, inv };
    sharedMonthly = monthly;

    if (!bcrResult) {
        bcrResult = { bcr, total_benefit: r.totalBenefit, total_cost: r.totalCost, monthly, annual, life, inv, extra_cost: 0, isLayak: bcr >= 1 };
    }

    var roiCf = document.getElementById('roi_cashflow'); if (roiCf) roiCf.value = monthly;
    var bcrCf = document.getElementById('bcr_cashflow'); if (bcrCf) bcrCf.value = monthly;

    saveCalculationToServer({
        annual_cashflow: annual,
        economic_life:   life,
        roi:             r.roi,
        payback_period:  payback,
        conclusion:      r.isLayak ? 'Layak' : 'Tidak Layak',
        benefit_per_bulan:           monthly,
        biaya_operasional_per_bulan: 0,
    }, function(ok) { if (ok) refreshDAIFromServer(); });

    updateSideBadges(); updateLock(); updateDAICard(); updateLiveResultCard(); updateQcSummary();
    closePbpModal();
}

// ══════════════════════════════════════════════════════
// BCR MINI MODAL
// ══════════════════════════════════════════════════════
function openBcrModal() {
    var cfEl    = document.getElementById('bcr_cashflow');
    var liEl    = document.getElementById('bcr_life');
    var extraEl = document.getElementById('bcr_extra_cost');

    // Sinkron dari state ROI/PBP yang sudah ada
    if (roiResult) {
        if (cfEl)    cfEl.value    = roiResult.monthly;
        if (liEl)    liEl.value    = roiResult.life;
        var implEl = document.getElementById('roi_impl_cost');
        if (extraEl && implEl) extraEl.value = implEl.value || 0;
    } else if (sharedMonthly && cfEl) {
        cfEl.value = sharedMonthly;
    }
    if (liEl && !liEl.value) liEl.value = ECON_LIFE;

    // Auto-fill Biaya Operasional BCR dari modal ROI atau dari CBA
    var implEl = document.getElementById('roi_impl_cost');
    var implVal = implEl ? parseFloat(implEl.value) || 0 : 0;
    if (implVal > 0) {
        if (extraEl) extraEl.value = implVal;
    } else {
        var cbaLife = parseInt(document.getElementById('roi_cba_life').value) || 0;
        var cbaTotalAfterYearEl = document.getElementById('roi_cba_total_after_year');
        var cbaTotalAfterYear = cbaTotalAfterYearEl ? parseFloat(cbaTotalAfterYearEl.value) || 0 : 0;
        var lifeForCalc = cbaLife > 0 ? cbaLife : CBA_ECON_LIFE;
        if (extraEl) extraEl.value = Math.round(cbaTotalAfterYear * lifeForCalc);
    }
    // Auto-fill cashflow dari annual_benefit CBA jika tersedia
    if (cfEl && window._cbaCalc && window._cbaCalc.annual_benefit > 0) {
        cfEl.value = Math.round(window._cbaCalc.annual_benefit / 12);
    }

    document.getElementById('bcrModal').classList.add('active');
    onBcrInput();
}
function closeBcrModal() { document.getElementById('bcrModal').classList.remove('active'); }

function getBcrInterpretation(bcr) {
    if (bcr > 2)       return { cls:'great',  icon:'fa-star',         text:'BCR sangat baik — Manfaat jauh melebihi biaya. Investasi sangat menguntungkan.' };
    if (bcr >= 1.5)    return { cls:'good',   icon:'fa-thumbs-up',    text:'BCR baik — Manfaat lebih dari 1.5× biaya. Investasi direkomendasikan.' };
    if (bcr >= 1)      return { cls:'good',   icon:'fa-check-circle', text:'BCR positif — Manfaat melebihi biaya. Investasi menguntungkan.' };
    if (bcr >= 0.9)    return { cls:'break',  icon:'fa-equals',       text:'BCR mendekati impas — Manfaat hampir sama dengan biaya. Perlu pertimbangan.' };
    return               { cls:'bad',    icon:'fa-times-circle', text:'BCR di bawah 1 — Biaya melebihi manfaat. Investasi tidak direkomendasikan.' };
}

function onBcrInput() {
    var invEl     = document.getElementById('bcr_investment');
    var inv       = invEl ? (parseFloat(invEl.value) || 0) : 0;
    var monthly   = parseFloat(document.getElementById('bcr_cashflow').value)  || 0;
    var life      = parseInt(document.getElementById('bcr_life').value)          || 0;

    var annual       = monthly * 12;
    var totalBenefit = annual * life;
    var bcr          = computeBCR(totalBenefit, inv);

    // UPDATE SUMMARY BOXES
    var summCostEl = document.getElementById('bcr_summary_cost');
    var summBenefitEl = document.getElementById('bcr_summary_benefit');
    if (summCostEl) summCostEl.textContent = inv > 0 ? fmtRp(inv) : '—';
    if (summBenefitEl) summBenefitEl.textContent = totalBenefit > 0 ? fmtRp(totalBenefit) : '—';

    // Preview annual
    var prevAnn = document.getElementById('bcr_annual_preview');
    if (prevAnn) prevAnn.textContent = monthly > 0 ? fmtRp(annual) + ' / thn' : '—';

    var btnApply = document.getElementById('btnApplyBcr');
    var hdr      = document.getElementById('bcrResultHeader');
    var interpEl = document.getElementById('bcr_interpretation');

    // Button selalu enabled karena semua field sudah auto-fill
    if (btnApply) {
        btnApply.disabled = false;
        btnApply.title = 'Klik untuk menyimpan dan menerapkan hasil BCR';
        btnApply.style.cursor = 'pointer';
        btnApply.style.background = 'linear-gradient(135deg, #0284c7, #0369a1)';
    }

    // Jika belum ada data, tampilkan placeholder
    if (!monthly || !life) {
        setText('bcr_res_val', '—');
        setText('bcr_res_verdict', '<i class="fas fa-calculator"></i> Masukkan data untuk menghitung');
        document.getElementById('bcr_res_sub').textContent = '';
        ['bcr_bd_inv','bcr_bd_annual','bcr_bd_life','bcr_bd_total_benefit','bcr_bd_result'].forEach(function(id){ setText(id,'—'); });
        if (hdr) hdr.style.background = 'linear-gradient(135deg,#0ea5e9,#0284c7)';
        if (interpEl) interpEl.innerHTML = '';
        return;
    }

    // UPDATE WARNA BACKGROUND HASIL BCR berdasarkan nilai
    var resultBox = document.getElementById('bcr_res_val');
    if (resultBox && resultBox.parentElement) {
        if (bcr >= 1) {
            resultBox.parentElement.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
        } else {
            resultBox.parentElement.style.background = 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)';
        }
    }

    // Header color berdasarkan nilai BCR
    if (hdr) {
        if (bcr >= 2)       hdr.style.background = 'linear-gradient(135deg,#10b981,#059669)';
        else if (bcr >= 1)  hdr.style.background = 'linear-gradient(135deg,#0ea5e9,#0284c7)';
        else if (bcr >= 0.9) hdr.style.background = 'linear-gradient(135deg,#f59e0b,#d97706)';
        else                hdr.style.background = 'linear-gradient(135deg,#ef4444,#dc2626)';
    }

    setText('bcr_res_val', bcr.toFixed(2));

    var isGood = bcr >= 1;
    document.getElementById('bcr_res_verdict').innerHTML = isGood
        ? '<i class="fas fa-check-circle"></i> BCR ≥ 1 — Investasi Menguntungkan'
        : (bcr >= 0.9 ? '<i class="fas fa-exclamation-triangle"></i> BCR mendekati Impas'
                      : '<i class="fas fa-times-circle"></i> BCR < 1 — Tidak Menguntungkan');
    document.getElementById('bcr_res_sub').textContent = 'Total Benefit: ' + fmtRp(totalBenefit) + ' | Investasi Awal: ' + fmtRp(inv);

    // Breakdown rows
    setText('bcr_bd_inv',           fmtRp(inv));
    setText('bcr_bd_annual',        fmtRp(monthly) + ' × 12 = ' + fmtRp(annual) + ' / thn');
    setText('bcr_bd_life',          life + ' Tahun');
    var tbEl = document.getElementById('bcr_bd_total_benefit'); if (tbEl) tbEl.textContent = fmtRp(totalBenefit);
    var brEl = document.getElementById('bcr_bd_result');
    if (brEl) { brEl.textContent = bcr.toFixed(2); brEl.style.color = isGood ? '#0284c7' : '#dc2626'; }

    // Interpretasi BCR
    if (interpEl) {
        var interp = getBcrInterpretation(bcr);
        interpEl.innerHTML = '<div class="bcr-interp ' + interp.cls + '"><i class="fas ' + interp.icon + '"></i><div>' + interp.text + '</div></div>';
    }

    // Sync ke ROI & PBP
    sharedMonthly = monthly;
    var roiCf = document.getElementById('roi_cashflow'); if (roiCf) roiCf.value = monthly;
    var pbpCf = document.getElementById('pbp_cashflow'); if (pbpCf) pbpCf.value = monthly;
}

function applyBcrResult() {
    var inv       = parseFloat(document.getElementById('bcr_investment').value)  || 0;
    var monthly   = parseFloat(document.getElementById('bcr_cashflow').value)    || 0;
    var life      = parseInt(document.getElementById('bcr_life').value)          || 0;
    if (!monthly || !life || !inv) return;

    var annual       = monthly * 12;
    var totalBenefit = annual * life;
    var bcr          = computeBCR(totalBenefit, inv);
    bcrResult = { bcr, total_benefit: totalBenefit, total_cost: inv, monthly, annual, life, inv, extra_cost: 0, isLayak: bcr >= 1 };
    sharedMonthly = monthly;

    // Sync ROI & PBP
    var roiCf = document.getElementById('roi_cashflow'); if (roiCf) roiCf.value = monthly;
    var pbpCf = document.getElementById('pbp_cashflow'); if (pbpCf) pbpCf.value = monthly;

    // Jika ROI & PBP belum dihitung, hitung sekalian dengan rumus yang benar
    var r       = computeROI(inv, 0, annual, life);  // Gunakan annual bukan monthly
    var payback = computePBP(inv, annual, 0);  // Gunakan annual bukan monthly
    if (!roiResult) roiResult = { roi: r.roi, roiTahunan: r.roiTahunan, roiTotal: r.roiTotal, net: r.net, total: r.totalBenefit, totalCost: inv, annual, monthly, life, inv, isLayak: r.isLayak };
    if (!pbpResult) pbpResult = { payback, monthly, annual, inv };

    saveCalculationToServer({
        annual_cashflow: annual,
        economic_life:   life,
        roi:             r.roi,
        payback_period:  payback,
        conclusion:      (r.isLayak && bcr >= 1) ? 'Layak' : 'Tidak Layak',
        benefit_per_bulan:           monthly,
        biaya_operasional_per_bulan: 0,
    }, function(ok) { if (ok) refreshDAIFromServer(); });

    updateSideBadges(); updateLock(); updateDAICard(); updateLiveResultCard(); updateQcSummary();
    closeBcrModal();
}

// ══════════════════════════════════════════════════════
// AJAX SAVE ke server
// ══════════════════════════════════════════════════════
function saveCalculationToServer(data, callback) {
    var csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (!csrfToken) { if (callback) callback(false); return; }
    var formData = new FormData();
    formData.append('_token',          csrfToken.getAttribute('content'));
    formData.append('annual_cashflow', data.annual_cashflow);
    formData.append('economic_life',   data.economic_life);
    formData.append('roi',             data.roi);
    if (typeof data.roi_tahunan !== 'undefined') formData.append('roi_tahunan', data.roi_tahunan);
    if (typeof data.roi_total !== 'undefined') formData.append('roi_total', data.roi_total);
    formData.append('payback_period',  data.payback_period);
    formData.append('conclusion',      data.conclusion);
    formData.append('benefit_per_bulan',           data.benefit_per_bulan);
    formData.append('biaya_operasional_per_bulan', data.biaya_operasional_per_bulan);
    fetch('{{ route("finance.requests.save_calculation", $request->id) }}', { method: 'POST', body: formData })
        .then(function(res) { return res.json(); })
        .then(function(json) {
            if (json.success) { showSaveToast('Hasil kalkulasi tersimpan'); if (callback) callback(true); }
            else { console.error('Save failed:', json); if (callback) callback(false); }
        })
        .catch(function(e) { console.error('Save error:', e); if (callback) callback(false); });
}

function showSaveToast(msg) {
    var toast = document.getElementById('saveToast');
    if (!toast) {
        toast = document.createElement('div'); toast.id = 'saveToast';
        toast.style.cssText = 'position:fixed;bottom:24px;right:24px;background:#0284c7;color:white;padding:14px 20px;border-radius:10px;box-shadow:0 4px 20px rgba(2,132,199,0.4);z-index:99999;font-weight:700;font-size:14px;display:flex;align-items:center;gap:8px;transition:opacity 0.4s;';
        document.body.appendChild(toast);
    }
    toast.innerHTML = '<i class="fas fa-check-circle"></i> ' + msg;
    toast.style.opacity = '1';
    clearTimeout(toast._timer);
    toast._timer = setTimeout(function() { toast.style.opacity = '0'; }, 3000);
}

function refreshDAIFromServer() {
    if (!roiResult) return;
    var payback = pbpResult ? pbpResult.payback : computePBP(roiResult.inv, roiResult.monthly);
    if (!pbpResult) pbpResult = { payback, monthly: roiResult.monthly, annual: roiResult.annual, inv: roiResult.inv };
    updateDAICard();
    updateLiveResultCard();
}

function togglePbpMiniTable() {
    var panel = document.getElementById('pbpMiniDetailPanel');
    var open  = panel.classList.toggle('open');
    var iconEl = document.getElementById('pbpMiniToggleIcon'), textEl = document.getElementById('pbpMiniToggleText');
    if (iconEl) iconEl.className = open ? 'fas fa-chevron-up' : 'fas fa-table';
    if (textEl) textEl.textContent = open ? 'Sembunyikan Tabel' : 'Lihat Tabel Estimasi Payback';
}

// ══════════════════════════════════════════════════════
// REVIEW MODAL
// ══════════════════════════════════════════════════════
function openReviewModal() {
    @if($request->investmentReport)
    if (!roiResult) {
        var inv    = {{ (int)($request->estimated_price * $request->quantity) }};
        var annual = {{ (int)$request->investmentReport->annual_cashflow }};
        var monthly= Math.round(annual / 12);
        var life   = {{ (int)$request->investmentReport->economic_life }};
        // Koreksi: jika annual_cashflow tersimpan sebagai bulanan (data lama)
        // Heuristik: total benefit < 5% investasi → kemungkinan bulanan
        var totalBenAnnual  = annual * life;
        var totalBenMonthly = (annual * 12) * life;
        if (totalBenAnnual < inv * 0.05 && totalBenMonthly >= inv * 0.05) {
            annual  = annual * 12;
            monthly = Math.round(annual / 12);
        }
        var totalBenefit = annual * life;
        var totalCost    = inv;
        var net          = totalBenefit - inv;
        var roiTotal     = inv > 0 ? ((totalBenefit - inv) / inv) * 100 : 0;
        var roiTahunan   = life > 0 ? roiTotal / life : 0;
        var roi          = roiTotal;
        // isLayak berdasarkan kalkulasi, BUKAN dari DB lama
        roiResult  = { roi, roiTahunan, roiTotal, net, total: totalBenefit, totalCost, annual, monthly, life, inv,
                       isLayak: roi > 0 };
    }
    if (!pbpResult) {
        var inv2 = {{ (int)($request->estimated_price * $request->quantity) }};
        var ann2 = {{ (int)$request->investmentReport->annual_cashflow }};
        // Payback = InvestasiAwal / BenefitPerTahun
        var pbp2 = ann2 > 0 ? inv2 / ann2 : {{ (float)$request->investmentReport->payback_period }};
        pbpResult = { payback: pbp2, monthly: Math.round(ann2/12), annual: ann2, inv: inv2 };
    }
    if (!bcrResult) {
        var inv3  = {{ (int)($request->estimated_price * $request->quantity) }};
        var ann3  = {{ (int)$request->investmentReport->annual_cashflow }};
        var life3 = {{ (int)$request->investmentReport->economic_life }};
        var ben3  = ann3 * life3;
        // BCR = TotalBenefit / Harga Pembelian
        var bcr3  = inv3 > 0 ? ben3 / inv3 : 0;
        bcrResult = { bcr: bcr3, total_benefit: ben3, total_cost: inv3,
                      monthly: Math.round(ann3/12), annual: ann3, life: life3, inv: inv3,
                      extra_cost: 0, isLayak: bcr3 >= 1 };
    }
    @endif

    if (!roiResult || !pbpResult || !bcrResult) {
        alert('Harap selesaikan kalkulasi ROI, Payback Period, dan BCR terlebih dahulu.');
        return;
    }
    populateSummary();
    document.getElementById('reviewModal').classList.add('active');
    goToStep1Review();
}
function closeReviewModal() { document.getElementById('reviewModal').classList.remove('active'); }

function populateSummary() {
    if (!roiResult || !pbpResult || !bcrResult) return;

    setText('sum_roi_big',          roiResult.roiTotal.toFixed(2) + '%');
    setText('sum_roi_tahunan_big',  roiResult.roiTahunan.toFixed(2) + '%');
    var roiTahunanStatus = roiResult.roiTahunan >= 10 ? '✔ Memenuhi standar' : '✘ Di bawah standar';
    setText('sum_roi_tahunan_status', roiTahunanStatus);
    setText('sum_net',         (roiResult.net >= 0 ? '+' : '') + fmtRp(roiResult.net));
    setText('sum_total',       fmtRp(roiResult.total));
    // Payback ditampilkan format "X Thn Y Bln"
    setText('sum_pbp_big',     formatPayback(pbpResult.payback));
    setText('sum_monthly',     fmtRp(roiResult.monthly) + ' / bln');
    setText('sum_annual',      fmtRp(roiResult.annual) + ' / thn');
    setText('sum_bcr_big',     bcrResult.bcr.toFixed(2));
    setText('sum_bcr_cost',    fmtRp(bcrResult.total_cost));
    setText('sum_bcr_benefit', fmtRp(bcrResult.total_benefit));

    // Logika kelayakan berdasarkan:
    // 1. ROI positif
    // 2. BCR >= 1
    // 3. Payback Period < Umur Ekonomis
    var isPaybackLayak = pbpResult.payback < roiResult.life;
    var isLayak = roiResult.isLayak && bcrResult.isLayak && isPaybackLayak;
    
    var conc = document.getElementById('sumConclusion');
    var concIcon = document.getElementById('sumConcIcon');
    var concText = document.getElementById('sumConcText');
    var concSub  = document.getElementById('sumConcSub');
    
    // Buat interpretasi Payback Period
    var pbpInterpretasi = '';
    if (pbpResult.payback < roiResult.life) {
        pbpInterpretasi = 'Modal kembali sebelum aset habis (Layak)';
    } else if (pbpResult.payback === roiResult.life) {
        pbpInterpretasi = 'Modal kembali tepat di akhir masa pakai (Impas)';
    } else {
        pbpInterpretasi = 'Modal kembali setelah aset habis (Tidak Layak)';
    }
    
    if (isLayak) {
        if (conc) conc.className = 'roi-conclusion layak';
        if (concIcon) concIcon.className = 'fas fa-check-circle';
        if (concText) concText.textContent = 'Investasi LAYAK dilakukan';
        if (concSub)  concSub.textContent  = 'ROI ' + roiResult.roiTotal.toFixed(2) + '% | ROI Tahunan ' + roiResult.roiTahunan.toFixed(2) + '% | BCR ' + bcrResult.bcr.toFixed(2) + ' | ' + pbpInterpretasi;
    } else {
        if (conc) conc.className = 'roi-conclusion tolak';
        if (concIcon) concIcon.className = 'fas fa-times-circle';
        if (concText) concText.textContent = 'Investasi TIDAK LAYAK dilakukan';
        
        // Buat alasan tidak layak
        var alasan = [];
        if (!roiResult.isLayak) alasan.push('ROI negatif');
        if (!bcrResult.isLayak) alasan.push('BCR < 1');
        if (!isPaybackLayak) alasan.push('Payback > Umur Ekonomis (' + pbpInterpretasi + ')');
        
        if (concSub)  concSub.textContent  = 'ROI: ' + roiResult.roiTotal.toFixed(2) + '% | BCR: ' + bcrResult.bcr.toFixed(2) + ' | ' + alasan.join(', ');
    }

    setText('ds_roi',        roiResult.roiTotal.toFixed(2) + '%');
    setText('ds_pbp',        formatPayback(pbpResult.payback));
    setText('ds_bcr',        bcrResult.bcr.toFixed(2));
    setText('ds_conclusion', isLayak ? 'Layak' : 'Tidak Layak');
    var ds = document.getElementById('decisionSummary');
    if (ds) ds.className = 'decision-roi-summary' + (isLayak ? '' : ' bad');
}

function goToStep1Review() {
    document.getElementById('panel1').classList.add('active');
    document.getElementById('panel2').classList.remove('active');
    document.getElementById('stepItem1').className = 'step-item active';
    document.getElementById('stepItem2').className = 'step-item';
    document.getElementById('stepDiv1').className  = 'step-divider';
}
function goToStep2() {
    document.getElementById('panel1').classList.remove('active');
    document.getElementById('panel2').classList.add('active');
    document.getElementById('stepItem1').className = 'step-item done';
    document.getElementById('stepItem2').className = 'step-item active';
    document.getElementById('stepDiv1').className  = 'step-divider done';
}

function selectDecision(val) {
    var accEl = document.getElementById('dec_accept'), rejEl = document.getElementById('dec_reject');
    var optAcc = document.getElementById('opt_accept'), optRej = document.getElementById('opt_reject');
    var btnSub = document.getElementById('btnSubmit');
    if (accEl) accEl.checked = (val === 'accepted'); if (rejEl) rejEl.checked = (val === 'rejected');
    if (optAcc) optAcc.className = 'decision-option' + (val === 'accepted' ? ' selected-accept' : '');
    if (optRej) optRej.className = 'decision-option' + (val === 'rejected' ? ' selected-reject' : '');
    if (btnSub) btnSub.disabled = false;
}

// ══════════════════════════════════════════════════════
// COST-BENEFIT ANALYSIS
// ══════════════════════════════════════════════════════
var CBA_ECON_LIFE = {{ (int)($request->economic_life ?? 5) }};
var CBA_BASE_COST = {{ (int)($request->estimated_price * $request->quantity) }};
var CBA_OPS_PER_YEAR  = {{ (float)($cba['total_setelah_per_tahun'] ?? 0) }};
var CBA_OPS_LIFETIME  = {{ (float)(($cba['total_setelah_per_tahun'] ?? 0) * ($request->economic_life ?? 5)) }};
var CBA_IS_CLOUD  = {{ ($isCloud ?? false) ? 'true' : 'false' }};
var CBA_SAVE_URL  = '{{ route('finance.requests.save_cba', $request->id) }}';
var CBA_CSRF      = '{{ csrf_token() }}';

function toggleCbaForm() {
    var form = document.getElementById('cbaForm'); if (!form) return;
    var isHidden = form.style.display === 'none' || form.style.display === '';
    form.style.display = isHidden ? 'block' : 'none';
    if (isHidden) calcCba();
}

function getCbaVal(id) {
    var el = document.getElementById('cba_' + id);
    return el ? (parseFloat(el.value) || 0) : 0;
}

function calcCba() {
    var totalBiaya, annualBenefit, totalBenefit, netBenefit;

    if (CBA_IS_CLOUD) {
        var lbul = getCbaVal('biaya_langganan_bulanan');
        var scl  = getCbaVal('biaya_setup_cloud');
        var spt  = getCbaVal('biaya_support_tahunan');
        var costComponents = (lbul * 12) + scl + spt;
        totalBiaya = costComponents * CBA_ECON_LIFE;
        annualBenefit = getCbaVal('hemat_infrastruktur_tahunan') + getCbaVal('hemat_it_staff_tahunan') + getCbaVal('efisiensi_operasional');
        totalBenefit  = annualBenefit * CBA_ECON_LIFE;
        netBenefit    = totalBenefit - totalBiaya;
    } else {
        totalBiaya = CBA_BASE_COST + getCbaVal('biaya_pengiriman') + getCbaVal('biaya_setup') + getCbaVal('biaya_upgrade_awal') + (CBA_OPS_PER_YEAR * CBA_ECON_LIFE);
        var hs   = getCbaVal('hemat_servis_tahunan');
        var ef   = getCbaVal('efisiensi_kerja_tahunan');
        var btN  = hs + ef;
        annualBenefit = CBA_OPS_PER_YEAR > 0 ? CBA_OPS_PER_YEAR : btN;
        totalBenefit  = annualBenefit * CBA_ECON_LIFE;
        netBenefit    = totalBenefit - totalBiaya;
    }

    var bcr = CBA_BASE_COST > 0 ? totalBenefit / CBA_BASE_COST : 0;

    var elBiaya   = document.getElementById('cba_total_biaya_display');
    var elAnnual  = document.getElementById('cba_annual_benefit_display');
    var elTotal   = document.getElementById('cba_total_benefit_display');
    var elBcr     = document.getElementById('cba_bcr_display');
    if (elBiaya)   elBiaya.textContent  = fmtRp(totalBiaya);
    if (elAnnual)  elAnnual.textContent = fmtRp(annualBenefit);
    if (elTotal)   elTotal.textContent  = fmtRp(totalBenefit);
    if (elBcr)     elBcr.textContent    = bcr.toFixed(2);

    var roiCbaTotalInv = document.getElementById('roi_cba_total_investment');
    var roiCbaTotalSav = document.getElementById('roi_cba_total_savings');
    var roiCbaTotalAfterYear = document.getElementById('roi_cba_total_after_year');
    var roiCbaTotalAfterMonth = document.getElementById('roi_cba_total_after_month');
    if (roiCbaTotalInv) roiCbaTotalInv.value = Math.round(CBA_BASE_COST);
    if (roiCbaTotalSav) roiCbaTotalSav.value = Math.round(totalBenefit);
    if (roiCbaTotalAfterYear) roiCbaTotalAfterYear.value = Math.round(CBA_IS_CLOUD ? ((getCbaVal('biaya_langganan_bulanan') * 12) + getCbaVal('biaya_support_tahunan')) : CBA_OPS_PER_YEAR);
    if (roiCbaTotalAfterMonth) roiCbaTotalAfterMonth.value = Math.round(CBA_IS_CLOUD ? getCbaVal('biaya_langganan_bulanan') : (CBA_OPS_PER_YEAR / 12));

    window._cbaCalc = { total_biaya: totalBiaya, annual_benefit: annualBenefit, total_benefit: totalBenefit, net_benefit: netBenefit, bcr };

    // Sinkronisasi biaya implementasi ke modal ROI & BCR
    var implCost = Math.max(0, totalBiaya - CBA_BASE_COST);
    var implEl   = document.getElementById('roi_impl_cost');
    if (implEl) { implEl.value = Math.round(implCost); var roiModal = document.getElementById('roiModal'); if (roiModal && roiModal.classList.contains('active')) onRoiInput(); }
    var bcrExtra = document.getElementById('bcr_extra_cost');
    if (bcrExtra) { bcrExtra.value = Math.round(implCost); var bcrModal = document.getElementById('bcrModal'); if (bcrModal && bcrModal.classList.contains('active')) onBcrInput(); }
}

function saveCba() {
    if (!window._cbaCalc) calcCba();
    var data = Object.assign({}, window._cbaCalc);
    data.total_investasi   = data.total_biaya;
    data.total_penghematan = data.total_benefit;
    data.bcr               = parseFloat((data.bcr || 0).toFixed(2));

    if (CBA_IS_CLOUD) {
        data.biaya_langganan_bulanan     = getCbaVal('biaya_langganan_bulanan');
        data.biaya_setup_cloud           = getCbaVal('biaya_setup_cloud');
        data.biaya_support_tahunan       = getCbaVal('biaya_support_tahunan');
        data.hemat_infrastruktur_tahunan = getCbaVal('hemat_infrastruktur_tahunan');
        data.hemat_it_staff_tahunan      = getCbaVal('hemat_it_staff_tahunan');
        data.efisiensi_operasional       = getCbaVal('efisiensi_operasional');
    } else {
        data.biaya_pengiriman          = getCbaVal('biaya_pengiriman');
        data.biaya_setup               = getCbaVal('biaya_setup');
        data.biaya_upgrade_awal        = getCbaVal('biaya_upgrade_awal');
        data.hemat_servis_tahunan      = getCbaVal('hemat_servis_tahunan');
        data.efisiensi_kerja_tahunan   = getCbaVal('efisiensi_kerja_tahunan');
        data.nilai_sisa_perangkat_lama = getCbaVal('nilai_sisa_perangkat_lama');
    }

    var hasValue = Object.values(data).some(function(v) { return typeof v === 'number' && v > 0; });
    if (!hasValue) { alert('Isi minimal satu field biaya atau manfaat sebelum menyimpan.'); return; }

    // Konfirmasi sebelum menyimpan
    var confirmed = confirm('Apakah Anda yakin ingin menyimpan Cost-Benefit Analysis ini?\n\nBCR: ' + data.bcr.toFixed(2));
    if (!confirmed) return;

    fetch(CBA_SAVE_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CBA_CSRF, 'Accept': 'application/json' },
        body: JSON.stringify({ cba_data: JSON.stringify(data) }),
    })
    .then(function(r) { return r.json(); })
    .then(function(res) { if (res.success) window.location.reload(); else alert('Gagal menyimpan: ' + (res.message || 'Unknown error')); })
    .catch(function(e) { alert('Terjadi kesalahan jaringan: ' + e.message); });
}

// ══════════════════════════════════════════════════════
// INIT — satu DOMContentLoaded untuk semua inisialisasi
// ══════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function() {
    // Tutup modal saat klik backdrop
    ['roiModal','pbpModal','bcrModal','reviewModal'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('click', function(e) { if (e.target === this) this.classList.remove('active'); });
    });

    // Tutup modal dengan Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            ['roiModal','pbpModal','bcrModal','reviewModal'].forEach(function(id) {
                var el = document.getElementById(id); if (el) el.classList.remove('active');
            });
        }
    });

    // Inisialisasi semua komponen
    updateQcSummary();
    updateLock();
    updateSideBadges();
    if (HAS_INVESTMENT_REPORT) updateLiveResultCard();

    var cbaForm = document.getElementById('cbaForm');
    if (cbaForm) calcCba();
});
</script>
@endsection
