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
        'XID' => ['name' => 'Excise Duty',                'hint' => 'Based on engine size (cc) or motor power (kW). Usually the biggest tax.'],
        'LXT' => ['name' => 'Luxury Tax',                 'hint' => 'Only on the part of the CIF value above the luxury threshold.'],
        'VAT' => ['name' => 'VAT',                        'hint' => 'On CIF + 10% plus Customs Duty, Surcharge and Excise. Luxury Tax is not included.'],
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

        return view('tax-calculator', $state + [
            'classes'    => $classes,
            'selected'   => $state['class'],
            'currencies' => self::CURRENCIES,
            'ageBands'   => TaxEngine::AGE_BANDS,
            'lineInfo'   => self::LINE_INFO,
            'disclaimer' => $settings['disclaimer'] ?? '',
            'gazette'    => $settings['gazette_reference'] ?? null,
            'ratesDate'  => $settings['rates_last_updated'] ?? null,
        ]);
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
