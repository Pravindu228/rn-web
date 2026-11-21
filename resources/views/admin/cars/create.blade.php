@extends('layouts.admin')

@section('title', 'Add New Vehicle')
@section('page_title', 'Add New Vehicle to Inventory')

@section('content')

<div class="row justify-content-center">
    <div class="col-xl-10">

        <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data" id="vehicleForm">
            @csrf

            {{-- 1. Basic Vehicle Information --}}
            <div class="admin-card p-4 mb-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <span class="rounded-circle bg-danger bg-opacity-10 text-danger p-2 me-2">
                        <i class="bi bi-info-circle-fill"></i>
                    </span>
                    <h5 class="text-white fw-bold mb-0">1. Basic Vehicle Information</h5>
                </div>

                <div class="row g-3">
                    {{-- Title --}}
                    <div class="col-md-12">
                        <label for="title" class="form-label text-light small fw-semibold">
                            Vehicle Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title" id="title"
                               class="form-control form-control-admin @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" required
                               placeholder="e.g. Honda Fit GP5 S Grade Safety Package 2015">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Brand --}}
                    <div class="col-md-4 col-sm-6">
                        <label for="brand" class="form-label text-light small fw-semibold">
                            Brand / Make <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="brand" id="brand"
                               class="form-control form-control-admin @error('brand') is-invalid @enderror"
                               value="{{ old('brand') }}" required
                               placeholder="e.g. Toyota, Honda, Mercedes-Benz" list="brandsList">
                        <datalist id="brandsList">
                            <option value="Toyota">
                            <option value="Honda">
                            <option value="Nissan">
                            <option value="Mercedes-Benz">
                            <option value="BMW">
                            <option value="Audi">
                            <option value="Suzuki">
                            <option value="Mitsubishi">
                            <option value="Mazda">
                            <option value="Land Rover">
                            <option value="Hyundai">
                            <option value="Kia">
                        </datalist>
                        @error('brand')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Model --}}
                    <div class="col-md-4 col-sm-6">
                        <label for="model" class="form-label text-light small fw-semibold">
                            Model <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="model" id="model"
                               class="form-control form-control-admin @error('model') is-invalid @enderror"
                               value="{{ old('model') }}" required
                               placeholder="e.g. Fit, Prado, Civic, C200">
                        @error('model')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Trim / Edition --}}
                    <div class="col-md-4 col-sm-12">
                        <label for="trim" class="form-label text-light small fw-semibold">
                            Trim / Edition
                        </label>
                        <input type="text" name="trim" id="trim"
                               class="form-control form-control-admin @error('trim') is-invalid @enderror"
                               value="{{ old('trim') }}"
                               placeholder="e.g. GP5 S Grade Safety / Modellista">
                        @error('trim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Year --}}
                    <div class="col-md-3 col-sm-6">
                        <label for="year" class="form-label text-light small fw-semibold">
                            Year of Manufacture (YOM) <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="year" id="year"
                               class="form-control form-control-admin @error('year') is-invalid @enderror"
                               value="{{ old('year', date('Y')) }}" required min="1950" max="{{ date('Y') + 2 }}">
                        @error('year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div class="col-md-3 col-sm-6">
                        <label for="price" class="form-label text-light small fw-semibold">
                            Price (LKR) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-secondary">Rs.</span>
                            <input type="number" step="0.01" name="price" id="price"
                                   class="form-control form-control-admin @error('price') is-invalid @enderror"
                                   value="{{ old('price') }}" required min="0" placeholder="8950000.00">
                        </div>
                        @error('price')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Condition --}}
                    <div class="col-md-3 col-sm-6">
                        <label for="condition" class="form-label text-light small fw-semibold">
                            Condition <span class="text-danger">*</span>
                        </label>
                        <select name="condition" id="condition" class="form-select form-select-admin @error('condition') is-invalid @enderror" required>
                            <option value="Used" {{ old('condition') === 'Used' ? 'selected' : '' }}>Used</option>
                            <option value="Reconditioned" {{ old('condition') === 'Reconditioned' ? 'selected' : '' }}>Reconditioned</option>
                            <option value="Brand New" {{ old('condition') === 'Brand New' ? 'selected' : '' }}>Brand New</option>
                        </select>
                        @error('condition')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Body Type --}}
                    <div class="col-md-3 col-sm-6">
                        <label for="body_type" class="form-label text-light small fw-semibold">
                            Body Type <span class="text-danger">*</span>
                        </label>
                        <select name="body_type" id="body_type" class="form-select form-select-admin @error('body_type') is-invalid @enderror" required>
                            @foreach(['Sedan', 'Hatchback', 'SUV', 'Crossover', 'Van', 'Pickup', 'Coupe', 'Convertible', 'Wagon'] as $bt)
                                <option value="{{ $bt }}" {{ old('body_type', 'Sedan') === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                            @endforeach
                        </select>
                        @error('body_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- 2. Specifications & Location --}}
            <div class="admin-card p-4 mb-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <span class="rounded-circle bg-danger bg-opacity-10 text-danger p-2 me-2">
                        <i class="bi bi-gear-fill"></i>
                    </span>
                    <h5 class="text-white fw-bold mb-0">2. Technical Specifications & Location</h5>
                </div>

                <div class="row g-3">
                    {{-- Engine Capacity --}}
                    <div class="col-md-4 col-sm-6">
                        <label for="engine_capacity" class="form-label text-light small fw-semibold">Engine Capacity</label>
                        <input type="text" name="engine_capacity" id="engine_capacity"
                               class="form-control form-control-admin @error('engine_capacity') is-invalid @enderror"
                               value="{{ old('engine_capacity') }}" placeholder="e.g. 1500 CC, 2.0L Turbo">
                        @error('engine_capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Transmission --}}
                    <div class="col-md-4 col-sm-6">
                        <label for="transmission" class="form-label text-light small fw-semibold">
                            Transmission <span class="text-danger">*</span>
                        </label>
                        <select name="transmission" id="transmission" class="form-select form-select-admin @error('transmission') is-invalid @enderror" required>
                            <option value="Automatic" {{ old('transmission', 'Automatic') === 'Automatic' ? 'selected' : '' }}>Automatic</option>
                            <option value="Manual" {{ old('transmission') === 'Manual' ? 'selected' : '' }}>Manual</option>
                            <option value="Tiptronic" {{ old('transmission') === 'Tiptronic' ? 'selected' : '' }}>Tiptronic</option>
                            <option value="CVT" {{ old('transmission') === 'CVT' ? 'selected' : '' }}>CVT</option>
                            <option value="Other" {{ old('transmission') === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('transmission')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Fuel Type --}}
                    <div class="col-md-4 col-sm-6">
                        <label for="fuel_type" class="form-label text-light small fw-semibold">
                            Fuel Type <span class="text-danger">*</span>
                        </label>
                        <select name="fuel_type" id="fuel_type" class="form-select form-select-admin @error('fuel_type') is-invalid @enderror" required>
                            <option value="Petrol" {{ old('fuel_type', 'Petrol') === 'Petrol' ? 'selected' : '' }}>Petrol</option>
                            <option value="Hybrid" {{ old('fuel_type') === 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                            <option value="Diesel" {{ old('fuel_type') === 'Diesel' ? 'selected' : '' }}>Diesel</option>
                            <option value="Electric" {{ old('fuel_type') === 'Electric' ? 'selected' : '' }}>Electric</option>
                            <option value="Plug-in Hybrid" {{ old('fuel_type') === 'Plug-in Hybrid' ? 'selected' : '' }}>Plug-in Hybrid</option>
                        </select>
                        @error('fuel_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Mileage --}}
                    <div class="col-md-4 col-sm-6">
                        <label for="mileage" class="form-label text-light small fw-semibold">
                            Mileage (KM) <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="mileage" id="mileage"
                               class="form-control form-control-admin @error('mileage') is-invalid @enderror"
                               value="{{ old('mileage', 0) }}" required min="0" placeholder="e.g. 130000">
                        @error('mileage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Location --}}
                    <div class="col-md-4 col-sm-6">
                        <label for="location" class="form-label text-light small fw-semibold">
                            Location <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="location" id="location"
                               class="form-control form-control-admin @error('location') is-invalid @enderror"
                               value="{{ old('location', 'Colombo') }}" required placeholder="e.g. Colombo 07, Kandy, Galle">
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="col-md-4 col-sm-6">
                        <label for="status" class="form-label text-light small fw-semibold">
                            Publication Status <span class="text-danger">*</span>
                        </label>
                        <select name="status" id="status" class="form-select form-select-admin @error('status') is-invalid @enderror" required>
                            <option value="Active" {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>Active (Visible on Website)</option>
                            <option value="Sold" {{ old('status') === 'Sold' ? 'selected' : '' }}>Sold</option>
                            <option value="Hidden" {{ old('status') === 'Hidden' ? 'selected' : '' }}>Hidden</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label for="description" class="form-label text-light small fw-semibold">
                            Vehicle Description & Seller Notes
                        </label>
                        <textarea name="description" id="description" rows="5"
                                  class="form-control form-control-admin @error('description') is-invalid @enderror"
                                  placeholder="Provide comprehensive details about vehicle condition, options, maintenance records, previous ownership, warranty status, etc.">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- 3. Vehicle Images & Cloudinary Upload --}}
            <div class="admin-card p-4 mb-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <span class="rounded-circle bg-danger bg-opacity-10 text-danger p-2 me-2">
                        <i class="bi bi-images"></i>
                    </span>
                    <div>
                        <h5 class="text-white fw-bold mb-0">3. Multiple Image Upload (Cloudinary)</h5>
                        <small class="text-muted">Upload 4&ndash;8 high-resolution photos (Front, Rear, Sides, Interior, Dashboard, Engine). Minimum 1 required.</small>
                    </div>
                </div>

                {{-- Hidden input to mark primary image index --}}
                <input type="hidden" name="primary_image_index" id="primaryImageIndex" value="0">

                <div class="mb-3">
                    <label for="imagesInput" class="form-label text-light small fw-semibold">
                        Select Vehicle Images <span class="text-danger">*</span>
                    </label>
                    <input type="file" name="images[]" id="imagesInput"
                           class="form-control form-control-admin @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                           multiple accept="image/jpeg,image/png,image/jpg,image/webp" required>
                    <div class="form-text text-secondary">
                        <i class="bi bi-cloud-arrow-up text-danger me-1"></i> Images will be securely processed and uploaded to Cloudinary. Supported formats: JPG, PNG, WEBP. Max 10MB per image.
                    </div>
                    @error('images')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @error('images.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Image Previews Container --}}
                <div id="imagePreviewContainer" class="row g-3 mt-2" style="display: none;">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-light small fw-semibold">Selected Images Preview (<span id="selectedCount">0</span>)</span>
                            <span class="text-muted small">Click <span class="badge bg-danger">Set as Primary</span> to choose card thumbnail</span>
                        </div>
                    </div>
                    <div id="previewGrid" class="row g-3"></div>
                </div>
            </div>

            {{-- Form Submit Actions --}}
            <div class="d-flex justify-content-between align-items-center pt-2 mb-5">
                <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="bi bi-arrow-left me-1"></i> Cancel
                </a>
                <button type="submit" class="btn btn-danger btn-lg rounded-pill px-5 fw-bold shadow-sm" id="submitVehicleBtn">
                    <i class="bi bi-cloud-arrow-up-fill me-2"></i> Save & Upload Vehicle
                </button>
            </div>

        </form>

    </div>
</div>

@endsection

@push('admin_scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const imagesInput = document.getElementById('imagesInput');
    const previewContainer = document.getElementById('imagePreviewContainer');
    const previewGrid = document.getElementById('previewGrid');
    const selectedCount = document.getElementById('selectedCount');
    const primaryInput = document.getElementById('primaryImageIndex');
    const vehicleForm = document.getElementById('vehicleForm');
    const submitBtn = document.getElementById('submitVehicleBtn');

    if (!imagesInput) return;

    let selectedFiles = [];

    imagesInput.addEventListener('change', function () {
        selectedFiles = Array.from(this.files);
        renderPreviews();
    });

    function renderPreviews() {
        previewGrid.innerHTML = '';

        if (selectedFiles.length === 0) {
            previewContainer.style.display = 'none';
            selectedCount.textContent = '0';
            return;
        }

        previewContainer.style.display = 'block';
        selectedCount.textContent = selectedFiles.length;

        let primaryIndex = parseInt(primaryInput.value, 10) || 0;
        if (primaryIndex >= selectedFiles.length) {
            primaryIndex = 0;
            primaryInput.value = 0;
        }

        selectedFiles.forEach((file, index) => {
            const col = document.createElement('div');
            col.className = 'col-lg-3 col-md-4 col-sm-6';

            const isPrimary = (index === primaryIndex);

            const card = document.createElement('div');
            card.className = `position-relative rounded-3 overflow-hidden border ${isPrimary ? 'border-danger border-2' : 'border-secondary border-opacity-25'} bg-black p-2 text-center`;

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = 'w-100 rounded-2 mb-2';
            img.style.height = '140px';
            img.style.objectFit = 'cover';

            const meta = document.createElement('div');
            meta.className = 'small text-truncate text-secondary mb-2';
            meta.textContent = `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;

            const primaryBtn = document.createElement('button');
            primaryBtn.type = 'button';
            primaryBtn.className = `btn btn-sm w-100 rounded-pill ${isPrimary ? 'btn-danger' : 'btn-outline-secondary'}`;
            primaryBtn.innerHTML = isPrimary ? '<i class="bi bi-star-fill me-1"></i> Primary' : 'Set as Primary';
            primaryBtn.onclick = () => {
                primaryInput.value = index;
                renderPreviews();
            };

            card.appendChild(img);
            card.appendChild(meta);
            card.appendChild(primaryBtn);
            col.appendChild(card);
            previewGrid.appendChild(col);
        });
    }

    if (vehicleForm) {
        vehicleForm.addEventListener('submit', function () {
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Uploading to Cloudinary & Saving...';
            }
        });
    }
});
</script>
@endpush
