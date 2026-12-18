@extends('layouts.admin')

@section('title', 'Add New Vehicle')
@section('page_title', 'Add New Vehicle to Inventory')
@section('page_subtitle', 'New showroom listing')

@section('content')

<div class="row justify-content-center">
    <div class="col-xxl-10">

        <div class="adm-page-head">
            <div>
                <span class="adm-page-head__eyebrow"><i class="bi bi-plus-circle-fill"></i> New listing</span>
                <h2 class="adm-page-head__title">Add a showroom vehicle</h2>
                <p class="adm-page-head__sub">Fill in the details below. Fields marked <span class="adm-req">*</span> are required. Photos are uploaded to Cloudinary when you save.</p>
            </div>
            <a href="{{ route('admin.cars.index') }}" class="btn btn-ghost"><i class="bi bi-arrow-left"></i> Back to Vehicles</a>
        </div>

        <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data" id="vehicleForm">
            @csrf

            {{-- 1. Basic Vehicle Information --}}
            <section class="adm-card adm-section" id="sec-basic">
                <header class="adm-section__head">
                    <span class="adm-section__num"><i class="bi bi-info-circle-fill"></i></span>
                    <div>
                        <h3 class="adm-section__title">1. Basic Vehicle Information</h3>
                        <p class="adm-section__sub">Title, make, model, year and price shown on the listing card.</p>
                    </div>
                </header>

                <div class="adm-section__body">
                    <div class="row g-3 g-lg-4">
                        {{-- Title --}}
                        <div class="col-md-12">
                            <label for="title" class="form-label">Vehicle Title <span class="adm-req">*</span></label>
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
                            <label for="brand" class="form-label">Brand / Make <span class="adm-req">*</span></label>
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
                            <label for="model" class="form-label">Model <span class="adm-req">*</span></label>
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
                            <label for="trim" class="form-label">Trim / Edition</label>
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
                            <label for="year" class="form-label">Year of Manufacture (YOM) <span class="adm-req">*</span></label>
                            <input type="number" name="year" id="year"
                                   class="form-control form-control-admin @error('year') is-invalid @enderror"
                                   value="{{ old('year', date('Y')) }}" required min="1950" max="{{ date('Y') + 2 }}">
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Price --}}
                        <div class="col-md-3 col-sm-6">
                            <label for="price" class="form-label">Price (LKR) <span class="adm-req">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rs.</span>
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
                            <label for="condition" class="form-label">Condition <span class="adm-req">*</span></label>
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
                            <label for="body_type" class="form-label">Body Type <span class="adm-req">*</span></label>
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
            </section>

            {{-- 2. Specifications & Location --}}
            <section class="adm-card adm-section" id="sec-specs">
                <header class="adm-section__head">
                    <span class="adm-section__num"><i class="bi bi-gear-fill"></i></span>
                    <div>
                        <h3 class="adm-section__title">2. Technical Specifications &amp; Location</h3>
                        <p class="adm-section__sub">Engine, gearbox, fuel, mileage and where the car can be inspected.</p>
                    </div>
                </header>

                <div class="adm-section__body">
                    <div class="row g-3 g-lg-4">
                        {{-- Engine Capacity --}}
                        <div class="col-md-4 col-sm-6">
                            <label for="engine_capacity" class="form-label">Engine Capacity</label>
                            <input type="text" name="engine_capacity" id="engine_capacity"
                                   class="form-control form-control-admin @error('engine_capacity') is-invalid @enderror"
                                   value="{{ old('engine_capacity') }}" placeholder="e.g. 1500 CC, 2.0L Turbo">
                            @error('engine_capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Transmission --}}
                        <div class="col-md-4 col-sm-6">
                            <label for="transmission" class="form-label">Transmission <span class="adm-req">*</span></label>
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
                            <label for="fuel_type" class="form-label">Fuel Type <span class="adm-req">*</span></label>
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
                            <label for="mileage" class="form-label">Mileage (KM) <span class="adm-req">*</span></label>
                            <div class="input-group">
                                <input type="number" name="mileage" id="mileage"
                                       class="form-control form-control-admin @error('mileage') is-invalid @enderror"
                                       value="{{ old('mileage', 0) }}" required min="0" placeholder="e.g. 130000">
                                <span class="input-group-text">km</span>
                            </div>
                            @error('mileage')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Location --}}
                        <div class="col-md-4 col-sm-6">
                            <label for="location" class="form-label">Location <span class="adm-req">*</span></label>
                            <input type="text" name="location" id="location"
                                   class="form-control form-control-admin @error('location') is-invalid @enderror"
                                   value="{{ old('location', 'Colombo') }}" required placeholder="e.g. Colombo 07, Kandy, Galle">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="col-md-4 col-sm-6">
                            <label for="status" class="form-label">Publication Status <span class="adm-req">*</span></label>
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
                            <label for="description" class="form-label">Vehicle Description &amp; Seller Notes</label>
                            <textarea name="description" id="description" rows="5"
                                      class="form-control form-control-admin @error('description') is-invalid @enderror"
                                      placeholder="Provide comprehensive details about vehicle condition, options, maintenance records, previous ownership, warranty status, etc.">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </section>

            {{-- 3. Vehicle Images & Cloudinary Upload --}}
            <section class="adm-card adm-section" id="sec-images">
                <header class="adm-section__head">
                    <span class="adm-section__num"><i class="bi bi-images"></i></span>
                    <div>
                        <h3 class="adm-section__title">3. Multiple Image Upload (Cloudinary)</h3>
                        <p class="adm-section__sub">Upload 4&ndash;8 high-resolution photos (Front, Rear, Sides, Interior, Dashboard, Engine). Minimum 1 required.</p>
                    </div>
                </header>

                <div class="adm-section__body">
                    {{-- Hidden input to mark primary image index --}}
                    <input type="hidden" name="primary_image_index" id="primaryImageIndex" value="0">

                    <label for="imagesInput" class="form-label">Select Vehicle Images <span class="adm-req">*</span></label>
                    <div class="adm-dropzone @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" data-dropzone>
                        <input type="file" name="images[]" id="imagesInput"
                               class="@error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                               multiple accept="image/jpeg,image/png,image/jpg,image/webp" required>
                        <span class="adm-dropzone__icon"><i class="bi bi-cloud-arrow-up-fill"></i></span>
                        <span class="adm-dropzone__title">Drag &amp; drop photos here, or <span>browse</span></span>
                        <span class="adm-dropzone__hint">JPG, PNG, WEBP &middot; Max 10MB per image &middot; Securely uploaded to Cloudinary</span>
                        <span class="adm-dropzone__files" data-dropzone-files></span>
                    </div>
                    @error('images')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @error('images.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    {{-- Image Previews Container --}}
                    <div id="imagePreviewContainer" class="mt-4" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <span class="fw-semibold text-white small">Selected Images Preview (<span id="selectedCount">0</span>)</span>
                            <span class="text-secondary small">Click <span class="adm-pill adm-pill--danger adm-pill--nodot">Set as Primary</span> to choose the card thumbnail</span>
                        </div>
                        <div id="previewGrid" class="row g-3"></div>
                    </div>
                </div>
            </section>

            {{-- Form Submit Actions --}}
            <div class="adm-savebar">
                <div class="adm-savebar__info"><i class="bi bi-cloud-check-fill"></i> Photos upload to Cloudinary when you save.</div>
                <div class="adm-savebar__actions">
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-ghost">
                        <i class="bi bi-arrow-left"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-rn" id="submitVehicleBtn">
                        <i class="bi bi-cloud-arrow-up-fill"></i> Save &amp; Upload Vehicle
                    </button>
                </div>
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
            col.className = 'col-xl-3 col-md-4 col-6';

            const isPrimary = (index === primaryIndex);

            const card = document.createElement('div');
            card.className = 'adm-media' + (isPrimary ? ' is-primary' : '');

            const imgWrap = document.createElement('div');
            imgWrap.className = 'adm-media__img';

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = '';
            imgWrap.appendChild(img);

            if (isPrimary) {
                const badge = document.createElement('span');
                badge.className = 'adm-media__badge';
                badge.innerHTML = '<i class="bi bi-star-fill"></i> Primary';
                imgWrap.appendChild(badge);
            }

            const meta = document.createElement('div');
            meta.className = 'adm-media__name';
            meta.textContent = `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;

            const primaryBtn = document.createElement('button');
            primaryBtn.type = 'button';
            primaryBtn.className = `btn btn-sm w-100 ${isPrimary ? 'btn-danger' : 'btn-ghost'}`;
            primaryBtn.innerHTML = isPrimary ? '<i class="bi bi-star-fill"></i> Primary' : '<i class="bi bi-star"></i> Set as Primary';
            primaryBtn.onclick = () => {
                primaryInput.value = index;
                renderPreviews();
            };

            card.appendChild(imgWrap);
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
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Uploading to Cloudinary & Saving...';
            }
        });
    }
});
</script>
@endpush
