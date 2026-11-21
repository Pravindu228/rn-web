<?php

namespace App\Http\Controllers;

use App\Models\ImportVehicle;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ImportVehiclePublicController extends Controller
{
    /**
     * Display a listing of personal import vehicles with search and filters.
     */
    public function index(Request $request)
    {
        $query = ImportVehicle::where('status', 'Active')
            ->with(['primaryImage', 'images']);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($request->filled('brand') && $request->input('brand') !== 'all') {
            $query->where('brand', $request->input('brand'));
        }

        if ($request->filled('condition') && $request->input('condition') !== 'all') {
            $query->where('condition', $request->input('condition'));
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'price_low'  => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'year_desc'  => $query->orderBy('year', 'desc'),
            'year_asc'   => $query->orderBy('year', 'asc'),
            default      => $query->orderBy('sort_order', 'asc')->latest(),
        };

        $importVehicles = $query->paginate(9)->withQueryString();

        $brands = ImportVehicle::where('status', 'Active')
            ->select('brand')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        return view('import-cars.index', compact('importVehicles', 'brands'));
    }

    /**
     * Display detailed specifications and import process for a specific import vehicle.
     */
    public function show(int $id)
    {
        $vehicle = ImportVehicle::where('status', 'Active')
            ->with(['images'])
            ->findOrFail($id);

        $similarVehicles = ImportVehicle::where('status', 'Active')
            ->where('id', '!=', $id)
            ->where(function ($q) use ($vehicle) {
                $q->where('brand', $vehicle->brand)
                  ->orWhere('condition', $vehicle->condition);
            })
            ->with(['primaryImage', 'images'])
            ->take(3)
            ->get();

        return view('import-cars.show', compact('vehicle', 'similarVehicles'));
    }
}
