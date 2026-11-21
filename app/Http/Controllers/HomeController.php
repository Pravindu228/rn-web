<?php

namespace App\Http\Controllers;

use App\Models\HappyCustomer;
use App\Models\ImportVehicle;
use App\Models\Vehicle;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    /**
     * Show public homepage with active vehicles, import vehicles, and happy customers.
     */
    public function index()
    {
        $cars = Vehicle::where('status', 'Active')
            ->with(['primaryImage', 'images'])
            ->latest()
            ->take(6)
            ->get();

        $happyCustomers = HappyCustomer::active()->take(10)->get();

        $importVehicles = ImportVehicle::where('status', 'Active')
            ->with(['primaryImage', 'images'])
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('cars', 'happyCustomers', 'importVehicles'));
    }
}
