<?php

namespace App\Http\Controllers;

use App\Models\TaxFuelClass;
use App\Models\TaxSetting;
use App\Services\Tax\MissingRateException;
use App\Services\Tax\TaxEngine;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class TaxCalculatorController extends Controller
{
    public const CURRENCIES = [
        'JPY' => ['label' => 'Japanese Yen', 'symbol' => '¥'],
        'LKR' => ['label' => 'Sri Lankan Rupees', 'symbol' => 'Rs.'],
        'USD' => ['label' => 'US Dollars', 'symbol' => '$'],
    ];

    /** Plain-language explanation shown for each tax line. */
    public const LINE_INFO = [
        'CID' => ['name' => 'Customs Duty',               'hint' => 'Charged on the CIF value of the vehicle.'],
        'SUR' => ['name' => 'Customs Surcharge',          'hint' => 'An extra charge on top of the Customs Duty.'],
        'XID' => ['name' => 'Excise Duty',                'hint' => 'A rate per engine cc (or motor kW) plus, from 1 January 2027 (Gazette 2521/43), a percentage of the vehicle value. Usually the biggest tax.'],
        'LXT' => ['name' => 'Luxury Tax',                 'hint' => 'Only on the part of the CIF value above the luxury threshold.'],
        'VAT' => ['name' => 'VAT',                        'hint' => 'On CIF + 10% plus Customs Duty and Excise Duty. Luxury Tax is not included.'],
        'SSL' => ['name' => 'SSCL (Social Security Levy)', 'hint' => 'Charged on the same amount as VAT.'],
        'VEL' => ['name' => 'Vehicle Entitlement Levy',   'hint' => 'A fixed amount per vehicle.'],
        'COM' => ['name' => 'Customs Processing Fees',    'hint' => 'Fixed COM / EXM / SEL fees.'],
    ];

    public function index(Request $request, TaxEngine $engine)
    {
        $classes = TaxFuelClass::public()->get();
        $settings = TaxSetting::map();
        $state = $request->filled('cif_amount')
            ? $this->evaluate($request, $classes, $engine)
            : ['class' => $classes->firstWhere('key', $request->query('fuel_class')) ?? $classes->first(),
               'result' => null, 'missing' => null, 'cifInput' => null];

        $xavRate = (float) ($settings['xav_rate'] ?? 0);

        return view('tax-calculator', $state + [
            'xavRate'    => $xavRate > 0 ? rtrim(rtrim(number_format($xavRate, 2), '0'), '.') . '%' : null,
            'classes'    => $classes,
            'selected'   => $state['class'],
            'currencies' => self::CURRENCIES,
            'ageBands'   => TaxEngine::AGE_BANDS,
            'lineInfo'   => self::LINE_INFO,
            'disclaimer' => $settings['disclaimer'] ?? '',
            'gazette'    => $settings['gazette_reference'] ?? null,
            'ratesDate'  => $settings['rates_last_updated'] ?? null,
            'rateTables' => $this->rateTables($classes),
            'faqs'       => $this->faqs($settings, $classes),
        ]);
    }

    /** Excise duty tables for the public vehicle types, built from the admin rates. */
    private function rateTables(Collection $classes): array
    {
        $rs = fn ($v) => $v === null ? '—' : 'Rs. ' . number_format($v);
        $tables = [];

        foreach ($classes as $class) {
            if ($class->xid_status === 'MISSING') {
                continue;
            }
            $bands = $class->bands()->get();
            $unit = $class->unit;
            $rows = [];

            $flat = $bands->where('kind', 'flat')->values();
            $perUnit = $bands->where('kind', 'per_unit')
                ->sort(fn ($a, $b) => ($a->max_capacity === null) <=> ($b->max_capacity === null) ?: $a->max_capacity <=> $b->max_capacity)
                ->values();
            $lower = 0;

            // The gazette states the smallest band as one rate: "Rs. X per unit or
            // Rs. Y per cc" (petrol) or "Rs. X per unit" (hybrid). Show it as one
            // row instead of a flat band next to a per-cc band.
            $first = $perUnit->first();
            if ($flat->isNotEmpty() && $first && $first->max_capacity !== null
                && $flat->every(fn ($b) => $b->max_capacity <= $first->max_capacity)) {
                $amounts = $flat->pluck('rate')->filter(fn ($r) => $r !== null)->unique()
                    ->map(fn ($r) => $rs($r) . ' per vehicle')->implode(' / ');
                $text = $first->rate === null
                    ? ($amounts ?: '—')
                    : ($amounts ? $amounts . ' or ' . $rs($first->rate) . " per {$unit}" : $rs($first->rate));
                $rows[] = ['Up to ' . number_format($first->max_capacity) . " {$unit}", [$text]];
                $lower = (int) $first->max_capacity;
                $perUnit = $perUnit->slice(1);
            } else {
                foreach ($flat as $b) {
                    $rows[] = [number_format($b->min_capacity) . ' – ' . number_format($b->max_capacity) . " {$unit}", [$b->rate === null ? '—' : $rs($b->rate) . ' (flat)']];
                }
            }

            foreach ($perUnit as $b) {
                $range = $b->max_capacity === null
                    ? 'Over ' . number_format($lower) . " {$unit}"
                    : ($lower === 0 ? 'Up to ' : number_format($lower + 1) . ' – ') . number_format($b->max_capacity) . " {$unit}";
                $values = $class->requires_age
                    ? [$rs($b->rate), $rs($b->rate_1_3yr), $rs($b->rate_over_3yr)]
                    : [$b->rate === null ? '—' : $rs($b->rate)];
                $rows[] = [$range, $values];
                $lower = (int) $b->max_capacity;
            }

            $tables[] = [
                'label'    => $class->label,
                'unit'     => $unit,
                'columns'  => $class->requires_age ? ['Under 1 year', '1 – 3 years', 'Over 3 years'] : ['Excise duty'],
                'rows'     => $rows,
                'verified' => in_array($class->xid_status, ['CONFIRMED', 'GAZETTE_VERIFIED'], true),
            ];
        }

        return $tables;
    }

    /** FAQ answers built from the current rates, so the page never states stale percentages. */
    private function faqs(array $s, Collection $classes): array
    {
        $pct = fn ($k) => rtrim(rtrim(number_format((float) ($s[$k] ?? 0), 2), '0'), '.') . '%';
        $rs = fn ($k) => 'Rs. ' . number_format((float) ($s[$k] ?? 0));
        $uplift = 1 + (float) ($s['vat_base_cif_uplift'] ?? 0) / 100;

        $luxury = $classes->filter(fn ($c) => $c->lxt_threshold !== null && $c->lxt_rate !== null)
            ->map(fn ($c) => $c->label . ' – ' . rtrim(rtrim(number_format($c->lxt_rate, 2), '0'), '.') . '% above Rs. ' . number_format($c->lxt_threshold))
            ->implode('; ');

        return [
            [
                'q' => 'What taxes do I pay when importing a vehicle to Sri Lanka?',
                'a' => "Customs Import Duty (CID) of {$pct('cid_rate')} of the CIF value"
                    . ((float) ($s['sur_rate_on_cid'] ?? 0) > 0 ? ", a surcharge of {$pct('sur_rate_on_cid')} of the customs duty" : '')
                    . ', Excise Duty based on engine cc or motor kW'
                    . ((float) ($s['xav_rate'] ?? 0) > 0 ? " plus {$pct('xav_rate')} of the vehicle value" : '')
                    . ", Luxury Tax on the CIF value above a threshold, VAT of {$pct('vat_rate')} and SSCL of {$pct('ssl_rate')}, plus a Vehicle Entitlement Levy of {$rs('vel_per_unit')} and customs fees of {$rs('com_exm_sel')}.",
            ],
            [
                'q' => 'How is vehicle excise duty calculated in Sri Lanka?',
                'a' => 'For petrol and petrol hybrid vehicles, excise duty is a rate per cc of engine capacity that increases with engine size. For EV / e-POWER vehicles it is a rate per kW of motor power, and the rate also depends on how old the vehicle is.'
                    . ((float) ($s['xav_rate'] ?? 0) > 0 ? " From 1 January 2027 (Gazette 2521/43) a further {$pct('xav_rate')} of the vehicle value is added to that excise duty." : '')
                    . ' The full rate tables are on this page.',
            ],
            [
                'q' => 'What is the CIF value of a vehicle?',
                'a' => 'CIF means Cost, Insurance and Freight: the price of the vehicle plus shipping and insurance up to the port in Colombo. Import taxes in Sri Lanka are calculated on the CIF value converted to rupees.',
            ],
            [
                'q' => 'How is luxury tax on vehicles calculated?',
                'a' => 'Luxury tax is charged only on the part of the CIF value above the threshold for the vehicle type' . ($luxury ? ": {$luxury}." : '.') . ' If the CIF value is below the threshold, no luxury tax is payable.',
            ],
            [
                'q' => 'Is VAT charged on the luxury tax?',
                'a' => 'No. VAT and SSCL are calculated on (CIF × ' . rtrim(rtrim(number_format($uplift, 2), '0'), '.') . ') plus Customs Duty' . ((float) ($s['sur_rate_on_cid'] ?? 0) > 0 ? ', Surcharge' : '') . ' and Excise Duty. Luxury tax is not part of that amount.',
            ],
            [
                'q' => 'Is the calculator result the final tax?',
                'a' => 'No, it is an estimate. Sri Lanka Customs makes the final assessment and may value the vehicle differently, and rates change by gazette. Contact RN Enterprises PVT LTD for an exact quotation.',
            ],
        ];
    }

    /** Live update: returns only the result panel HTML (422 JSON on invalid input). */
    public function result(Request $request, TaxEngine $engine)
    {
        $classes = TaxFuelClass::public()->get();
        $state = $this->evaluate($request, $classes, $engine);

        return view('partials.tax-result', $state + [
            'selected'   => $state['class'],
            'currencies' => self::CURRENCIES,
            'ageBands'   => TaxEngine::AGE_BANDS,
            'lineInfo'   => self::LINE_INFO,
        ]);
    }

    private function evaluate(Request $request, Collection $classes, TaxEngine $engine): array
    {
        // Accept "3,250,000" as well as "3250000".
        $clean = [];
        foreach (['cc', 'kw', 'cif_amount', 'exchange_rate'] as $field) {
            if (is_string($request->query($field))) {
                $clean[$field] = str_replace([',', ' '], '', $request->query($field));
            }
        }
        $request->merge($clean);

        $class = $classes->firstWhere('key', $request->input('fuel_class'));

        $data = $request->validate([
            'fuel_class'    => ['required', Rule::in($classes->pluck('key')->all())],
            'cc'            => [Rule::requiredIf(fn () => $class?->basis === 'cc'), 'nullable', 'numeric', 'min:1', 'max:20000'],
            'kw'            => [Rule::requiredIf(fn () => $class?->basis === 'kw'), 'nullable', 'numeric', 'min:1', 'max:2000'],
            'age_band'      => [Rule::requiredIf(fn () => (bool) $class?->requires_age), 'nullable', Rule::in(array_keys(TaxEngine::AGE_BANDS))],
            'currency'      => ['required', Rule::in(array_keys(self::CURRENCIES))],
            'cif_amount'    => ['required', 'numeric', 'min:1', 'max:1000000000000'],
            'exchange_rate' => ['exclude_if:currency,LKR', 'required', 'numeric', 'gt:0', 'max:100000'],
        ], [
            'cc.required'            => 'Please enter the engine capacity in cc.',
            'kw.required'            => 'Please enter the motor power in kW.',
            'age_band.required'      => 'Please choose how old the vehicle is.',
            'exchange_rate.required' => 'Please enter the exchange rate.',
            'cif_amount.required'    => 'Please enter the CIF value.',
            'cif_amount.numeric'     => 'Please enter the CIF value as a number.',
            'cc.numeric'             => 'Please enter the engine capacity as a number.',
            'kw.numeric'             => 'Please enter the motor power as a number.',
        ]);

        $rate = $data['currency'] === 'LKR' ? 1.0 : (float) $data['exchange_rate'];
        $cifLkr = (float) $data['cif_amount'] * $rate;
        $state = [
            'class'    => $class,
            'result'   => null,
            'missing'  => null,
            'cifInput' => ['currency' => $data['currency'], 'amount' => (float) $data['cif_amount'], 'rate' => $rate],
            'capacity' => $class->basis === 'kw' ? (float) $data['kw'] : (float) $data['cc'],
            'ageBand'  => $data['age_band'] ?? null,
        ];

        try {
            $state['result'] = $engine->calculate(
                $class,
                $class->basis === 'cc' ? (float) $data['cc'] : null,
                $class->basis === 'kw' ? (float) $data['kw'] : null,
                $data['age_band'] ?? null,
                $cifLkr
            );
        } catch (MissingRateException $e) {
            $state['missing'] = $e->getMessage();
        }

        return $state;
    }
}
