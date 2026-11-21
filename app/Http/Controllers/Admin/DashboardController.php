<?php

namespace App\Http\Controllers\Admin;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    /**
     * Show Admin Dashboard.
     */
    public function index(Request $request)
    {
        $totalVehicles = Vehicle::count();
        $activeVehicles = Vehicle::where('status', 'Active')->count();
        $soldVehicles = Vehicle::where('status', 'Sold')->count();
        $hiddenVehicles = Vehicle::where('status', 'Hidden')->count();
        $totalInventoryValue = Vehicle::where('status', 'Active')->sum('price');

        // Vehicle query for the management table
        $query = Vehicle::with(['primaryImage', 'images']);

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('search')) {
            $search = trim($request->get('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->latest()->paginate(10)->withQueryString();

        return view('admin.dashboard', compact(
            'totalVehicles',
            'activeVehicles',
            'soldVehicles',
            'hiddenVehicles',
            'totalInventoryValue',
            'vehicles'
        ));
    }
}
