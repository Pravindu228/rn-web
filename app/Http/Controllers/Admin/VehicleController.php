<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VehicleController extends Controller
{
    protected CloudinaryService $cloudinary;

    public function __construct(CloudinaryService $cloudinary)
    {
        $this->cloudinary = $cloudinary;
    }

    /**
     * Display a listing of vehicles in the admin area.
     */
    public function index(Request $request)
    {
        $query = Vehicle::with(['primaryImage', 'images']);

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->get('brand'));
        }

        if ($request->filled('search')) {
            $search = trim($request->get('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->latest()->paginate(15)->withQueryString();
        $brands = Vehicle::select('brand')->distinct()->orderBy('brand')->pluck('brand');

        return view('admin.cars.index', compact('vehicles', 'brands'));
    }

    /**
     * Show the form for creating a new vehicle.
     */
    public function create()
    {
        return view('admin.cars.create');
    }

    /**
     * Store a newly created vehicle in storage.
     */
    public function store(StoreVehicleRequest $request)
    {
        $validated = $request->validated();
        $images = $request->file('images', []);
        $primaryIndex = (int) $request->input('primary_image_index', 0);

        try {
            DB::transaction(function () use ($validated, $images, $primaryIndex) {
                $vehicleData = collect($validated)->except(['images', 'primary_image_index'])->all();
                $vehicle = Vehicle::create($vehicleData);

                foreach ($images as $index => $file) {
                    $uploadResult = $this->cloudinary->upload($file);

                    VehicleImage::create([
                        'vehicle_id' => $vehicle->id,
                        'image_url'  => $uploadResult['url'],
                        'public_id'  => $uploadResult['public_id'],
                        'is_primary' => ($index === $primaryIndex),
                        'sort_order' => $index,
                    ]);
                }

                // If no image was marked primary, ensure the first is primary
                if (!$vehicle->images()->where('is_primary', true)->exists() && count($images) > 0) {
                    $vehicle->images()->first()->update(['is_primary' => true]);
                }
            });

            return redirect()->route('admin.cars.index')
                ->with('success', 'Vehicle "' . $validated['title'] . '" added successfully.');
        } catch (\Throwable $e) {
            Log::error('Error storing vehicle: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to add vehicle: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified vehicle.
     */
    public function edit(int $id)
    {
        $vehicle = Vehicle::with(['images' => function ($query) {
            $query->orderBy('is_primary', 'desc')->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
        }])->findOrFail($id);

        return view('admin.cars.edit', compact('vehicle'));
    }

    /**
     * Update the specified vehicle in storage.
     */
    public function update(UpdateVehicleRequest $request, int $id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $validated = $request->validated();

        try {
            DB::transaction(function () use ($vehicle, $validated, $request) {
                $vehicleData = collect($validated)->except(['images', 'primary_image_id'])->all();
                $vehicle->update($vehicleData);

                // Set existing image as primary if specified
                if ($request->filled('primary_image_id')) {
                    $primaryId = (int) $request->input('primary_image_id');
                    $vehicle->images()->update(['is_primary' => false]);
                    $vehicle->images()->where('id', $primaryId)->update(['is_primary' => true]);
                }

                // Handle additional new images if uploaded
                if ($request->hasFile('images')) {
                    $newImages = $request->file('images');
                    $currentCount = $vehicle->images()->count();
                    $hasPrimary = $vehicle->images()->where('is_primary', true)->exists();

                    foreach ($newImages as $index => $file) {
                        $uploadResult = $this->cloudinary->upload($file);
                        $isPrimary = (!$hasPrimary && $index === 0);

                        VehicleImage::create([
                            'vehicle_id' => $vehicle->id,
                            'image_url'  => $uploadResult['url'],
                            'public_id'  => $uploadResult['public_id'],
                            'is_primary' => $isPrimary,
                            'sort_order' => $currentCount + $index,
                        ]);
                    }
                }

                // Fallback guarantee: ensure at least one image is primary if images exist
                if (!$vehicle->images()->where('is_primary', true)->exists() && $vehicle->images()->count() > 0) {
                    $vehicle->images()->first()->update(['is_primary' => true]);
                }
            });

            return redirect()->route('admin.cars.index')
                ->with('success', 'Vehicle "' . $vehicle->title . '" updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Error updating vehicle: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update vehicle: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified vehicle and its images from storage and Cloudinary.
     */
    public function destroy(int $id)
    {
        $vehicle = Vehicle::with('images')->findOrFail($id);

        try {
            DB::transaction(function () use ($vehicle) {
                // Delete Cloudinary assets
                foreach ($vehicle->images as $image) {
                    $target = !empty($image->public_id) ? $image->public_id : $image->image_url;
                    if (!empty($target)) {
                        $this->cloudinary->delete($target);
                    }
                }

                // Delete image records and vehicle
                $vehicle->images()->delete();
                $vehicle->delete();
            });

            return redirect()->route('admin.cars.index')
                ->with('success', 'Vehicle deleted successfully along with all associated images.');
        } catch (\Throwable $e) {
            Log::error('Error deleting vehicle: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete vehicle: ' . $e->getMessage());
        }
    }

    /**
     * Remove an individual vehicle image.
     */
    public function destroyImage(int $vehicleId, int $imageId)
    {
        $vehicle = Vehicle::findOrFail($vehicleId);
        $image = $vehicle->images()->findOrFail($imageId);

        try {
            $wasPrimary = $image->is_primary;

            $target = !empty($image->public_id) ? $image->public_id : $image->image_url;
            if (!empty($target)) {
                $this->cloudinary->delete($target);
            }

            $image->delete();

            // If the deleted image was primary, assign primary to the first remaining image
            if ($wasPrimary) {
                $nextImage = $vehicle->images()->first();
                if ($nextImage) {
                    $nextImage->update(['is_primary' => true]);
                }
            }

            return back()->with('success', 'Image removed successfully.');
        } catch (\Throwable $e) {
            Log::error('Error deleting vehicle image: ' . $e->getMessage());
            return back()->with('error', 'Failed to remove image: ' . $e->getMessage());
        }
    }

    /**
     * Set a specific image as the primary vehicle image.
     */
    public function setPrimaryImage(int $vehicleId, int $imageId)
    {
        $vehicle = Vehicle::findOrFail($vehicleId);
        $image = $vehicle->images()->findOrFail($imageId);

        $vehicle->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Primary vehicle image updated.');
    }

    /**
     * Quick status update for a vehicle.
     */
    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|string|in:Active,Sold,Hidden',
        ]);

        $vehicle = Vehicle::findOrFail($id);
        $vehicle->update(['status' => $request->status]);

        return back()->with('success', "Vehicle '{$vehicle->title}' status set to {$vehicle->status}.");
    }
}
