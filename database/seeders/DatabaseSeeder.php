<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with default Admin and Vehicles.
     */
    public function run(): void
    {
        // 1. Create or update Default Admin
        User::updateOrCreate(
            ['email' => 'admin@rnenterprises.com'],
            [
                'name' => 'RN Administrator',
                'password' => Hash::make('Password@123'),
                'is_admin' => true,
            ]
        );

        // 2. Sample vehicles data
        $vehiclesData = [
            [
                'vehicle' => [
                    'title' => 'Honda Fit GP5 S Grade Safety 2015',
                    'brand' => 'Honda',
                    'model' => 'Fit',
                    'trim' => 'GP5 S Grade Safety 1st Owner',
                    'year' => 2015,
                    'price' => 8950000.00,
                    'condition' => 'Used',
                    'body_type' => 'Hatchback',
                    'engine_capacity' => '1500 CC',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Hybrid',
                    'mileage' => 130000,
                    'location' => 'Colombo',
                    'description' => "Well-maintained Honda Fit GP5 S Grade with full safety package. 1st Owner, carefully used personal car with genuine mileage. Dual multifunction steering, cruise control, paddle shift, push start with smart key entry, half leather interior, alloy wheels with brand new tires, original Honda infotainment system with reverse camera. All service records available up to date at Sterling Aftercare and Stafford Motors. Excellent battery health and mint exterior/interior condition.",
                    'status' => 'Active',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1590362891991-f776e747a588?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
                ],
            ],
            [
                'vehicle' => [
                    'title' => 'Toyota Land Cruiser Prado TXL 2021',
                    'brand' => 'Toyota',
                    'model' => 'Land Cruiser Prado',
                    'trim' => 'TXL Modellista Package 7-Seater',
                    'year' => 2021,
                    'price' => 48500000.00,
                    'condition' => 'Reconditioned',
                    'body_type' => 'SUV',
                    'engine_capacity' => '2800 CC',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Diesel',
                    'mileage' => 38000,
                    'location' => 'Colombo 07',
                    'description' => "Toyota Land Cruiser Prado TXL Modellista Aero Bodykit. Sunroof, 7 seater beige premium leather seats, 360-degree bird-eye surround view camera, ventilated cooling & heated front seats, radar cruise control, lane departure alert, 19-inch factory alloy wheels, premium surround audio system. Full Toyota Lanka service history.",
                    'status' => 'Active',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=1200&q=80',
                ],
            ],
            [
                'vehicle' => [
                    'title' => 'Mercedes-Benz C200 AMG Line 2020',
                    'brand' => 'Mercedes-Benz',
                    'model' => 'C-Class',
                    'trim' => 'C200 AMG Line Premium Plus',
                    'year' => 2020,
                    'price' => 27800000.00,
                    'condition' => 'Used',
                    'body_type' => 'Sedan',
                    'engine_capacity' => '1500 CC',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'mileage' => 42000,
                    'location' => 'Kandy',
                    'description' => "Mercedes-Benz C200 AMG Line Premium Plus in Obsidian Black Metallic with Cranberry Red leather interior. Panoramic sliding glass roof, Burmester 3D surround sound system, 64-color ambient lighting package, 12.3-inch digital instrument cluster, 18-inch AMG 5-spoke alloys. Maintained exclusively by DIMO with records.",
                    'status' => 'Active',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1200&q=80',
                ],
            ],
            [
                'vehicle' => [
                    'title' => 'Toyota Prius S Touring 2019',
                    'brand' => 'Toyota',
                    'model' => 'Prius',
                    'trim' => 'S Touring 4th Gen Facelift',
                    'year' => 2019,
                    'price' => 13500000.00,
                    'condition' => 'Used',
                    'body_type' => 'Sedan',
                    'engine_capacity' => '1800 CC',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Hybrid',
                    'mileage' => 64000,
                    'location' => 'Galle',
                    'description' => "Toyota Prius S-Touring 2019 Facelift model. Pearl White exterior, dual multifunction steering, Toyota Safety Sense package with collision avoidance and auto high beam, wireless phone charging pad, heated front seats, LED headlamps and fog lamps. Superb fuel economy of 26-30 km/l.",
                    'status' => 'Active',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
                ],
            ],
            [
                'vehicle' => [
                    'title' => 'Honda Civic RS Turbo 2018',
                    'brand' => 'Honda',
                    'model' => 'Civic',
                    'trim' => 'RS Turbo Sunroof Edition',
                    'year' => 2018,
                    'price' => 14200000.00,
                    'condition' => 'Used',
                    'body_type' => 'Sedan',
                    'engine_capacity' => '1500 CC',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'mileage' => 78000,
                    'location' => 'Negombo',
                    'description' => "Honda Civic RS Turbo in Sonic Grey. Electric sunroof, dual exhausts, RS leather sport bucket seats with red contrast stitching, paddle shifters, LED headlights with DRL, Lanewatch blind spot camera, Apple CarPlay and Android Auto. Maintained by Stafford Motors.",
                    'status' => 'Active',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1590362891991-f776e747a588?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1200&q=80',
                ],
            ],
            [
                'vehicle' => [
                    'title' => 'Suzuki Swift RS Turbo 2019',
                    'brand' => 'Suzuki',
                    'model' => 'Swift',
                    'trim' => 'RS Boosterjet 6-Speed Auto',
                    'year' => 2019,
                    'price' => 8250000.00,
                    'condition' => 'Used',
                    'body_type' => 'Hatchback',
                    'engine_capacity' => '1000 CC',
                    'transmission' => 'Automatic',
                    'fuel_type' => 'Petrol',
                    'mileage' => 59000,
                    'location' => 'Kurunegala',
                    'description' => "Suzuki Swift RS 1.0L Boosterjet Turbo engine with 6-speed automatic transmission and paddle shifts. Red metallic finish, 6 airbags, adaptive radar cruise control, dual camera brake support, 16-inch diamond cut factory alloys. Excellent quick throttle response and fuel efficiency.",
                    'status' => 'Active',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?auto=format&fit=crop&w=1200&q=80',
                    'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=1200&q=80',
                ],
            ],
        ];

        // Seed vehicles only if table is empty
        if (Vehicle::count() === 0) {
            foreach ($vehiclesData as $entry) {
                $vehicle = Vehicle::create($entry['vehicle']);

                foreach ($entry['images'] as $idx => $imgUrl) {
                    VehicleImage::create([
                        'vehicle_id' => $vehicle->id,
                        'image_url' => $imgUrl,
                        'public_id' => null,
                        'is_primary' => ($idx === 0),
                        'sort_order' => $idx,
                    ]);
                }
            }
        }
    }
}
