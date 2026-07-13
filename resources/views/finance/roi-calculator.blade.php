@extends('layouts.app')

@section('title', 'Kalkulator ROI & Payback Period')
@section('page-title', 'Kalkulator ROI & Payback Period')

@section('styles')
<style>
    .calc-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }
    .card {
        background: var(--bg-card);
        border-radius: var(--r-lg);
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .card-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border);
        background: var(--bg-card);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .card-header h5 { margin: 0; font-weight: 700; color: var(--text-primary); }
    .card-body { padding: 24px; }

    .form-group { margin-bottom: 20px; }
    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: var(--text-primary);
        font-size: 14px;
    }
    .form-input {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        font-size: 15px;
        font-family: inherit;
        transition: border-color 0.2s;
        box-sizing: border-box;
    }
    .form-input:focus {
        outline: none;
        border-color: var(--text-secondary);
        box-shadow: 0 0 0 3px rgba(240,25,125,0.1);
    }
    .input-prefix {
        position: relative;
    }
    .input-prefix span {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-weight: 600;
        font-size: 14px;
    }
    .input-prefix input { padding-left: 42px; }

    .input-suffix {
        position: relative;
    }
    .input-suffix span {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-weight: 600;
        font-size: 14px;
    }
    .input-suffix input { padding-right: 60px; }

    /* Result Cards */
    .result-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .result-box {
        border-radius: var(--r-lg);
        padding: 20px;
        text-align: center;
        transition: transform 0.2s;
    }
    .result-box:hover { transform: translateY(-3px); }
    .result-box .label { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; opacity: 0.8; }
    .result-box .value { font-size: 30px; font-weight: 800; line-height: 1; }
    .result-box .sub { font-size: 12px; margin-top: 6px; opacity: 0.75; }

    .box-roi-positive { background: linear-gradient(135deg, #10b981, #059669); color: white; }
    .box-roi-negative { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; }
    .box-roi-neutral  { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }
    .box-payback      { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
    .box-total        { background: var(--pink-600); color: white; }
    .box-profit       { background: linear-gradient(135deg, #06b6d4, #0891b2); color: white; }

    .roi-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 22px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin: 0 auto;
        min-width: 180px;
    }
    .roi-status.layak { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .roi-status.perhatian { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .roi-status.tidak-layak { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    .conclusion-banner {
        border-radius: var(--r-md);
        padding: 18px 22px;
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
    }
    .conclusion-banner.layak   { background: #d1fae5; color: #065f46; border: 2px solid #6ee7b7; }
    .conclusion-banner.tolak   { background: #fee2e2; color: #991b1b; border: 2px solid #fca5a5; }
    .conclusion-banner i { font-size: 28px; }

    .btn-calculate {
        width: 100%;
        padding: 14px;
        background: var(--pink-600);
        color: white;
        border: none;
        border-radius: var(--r-md);
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s;
        margin-bottom: 12px;
    }
    .btn-calculate:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(240,25,125,0.4);
    }

    .btn-save {
        width: 100% !important;
        padding: 14px !important;
        background: linear-gradient(135deg, #10b981, #059669) !important;
        color: white !important;
        border: none !important;
        border-radius: var(--r-md) !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        cursor: pointer !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 10px !important;
        transition: all 0.3s !important;
        text-decoration: none !important;
        outline: none !important;
        pointer-events: auto !important;
        user-select: none !important;
        -webkit-user-select: none !important;
    }
    .btn-save:hover:not(:disabled) {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(16,185,129,0.4) !important;
        background: linear-gradient(135deg, #059669, #047857) !important;
        cursor: pointer !important;
    }
    .btn-save:active:not(:disabled) {
        transform: translateY(0) !important;
    }
    .btn-save:disabled {
        opacity: 0.6 !important;
        cursor: not-allowed !important;
        transform: none !important;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border: 1px solid var(--border);
        color: var(--text-secondary);
        border-radius: var(--r-md);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s;
    }
    .btn-back:hover { background: var(--pink-500); color: white; }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid var(--border-light);
        font-size: 14px;
    }
    .info-row:last-child { border-bottom: none; }
    .info-row .key { color: var(--text-muted); font-weight: 500; }
    .info-row .val { font-weight: 700; color: var(--text-primary); }

    .formula-box {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: var(--r-md);
        padding: 16px;
        margin-top: 16px;
    }
    .formula-box h6 { color: #0369a1; font-weight: 700; margin-bottom: 10px; }
    .formula-box code {
        display: block;
        background: var(--bg-card);
        border: 1px solid #e0f2fe;
        border-radius: var(--r-sm);
        padding: 10px 14px;
        font-size: 13px;
        color: #0c4a6e;
        margin-bottom: 8px;
        font-family: 'Courier New', monospace;
    }

    .hidden { display: none; }

    @media (max-width: 900px) {
        .calc-grid { grid-template-columns: 1fr; }
        .result-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 500px) {
        .result-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

<!-- Header -->
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px;">
    <div>
        <h3 style="font-weight:800; margin-bottom:4px;">Kalkulator ROI &amp; Payback Period</h3>
        <p style="color:var(--text-muted); margin:0; font-family:"Courier New',monospace;">{{ $request->request_code }}</p>
    </div>
    <a href="{{ route('finance.requests.show', $request->id) }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="calc-grid">

    <!-- LEFT: Input & Info Aset -->
    <div>
        <!-- Info Aset -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-box" style="color:#10b981;"></i>
                <h5>Informasi Aset</h5>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <span class="key">Nama Aset</span>
                    <span class="val">{{ $request->asset_name }}</span>
                </div>
                <div class="info-row">
                    <span class="key">Kategori</span>
                    <span class="val">{{ $request->category->name }}</span>
                </div>
                <div class="info-row">
                    <span class="key">Jumlah</span>
                    <span class="val">{{ $request->quantity }} unit</span>
                </div>
                <div class="info-row">
                    <span class="key">Harga per Unit</span>
                    <span class="val">Rp {{ number_format($request->estimated_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Form Kalkulator -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-calculator" style="color:var(--pink-500);"></i>
                <h5>Parameter Perhitungan</h5>
            </div>
            <div class="card-body">
                <!-- Hidden input untuk investasi awal -->
                <input type="hidden" id="initialInvestment" value="{{ $request->estimated_price * $request->quantity }}">
                
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-chart-line"></i> Penghematan per Bulan (Rp)</label>
                    <small style="display:block;color:var(--text-muted);margin-bottom:6px;font-size:12px;">Penghematan per tahun dibagi 12 bulan</small>
                    <div class="input-prefix">
                        <span>Rp</span>
                        <input type="number" id="benefitPerBulan" class="form-input"
                               value="{{ $request->expected_cashflow ? round($request->expected_cashflow / 12) : 0 }}"
                               min="0" step="1000" oninput="calculate()">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Biaya Operasional per Bulan (Rp)</label>
                    <small style="display:block;color:var(--text-muted);margin-bottom:6px;font-size:12px;">Maintenance + listrik + biaya rutin lainnya per bulan</small>
                    <div class="input-prefix">
                        <span>Rp</span>
                        <input type="number" id="opCostPerBulan" class="form-input"
                               value="0"
                               min="0" step="1000" oninput="calculate()">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-calendar"></i> Masa Pakai (Tahun)</label>
                    <div class="input-suffix">
                        <span>Tahun</span>
                        <input type="number" id="economicLife" class="form-input"
                               value="{{ $request->economic_life }}"
                               min="1" max="50" step="1" oninput="calculate()">
                    </div>
                </div>

                <button class="btn-calculate" onclick="calculate()">
                    <i class="fas fa-calculator"></i>
                    Hitung Sekarang
                </button>

                <!-- Tombol Simpan ke Database -->
                <div style="margin-top: 12px; width: 100%;">
                    <button 
                        type="button" 
                        class="btn-save" 
                        id="btnSave"
                        title="Klik untuk menyimpan hasil perhitungan"
                    >
                        <i class="fas fa-save"></i>
                        Simpan & Terapkan Hasil
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT: Hasil Perhitungan -->
    <div>
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-bar" style="color:var(--pink-500);"></i>
                <h5>Hasil Analisis</h5>
            </div>
            <div class="card-body">

                <!-- ROI Result Cards -->
                <div class="result-grid" style="margin-bottom:18px;">
                    <div class="result-box box-roi-positive" id="roiTahunanBox">
                        <div class="label">ROI Tahunan</div>
                        <div class="value" id="roiTahunanValue">0.00%</div>
                    </div>
                    <div class="result-box box-roi-positive" id="roiBox">
                        <div class="label">ROI</div>
                        <div class="value" id="roiValue">0.00%</div>
                    </div>
                </div>

                <div style="display:flex; justify-content:center; margin-bottom:24px;">
                    <div id="roiStatus" class="roi-status layak">Layak</div>
                </div>

                <!-- Breakdown Calculation Table -->
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px; margin-bottom:20px;">
                    <h6 style="font-weight:700; margin:0 0 16px; color:#334155; font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">
                        <i class="fas fa-calculator" style="color:var(--pink-500); margin-right:6px;"></i> Perhitungan Detail
                    </h6>
                    
                    <!-- Step 1: Investasi Awal -->
                    <div style="background:white; border-radius:8px; padding:16px; margin-bottom:12px; border-left:4px solid #ef4444;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                            <span style="font-weight:600; color:#334155; font-size:13px;">
                                <i class="fas fa-shopping-cart" style="color:#ef4444; margin-right:6px;"></i>
                                Investasi Awal
                            </span>
                            <span style="font-weight:800; color:#ef4444; font-size:18px;" id="detailInvestment">Rp 0</span>
                        </div>
                        <div style="font-size:11px; color:#64748b;">Harga pembelian aset</div>
                    </div>

                    <!-- Step 2: Total Benefit -->
                    <div style="background:white; border-radius:8px; padding:16px; margin-bottom:12px; border-left:4px solid #10b981;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                            <span style="font-weight:600; color:#334155; font-size:13px;">
                                <i class="fas fa-chart-line" style="color:#10b981; margin-right:6px;"></i>
                                Total Benefit
                            </span>
                            <span style="font-weight:800; color:#10b981; font-size:18px;" id="detailTotalBenefit">Rp 0</span>
                        </div>
                        <div style="font-size:11px; color:#64748b; display:flex; gap:12px; flex-wrap:wrap;">
                            <span><strong id="detailBenefitBulan">Rp 0</strong>/bulan</span>
                            <span>×</span>
                            <span><strong>12</strong> bulan</span>
                            <span>×</span>
                            <span><strong id="detailLife">0</strong> tahun</span>
                        </div>
                    </div>

                    <!-- Step 3: Net Benefit -->
                    <div style="background:white; border-radius:8px; padding:16px; margin-bottom:12px; border-left:4px solid #8b5cf6;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                            <span style="font-weight:600; color:#334155; font-size:13px;">
                                <i class="fas fa-equals" style="color:#8b5cf6; margin-right:6px;"></i>
                                Net Benefit
                            </span>
                            <span style="font-weight:800; color:#8b5cf6; font-size:18px;" id="netProfit">Rp 0</span>
                        </div>
                        <div style="font-size:11px; color:#64748b;">
                            Total Benefit <span style="font-weight:600;">−</span> Investasi Awal
                        </div>
                    </div>

                    <!-- ROI Formula -->
                    <div style="background:#f1f5f9; border-radius:8px; padding:14px; border:2px dashed #cbd5e1;">
                        <div style="font-size:12px; color:#475569; margin-bottom:8px; font-weight:600;">
                            <i class="fas fa-function" style="margin-right:6px;"></i>Formula ROI:
                        </div>
                        <div style="font-size:13px; color:#1e293b; font-weight:700; text-align:center; padding:8px; background:white; border-radius:6px;">
                            ROI = (Net Benefit ÷ Investasi Awal) × 100%
                        </div>
                    </div>
                </div>

                <!-- Additional Metrics -->
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    <div style="background:linear-gradient(135deg, #fbbf24, #f59e0b); border-radius:10px; padding:18px; text-align:center; color:white;">
                        <div style="font-size:11px; font-weight:600; opacity:0.9; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.5px;">Payback Period</div>
                        <div style="font-size:20px; font-weight:800;" id="paybackValue">—</div>
                    </div>
                    <div style="background:linear-gradient(135deg, #06b6d4, #0891b2); border-radius:10px; padding:18px; text-align:center; color:white;">
                        <div style="font-size:11px; font-weight:600; opacity:0.9; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.5px;">BCR</div>
                        <div style="font-size:20px; font-weight:800;" id="bcrValue">0.00</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Proyeksi Tahunan -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-table" style="color:#f59e0b;"></i>
                <h5>Proyeksi Cashflow Tahunan</h5>
            </div>
            <div class="card-body" style="padding:0;">
                <div style="overflow-x:auto;">
                    <table style="width:100%; border-collapse:collapse; font-size:14px;">
                        <thead>
                            <tr style="background:var(--bg-card);">
                                <th style="padding:12px 16px; text-align:left; font-weight:700; color:var(--text-secondary);">Tahun</th>
                                <th style="padding:12px 16px; text-align:right; font-weight:700; color:#10b981;">Benefit/Thn</th>
                                <th style="padding:12px 16px; text-align:right; font-weight:700; color:#f59e0b;">Biaya Op/Thn</th>
                                <th style="padding:12px 16px; text-align:right; font-weight:700; color:var(--text-secondary);">Kumulatif</th>
                                <th style="padding:12px 16px; text-align:center; font-weight:700; color:var(--text-secondary);">Status</th>
                            </tr>
                        </thead>
                        <tbody id="projectionTable">
                            <!-- Diisi oleh JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div style="position:fixed; bottom:24px; right:24px; background:#10b981; color:white; padding:16px 22px; border-radius:10px; box-shadow:0 4px 20px rgba(16,185,129,0.4); z-index:9999; display:flex; align-items:center; gap:10px; font-weight:600;" id="successToast">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
    <script>setTimeout(() => { const t = document.getElementById('successToast'); if(t) t.style.display='none'; }, 4000);</script>
@endif

@endsection

@section('scripts')
<script>
    function formatRupiah(num) {
        var value = Math.round(Math.abs(num || 0)).toLocaleString('id-ID');
        return (num < 0 ? '-Rp' : 'Rp') + value;
    }

    function formatPayback(paybackDecimal) {
        var years  = Math.floor(paybackDecimal);
        var months = Math.round((paybackDecimal - years) * 12);
        if (months >= 12) { years++; months = 0; }
        if (months === 0) return years + ' Tahun';
        return years + ' Tahun ' + months + ' Bulan';
    }

    function calculate() {
        var investment   = parseFloat(document.getElementById('initialInvestment').value) || 0;
        var benefitBulan = parseFloat(document.getElementById('benefitPerBulan').value)   || 0;
        var opBulan      = parseFloat(document.getElementById('opCostPerBulan').value)    || 0;
        var life         = parseInt(document.getElementById('economicLife').value)         || 0;

        if (investment <= 0 || benefitBulan <= 0 || life <= 0) return;

        // ── Konversi ke tahunan ──────────────────────────────────────────────
        var annualBenefit = benefitBulan * 12;
        var annualOpCost  = opBulan * 12;

        // ── Komponen utama ───────────────────────────────────────────────────
        var totalBenefit = annualBenefit * life;
        var totalOpCost  = annualOpCost  * life;
        var totalCost    = investment + totalOpCost;          // Investasi + Total Biaya Op

        // ── ROI& ROI Tahunan ─────────────────────────────────────────────
        var roiTotal = (investment > 0) ? ((totalBenefit - investment) / investment) * 100 : 0;
        var roi      = (investment > 0 && life > 0) ? (((totalBenefit - investment) / life) / investment) * 100 : 0;

        // ── Payback Period = Investasi Awal / Benefit Rata-Rata per Tahun ─────────────
        var payback = annualBenefit > 0 ? investment / annualBenefit : life;

        // ── BCR = Total Benefit / Harga Pembelian ───────────────────────────
        var bcr     = investment > 0 ? totalBenefit / investment : 0;

        var netProfit = totalBenefit - totalCost;
        var isLayak   = roiTotal > 0;

        // ── Update result boxes ──────────────────────────────────────────────
        document.getElementById('roiValue').textContent     = roiTotal.toFixed(2) + '%';
        var roiTahunanValEl = document.getElementById('roiTahunanValue');
        if (roiTahunanValEl) roiTahunanValEl.textContent = roi.toFixed(2) + '%';

        document.getElementById('paybackValue').textContent = formatPayback(payback);
        document.getElementById('bcrValue').textContent     = bcr.toFixed(2);
        document.getElementById('totalBenefit').textContent = formatRupiah(totalBenefit);
        document.getElementById('netProfit').textContent    = formatRupiah(netProfit);
        document.getElementById('netProfitSub').textContent = netProfit >= 0 ? 'keuntungan bersih' : 'kerugian bersih';

        // ROI boxes color
        var roiBox = document.getElementById('roiBox');
        roiBox.className = 'result-box ' + (roiTotal >= 20 ? 'box-roi-positive' : roiTotal >= 0 ? 'box-roi-neutral' : 'box-roi-negative');
        var roiTahunanBox = document.getElementById('roiTahunanBox');
        if (roiTahunanBox) {
            roiTahunanBox.className = 'result-box ' + (roi >= 15 ? 'box-roi-positive' : roi >= 0 ? 'box-roi-neutral' : 'box-roi-negative');
        }

        // BCR box color
        var bcrBox = document.getElementById('bcrBox');
        if (bcrBox) bcrBox.className = 'result-box ' + (bcr >= 1 ? 'box-roi-positive' : 'box-roi-negative');

        // ── Status label ───────────────────────────────────────────────────────
        var status = document.getElementById('roiStatus');
        if (status) {
            if (isLayak && bcr >= 1) {
                status.className = 'roi-status layak';
                status.textContent = 'Layak';
            } else if (roiTotal > 0 && bcr < 1) {
                status.className = 'roi-status perhatian';
                status.textContent = 'ROI Positif, BCR < 1';
            } else {
                status.className = 'roi-status tidak-layak';
                status.textContent = 'Tidak Layak';
            }
        }

        // ── Detail breakdown (for new layout) ─────────────────────────────────────────────────
        document.getElementById('detailInvestment').textContent   = 'Rp ' + investment.toLocaleString('id-ID');
        document.getElementById('detailBenefitBulan').textContent = 'Rp ' + benefitBulan.toLocaleString('id-ID');
        document.getElementById('detailLife').textContent         = life;
        document.getElementById('detailTotalBenefit').textContent = 'Rp ' + totalBenefit.toLocaleString('id-ID');
        document.getElementById('netProfit').textContent          = (netProfit >= 0 ? '+' : '') + 'Rp ' + netProfit.toLocaleString('id-ID');

        // ── Projection table ─────────────────────────────────────────────────
        var rows = '';
        var cumulative = -investment;
        var paybackYear = Math.ceil(payback);
        for (var y = 1; y <= life; y++) {
            cumulative += annualBenefit;
            var recovered = cumulative >= 0;
            var isPaybackYear = (y === paybackYear);
            rows += '<tr style="border-bottom:1px solid var(--border-light);' + (isPaybackYear ? 'background:#fef9c3;' : '') + '">'
                + '<td style="padding:10px 16px;font-weight:600;">' + y + '</td>'
                + '<td style="padding:10px 16px;text-align:right;color:#10b981;">Rp ' + annualBenefit.toLocaleString('id-ID') + '</td>'
                + '<td style="padding:10px 16px;text-align:right;color:#f59e0b;">Rp ' + annualOpCost.toLocaleString('id-ID') + '</td>'
                + '<td style="padding:10px 16px;text-align:right;color:' + (cumulative >= 0 ? '#10b981' : '#ef4444') + ';font-weight:600;">'
                +   (cumulative >= 0 ? '+' : '') + 'Rp ' + Math.round(cumulative).toLocaleString('id-ID')
                + '</td>'
                + '<td style="padding:10px 16px;text-align:center;">'
                +   (recovered
                    ? '<span style="background:#d1fae5;color:#065f46;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Balik Modal</span>'
                    : '<span style="background:#fee2e2;color:#991b1b;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Belum</span>')
                +   (isPaybackYear ? ' <span style="background:#fef08a;color:#854d0e;padding:3px 8px;border-radius:20px;font-size:11px;font-weight:600;">Payback</span>' : '')
                + '</td>'
                + '</tr>';
        }
        document.getElementById('projectionTable').innerHTML = rows;
    }

    // Fungsi untuk menyimpan hasil ke database menggunakan AJAX
    function saveToDatabase() {
        console.log('saveToDatabase() dipanggil');
        
        // Ambil nilai dari input form
        var benefitBulan = parseFloat(document.getElementById('benefitPerBulan').value) || 0;
        var opBulan = parseFloat(document.getElementById('opCostPerBulan').value) || 0;
        var life = parseInt(document.getElementById('economicLife').value) || 0;
        var investment = parseFloat(document.getElementById('initialInvestment').value) || 0;
        
        console.log('Data:', { benefitBulan, opBulan, life, investment });
        
        // Validasi
        if (benefitBulan <= 0 || life <= 0) {
            alert('⚠️ Mohon isi semua parameter perhitungan dengan benar dan klik "Hitung Sekarang" terlebih dahulu.');
            return;
        }
        
        // Hitung kesimpulan
        var totalBenefit = benefitBulan * 12 * life;
        var roiTotal = (investment > 0) ? ((totalBenefit - investment) / investment) * 100 : 0;
        var conclusion = roiTotal > 0 ? 'Layak' : 'Tidak Layak';
        
        console.log('Kesimpulan:', conclusion, 'ROI:', roiTotal);
        
        // Disable button dan ubah text
        var btn = document.getElementById('btnSave');
        var originalHTML = btn.innerHTML;
        btn.disabled = true;
        btn.style.cursor = 'not-allowed';
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        
        console.log('Mengirim request ke server...');
        
        // Kirim data via AJAX
        fetch("{{ route('finance.requests.save_calculation', $request->id) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                benefit_per_bulan: benefitBulan,
                biaya_operasional_per_bulan: opBulan,
                economic_life: life,
                conclusion: conclusion
            })
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                // Tampilkan pesan sukses
                btn.innerHTML = '<i class="fas fa-check-circle"></i> Berhasil Disimpan!';
                btn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
                
                // Redirect setelah 1.5 detik
                setTimeout(function() {
                    window.location.href = "{{ route('finance.requests.show', $request->id) }}";
                }, 1500);
            } else {
                throw new Error(data.message || 'Gagal menyimpan data');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ Terjadi kesalahan saat menyimpan: ' + error.message);
            
            // Kembalikan tombol ke state semula
            btn.disabled = false;
            btn.style.cursor = 'pointer';
            btn.innerHTML = originalHTML;
        });
    }

    // Hitung otomatis saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        calculate();
        
        // Setup event listener untuk tombol simpan
        var btnSave = document.getElementById('btnSave');
        if (btnSave) {
            // Hapus semua event listener yang mungkin ada
            btnSave.onclick = null;
            
            // Tambahkan event listener baru
            btnSave.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Tombol diklik!');
                saveToDatabase();
            });
            
            // Force cursor style
            btnSave.style.cursor = 'pointer';
            btnSave.style.pointerEvents = 'auto';
            
            console.log('Tombol simpan setup:', btnSave);
            console.log('Cursor style:', window.getComputedStyle(btnSave).cursor);
            console.log('Pointer events:', window.getComputedStyle(btnSave).pointerEvents);
        }
    });
</script>
@endsection
