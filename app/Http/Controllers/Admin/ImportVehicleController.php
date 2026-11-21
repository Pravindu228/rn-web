<?php

namespace App\Http\Controllers\Admin;

use App\Models\ImportVehicle;
use App\Models\ImportVehicleImage;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImportVehicleController extends Controller
{
    protected CloudinaryService $cloudinary;

    public function __construct(CloudinaryService $cloudinary)
    {
        $this->cloudinary = $cloudinary;
    }

    public function index(Request $request)
    {
        $query = ImportVehicle::with(['primaryImage', 'images']);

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

        $vehicles = $query->orderBy('sort_order', 'asc')->latest()->paginate(12)->withQueryString();

        return view('admin.import-cars.index', compact('vehicles'));
    }

    public function create()
    {
        return view('admin.import-cars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'              => 'required|string|max:255',
            'brand'              => 'required|string|max:100',
            'model'              => 'required|string|max:100',
            'year'               => 'required|integer|min:2000|max:' . (date('Y') + 2),
            'condition'          => 'required|string|in:Brand New,Reconditioned',
            'auction_grade'      => 'nullable|string|max:50',
            'mileage'            => 'nullable|integer|min:0',
            'price'              => 'nullable|numeric|min:0',
            'is_upwards_price'   => 'nullable|boolean',
            'price_display_text' => 'nullable|string|max:100',
            'fuel_type'          => 'nullable|string|max:50',
            'transmission'       => 'nullable|string|max:50',
            'country_source'     => 'nullable|string|max:100',
            'description'        => 'nullable|string|max:5000',
            'status'             => 'required|string|in:Active,Closed,Hidden',
            'sort_order'         => 'nullable|integer',
            'images'             => 'required|array|min:1|max:8',
            'images.*'           => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'primary_image_index'=> 'nullable|integer|min:0',
            'image_sort_orders'  => 'nullable|array',
            'image_sort_orders.*'=> 'nullable|integer',
        ]);

        $images = $request->file('images', []);
        $primaryIndex = (int) $request->input('primary_image_index', 0);
        $sortOrders = $request->input('image_sort_orders', []);

        try {
            DB::transaction(function () use ($validated, $images, $primaryIndex, $sortOrders, $request) {
                $data = collect($validated)->except(['images', 'primary_image_index', 'image_sort_orders'])->all();
                $data['is_upwards_price'] = $request->boolean('is_upwards_price', true);
                
                $vehicle = ImportVehicle::create($data);

                foreach ($images as $index => $file) {
                    $uploadResult = $this->cloudinary->upload($file);
                    $order = isset($sortOrders[$index]) ? (int) $sortOrders[$index] : $index;

                    ImportVehicleImage::create([
                        'import_vehicle_id' => $vehicle->id,
                        'image_url'         => $uploadResult['url'],
                        'public_id'         => $uploadResult['public_id'],
                        'is_primary'        => ($index === $primaryIndex),
                        'sort_order'        => $order,
                    ]);
                }

                if (!$vehicle->images()->where('is_primary', true)->exists() && count($images) > 0) {
                    $vehicle->images()->first()->update(['is_primary' => true]);
                }
            });

            return redirect()->route('admin.import-cars.index')
                ->with('success', 'Personal Import Vehicle "' . $validated['title'] . '" added successfully.');
        } catch (\Throwable $e) {
            Log::error('Error adding import vehicle: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to add import vehicle: ' . $e->getMessage());
        }
    }

    public function edit(int $id)
    {
        $vehicle = ImportVehicle::with(['images'])->findOrFail($id);
        return view('admin.import-cars.edit', compact('vehicle'));
    }

    public function update(Request $request, int $id)
    {
        $vehicle = ImportVehicle::findOrFail($id);

        $validated = $request->validate([
            'title'              => 'required|string|max:255',
            'brand'              => 'required|string|max:100',
            'model'              => 'required|string|max:100',
            'year'               => 'required|integer|min:2000|max:' . (date('Y') + 2),
            'condition'          => 'required|string|in:Brand New,Reconditioned',
            'auction_grade'      => 'nullable|string|max:50',
            'mileage'            => 'nullable|integer|min:0',
            'price'              => 'nullable|numeric|min:0',
            'is_upwards_price'   => 'nullable|boolean',
            'price_display_text' => 'nullable|string|max:100',
            'fuel_type'          => 'nullable|string|max:50',
            'transmission'       => 'nullable|string|max:50',
            'country_source'     => 'nullable|string|max:100',
            'description'        => 'nullable|string|max:5000',
            'status'             => 'required|string|in:Active,Closed,Hidden',
            'sort_order'         => 'nullable|integer',
            'images'             => 'nullable|array|max:8',
            'images.*'           => 'image|mimes:jpeg,png,jpg,webp|max:10240',
            'primary_image_id'   => 'nullable|integer',
            'image_sort_orders'  => 'nullable|array',
            'image_sort_orders.*'=> 'nullable|integer',
            'existing_sort_orders'   => 'nullable|array',
            'existing_sort_orders.*' => 'nullable|integer',
        ]);

        try {
            DB::transaction(function () use ($vehicle, $validated, $request) {
                $data = collect($validated)->except(['images', 'primary_image_id', 'image_sort_orders', 'existing_sort_orders'])->all();
                $data['is_upwards_price'] = $request->boolean('is_upwards_price', true);
                $vehicle->update($data);

                // Update sort orders of existing images
                if ($request->has('existing_sort_orders') && is_array($request->input('existing_sort_orders'))) {
                    foreach ($request->input('existing_sort_orders') as $imgId => $sOrder) {
                        $vehicle->images()->where('id', (int) $imgId)->update([
                            'sort_order' => (int) $sOrder,
                        ]);
                    }
                }

                if ($request->filled('primary_image_id')) {
                    $primaryId = (int) $request->input('primary_image_id');
                    $vehicle->images()->update(['is_primary' => false]);
                    $vehicle->images()->where('id', $primaryId)->update(['is_primary' => true]);
                }

                if ($request->hasFile('images')) {
                    $newImages = $request->file('images');
                    $currentCount = $vehicle->images()->count();
                    $hasPrimary = $vehicle->images()->where('is_primary', true)->exists();
                    $newSortOrders = $request->input('image_sort_orders', []);

                    foreach ($newImages as $index => $file) {
                        $uploadResult = $this->cloudinary->upload($file);
                        $isPrimary = (!$hasPrimary && $index === 0);
                        $order = isset($newSortOrders[$index]) ? (int) $newSortOrders[$index] : ($currentCount + $index);

                        ImportVehicleImage::create([
                            'import_vehicle_id' => $vehicle->id,
                            'image_url'         => $uploadResult['url'],
                            'public_id'         => $uploadResult['public_id'],
                            'is_primary'        => $isPrimary,
                            'sort_order'        => $order,
                        ]);
                    }
                }

                if (!$vehicle->images()->where('is_primary', true)->exists() && $vehicle->images()->count() > 0) {
                    $vehicle->images()->first()->update(['is_primary' => true]);
                }
            });

            return redirect()->route('admin.import-cars.index')
                ->with('success', 'Personal Import Vehicle "' . $vehicle->title . '" updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Error updating import vehicle: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update import vehicle: ' . $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        $vehicle = ImportVehicle::with('images')->findOrFail($id);

        try {
            DB::transaction(function () use ($vehicle) {
                foreach ($vehicle->images as $image) {
                    $target = !empty($image->public_id) ? $image->public_id : $image->image_url;
                    if (!empty($target)) {
                        $this->cloudinary->delete($target);
                    }
                }
                $vehicle->images()->delete();
                $vehicle->delete();
            });

            return redirect()->route('admin.import-cars.index')
                ->with('success', 'Import vehicle and images removed successfully.');
        } catch (\Throwable $e) {
            Log::error('Error deleting import vehicle: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete import vehicle: ' . $e->getMessage());
        }
    }

    public function destroyImage(int $vehicleId, int $imageId)
    {
        $vehicle = ImportVehicle::findOrFail($vehicleId);
        $image = $vehicle->images()->findOrFail($imageId);

        try {
            $wasPrimary = $image->is_primary;
            $target = !empty($image->public_id) ? $image->public_id : $image->image_url;
            if (!empty($target)) {
                $this->cloudinary->delete($target);
            }
            $image->delete();

            if ($wasPrimary) {
                $next = $vehicle->images()->first();
                if ($next) {
                    $next->update(['is_primary' => true]);
                }
            }

            return back()->with('success', 'Image removed.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to remove image: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|string|in:Active,Closed,Hidden',
        ]);

        $vehicle = ImportVehicle::findOrFail($id);
        $vehicle->update(['status' => $request->status]);

        return back()->with('success', "Status set to {$vehicle->status}.");
    }
}
