<?php

namespace Tests\Feature;

use App\Services\LeasingCalculatorService;
use Tests\TestCase;

class LeasingCalculatorTest extends TestCase
{
    public function test_calculator_page_and_navbar_dropdown_display_both_calculators(): void
    {
        $response = $this->get('/calculator');

        $response->assertStatus(200);
        $response->assertSee('Calculator');
        $response->assertSee('Tax Calculator');
        $response->assertSee('Leasing Calculator');
        $response->assertSee(route('calculator'));
        $response->assertSee(route('tax-calculator'));
        $response->assertSee(route('leasing-calculator'));
    }

    public function test_leasing_calculator_page_loads(): void
    {
        $response = $this->get('/leasing-calculator');

        $response->assertStatus(200);
        $response->assertSee('Leasing Calculator');
        $response->assertSee('Lease Amount (LKR)');
        $response->assertSee('Annual Interest Rate');
    }

    public function test_reducing_balance_calculation_with_zero_down_payments(): void
    {
        $service = new LeasingCalculatorService();
        $result = $service->calculate(5000000, 60, 0, 14.5);

        // Standard PMT(14.5%/12, 60, -5000000) = 117,641.41
        $this->assertEqualsWithDelta(117641.41, $result['monthly_rental'], 0.05);
        $this->assertEqualsWithDelta(7058484.32, $result['total_payments'], 2.0);
        $this->assertEqualsWithDelta(2058484.32, $result['total_interest'], 2.0);
        $this->assertEquals(0.0, $result['upfront_payment']);
    }

    public function test_calculation_with_advance_down_payments_and_zero_interest(): void
    {
        $service = new LeasingCalculatorService();

        $zeroRate = $service->calculate(1200000, 24, 2, 0.0);
        $this->assertEquals(50000.0, $zeroRate['monthly_rental']);
        $this->assertEquals(1200000.0, $zeroRate['total_payments']);
        $this->assertEquals(0.0, $zeroRate['total_interest']);
        $this->assertEquals(100000.0, $zeroRate['upfront_payment']);

        $withAdvance = $service->calculate(5000000, 60, 3, 14.5);
        $this->assertLessThan(117641.32, $withAdvance['monthly_rental']);
        $this->assertGreaterThan(0.0, $withAdvance['upfront_payment']);
    }

    public function test_leasing_calculator_result_endpoint_accepts_formatted_inputs(): void
    {
        $response = $this->getJson('/leasing-calculator/result?lease_amount=5,000,000&lease_period=60&down_payments=2&interest_rate=14.5');

        $response->assertStatus(200)
            ->assertJson(['ok' => true, 'errors' => []]);
    }

    public function test_leasing_calculator_result_endpoint_validates_invalid_inputs(): void
    {
        $response = $this->getJson('/leasing-calculator/result?lease_amount=500&lease_period=6&down_payments=8&interest_rate=-5');

        $response->assertStatus(200)
            ->assertJson(['ok' => false])
            ->assertJsonStructure([
                'errors' => ['lease_amount', 'lease_period', 'down_payments', 'interest_rate'],
            ]);
    }
}
