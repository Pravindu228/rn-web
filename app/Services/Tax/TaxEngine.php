<?php

namespace App\Services\Tax;

use App\Models\TaxFuelClass;
use App\Models\TaxSetting;
use App\Models\TaxXidBand;

/**
 * Sri Lanka vehicle import tax engine.
 *
 * A PHP port of VehicleSystem/tax_engine.py (`calculate` and `compute_xid`),
 * which is verified to the rupee against CusDec GFC28-177860. Same order, same
 * bases, same rule: a missing rate throws MissingRateException, never a guess.
 *
 *   CID = CIF x cid%
 *   SUR = CID x sur%
 *   XID = cc/kW x band rate (or flat band amount)
 *         + the "and 10%" of Gazette 2521/43 (from 1 Jan 2027), on value:
 *         ((CIF x (1 + xav uplift)) + CID x cid-in-base%) x xav%
 *         Both parts are one excise duty, shown as one XID line as on the CusDec.
 *         Base per Sri Lanka Customs "Computation of Import Levies" (Apr 2026):
 *         e = (v + 15% of v + d + c + p) x rate; cess (c) and PAL (p) are exempt
 *         for vehicles, and the surcharge is not in the excise base.
 *         The gazette gives the rate but not the value base, so the base is
 *         admin-editable (default CIF x 1.15 + CID, as used by other calculators).
 *   LXT = (CIF - threshold) x rate, excess only
 *   VAT = ((CIF x 1.10) + CID + SUR + XID) x vat%   -- LXT excluded
 *   SSL = same base x ssl%
 *   VEL, COM = fixed per unit
 */
class TaxEngine
{
    public const AGE_BANDS = [
        'le_1yr'   => 'Up to 1 year',
        'yr1_to_3' => '1 – 3 years',
        'over_3yr' => 'Over 3 years',
    ];

