@extends('layouts.admin')

@section('title', 'Edit ' . $vehicle->title)
@section('page_title', 'Edit Vehicle: ' . $vehicle->title)

@section('content')

<div class="row justify-content-center">
    <div class="col-xl-10">

        {{-- Top Bar Quick Actions --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i> Back to Vehicles
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('cars.show', $vehicle->id) }}" target="_blank" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-up-right me-1"></i> View Live Listing
                </a>
            </div>
        </div>

        {{-- Existing Images Management Section --}}
        <div class="admin-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25 flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <span class="rounded-circle bg-danger bg-opacity-10 text-danger p-2 me-2">
                        <i class="bi bi-images"></i>
                    </span>
                    <div>
                        <h5 class="text-white fw-bold mb-0">Current Vehicle Images ({{ $vehicle->images->count() }})</h5>
                        <small class="text-muted">Manage active Cloudinary media, change primary image, or delete individual photos.</small>
                    </div>
                </div>
            </div>

            @if($vehicle->images->isEmpty())
                <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-exclamation-circle me-1"></i> No images are currently uploaded for this vehicle. Please upload photos below.
                </div>
            @else
                <div class="row g-3">
                    @foreach($vehicle->images as $img)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="position-relative rounded-3 overflow-hidden border {{ $img->is_primary ? 'border-danger border-2' : 'border-secondary border-opacity-25' }} bg-black p-2 text-center">
                                <img src="{{ $img->image_url }}" alt="Vehicle Image"
                                     class="w-100 rounded-2 mb-2" style="height: 140px; object-fit: cover;">

                                @if($img->is_primary)
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-2 py-1 shadow-sm">
                                        <i class="bi bi-star-fill me-1"></i> Primary
                                    </span>
                                @endif

                                <div class="d-flex gap-1 justify-content-center mt-1">
                                    {{-- Set as primary form --}}
                                    @if(!$img->is_primary)
                                        <form action="{{ route('admin.cars.images.primary', [$vehicle->id, $img->id]) }}" method="POST" class="w-100">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-pill py-1" style="font-size: 0.78rem;">
                                                <i class="bi bi-star me-1"></i> Make Primary
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Delete Image form --}}
                                    <form action="{{ route('admin.cars.images.destroy', [$vehicle->id, $img->id]) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this image? It will be permanently removed from Cloudinary and database.')"
                                          class="{{ $img->is_primary ? 'w-100' : 'flex-shrink-0' }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill py-1 px-2" title="Delete from Cloudinary" style="font-size: 0.78rem;">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Main Vehicle Edit Form --}}
        <form action="{{ route('admin.cars.update', $vehicle->id) }}" method="POST" enctype="multipart/form-data" id="editVehicleForm">
            @csrf
            @method('PUT')

            {{-- 1. Vehicle Information --}}
            <div class="admin-card p-4 mb-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <span class="rounded-circle bg-danger bg-opacity-10 text-danger p-2 me-2">
                        <i class="bi bi-info-circle-fill"></i>
                    </span>
                    <h5 class="text-white fw-bold mb-0">1. Basic Vehicle Details</h5>
                </div>

                <div class="row g-3">
                    <div class="col-md-12">
                        <label for="title" class="form-label text-light small fw-semibold">
                            Vehicle Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title" id="title"
                               class="form-control form-control-admin @error('title') is-invalid @enderror"
                               value="{{ old('title', $vehicle->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <label for="brand" class="form-label text-light small fw-semibold">
                            Brand / Make <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="brand" id="brand"
                               class="form-control form-control-admin @error('brand') is-invalid @enderror"
                               value="{{ old('brand', $vehicle->brand) }}" required>
                        @error('brand')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <label for="model" class="form-label text-light small fw-semibold">
                            Model <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="model" id="model"
                               class="form-control form-control-admin @error('model') is-invalid @enderror"
                               value="{{ old('model', $vehicle->model) }}" required>
                        @error('model')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 col-sm-12">
                        <label for="trim" class="form-label text-light small fw-semibold">
                            Trim / Edition
                        </label>
                        <input type="text" name="trim" id="trim"
                               class="form-control form-control-admin @error('trim') is-invalid @enderror"
                               value="{{ old('trim', $vehicle->trim) }}">
                        @error('trim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <label for="year" class="form-label text-light small fw-semibold">
                            Year of Manufacture (YOM) <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="year" id="year"
                               class="form-control form-control-admin @error('year') is-invalid @enderror"
                               value="{{ old('year', $vehicle->year) }}" required min="1950" max="{{ date('Y') + 2 }}">
                        @error('year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <label for="price" class="form-label text-light small fw-semibold">
                            Price (LKR) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-secondary">Rs.</span>
                            <input type="number" step="0.01" name="price" id="price"
                                   class="form-control form-control-admin @error('price') is-invalid @enderror"
                                   value="{{ old('price', $vehicle->price) }}" required min="0">
                        </div>
                        @error('price')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <label for="condition" class="form-label text-light small fw-semibold">
                            Condition <span class="text-danger">*</span>
                        </label>
                        <select name="condition" id="condition" class="form-select form-select-admin @error('condition') is-invalid @enderror" required>
                            @foreach(['Used', 'Reconditioned', 'Brand New'] as $cond)
                                <option value="{{ $cond }}" {{ old('condition', $vehicle->condition) === $cond ? 'selected' : '' }}>{{ $cond }}</option>
                            @endforeach
                        </select>
                        @error('condition')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <label for="body_type" class="form-label text-light small fw-semibold">
                            Body Type <span class="text-danger">*</span>
                        </label>
                        <select name="body_type" id="body_type" class="form-select form-select-admin @error('body_type') is-invalid @enderror" required>
                            @foreach(['Sedan', 'Hatchback', 'SUV', 'Crossover', 'Van', 'Pickup', 'Coupe', 'Convertible', 'Wagon'] as $bt)
                                <option value="{{ $bt }}" {{ old('body_type', $vehicle->body_type) === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                            @endforeach
                        </select>
                        @error('body_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- 2. Technical Specifications & Location --}}
            <div class="admin-card p-4 mb-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <span class="rounded-circle bg-danger bg-opacity-10 text-danger p-2 me-2">
                        <i class="bi bi-gear-fill"></i>
                    </span>
                    <h5 class="text-white fw-bold mb-0">2. Technical Specifications & Location</h5>
                </div>

                <div class="row g-3">
                    <div class="col-md-4 col-sm-6">
                        <label for="engine_capacity" class="form-label text-light small fw-semibold">Engine Capacity</label>
                        <input type="text" name="engine_capacity" id="engine_capacity"
                               class="form-control form-control-admin @error('engine_capacity') is-invalid @enderror"
                               value="{{ old('engine_capacity', $vehicle->engine_capacity) }}">
                        @error('engine_capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <label for="transmission" class="form-label text-light small fw-semibold">
                            Transmission <span class="text-danger">*</span>
                        </label>
                        <select name="transmission" id="transmission" class="form-select form-select-admin @error('transmission') is-invalid @enderror" required>
                            @foreach(['Automatic', 'Manual', 'Tiptronic', 'CVT', 'Other'] as $t)
                                <option value="{{ $t }}" {{ old('transmission', $vehicle->transmission) === $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                        @error('transmission')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <label for="fuel_type" class="form-label text-light small fw-semibold">
                            Fuel Type <span class="text-danger">*</span>
                        </label>
                        <select name="fuel_type" id="fuel_type" class="form-select form-select-admin @error('fuel_type') is-invalid @enderror" required>
                            @foreach(['Petrol', 'Hybrid', 'Diesel', 'Electric', 'Plug-in Hybrid'] as $f)
                                <option value="{{ $f }}" {{ old('fuel_type', $vehicle->fuel_type) === $f ? 'selected' : '' }}>{{ $f }}</option>
                            @endforeach
                        </select>
                        @error('fuel_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <label for="mileage" class="form-label text-light small fw-semibold">
                            Mileage (KM) <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="mileage" id="mileage"
                               class="form-control form-control-admin @error('mileage') is-invalid @enderror"
                               value="{{ old('mileage', $vehicle->mileage) }}" required min="0">
                        @error('mileage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <label for="location" class="form-label text-light small fw-semibold">
                            Location <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="location" id="location"
                               class="form-control form-control-admin @error('location') is-invalid @enderror"
                               value="{{ old('location', $vehicle->location) }}" required>
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <label for="status" class="form-label text-light small fw-semibold">
                            Publication Status <span class="text-danger">*</span>
                        </label>
                        <select name="status" id="status" class="form-select form-select-admin @error('status') is-invalid @enderror" required>
                            @foreach(['Active', 'Sold', 'Hidden'] as $s)
                                <option value="{{ $s }}" {{ old('status', $vehicle->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label text-light small fw-semibold">
                            Vehicle Description & Seller Notes
                        </label>
                        <textarea name="description" id="description" rows="5"
                                  class="form-control form-control-admin @error('description') is-invalid @enderror">{{ old('description', $vehicle->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- 3. Add More Images to Cloudinary --}}
            <div class="admin-card p-4 mb-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <span class="rounded-circle bg-danger bg-opacity-10 text-danger p-2 me-2">
                        <i class="bi bi-cloud-plus-fill"></i>
                    </span>
                    <div>
                        <h5 class="text-white fw-bold mb-0">3. Upload Additional Images</h5>
                        <small class="text-muted">Select new photos to append to this vehicle's Cloudinary gallery.</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="editImagesInput" class="form-label text-light small fw-semibold">Add New Photos</label>
                    <input type="file" name="images[]" id="editImagesInput"
                           class="form-control form-control-admin @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                           multiple accept="image/jpeg,image/png,image/jpg,image/webp">
                    <div class="form-text text-secondary">
                        <i class="bi bi-cloud-arrow-up text-danger me-1"></i> New images will be uploaded to Cloudinary upon saving.
                    </div>
                </div>

                <div id="newImagesPreview" class="row g-3 mt-2" style="display: none;">
                    <div class="col-12">
                        <span class="text-light small fw-semibold">New Photos to Upload:</span>
                    </div>
                    <div id="newPreviewGrid" class="row g-3"></div>
                </div>
            </div>

            {{-- Save Actions --}}
            <div class="d-flex justify-content-between align-items-center pt-2 mb-5">
                <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="bi bi-arrow-left me-1"></i> Cancel
                </a>
                <button type="submit" class="btn btn-danger btn-lg rounded-pill px-5 fw-bold shadow-sm" id="updateVehicleBtn">
                    <i class="bi bi-check2-circle me-2"></i> Update Vehicle Details
                </button>
            </div>

        </form>

    </div>
</div>

@endsection

@push('admin_scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editImagesInput = document.getElementById('editImagesInput');
    const newPreviewBox = document.getElementById('newImagesPreview');
    const newPreviewGrid = document.getElementById('newPreviewGrid');
    const form = document.getElementById('editVehicleForm');
    const updateBtn = document.getElementById('updateVehicleBtn');

    if (editImagesInput) {
        editImagesInput.addEventListener('change', function () {
            const files = Array.from(this.files);
            newPreviewGrid.innerHTML = '';

            if (files.length === 0) {
                newPreviewBox.style.display = 'none';
                return;
            }

            newPreviewBox.style.display = 'block';
            files.forEach(file => {
                const col = document.createElement('div');
                col.className = 'col-lg-3 col-md-4 col-sm-6';

                const card = document.createElement('div');
                card.className = 'position-relative rounded-3 overflow-hidden border border-secondary border-opacity-25 bg-black p-2 text-center';

                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'w-100 rounded-2 mb-1';
                img.style.height = '120px';
                img.style.objectFit = 'cover';

                const label = document.createElement('div');
                label.className = 'small text-truncate text-secondary';
                label.textContent = file.name;

                card.appendChild(img);
                card.appendChild(label);
                col.appendChild(card);
                newPreviewGrid.appendChild(col);
            });
        });
    }

    if (form) {
        form.addEventListener('submit', function () {
            if (updateBtn) {
                updateBtn.disabled = true;
                updateBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Saving Changes & Uploading...';
            }
        });
    }
});
</script>
@endpush
