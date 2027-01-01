<?php

namespace Tests\Feature;

use App\Models\Vehicle;
use App\Services\Tax\RatesImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use DatabaseTransactions;

    private function activeVehicle(): Vehicle
    {
        return Vehicle::create([
            'title' => 'SEO Test Toyota Aqua 2019',
            'brand' => 'Toyota',
            'model' => 'Aqua',
            'year' => 2019,
            'price' => 6500000,
            'condition' => 'Used',
            'body_type' => 'Hatchback',
            'engine_capacity' => '1500 CC',
            'transmission' => 'Automatic',
            'fuel_type' => 'Hybrid',
            'mileage' => 45000,
            'location' => 'Akuressa',
            'description' => 'Test vehicle',
            'status' => 'Active',
        ]);
    }

    public function test_home_page_has_title_canonical_social_tags_and_business_schema(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>RN Enterprises PVT LTD | Cars for Sale &amp; Vehicle Import in Sri Lanka</title>', false)
            ->assertSee('<link rel="canonical" href="' . url('/') . '">', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('"@type":"AutoDealer"', false)
            ->assertSee('"addressLocality":"Akuressa"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('<h1', false);
    }

    public function test_titles_are_not_double_escaped(): void
    {
        $this->get('/import-cars')
            ->assertOk()
            ->assertSee('Auction &amp; Permit', false)
            ->assertDontSee('&amp;amp;', false);
    }

    public function test_vehicle_page_has_car_schema_with_price_and_breadcrumbs(): void
    {
        $v = $this->activeVehicle();

        $this->get('/cars/' . $v->id)
            ->assertOk()
            ->assertSee('SEO Test Toyota Aqua 2019 for Sale in Sri Lanka – Rs. 6,500,000', false)
            ->assertSee('"@type":"Car"', false)
            ->assertSee('"priceCurrency":"LKR"', false)
            ->assertSee('"price":6500000', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('<meta property="og:type" content="product">', false);
    }

    public function test_sitemap_lists_public_pages_and_active_vehicles(): void
    {
        $v = $this->activeVehicle();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>' . route('tax-calculator') . '</loc>', false)
            ->assertSee('<loc>' . route('cars.show', $v->id) . '</loc>', false)
            ->assertDontSee('rnpvtadminen');
    }

    public function test_robots_txt_points_to_sitemap_and_hides_nothing_secret(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: ' . route('sitemap'))
            ->assertDontSee('rnpvtadminen');
    }

    public function test_tax_calculator_has_rate_tables_faq_and_schema(): void
    {
        (new RatesImporter())->importFile(database_path('data/tax_rates.json'));

        $this->get('/tax-calculator?fuel_class=petrol&cc=1000&currency=LKR&cif_amount=1000000')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="' . route('tax-calculator') . '">', false)
            ->assertSee('Sri Lanka vehicle excise duty rates')
            ->assertSee('Rs. 1,992,000 per vehicle or Rs. 2,450 per cc')
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"@type":"WebApplication"', false)
            ->assertSee('Customs Import Duty (CID) of 30% of the CIF value');
    }
}
