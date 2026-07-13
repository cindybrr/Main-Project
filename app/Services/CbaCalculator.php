<?php

namespace App\Services;

class CbaCalculator
{
    public static function evaluateFeasibility(float $roiTahunan, ?float $bcr, float $paybackTahun): array
    {
        $bcr = $bcr ?? 0.0;

        if ($roiTahunan >= 15.00 && $bcr >= 1.20 && $paybackTahun < 3) {
            return [
                'status' => 'Investasi Layak',
                'level'  => 'layak',
                'warna'  => 'Hijau',
            ];
        }

        if ($roiTahunan < 10.00 || $bcr < 1.00 || $paybackTahun > 4) {
            return [
                'status' => 'Investasi Tidak Layak',
                'level'  => 'tidak_layak',
                'warna'  => 'Merah',
            ];
        }

        return [
            'status' => 'Layak Bersyarat (Butuh Review)',
            'level'  => 'bersyarat',
            'warna'  => 'Kuning',
        ];
    }

    /**
     * Calculate CBA metrics dengan rumus yang benar.
     *
     * Rumus:
     *   Total Benefit         = benefit_per_bulan × 12 × umur_ekonomis
     *   Total Biaya Op        = biaya_operasional_per_bulan × 12 × umur_ekonomis
     *   Total Biaya           = investasi_awal + total_biaya_op
     *   ROI                   = (Total Benefit - Total Biaya) / Total Biaya × 100%
     *   Net Benefit/Thn       = Benefit/Thn - Biaya Operasional/Thn
     *   Payback Period        = Investasi Awal / Benefit Rata-Rata per Tahun  (dalam tahun)
     *   BCR                   = Total Benefit / Total Biaya  (> 1 = menguntungkan)
     *
     * @param float $acquisitionCost       Investasi awal / harga perolehan (TIDAK termasuk biaya op)
     * @param float $monthlyBenefit        Benefit / penghematan per bulan
     * @param float $monthlyOperationalCost Biaya operasional per bulan (maintenance + listrik, dll)
     * @param int   $economicLife          Umur ekonomis dalam tahun
     * @param float $discountRate          Tingkat diskonto per tahun dalam persen (mis. 10 untuk 10%)
     * @param float $residualValue         Nilai sisa aset di akhir masa pakai
     * @return array
     */
    public static function calculate(
        float $acquisitionCost,
        float $monthlyBenefit,
        float $monthlyOperationalCost,
        int   $economicLife,
        float $discountRate   = 0.0,
        float $residualValue  = 0.0
    ): array {
        // ── Konversi ke tahunan ─────────────────────────────────────
        $annualBenefit          = $monthlyBenefit * 12;
        $annualOperationalCost  = $monthlyOperationalCost * 12;

        // ── Komponen utama ──────────────────────────────────────────
        $totalBenefit           = ($annualBenefit * $economicLife) + $residualValue;
        $totalOperationalCosts  = $annualOperationalCost * $economicLife;
        $totalCosts             = $acquisitionCost + $totalOperationalCosts;

        // ── ROI = ((Total Penghematan - Harga Pembelian) / Umur Ekonomis) / Harga Pembelian * 100 ──
        $roiTotal = $acquisitionCost > 0
            ? (($totalBenefit - $acquisitionCost) / $acquisitionCost) * 100
            : 0.0;
        $roiTahunan = ($economicLife > 0) ? $roiTotal / $economicLife : 0.0;

        // ── Net Benefit per Tahun = Benefit/Thn - Biaya Op/Thn ─────
        $netBenefitPerYear = $annualBenefit - $annualOperationalCost;

        // ── Payback Period = Investasi Awal / Benefit Rata-Rata per Tahun ─────
        if ($annualBenefit > 0) {
            $payback = $acquisitionCost / $annualBenefit;
        } else {
            // Tidak balik modal dalam umur ekonomis
            $payback = (float) $economicLife;
        }

        // ── BCR = Total Benefit / Harga Pembelian ──────────────────
        // BCR >= 1 = menguntungkan, BCR < 1 = tidak menguntungkan
        $bcr = $acquisitionCost > 0 ? ($totalBenefit / $acquisitionCost) : null;

        // ── Proyeksi cashflow per tahun ─────────────────────────────
        $annualNetCashflow = [];
        for ($i = 0; $i < $economicLife; $i++) {
            $netYear = $annualBenefit - $annualOperationalCost;
            // Tahun terakhir: tambahkan nilai sisa
            if ($i === $economicLife - 1 && $residualValue > 0) {
                $netYear += $residualValue;
            }
            $annualNetCashflow[] = round($netYear, 2);
        }

        // ── Format payback ke "X Tahun Y Bulan" ────────────────────
        $paybackYears  = (int) floor($payback);
        $paybackMonths = (int) round(($payback - $paybackYears) * 12);
        if ($paybackMonths >= 12) {
            $paybackYears++;
            $paybackMonths = 0;
        }
        $paybackLabel = $paybackYears . ' Tahun' . ($paybackMonths > 0 ? ' ' . $paybackMonths . ' Bulan' : '');
        $feasibility = self::evaluateFeasibility($roiTahunan, $bcr, $payback);

        return [
            // ── Input yang dinormalisasi ──
            'acquisition_cost'         => round($acquisitionCost, 2),
            'monthly_benefit'          => round($monthlyBenefit, 2),
            'monthly_operational_cost' => round($monthlyOperationalCost, 2),
            'annual_benefit'           => round($annualBenefit, 2),
            'annual_operational_cost'  => round($annualOperationalCost, 2),

            // ── Totals ──
            'total_benefit'            => round($totalBenefit, 2),
            'total_operational_costs'  => round($totalOperationalCosts, 2),
            'total_costs'              => round($totalCosts, 2),
            'net_benefit_per_year'     => round($netBenefitPerYear, 2),

            // ── Metrik utama ──
            'roi_percentage'           => round($roiTahunan, 2),
            'roi_tahunan'              => round($roiTahunan, 2),
            'roi_total'                => round($roiTotal, 2),
            'payback_period'           => round($payback, 4),
            'payback_label'            => $paybackLabel,
            'payback_years'            => $paybackYears,
            'payback_months'           => $paybackMonths,
            'feasibility_status'       => $feasibility['status'],
            'feasibility_level'        => $feasibility['level'],
            'feasibility_color'        => $feasibility['warna'],

            // ── BCR ──
            'bcr'                      => $bcr !== null ? round($bcr, 4) : null,

            // ── Proyeksi per tahun ──
            'annual_net_cashflow'      => $annualNetCashflow,
        ];
    }

    /**
     * Shortcut: hitung dari input per-bulan yang umum dipakai di controller.
     *
     * @param float $investasiAwal         Harga perolehan / investasi awal
     * @param float $benefitPerBulan       Penghematan / manfaat per bulan
     * @param float $biayaOperasionalPerBulan  Maintenance + listrik per bulan
     * @param int   $umurEkonomis          Umur ekonomis (tahun)
     * @param float $discountRate          Tingkat diskonto (persen, default 0)
     * @param float $nilaiSisa             Nilai sisa / residual value
     * @return array
     */
    public static function calculateFromMonthly(
        float $investasiAwal,
        float $benefitPerBulan,
        float $biayaOperasionalPerBulan,
        int   $umurEkonomis,
        float $discountRate = 0.0,
        float $nilaiSisa    = 0.0
    ): array {
        return self::calculate(
            $investasiAwal,
            $benefitPerBulan,
            $biayaOperasionalPerBulan,
            $umurEkonomis,
            $discountRate,
            $nilaiSisa
        );
    }
}
