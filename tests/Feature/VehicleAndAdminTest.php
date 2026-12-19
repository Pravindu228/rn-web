<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VehicleAndAdminTest extends TestCase
{
    protected User $admin;
    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::firstOrCreate(
            ['email' => 'test_admin@rnenterprises.com'],
            [
                'name' => 'Test Admin',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );

        $this->regularUser = User::firstOrCreate(
            ['email' => 'regular_user@example.com'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password123'),
                'is_admin' => false,
            ]
        );
    }

    public function test_public_homepage_renders_active_vehicles_and_has_no_admin_links(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('RN Enterprises', false);
        $response->assertDontSee('/rnpvtadminen');
        $response->assertDontSee('Admin Login');
        $response->assertDontSee('Admin Dashboard');
    }

    public function test_public_browse_cars_page_renders_successfully(): void
    {
        $response = $this->get('/cars');

        $response->assertStatus(200);
        $response->assertSee('Cars for sale, <span class="rn-grad-text">ready to drive</span>', false);
        $response->assertDontSee('/rnpvtadminen');
    }

    public function test_public_vehicle_details_page_renders_with_specifications(): void
    {
        $vehicle = Vehicle::where('status', 'Active')->first();
        $this->assertNotNull($vehicle, 'At least one active vehicle should exist in database.');

        $response = $this->get('/cars/' . $vehicle->id);

        $response->assertStatus(200);
        $response->assertSee($vehicle->title);
        $response->assertSee($vehicle->brand);
        $response->assertSee($vehicle->model);
        $response->assertSee($vehicle->formatted_price);
        $response->assertDontSee('/rnpvtadminen');
    }

    public function test_guest_is_redirected_to_login_from_admin_entry_and_dashboard(): void
    {
        $entryResponse = $this->get('/rnpvtadminen');
        $entryResponse->assertRedirect('/rnpvtadminen/login');

        $dashResponse = $this->get('/rnpvtadminen/dashboard');
        $dashResponse->assertRedirect('/rnpvtadminen/login');
    }

    public function test_non_admin_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->regularUser)->get('/rnpvtadminen/dashboard');
        $response->assertRedirect('/rnpvtadminen/login');
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $response = $this->post('/rnpvtadminen/login', [
            'email' => $this->admin->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/rnpvtadminen/dashboard');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_admin_dashboard_shows_metrics_and_management_table(): void
    {
        $response = $this->actingAs($this->admin)->get('/rnpvtadminen/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Total Vehicles');
        $response->assertSee('Active Vehicles');
        $response->assertSee('Vehicle Management Table');
    }

    public function test_admin_can_create_a_new_vehicle_with_images(): void
    {
        // Create test image with valid PNG binary data
        $file = UploadedFile::fake()->createWithContent(
            'test_car.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==')
        );

        $response = $this->actingAs($this->admin)->post('/rnpvtadminen/cars', [
            'title' => 'Automated Test Car 2022',
            'brand' => 'Toyota',
            'model' => 'Corolla Cross',
            'trim' => 'Z Grade Hybrid',
            'year' => 2022,
            'price' => 15500000,
            'condition' => 'Used',
            'body_type' => 'SUV',
            'engine_capacity' => '1800 CC',
            'transmission' => 'Automatic',
            'fuel_type' => 'Hybrid',
            'mileage' => 25000,
            'location' => 'Colombo',
            'description' => 'Test vehicle for automated testing suite.',
            'status' => 'Active',
            'images' => [$file],
            'primary_image_index' => 0,
        ]);

        $response->assertRedirect('/rnpvtadminen/cars');

        $created = Vehicle::where('title', 'Automated Test Car 2022')->first();
        $this->assertNotNull($created);
        $this->assertGreaterThanOrEqual(1, $created->images()->count());
    }

    public function test_admin_can_update_vehicle_details_and_status(): void
    {
        $vehicle = Vehicle::where('title', 'Automated Test Car 2022')->first();
        $this->assertNotNull($vehicle);

        $response = $this->actingAs($this->admin)->put('/rnpvtadminen/cars/' . $vehicle->id, [
            'title' => 'Automated Test Car 2022 Updated',
            'brand' => 'Toyota',
            'model' => 'Corolla Cross',
            'trim' => 'Z Grade Hybrid Special',
            'year' => 2022,
            'price' => 15200000,
            'condition' => 'Used',
            'body_type' => 'SUV',
            'engine_capacity' => '1800 CC',
            'transmission' => 'Automatic',
            'fuel_type' => 'Hybrid',
            'mileage' => 26000,
            'location' => 'Kandy',
            'description' => 'Updated description.',
            'status' => 'Sold',
        ]);

        $response->assertRedirect('/rnpvtadminen/cars');

        $vehicle->refresh();
        $this->assertEquals('Automated Test Car 2022 Updated', $vehicle->title);
        $this->assertEquals('Sold', $vehicle->status);
    }

    public function test_admin_can_delete_vehicle(): void
    {
        $vehicle = Vehicle::where('title', 'Automated Test Car 2022 Updated')->first();
        $this->assertNotNull($vehicle);

        $response = $this->actingAs($this->admin)->delete('/rnpvtadminen/cars/' . $vehicle->id);
        $response->assertRedirect('/rnpvtadminen/cars');

        $this->assertNull(Vehicle::find($vehicle->id));
    }
}