    /**
     * @return array{cif_lkr: float, lines: array, vat_base: float, total_tax: float, landed: float, warnings: array}
     */
    public function calculate(TaxFuelClass $class, ?float $cc, ?float $kw, ?string $ageBand, float $cifLkr): array
    {
        $s = TaxSetting::map();
        $setting = function (string $key) use ($s): float {
            if (!isset($s[$key]) || $s[$key] === '') {
                throw new MissingRateException("Tax setting '{$key}' is not configured.");
            }
            return (float) $s[$key];
        };

        $cidRate = $setting('cid_rate');
        $surRate = $setting('sur_rate_on_cid');
        $vatRate = $setting('vat_rate');
        $sslRate = $setting('ssl_rate');
        $uplift = $setting('vat_base_cif_uplift');

        $cid = $cifLkr * $cidRate / 100;
        $sur = $cid * $surRate / 100;
        [$xidSpecific, $xidFormula] = $this->computeXid($class, $cc, $kw, $ageBand);
        $xidSpecificFormula = $xidFormula;
        [$xav, $xavFormula] = $this->computeExciseAdValorem($s, $cifLkr, $cid);
        $xid = $xidSpecific + $xav;
        $xidParts = [];
        if ($xav > 0) {
            $xidParts = [
                'Per ' . $class->unit . ': ' . $xidFormula . ' = ' . $this->rs($xidSpecific),
                $this->pct((float) $s['xav_rate']) . ' on value: ' . $xavFormula . ' = ' . $this->rs($xav),
            ];
            $xidFormula = $this->rs($xidSpecific) . ' + ' . $this->rs($xav);
        }
        [$lxt, $lxtFormula] = $this->computeLxt($class, $cifLkr);

        // LXT deliberately excluded from the VAT/SSL base -- verified on CusDec.
        // XID includes both excise parts (per cc/kW and on value).
        $cifUplifted = $cifLkr * (1 + $uplift / 100);
        $vatBase = $cifUplifted + $cid + $sur + $xid;
        $vat = $vatBase * $vatRate / 100;
        $ssl = $vatBase * $sslRate / 100;
        $vel = $setting('vel_per_unit');
        $com = $setting('com_exm_sel');

        $lines = [
            ['code' => 'CID', 'name' => 'Customs Import Duty', 'formula' => 'CIF ' . $this->rs($cifLkr) . ' × ' . $this->pct($cidRate), 'amount' => $cid],
            ['code' => 'SUR', 'name' => 'Surcharge on Customs Duty', 'formula' => 'CID ' . $this->rs($cid) . ' × ' . $this->pct($surRate), 'amount' => $sur],
            ['code' => 'XID', 'name' => 'Excise Duty', 'formula' => $xidFormula, 'parts' => $xidParts, 'amount' => $xid],
            ['code' => 'LXT', 'name' => 'Luxury Tax', 'formula' => $lxtFormula, 'amount' => $lxt],
            ['code' => 'VAT', 'name' => 'Value Added Tax', 'formula' => 'VAT base ' . $this->rs($vatBase) . ' × ' . $this->pct($vatRate), 'amount' => $vat],
            ['code' => 'SSL', 'name' => 'Social Security Contribution Levy', 'formula' => 'VAT base ' . $this->rs($vatBase) . ' × ' . $this->pct($sslRate), 'amount' => $ssl],
            ['code' => 'VEL', 'name' => 'Vehicle Entitlement Levy', 'formula' => 'Fixed per vehicle', 'amount' => $vel],
            ['code' => 'COM', 'name' => 'COM / EXM / SEL Fees', 'formula' => 'Fixed fee', 'amount' => $com],
        ];

        // The surcharge ended on 31 Dec 2026: at 0% it is left out instead of
        // showing a Rs. 0 line.
        $lines = array_values(array_filter($lines, fn ($l) => !($l['code'] === 'SUR' && $surRate <= 0)));

        // Bases above stay unrounded (as in tax_engine.py); each line is then
        // rounded to whole rupees and the total is the sum of those lines, the
        // way the CusDec adds up (GFC28-177860 total = 11,297,688).
        foreach ($lines as &$line) {
            $line['amount'] = round($line['amount']);
        }
        unset($line);
        $totalTax = array_sum(array_column($lines, 'amount'));

        $steps = $this->explain($class, $s, [
            'cif' => $cifLkr, 'cid' => $cid, 'cidRate' => $cidRate, 'sur' => $sur, 'surRate' => $surRate,
            'xidSpecific' => $xidSpecific, 'xidSpecificFormula' => $xidSpecificFormula,
            'xav' => $xav, 'xid' => $xid, 'lxt' => $lxt, 'lxtFormula' => $lxtFormula,
            'uplift' => $uplift, 'vatBase' => $vatBase, 'vat' => $vat, 'vatRate' => $vatRate,
            'ssl' => $ssl, 'sslRate' => $sslRate, 'vel' => $vel, 'com' => $com, 'total' => $totalTax,
        ]);

        $warnings = [];
        foreach (['XID' => $class->xid_status, 'LXT' => $class->lxt_status] as $label => $status) {
            if (!in_array($status, ['CONFIRMED', 'GAZETTE_VERIFIED'], true)) {
                $warnings[] = "{$label} rate for {$class->label} is not yet verified against a gazette.";
            }
        }

        return [
            'cif_lkr'   => $cifLkr,
            'lines'     => $lines,
            'vat_base'  => $vatBase,
            'vat_base_formula' => '(CIF × ' . rtrim(rtrim(number_format(1 + $uplift / 100, 4), '0'), '.') . ' = ' . $this->rs($cifUplifted)
                . ') + CID' . ($surRate > 0 ? ' + SUR' : '') . ' + excise duty. Luxury tax is not part of the VAT base.',
            'total_tax' => $totalTax,
            'steps'     => $steps,
            'landed'    => $cifLkr + $totalTax,
            'warnings'  => $warnings,
        ];
    }

