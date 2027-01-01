<?php

namespace Tests\Feature;

use App\Models\TaxFuelClass;
use App\Models\TaxSetting;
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

    /** The CusDec cases below were cleared in 2025: 50% surcharge, no ad valorem excise. */
    private function useRatesInForceIn2025(): void
    {
        TaxSetting::setValue('sur_rate_on_cid', 50);
        TaxSetting::setValue('xav_rate', 0);
    }

    public function test_reproduces_cusdec_gfc28_177860_serena_epower(): void
    {
        $this->useRatesInForceIn2025();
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
        $this->useRatesInForceIn2025();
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

    public function test_hybrid_up_to_1000cc_is_a_flat_amount(): void
    {
        // Gazette 2521/43, HS 8703.40.28/.29.
        [$xid] = $this->engine->computeXid($this->cls('hybrid'), 950, null, null);
        $this->assertEqualsWithDelta(1_810_900, $xid, 0.01);
    }

    public function test_diesel_per_cc_bands_from_gazette_2521_43(): void
    {
        foreach ([1496 => 5550, 1598 => 6950, 1798 => 8300, 1998 => 9650, 2393 => 9650, 2755 => 12050, 2982 => 12050, 3500 => 13300, 4500 => 14500] as $cc => $rate) {
            [$xid] = $this->engine->computeXid($this->cls('diesel'), $cc, null, null);
            $this->assertEqualsWithDelta($cc * $rate, $xid, 0.01, "{$cc} cc");
        }
    }

    public function test_diesel_still_has_no_luxury_tax_threshold(): void
    {
        $this->expectException(MissingRateException::class);
        $this->engine->calculate($this->cls('diesel'), 2000, null, null, 5_000_000);
    }

    public function test_2027_rates_add_ten_percent_on_value_and_drop_the_surcharge(): void
    {
        // 1,496 cc petrol, CIF Rs 5,000,000 under Gazette 2521/43.
        $q = $this->engine->calculate($this->cls('petrol'), cc: 1496, kw: null, ageBand: null, cifLkr: 5_000_000);
        $codes = array_column($q['lines'], 'code');

        $this->assertNotContains('SUR', $codes);
        $this->assertEqualsWithDelta(1_500_000, $this->line($q, 'CID'), 1);
        // Excise = 1,496 x 4,450 + ((5,000,000 x 1.15) + 1,500,000) x 10%, in one XID line
        $this->assertEqualsWithDelta(6_657_200 + 725_000, $this->line($q, 'XID'), 1);
        $this->assertCount(2, collect($q['lines'])->firstWhere('code', 'XID')['parts']);
        // (5,000,000 x 1.10) + CID + XID
        $this->assertEqualsWithDelta(5_500_000 + 1_500_000 + 6_657_200 + 725_000, $q['vat_base'], 1);
    }

    public function test_ad_valorem_base_follows_admin_settings(): void
    {
        TaxSetting::setValue('xav_base_cif_uplift', 0);
        TaxSetting::setValue('xav_base_cid_share', 0);
        [$xav] = $this->engine->computeExciseAdValorem(TaxSetting::map(), 5_000_000, 1_500_000);
        $this->assertEqualsWithDelta(500_000, $xav, 0.01);
    }

    public function test_export_round_trips_the_bundled_rates(): void
    {
        $source = json_decode(file_get_contents(database_path('data/tax_rates.json')), true);
        $export = (new RatesImporter())->export();

        foreach (['cid_rate', 'sur_rate_on_cid', 'vat_rate', 'ssl_rate', 'vat_base_cif_uplift', 'xav_rate', 'xav_base_cif_uplift', 'xav_base_cid_share', 'vel_per_unit', 'com_exm_sel'] as $k) {
            $this->assertEqualsWithDelta($source['duties'][$k], $export['duties'][$k], 1e-9, $k);
        }
        $this->assertEquals($source['xid']['petrol']['per_cc'], $export['xid']['petrol']['per_cc']);
        $this->assertEquals($source['xid']['ev']['per_kw_by_age'][2]['yr1_to_3'], $export['xid']['ev']['per_kw_by_age'][2]['yr1_to_3']);
        $this->assertEquals($source['lxt']['hybrid'], $export['lxt']['hybrid']);
    }
}
