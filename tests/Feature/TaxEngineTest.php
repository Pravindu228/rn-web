<?php

namespace Tests\Feature;

use App\Models\TaxFuelClass;
use App\Services\Tax\MissingRateException;
use App\Services\Tax\RatesImporter;
use App\Services\Tax\TaxEngine;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Port of VehicleSystem/test_cusdec.py. Every expected figure is copied from
 * a real Sri Lanka Customs declaration. If this fails after a rate change,
 * the rates are wrong -- do not adjust the test.
 */
class TaxEngineTest extends TestCase
{
    use DatabaseTransactions;

    private TaxEngine $engine;

    protected function setUp(): void
    {
        parent::setUp();
        // Test against the bundled rates, not whatever an admin has edited locally.
        (new RatesImporter())->importFile(database_path('data/tax_rates.json'));
        $this->engine = new TaxEngine();
    }

    private function cls(string $key): TaxFuelClass
    {
        return TaxFuelClass::where('key', $key)->firstOrFail();
    }

    private function line(array $q, string $code): float
    {
        return collect($q['lines'])->firstWhere('code', $code)['amount'];
    }

    public function test_reproduces_cusdec_gfc28_177860_serena_epower(): void
    {
        $q = $this->engine->calculate($this->cls('ev'), cc: 1433, kw: 120, ageBand: 'le_1yr', cifLkr: 6_477_053);

        $this->assertEqualsWithDelta(1_943_116, $this->line($q, 'CID'), 1);
        $this->assertEqualsWithDelta(971_558, $this->line($q, 'SUR'), 1);
        $this->assertEqualsWithDelta(4_995_600, $this->line($q, 'XID'), 1);
        $this->assertEqualsWithDelta(286_232, $this->line($q, 'LXT'), 1);
        $this->assertEqualsWithDelta(15_035_032, $q['vat_base'], 1);
        $this->assertEqualsWithDelta(2_706_306, $this->line($q, 'VAT'), 1);
        $this->assertEqualsWithDelta(375_876, $this->line($q, 'SSL'), 1);
        $this->assertEqualsWithDelta(15_000, $this->line($q, 'VEL'), 1);
        $this->assertEqualsWithDelta(4_000, $this->line($q, 'COM'), 1);
        $this->assertEqualsWithDelta(11_297_688, $q['total_tax'], 2);
    }

    public function test_kw_excise_depends_on_age(): void
    {
        foreach (['le_1yr' => 4_995_600, 'yr1_to_3' => 7_610_400, 'over_3yr' => 15_652_800] as $age => $want) {
            [$xid] = $this->engine->computeXid($this->cls('ev'), null, 120, $age);
            $this->assertEqualsWithDelta($want, $xid, 1, "age band {$age}");
        }
    }

    public function test_missing_age_stops_a_kw_quote(): void
    {
        $this->expectException(MissingRateException::class);
        $this->engine->computeXid($this->cls('ev'), null, 120, null);
    }

    public function test_wagon_r_mild_hybrid_uses_petrol_flat_band(): void
    {
        // Same figures as the Wagon R case printed by test_cusdec.py.
        $q = $this->engine->calculate($this->cls('petrol'), cc: 658, kw: null, ageBand: null, cifLkr: 2_992_815);

        $this->assertEqualsWithDelta(897_844, $this->line($q, 'CID'), 1);
        $this->assertEqualsWithDelta(448_922, $this->line($q, 'SUR'), 1);
        $this->assertEqualsWithDelta(1_992_000, $this->line($q, 'XID'), 1);
        $this->assertEqualsWithDelta(0, $this->line($q, 'LXT'), 0.001);
        $this->assertEqualsWithDelta(6_630_863, $q['vat_base'], 1);
        $this->assertEqualsWithDelta(4_717_094, $q['total_tax'], 2);
    }

    public function test_hybrid_per_cc_band(): void
    {
        [$xid] = $this->engine->computeXid($this->cls('hybrid'), 1496, null, null);
        $this->assertEqualsWithDelta(1496 * 3450, $xid, 0.01);
    }

    public function test_hybrid_band_without_rate_stops_the_quote(): void
    {
        $this->expectException(MissingRateException::class);
        $this->engine->computeXid($this->cls('hybrid'), 950, null, null);
    }

    public function test_diesel_is_missing(): void
    {
        $this->expectException(MissingRateException::class);
        $this->engine->calculate($this->cls('diesel'), 2000, null, null, 5_000_000);
    }

    public function test_export_round_trips_the_bundled_rates(): void
    {
        $source = json_decode(file_get_contents(database_path('data/tax_rates.json')), true);
        $export = (new RatesImporter())->export();

        foreach (['cid_rate', 'sur_rate_on_cid', 'vat_rate', 'ssl_rate', 'vat_base_cif_uplift', 'vel_per_unit', 'com_exm_sel'] as $k) {
            $this->assertEqualsWithDelta($source['duties'][$k], $export['duties'][$k], 1e-9, $k);
        }
        $this->assertEquals($source['xid']['petrol']['per_cc'], $export['xid']['petrol']['per_cc']);
        $this->assertEquals($source['xid']['ev']['per_kw_by_age'][2]['yr1_to_3'], $export['xid']['ev']['per_kw_by_age'][2]['yr1_to_3']);
        $this->assertEquals($source['lxt']['hybrid'], $export['lxt']['hybrid']);
    }
}