    /**
     * The calculation as plain-language steps for the "How your tax is
     * calculated" panel: each step has the formula in words and the same
     * formula with this vehicle's numbers.
     *
     * @return list<array{code: string, title: string, rows: list<array{words: string, maths: string, highlight?: bool}>, amount: float}>
     */
    private function explain(TaxFuelClass $class, array $s, array $v): array
    {
        $rs = fn (float $x) => $this->rs(round($x));
        $pct = fn (float $x) => $this->pct($x);
        $steps = [];

        $steps[] = ['code' => 'CID', 'title' => 'Customs Duty', 'amount' => $v['cid'], 'rows' => [[
            'words' => 'Customs Duty = Vehicle value (CIF) × ' . $pct($v['cidRate']),
            'maths' => $rs($v['cif']) . ' × ' . $pct($v['cidRate']) . ' = ' . $rs($v['cid']),
        ]]];

        if ($v['surRate'] > 0) {
            $steps[] = ['code' => 'SUR', 'title' => 'Surcharge', 'amount' => $v['sur'], 'rows' => [[
                'words' => 'Surcharge = Customs Duty × ' . $pct($v['surRate']),
                'maths' => $rs($v['cid']) . ' × ' . $pct($v['surRate']) . ' = ' . $rs($v['sur']),
            ]]];
        }

        $unitWord = $class->basis === 'kw' ? 'Motor kW' : 'Engine cc';
        $xidRows = [[
            'words' => ($v['xav'] > 0 ? 'Part 1 – engine size: ' : '') . $unitWord . ' × rate for its ' . $class->unit . ' band (Gazette)',
            'maths' => $v['xidSpecificFormula'] . ' = ' . $rs($v['xidSpecific']),
        ]];
        if ($v['xav'] > 0) {
            $xavRate = (float) $s['xav_rate'];
            $upl = (float) ($s['xav_base_cif_uplift'] ?? 0);
            $share = (float) ($s['xav_base_cid_share'] ?? 0);
            $cifUp = $v['cif'] * $upl / 100;
            $cidPart = $v['cid'] * $share / 100;
            $base = $v['cif'] + $cifUp + $cidPart;
            $wordsBase = 'CIF' . ($upl > 0 ? ' + ' . $pct($upl) . ' of CIF' : '') . ($cidPart > 0 ? ' + Customs Duty' : '');
            $mathsBase = $rs($v['cif']) . ($upl > 0 ? ' + ' . $rs($cifUp) : '') . ($cidPart > 0 ? ' + ' . $rs($cidPart) : '');
            $xidRows[] = [
                'words' => 'Part 2 – ' . $pct($xavRate) . ' on value: (' . $wordsBase . ') × ' . $pct($xavRate),
                'maths' => '(' . $mathsBase . ' = ' . $rs($base) . ') × ' . $pct($xavRate) . ' = ' . $rs($v['xav']),
            ];
            // Customs Duty is itself a % of CIF, so Part 2 is a fixed % of CIF:
            // 10% x (1 + 15% + 30%) = 14.5% of CIF.
            $ofCif = $xavRate * (1 + $upl / 100 + $v['cidRate'] * $share / 10000);
            $xidRows[] = [
                'words' => 'In short: Part 2 = ' . $pct($ofCif) . ' of CIF  (' . $pct($xavRate) . ' × (100%'
                    . ($upl > 0 ? ' + ' . $pct($upl) : '') . ($share > 0 ? ' + ' . $pct($v['cidRate'] * $share / 100) : '') . ') = ' . $pct($ofCif) . ')',
                'maths' => $rs($v['cif']) . ' × ' . $pct($ofCif) . ' = ' . $rs($v['cif'] * $ofCif / 100),
                'highlight' => true,
            ];
            $xidRows[] = [
                'words' => 'Excise Duty = Part 1 + Part 2',
                'maths' => $rs($v['xidSpecific']) . ' + ' . $rs($v['xav']) . ' = ' . $rs($v['xid']),
            ];
        }
        $steps[] = ['code' => 'XID', 'title' => 'Excise Duty', 'amount' => $v['xid'], 'rows' => $xidRows];

        if ($v['lxt'] > 0) {
            $steps[] = ['code' => 'LXT', 'title' => 'Luxury Tax', 'amount' => $v['lxt'], 'rows' => [[
                'words' => 'Luxury Tax = (CIF − tax-free threshold) × rate',
                'maths' => $v['lxtFormula'] . ' = ' . $rs($v['lxt']),
            ]]];
        }

        $baseWords = 'CIF + ' . $pct($v['uplift']) . ' of CIF + Customs Duty' . ($v['surRate'] > 0 ? ' + Surcharge' : '') . ' + Excise Duty';
        $baseMaths = $rs($v['cif']) . ' + ' . $rs($v['cif'] * $v['uplift'] / 100) . ' + ' . $rs($v['cid'])
            . ($v['surRate'] > 0 ? ' + ' . $rs($v['sur']) : '') . ' + ' . $rs($v['xid']) . ' = ' . $rs($v['vatBase']);
        $steps[] = ['code' => 'VAT', 'title' => 'VAT', 'amount' => $v['vat'], 'rows' => [
            ['words' => 'VAT base = ' . $baseWords . ($v['lxt'] > 0 ? ' (Luxury Tax is not added)' : ''), 'maths' => $baseMaths],
            ['words' => 'VAT = VAT base × ' . $pct($v['vatRate']), 'maths' => $rs($v['vatBase']) . ' × ' . $pct($v['vatRate']) . ' = ' . $rs($v['vat'])],
        ]];

        $steps[] = ['code' => 'SSL', 'title' => 'SSCL', 'amount' => $v['ssl'], 'rows' => [[
            'words' => 'SSCL = VAT base × ' . $pct($v['sslRate']),
            'maths' => $rs($v['vatBase']) . ' × ' . $pct($v['sslRate']) . ' = ' . $rs($v['ssl']),
        ]]];

        $steps[] = ['code' => 'FIX', 'title' => 'Fixed charges', 'amount' => round($v['vel']) + round($v['com']), 'rows' => [[
            'words' => 'Vehicle Entitlement Levy + Customs processing fees',
            'maths' => $rs($v['vel']) . ' + ' . $rs($v['com']) . ' = ' . $rs(round($v['vel']) + round($v['com'])),
        ]]];

        foreach ($steps as &$step) {
            $step['amount'] = round($step['amount']);
        }

        return $steps;
    }

