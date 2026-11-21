<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class VehicleController extends Controller
{
    /**
     * Display a listing of active vehicles for the public.
     */
    public function index(Request $request)
    {
        $query = Vehicle::where('status', 'Active')
            ->with(['primaryImage', 'images']);

        // Search keyword
        if ($request->filled('q')) {
            $keyword = trim($request->get('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('brand', 'like', "%{$keyword}%")
                  ->orWhere('model', 'like', "%{$keyword}%")
                  ->orWhere('trim', 'like', "%{$keyword}%");
            });
        }

        // Filter by Brand
        if ($request->filled('brand')) {
            $query->where('brand', $request->get('brand'));
        }

        // Filter by Condition (Brand New, Reconditioned, Used)
        if ($request->filled('condition')) {
            $query->where('condition', $request->get('condition'));
        }

        // Filter by Fuel Type
        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->get('fuel_type'));
        }

        // Filter by Transmission
        if ($request->filled('transmission')) {
            $query->where('transmission', $request->get('transmission'));
        }

        // Filter by Body Type
        if ($request->filled('body_type')) {
            $query->where('body_type', $request->get('body_type'));
        }

        // Filter by Min / Max Price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->get('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->get('max_price'));
        }

        // Filter by Year
        if ($request->filled('year')) {
            $query->where('year', (int) $request->get('year'));
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'year_desc' => $query->orderBy('year', 'desc'),
            'year_asc' => $query->orderBy('year', 'asc'),
            default => $query->latest(),
        };

        $vehicles = $query->paginate(12)->withQueryString();

        // Get available filter values from database
        $brands = Vehicle::where('status', 'Active')->select('brand')->distinct()->orderBy('brand')->pluck('brand');
        $fuelTypes = Vehicle::where('status', 'Active')->select('fuel_type')->distinct()->orderBy('fuel_type')->pluck('fuel_type');
        $transmissions = Vehicle::where('status', 'Active')->select('transmission')->distinct()->orderBy('transmission')->pluck('transmission');
        $bodyTypes = Vehicle::where('status', 'Active')->select('body_type')->distinct()->orderBy('body_type')->pluck('body_type');

        $conditions = Vehicle::where('status', 'Active')->select('condition')->distinct()->whereNotNull('condition')->orderBy('condition')->pluck('condition');

        return view('cars.index', compact('vehicles', 'brands', 'fuelTypes', 'transmissions', 'bodyTypes', 'conditions'));
    }

    /**
     * Display the specified vehicle details page.
     */
    public function show(int $id)
    {
        $vehicle = Vehicle::with(['images' => function ($query) {
            $query->orderBy('is_primary', 'desc')->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
        }])->findOrFail($id);

        // If vehicle is not active, allow viewing only if authenticated as admin
        if ($vehicle->status !== 'Active' && (!auth()->check() || !auth()->user()->is_admin)) {
            abort(404, 'Vehicle not found or no longer available.');
        }

        // Related active vehicles
        $relatedVehicles = Vehicle::where('status', 'Active')
            ->where('id', '!=', $vehicle->id)
            ->where(function ($q) use ($vehicle) {
                $q->where('brand', $vehicle->brand)
                  ->orWhere('body_type', $vehicle->body_type);
            })
            ->with(['primaryImage', 'images'])
            ->latest()
            ->take(3)
            ->get();

        return view('cars.show', compact('vehicle', 'relatedVehicles'));
    }
}
