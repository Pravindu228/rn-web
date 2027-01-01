<?php

namespace App\Services\Tax;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Loads tax rates from the VehicleSystem `rates.json` format into the database,
 * and exports them back in the same format, so the website and the internal
 * quoting system can share one set of rates.
 *
 * Uses the query builder only (no models) so migrations can call it safely.
 * Percentages are stored as percent values (30 = 30%) for the admin screens.
 */
class RatesImporter
{
    /** Public-facing names for the fuel classes the VehicleSystem uses. */
    public const CLASS_INFO = [
        'petrol' => [
            'label' => 'Petrol',
            'description' => null,
            'icon' => 'bi-fuel-pump-fill',
            'is_public' => true,
        ],
        'hybrid' => [
            'label' => 'Petrol Hybrid',
            'description' => 'FULL hybrids where the electric motor can drive the car on its own, e.g. Toyota Aqua, Prius, Honda e:HEV.',
            'icon' => 'bi-lightning-charge-fill',
            'is_public' => true,
        ],
        'ev' => [
            'label' => 'EV / e-POWER',
            'description' => 'Series hybrids with a petrol engine that only charges the battery (Nissan e-POWER, Daihatsu e-Smart Hybrid). Taxed per kW of motor power and by vehicle age.',
            'icon' => 'bi-ev-front-fill',
            'is_public' => true,
        ],
        'diesel_series_hybrid' => [
            'label' => 'Diesel Series Hybrid',
            'description' => 'Series hybrids with a diesel generator engine. Taxed per kW and by age.',
            'icon' => 'bi-ev-station-fill',
            'is_public' => false,
        ],
        'diesel' => [
            'label' => 'Diesel',
            'description' => 'Conventional diesel cars.',
            'icon' => 'bi-droplet-fill',
            'is_public' => false,
        ],
    ];