    /** @return array{0: float, 1: string} amount and human-readable formula */
    public function computeXid(TaxFuelClass $class, ?float $cc, ?float $kw, ?string $ageBand): array
    {
        if ($class->xid_status === 'MISSING') {
            throw new MissingRateException("Excise duty table for {$class->label} is not available yet.");
        }

        $bands = $class->bands()->get();
        $value = $class->basis === 'kw' ? $kw : $cc;
        $unit = $class->unit;

        if ($value === null || $value <= 0) {
            throw new MissingRateException("Engine {$unit} is required for {$class->label}.");
        }

        if ($class->basis !== 'kw') {
            foreach ($bands->where('kind', 'flat') as $band) {
                if ($band->min_capacity <= $value && $value <= $band->max_capacity) {
                    if ($band->rate === null) {
                        throw new MissingRateException("No flat excise amount configured for {$band->min_capacity}–{$band->max_capacity} {$unit}.");
                    }
                    return [$band->rate, 'Flat amount for ' . number_format($band->min_capacity) . '–' . number_format($band->max_capacity) . " {$unit}"];
                }
            }
        }

        $perUnit = $bands->where('kind', 'per_unit')
            ->sort(fn (TaxXidBand $a, TaxXidBand $b) => ($a->max_capacity === null) <=> ($b->max_capacity === null) ?: $a->max_capacity <=> $b->max_capacity)
            ->values();

        $lower = 0;
        foreach ($perUnit as $band) {
            if ($band->max_capacity === null || $value <= $band->max_capacity) {
                $rate = $band->rate;
                $ageText = '';

                if ($class->requires_age) {
                    if (!isset(self::AGE_BANDS[$ageBand ?? ''])) {
                        throw new MissingRateException("Vehicle age is required for {$class->label}: the excise rate depends on it.");
                    }
                    $rate = match ($ageBand) {
                        'le_1yr'   => $band->rate,
                        'yr1_to_3' => $band->rate_1_3yr,
                        'over_3yr' => $band->rate_over_3yr,
                    };
                    $ageText = ', ' . strtolower(self::AGE_BANDS[$ageBand]) . ' old';
                }

                if ($rate === null) {
                    throw new MissingRateException("No excise rate configured for {$class->label} at " . number_format($value) . " {$unit}.");
                }

                $range = $band->max_capacity === null
                    ? 'over ' . number_format($lower) . " {$unit}"
                    : number_format($lower) . '–' . number_format($band->max_capacity) . " {$unit}";

                return [
                    $value * $rate,
                    number_format($value) . " {$unit} × " . $this->rs($rate) . " per {$unit} ({$range} band{$ageText})",
                ];
            }
            $lower = $band->max_capacity;
        }

        throw new MissingRateException("No excise band covers " . number_format($value) . " {$unit} for {$class->label}.");
    }

