<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class CarController extends Controller
{
    public static function getCars()
    {
        return [
            [
                'id' => 1,
                'name' => 'Toyota Corolla',
                'brand' => 'Toyota',
                'model' => 'Corolla',
                'year' => 2020,
                'price' => 8500000,
                'fuel' => 'Petrol',
                'transmission' => 'Automatic',
                'location' => 'Kandy',
                'image' => 'https://images.unsplash.com/photo-1550355291-bbee04a92027',
            ],
            [
                'id' => 2,
                'name' => 'Honda Civic',
                'brand' => 'Honda',
                'model' => 'Civic',
                'year' => 2019,
                'price' => 9200000,
                'fuel' => 'Petrol',
                'transmission' => 'Automatic',
                'location' => 'Colombo',
                'image' => 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6',
            ],
            [
                'id' => 3,
                'name' => 'Toyota Prius',
                'brand' => 'Toyota',
                'model' => 'Prius',
                'year' => 2021,
                'price' => 10500000,
                'fuel' => 'Hybrid',
                'transmission' => 'Automatic',
                'location' => 'Galle',
                'image' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2',
            ],
        ];
    }

    public function index()
    {
        $cars = self::getCars();

        return view('cars', compact('cars'));
    }

    public function show($id)
    {
        $cars = [
            1 => [
                'name' => 'Toyota Corolla',
                'price' => 8500000,
                'year' => 2020,
            ],
            2 => [
                'name' => 'Honda Civic',
                'price' => 9200000,
                'year' => 2019,
            ],
            3 => [
                'name' => 'Toyota Prius',
                'price' => 10500000,
                'year' => 2021,
            ],
        ];

        if (!isset($cars[$id])) {
            abort(404);
        }

        return view('details', [
            'car' => $cars[$id]
        ]);
    }
}