    public function importFile(string $path): void
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Rates file not found: {$path}");
        }

        $data = json_decode(file_get_contents($path), true);
        if (!is_array($data) || !isset($data['duties'], $data['xid'], $data['lxt'])) {
            throw new InvalidArgumentException('Not a valid rates.json file (needs duties, xid and lxt).');
        }

        $this->import($data);
    }

    public function import(array $data): void
    {
        DB::transaction(function () use ($data) {
            $now = now();
            $d = $data['duties'];

            $settings = [
                'cid_rate'          => $d['cid_rate'] * 100,
                'sur_rate_on_cid'   => $d['sur_rate_on_cid'] * 100,
                'vat_rate'          => $d['vat_rate'] * 100,
                'ssl_rate'          => $d['ssl_rate'] * 100,
                'vat_base_cif_uplift' => round(($d['vat_base_cif_uplift'] - 1) * 100, 4),
                'xav_rate'          => ($d['xav_rate'] ?? 0) * 100,
                'xav_base_cif_uplift' => round((($d['xav_base_cif_uplift'] ?? 1) - 1) * 100, 4),
                'xav_base_cid_share' => ($d['xav_base_cid_share'] ?? 0) * 100,
                'vel_per_unit'      => $d['vel_per_unit'],
                'com_exm_sel'       => $d['com_exm_sel'],
                'gazette_reference' => $data['meta']['gazette'] ?? null,
                'rates_last_updated' => $data['meta']['last_updated'] ?? null,
            ];

            foreach ($settings as $key => $value) {
                DB::table('tax_settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => $value === null ? null : (string) $value, 'updated_at' => $now, 'created_at' => $now]
                );
            }

            if (!DB::table('tax_settings')->where('key', 'disclaimer')->exists()) {
                DB::table('tax_settings')->insert([
                    'key' => 'disclaimer',
                    'value' => 'This calculator gives an ESTIMATE based on the CIF value you enter. Sri Lanka Customs makes the final assessment and may value the vehicle differently. Rates change by gazette. Contact RN Enterprises for an exact quotation.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $keys = array_unique(array_merge(array_keys($data['xid']), array_keys($data['lxt'])));
            $order = array_keys(self::CLASS_INFO);
            usort($keys, fn ($a, $b) => (array_search($a, $order) === false ? 99 : array_search($a, $order))
                <=> (array_search($b, $order) === false ? 99 : array_search($b, $order)));

            foreach ($keys as $i => $key) {
                $x = $data['xid'][$key] ?? ['status' => 'MISSING', 'basis' => 'cc'];
                $l = $data['lxt'][$key] ?? ['threshold' => null, 'rate' => null, 'status' => 'MISSING'];
                $info = self::CLASS_INFO[$key] ?? ['label' => ucwords(str_replace('_', ' ', $key)), 'description' => null, 'icon' => 'bi-car-front-fill', 'is_public' => false];

                $values = [
                    'basis'         => $x['basis'] ?? 'cc',
                    'requires_age'  => (bool) ($x['requires_age'] ?? false),
                    'xid_status'    => $x['status'] ?? 'MISSING',
                    'xid_source'    => $x['source'] ?? null,
                    'lxt_threshold' => $l['threshold'] ?? null,
                    'lxt_rate'      => isset($l['rate']) ? $l['rate'] * 100 : null,
                    'lxt_status'    => $l['status'] ?? 'MISSING',
                    'updated_at'    => $now,
                ];

                $existing = DB::table('tax_fuel_classes')->where('key', $key)->first();
                if ($existing) {
                    DB::table('tax_fuel_classes')->where('id', $existing->id)->update($values);
                    $classId = $existing->id;
                } else {
                    $classId = DB::table('tax_fuel_classes')->insertGetId($values + [
                        'key'         => $key,
                        'label'       => $info['label'],
                        'description' => $info['description'],
                        'icon'        => $info['icon'],
                        'is_public'   => $info['is_public'],
                        'sort_order'  => $i,
                        'created_at'  => $now,
                    ]);
                }

                DB::table('tax_xid_bands')->where('fuel_class_id', $classId)->delete();
                DB::table('tax_xid_bands')->insert($this->bandRows($classId, $x, $now));
            }
        });
    }

    private function bandRows(int $classId, array $x, $now): array
    {
        $rows = [];
        $base = ['fuel_class_id' => $classId, 'hs_code' => null, 'rate_1_3yr' => null, 'rate_over_3yr' => null,
                 'min_capacity' => null, 'created_at' => $now, 'updated_at' => $now];

        foreach ($x['flat_bands'] ?? [] as [$lo, $hi, $amount]) {
            $rows[] = ['kind' => 'flat', 'min_capacity' => $lo, 'max_capacity' => $hi, 'rate' => $amount] + $base;
        }
        foreach (array_merge($x['per_cc'] ?? [], $x['per_kw'] ?? []) as [$limit, $rate]) {
            $rows[] = ['kind' => 'per_unit', 'max_capacity' => $limit, 'rate' => $rate] + $base;
        }
        foreach ($x['per_kw_by_age'] ?? [] as $band) {
            $rows[] = [
                'kind' => 'per_unit',
                'max_capacity' => $band['kw_max'],
                'hs_code' => $band['hs'] ?? null,
                'rate' => $band['le_1yr'],
                'rate_1_3yr' => $band['yr1_to_3'],
                'rate_over_3yr' => $band['over_3yr'],
            ] + $base;
        }

        return $rows;
    }

    /** Current database rates in the VehicleSystem rates.json shape (tax sections only). */
    public function export(): array
    {
        $s = DB::table('tax_settings')->pluck('value', 'key');
        $pct = fn ($k) => isset($s[$k]) ? round((float) $s[$k] / 100, 6) : null;

        $out = [
            'meta' => [
                'gazette' => $s['gazette_reference'] ?? null,
                'last_updated' => $s['rates_last_updated'] ?? null,
                'exported_from' => 'RN Enterprises website admin',
            ],
            'duties' => [
                'cid_rate' => $pct('cid_rate'),
                'sur_rate_on_cid' => $pct('sur_rate_on_cid'),
                'vat_rate' => $pct('vat_rate'),
                'ssl_rate' => $pct('ssl_rate'),
                'vat_base_cif_uplift' => round(1 + (float) ($s['vat_base_cif_uplift'] ?? 0) / 100, 6),
                'xav_rate' => $pct('xav_rate') ?? 0.0,
                'xav_base_cif_uplift' => round(1 + (float) ($s['xav_base_cif_uplift'] ?? 0) / 100, 6),
                'xav_base_cid_share' => $pct('xav_base_cid_share') ?? 0.0,
                'vel_per_unit' => (float) ($s['vel_per_unit'] ?? 0),
                'com_exm_sel' => (float) ($s['com_exm_sel'] ?? 0),
            ],
            'xid' => [],
            'lxt' => [],
        ];

        foreach (DB::table('tax_fuel_classes')->orderBy('sort_order')->get() as $c) {
            $bands = DB::table('tax_xid_bands')->where('fuel_class_id', $c->id)->get();
            $num = fn ($v) => $v === null ? null : (float) $v;
            $int = fn ($v) => $v === null ? null : (int) $v;
            $sortByMax = fn ($a, $b) => ($a->max_capacity === null) <=> ($b->max_capacity === null) ?: $a->max_capacity <=> $b->max_capacity;

            $x = ['status' => $c->xid_status, 'basis' => $c->basis];
            if ($c->xid_source) {
                $x['source'] = $c->xid_source;
            }

            $perUnit = $bands->where('kind', 'per_unit')->sort($sortByMax)->values();
            if ($c->requires_age) {
                $x['requires_age'] = true;
                $x['per_kw_by_age'] = $perUnit->map(fn ($b) => [
                    'kw_max' => $int($b->max_capacity), 'hs' => $b->hs_code,
                    'le_1yr' => $num($b->rate), 'yr1_to_3' => $num($b->rate_1_3yr), 'over_3yr' => $num($b->rate_over_3yr),
                ])->all();
            } else {
                $flat = $bands->where('kind', 'flat')->values();
                if ($flat->isNotEmpty()) {
                    $x['flat_bands'] = $flat->map(fn ($b) => [$int($b->min_capacity), $int($b->max_capacity), $num($b->rate)])->all();
                }
                $x[$c->basis === 'kw' ? 'per_kw' : 'per_cc'] = $perUnit->map(fn ($b) => [$int($b->max_capacity), $num($b->rate)])->all();
            }
            $out['xid'][$c->key] = $x;

            $out['lxt'][$c->key] = [
                'threshold' => $num($c->lxt_threshold),
                'rate' => $c->lxt_rate === null ? null : round((float) $c->lxt_rate / 100, 6),
                'status' => $c->lxt_status,
            ];
        }

        return $out;
    }
}
