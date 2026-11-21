<?php

namespace App\Http\Controllers\Admin;

use App\Models\HappyCustomer;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class HappyCustomerController extends Controller
{
    protected CloudinaryService $cloudinary;

    public function __construct(CloudinaryService $cloudinary)
    {
        $this->cloudinary = $cloudinary;
    }

    /**
     * Display a listing of happy customer stories/photos.
     */
    public function index(Request $request)
    {
        $query = HappyCustomer::query();

        if ($request->filled('search')) {
            $search = trim($request->get('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('vehicle_name', 'like', "%{$search}%")
                  ->orWhere('story', 'like', "%{$search}%");
            });
        }

        $customers = $query->orderBy('sort_order', 'asc')->latest()->paginate(12)->withQueryString();

        return view('admin.happy-customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new happy customer.
     */
    public function create()
    {
        return view('admin.happy-customers.create');
    }

    /**
     * Store a newly created happy customer record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'nullable|string|max:150',
            'vehicle_name' => 'nullable|string|max:150',
            'story'        => 'nullable|string|max:1000',
            'sort_order'   => 'nullable|integer',
            'is_active'    => 'nullable|boolean',
            'image'        => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        try {
            $uploadResult = $this->cloudinary->upload($request->file('image'));

            HappyCustomer::create([
                'name'         => $validated['name'] ?? null,
                'vehicle_name' => $validated['vehicle_name'] ?? null,
                'story'        => $validated['story'] ?? null,
                'sort_order'   => $validated['sort_order'] ?? 0,
                'is_active'    => $request->boolean('is_active', true),
                'image_url'    => $uploadResult['url'],
                'public_id'    => $uploadResult['public_id'],
            ]);

            $displayName = !empty($validated['name']) ? $validated['name'] : 'Customer Photo';
            return redirect()->route('admin.happy-customers.index')
                ->with('success', 'Happy Customer "' . $displayName . '" added successfully.');
        } catch (\Throwable $e) {
            Log::error('Error adding happy customer: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to upload photo: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified happy customer.
     */
    public function edit(int $id)
    {
        $customer = HappyCustomer::findOrFail($id);
        return view('admin.happy-customers.edit', compact('customer'));
    }

    /**
     * Update the specified happy customer record.
     */
    public function update(Request $request, int $id)
    {
        $customer = HappyCustomer::findOrFail($id);

        $validated = $request->validate([
            'name'         => 'nullable|string|max:150',
            'vehicle_name' => 'nullable|string|max:150',
            'story'        => 'nullable|string|max:1000',
            'sort_order'   => 'nullable|integer',
            'is_active'    => 'nullable|boolean',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        try {
            $data = [
                'name'         => $validated['name'] ?? null,
                'vehicle_name' => $validated['vehicle_name'] ?? null,
                'story'        => $validated['story'] ?? null,
                'sort_order'   => $validated['sort_order'] ?? 0,
                'is_active'    => $request->boolean('is_active', true),
            ];

            if ($request->hasFile('image')) {
                // Delete old Cloudinary image if public_id or url exists
                $target = !empty($customer->public_id) ? $customer->public_id : $customer->image_url;
                if (!empty($target)) {
                    $this->cloudinary->delete($target);
                }

                $uploadResult = $this->cloudinary->upload($request->file('image'));
                $data['image_url'] = $uploadResult['url'];
                $data['public_id'] = $uploadResult['public_id'];
            }

            $customer->update($data);

            return redirect()->route('admin.happy-customers.index')
                ->with('success', 'Happy Customer "' . $customer->name . '" updated successfully.');
        } catch (\Throwable $e) {
            Log::error('Error updating happy customer: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update happy customer: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified happy customer record and delete from Cloudinary.
     */
    public function destroy(int $id)
    {
        $customer = HappyCustomer::findOrFail($id);

        try {
            $target = !empty($customer->public_id) ? $customer->public_id : $customer->image_url;
            if (!empty($target)) {
                $this->cloudinary->delete($target);
            }

            $customer->delete();

            return redirect()->route('admin.happy-customers.index')
                ->with('success', 'Happy Customer deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('Error deleting happy customer: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete happy customer: ' . $e->getMessage());
        }
    }

    /**
     * Toggle active status.
     */
    public function toggleStatus(int $id)
    {
        $customer = HappyCustomer::findOrFail($id);
        $customer->update(['is_active' => !$customer->is_active]);

        return back()->with('success', "Status updated for '{$customer->name}'.");
    }
}
