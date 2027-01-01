<?php

namespace Tests\Feature;

use App\Models\TaxFuelClass;
use App\Models\TaxSetting;
use App\Models\User;
use App\Services\Tax\RatesImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TaxCalculatorPageTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        (new RatesImporter())->importFile(database_path('data/tax_rates.json'));
        TaxFuelClass::where('key', 'diesel')->update(['is_public' => true]);
    }

    /** The CusDec figures below were cleared in 2025: 50% surcharge, no ad valorem excise. */
    private function useRatesInForceIn2025(): void
    {
        TaxSetting::setValue('sur_rate_on_cid', 50);
        TaxSetting::setValue('xav_rate', 0);
    }

    public function test_calculator_page_renders_with_vehicle_types_and_nav_tab(): void
    {
        $this->get('/tax-calculator')
            ->assertOk()
            ->assertSee('Tax Calculator')
            ->assertSee('Petrol Hybrid')
            ->assertSee('EV / e-POWER')
            ->assertSee('JPY')
            ->assertSee('USD')
            ->assertDontSee('/rnpvtadminen');
    }

    public function test_cif_in_lkr_reproduces_the_serena_cusdec_total(): void
    {
        $this->useRatesInForceIn2025();
        $this->get('/tax-calculator?' . http_build_query([
            'fuel_class' => 'ev', 'kw' => 120, 'age_band' => 'le_1yr',
            'currency' => 'LKR', 'cif_amount' => 6477053,
        ]))
            ->assertOk()
            ->assertSee('Rs. 1,943,116')   // CID
            ->assertSee('Rs. 4,995,600')   // XID
            ->assertSee('Rs. 11,297,688'); // total tax
    }

    public function test_cif_in_yen_is_converted_with_the_customer_rate(): void
    {
        $this->useRatesInForceIn2025();
        // 1,425,150 JPY x 2.1 = 2,992,815 LKR -> the Wagon R case, total 4,717,094
        $this->get('/tax-calculator?' . http_build_query([
            'fuel_class' => 'petrol', 'cc' => 658,
            'currency' => 'JPY', 'cif_amount' => 1425150, 'exchange_rate' => 2.1,
        ]))
            ->assertOk()
            ->assertSee('Rs. 2,992,815')
            ->assertSee('Rs. 4,717,094');
    }

    public function test_usd_requires_an_exchange_rate(): void
    {
        $this->get('/tax-calculator?' . http_build_query([
            'fuel_class' => 'petrol', 'cc' => 1000, 'currency' => 'USD', 'cif_amount' => 10000,
        ]))->assertSessionHasErrors('exchange_rate');
    }

    public function test_missing_rates_show_contact_instead_of_a_figure(): void
    {
        $this->get('/tax-calculator?' . http_build_query([
            'fuel_class' => 'diesel', 'cc' => 2000, 'currency' => 'LKR', 'cif_amount' => 5000000,
        ]))
            ->assertOk()
            ->assertSee('Let us calculate this one for you')
            ->assertDontSee('Estimated import tax');
    }

    public function test_live_result_endpoint_returns_only_the_result_panel(): void
    {
        $this->useRatesInForceIn2025();
        $this->get('/tax-calculator/result?' . http_build_query([
            'fuel_class' => 'ev', 'kw' => 120, 'age_band' => 'le_1yr',
            'currency' => 'LKR', 'cif_amount' => '6,477,053',
        ]))
            ->assertOk()
            ->assertSee('Estimated import tax')
            ->assertSee('Rs. 11,297,688')
            ->assertDontSee('<html', false);
    }

    public function test_numbers_with_commas_are_accepted(): void
    {
        $this->useRatesInForceIn2025();
        $this->get('/tax-calculator?' . http_build_query([
            'fuel_class' => 'petrol', 'cc' => '658',
            'currency' => 'JPY', 'cif_amount' => '1,425,150', 'exchange_rate' => '2.1',
        ]))->assertOk()->assertSee('Rs. 4,717,094');
    }

    public function test_live_result_returns_json_errors_for_ajax(): void
    {
        $this->getJson('/tax-calculator/result?' . http_build_query([
            'fuel_class' => 'petrol', 'cc' => 1000, 'currency' => 'USD', 'cif_amount' => 10000,
        ]))->assertStatus(422)->assertJsonValidationErrors('exchange_rate');
    }

    public function test_admin_tax_rates_require_login_and_render_for_admin(): void
    {
        $this->get('/rnpvtadminen/tax-rates')->assertRedirect(route('admin.login'));

        $admin = User::firstOrCreate(
            ['email' => 'test_admin@rnenterprises.com'],
            ['name' => 'Test Admin', 'password' => Hash::make('password123'), 'is_admin' => true]
        );

        $this->actingAs($admin)->get('/rnpvtadminen/tax-rates')->assertOk()->assertSee('Petrol Hybrid');
        $petrol = TaxFuelClass::where('key', 'petrol')->first();
        $this->actingAs($admin)->get("/rnpvtadminen/tax-rates/classes/{$petrol->id}")->assertOk()->assertSee('Excise duty bands');
        $this->actingAs($admin)->get('/rnpvtadminen/tax-rates/export')->assertOk()->assertJsonPath('duties.cid_rate', 0.3);
    }

    public function test_admin_can_change_a_duty_rate(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'test_admin@rnenterprises.com'],
            ['name' => 'Test Admin', 'password' => Hash::make('password123'), 'is_admin' => true]
        );

        $this->actingAs($admin)->put('/rnpvtadminen/tax-rates/settings', [
            'cid_rate' => 20, 'sur_rate_on_cid' => 0, 'vat_base_cif_uplift' => 10, 'vat_rate' => 18,
            'ssl_rate' => 2.5, 'vel_per_unit' => 15000, 'com_exm_sel' => 4000,
            'xav_rate' => 10, 'xav_base_cif_uplift' => 15, 'xav_base_cid_share' => 100,
        ])->assertRedirect();

        $this->get('/tax-calculator?' . http_build_query([
            'fuel_class' => 'petrol', 'cc' => 658, 'currency' => 'LKR', 'cif_amount' => 1000000,
        ]))->assertSee('CIF Rs. 1,000,000 × 20%');
    }

    public function test_2027_excise_includes_ten_percent_on_value_and_no_surcharge(): void
    {
        $this->get('/tax-calculator?' . http_build_query([
            'fuel_class' => 'petrol', 'cc' => 1496, 'currency' => 'LKR', 'cif_amount' => 5000000,
        ]))
            ->assertOk()
            ->assertSee('Rs. 7,382,200')   // excise = 6,657,200 per cc + 725,000 on value
            ->assertSee('10% on value')
            ->assertDontSee('Customs Surcharge');
    }

    public function test_rate_tables_show_the_smallest_band_as_the_gazette_does(): void
    {
        $this->get('/tax-calculator')
            ->assertOk()
            ->assertSee('Rs. 1,992,000 per vehicle or Rs. 2,450 per cc')
            ->assertSee('Rs. 1,810,900 per vehicle')
            ->assertDontSee('600 – 900 cc')
            ->assertSee('Plus 10% of the vehicle value');
    }

    public function test_result_shows_the_step_by_step_working(): void
    {
        $this->get('/tax-calculator?fuel_class=petrol&cc=1496&currency=LKR&cif_amount=5000000')
            ->assertOk()
            ->assertSee('How your tax is calculated')
            ->assertSee('Customs Duty = Vehicle value (CIF) × 30%')
            ->assertSee('Rs. 5,000,000 × 30% = Rs. 1,500,000')
            ->assertSee('(Rs. 5,000,000 + Rs. 750,000 + Rs. 1,500,000 = Rs. 7,250,000) × 10% = Rs. 725,000')
            ->assertSee('In short: Part 2 = 14.5% of CIF')
            ->assertSee('Rs. 5,000,000 × 14.5% = Rs. 725,000')
            ->assertSee('Rs. 6,657,200 + Rs. 725,000 = Rs. 7,382,200')
            ->assertSee('Rs. 5,000,000 + Rs. 500,000 + Rs. 1,500,000 + Rs. 7,382,200 = Rs. 14,382,200')
            ->assertSee('Rs. 14,382,200 × 18% = Rs. 2,588,796');
    }
}