    /**
     * The ad valorem part of excise duty ("Rs. X per cc and 10%"), on the
     * Customs excise base (CIF + 15% of CIF + customs duty).
     * Settings are optional so a database without them simply has no such part.
     *
     * @return array{0: float, 1: string}
     */
    public function computeExciseAdValorem(array $settings, float $cifLkr, float $cid): array
    {
        $rate = (float) ($settings['xav_rate'] ?? 0);
        if ($rate <= 0) {
            return [0.0, ''];
        }

        $uplift = (float) ($settings['xav_base_cif_uplift'] ?? 0);
        $cidShare = (float) ($settings['xav_base_cid_share'] ?? 0);
        $cifPart = $cifLkr * (1 + $uplift / 100);
        $cidPart = $cid * $cidShare / 100;
        $base = $cifPart + $cidPart;

        $factor = rtrim(rtrim(number_format(1 + $uplift / 100, 4), '0'), '.');
        $baseText = '(CIF × ' . $factor . ' = ' . $this->rs($cifPart) . ')';
        if ($cidPart > 0) {
            $baseText .= ' + CID ' . ($cidShare == 100 ? '' : '× ' . $this->pct($cidShare) . ' ') . $this->rs($cidPart);
        }

        return [$base * $rate / 100, $baseText . ' = ' . $this->rs($base) . ' × ' . $this->pct($rate)];
    }

    /** @return array{0: float, 1: string} */
    public function computeLxt(TaxFuelClass $class, float $cifLkr): array
    {
        if ($class->lxt_threshold === null || $class->lxt_rate === null || $class->lxt_status === 'MISSING') {
            throw new MissingRateException("Luxury tax threshold for {$class->label} is not available yet.");
        }

        $excess = max(0.0, $cifLkr - $class->lxt_threshold);
        if ($excess <= 0) {
            return [0.0, 'CIF is below the ' . $this->rs($class->lxt_threshold) . ' threshold – no luxury tax'];
        }

        return [
            $excess * $class->lxt_rate / 100,
            '(CIF ' . $this->rs($cifLkr) . ' − ' . $this->rs($class->lxt_threshold) . ') × ' . $this->pct($class->lxt_rate),
        ];
    }

    private function rs(float $amount): string
    {
        return 'Rs. ' . number_format($amount, 0);
    }

    private function pct(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2), '0'), '.') . '%';
    }
}
