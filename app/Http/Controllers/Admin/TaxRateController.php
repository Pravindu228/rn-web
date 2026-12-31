<?php

namespace App\Http\Controllers\Admin;

use App\Models\TaxFuelClass;
use App\Models\TaxSetting;
use App\Models\TaxXidBand;
use App\Services\Tax\RatesImporter;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
use Throwable;

class TaxRateController extends Controller
{
    /** Duty settings editable on the main screen. Percent values are stored as percent (30 = 30%). */
    public const DUTY_FIELDS = [
        'cid_rate'            => ['label' => 'Customs Import Duty (CID)', 'suffix' => '% of CIF'],
        'sur_rate_on_cid'     => ['label' => 'Surcharge (SUR)', 'suffix' => '% of CID amount'],
        'xav_rate'            => ['label' => 'Excise on value (the "and 10%")', 'suffix' => '% of excise value base'],
        'xav_base_cif_uplift' => ['label' => 'Excise value base: CIF uplift', 'suffix' => '% added to CIF'],
        'xav_base_cid_share'  => ['label' => 'Excise value base: Customs Duty included', 'suffix' => '% of CID (100 = all, 0 = none)'],
        'vat_base_cif_uplift' => ['label' => 'VAT base CIF uplift', 'suffix' => '% added to CIF'],
        'vat_rate'            => ['label' => 'VAT', 'suffix' => '% of VAT base'],
        'ssl_rate'            => ['label' => 'SSCL (SSL)', 'suffix' => '% of VAT base'],
        'vel_per_unit'        => ['label' => 'Vehicle Entitlement Levy (VEL)', 'suffix' => 'Rs. per vehicle'],
        'com_exm_sel'         => ['label' => 'COM / EXM / SEL fees', 'suffix' => 'Rs. per vehicle'],
    ];

    public function index()
    {
        return view('admin.tax-rates.index', [
            'settings'   => TaxSetting::map(),
            'dutyFields' => self::DUTY_FIELDS,
            'classes'    => TaxFuelClass::withCount('bands')->orderBy('sort_order')->get(),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $rules = [
            'disclaimer'         => ['nullable', 'string', 'max:2000'],
            'gazette_reference'  => ['nullable', 'string', 'max:255'],
            'rates_last_updated' => ['nullable', 'date'],
        ];
        foreach (array_keys(self::DUTY_FIELDS) as $key) {
            $rules[$key] = ['required', 'numeric', 'min:0', 'max:100000000'];
        }

        foreach ($request->validate($rules) as $key => $value) {
            TaxSetting::setValue($key, $value);
        }

        return back()->with('success', 'Tax duty settings saved.');
    }

    public function editClass(TaxFuelClass $fuelClass)
    {
        $bands = $fuelClass->bands()->get()->sortBy([
            fn ($a, $b) => strcmp($a->kind, $b->kind), // flat before per_unit
            fn ($a, $b) => ($a->max_capacity === null) <=> ($b->max_capacity === null) ?: $a->max_capacity <=> $b->max_capacity,
        ]);

        return view('admin.tax-rates.class', [
            'class'    => $fuelClass,
            'bands'    => $bands,
            'statuses' => TaxFuelClass::STATUSES,
        ]);
    }

    public function updateClass(Request $request, TaxFuelClass $fuelClass)
    {
        $data = $request->validate([
            'label'         => ['required', 'string', 'max:100'],
            'description'   => ['nullable', 'string', 'max:1000'],
            'icon'          => ['nullable', 'string', 'max:50'],
            'basis'         => ['required', Rule::in(['cc', 'kw'])],
            'requires_age'  => ['nullable', 'boolean'],
            'xid_status'    => ['required', Rule::in(TaxFuelClass::STATUSES)],
            'xid_source'    => ['nullable', 'string', 'max:1000'],
            'lxt_threshold' => ['nullable', 'numeric', 'min:0'],
            'lxt_rate'      => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'lxt_status'    => ['required', Rule::in(TaxFuelClass::STATUSES)],
            'is_public'     => ['nullable', 'boolean'],
            'sort_order'    => ['nullable', 'integer'],
        ]);

        $data['requires_age'] = $request->boolean('requires_age');
        $data['is_public'] = $request->boolean('is_public');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $fuelClass->update($data);

        return back()->with('success', "{$fuelClass->label} settings saved.");
    }

    public function storeBand(Request $request, TaxFuelClass $fuelClass)
    {
        $fuelClass->bands()->create($this->validateBand($request, $fuelClass));

        return back()->with('success', 'Excise band added.');
    }

    public function updateBand(Request $request, TaxXidBand $band)
    {
        $band->update($this->validateBand($request, $band->fuelClass));

        return back()->with('success', 'Excise band updated.');
    }

    public function destroyBand(TaxXidBand $band)
    {
        $band->delete();

        return back()->with('success', 'Excise band deleted.');
    }

    public function export()
    {
        $json = json_encode((new RatesImporter())->export(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return response($json, 200, [
            'Content-Type'        => 'application/json',
            'Content-Disposition' => 'attachment; filename="tax_rates_' . now()->format('Y-m-d') . '.json"',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate(['rates_file' => ['required', 'file', 'max:1024']]);

        $data = json_decode(file_get_contents($request->file('rates_file')->getRealPath()), true);
        if (!is_array($data) || !isset($data['duties'], $data['xid'], $data['lxt'])) {
            return back()->with('error', 'That file is not a valid rates.json (it needs duties, xid and lxt sections).');
        }

        try {
            (new RatesImporter())->import($data);
        } catch (Throwable $e) {
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Tax rates imported. Labels, descriptions and website visibility were kept.');
    }

    private function validateBand(Request $request, TaxFuelClass $class): array
    {
        $data = $request->validate([
            'kind'          => ['required', Rule::in(['per_unit', 'flat'])],
            'min_capacity'  => ['nullable', 'required_if:kind,flat', 'integer', 'min:0'],
            'max_capacity'  => ['nullable', 'required_if:kind,flat', 'integer', 'min:1'],
            'hs_code'       => ['nullable', 'string', 'max:50'],
            'rate'          => ['nullable', 'numeric', 'min:0'],
            'rate_1_3yr'    => ['nullable', 'numeric', 'min:0'],
            'rate_over_3yr' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($data['kind'] === 'per_unit') {
            $data['min_capacity'] = null;
        }
        if ($class->basis === 'kw' && $data['kind'] === 'flat') {
            abort(422, 'Flat bands are only used for cc-rated classes.');
        }
        if (!$class->requires_age) {
            $data['rate_1_3yr'] = null;
            $data['rate_over_3yr'] = null;
        }

        return $data;
    }
}
