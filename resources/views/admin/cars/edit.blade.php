@extends('layouts.admin')

@section('title', 'Edit ' . $vehicle->title)
@section('page_title', 'Edit Vehicle: ' . $vehicle->title)
@section('page_subtitle', 'Edit listing')

@section('content')

@php
    $statusTone = ['Active' => 'success', 'Sold' => 'warning', 'Hidden' => 'muted'][$vehicle->status] ?? 'muted';
@endphp

<div class="row justify-content-center">
    <div class="col-xxl-10">

        {{-- Top Bar Quick Actions --}}
        <div class="adm-page-head">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <div class="adm-thumb d-none d-sm-block" style="width: 88px; height: 64px; flex-basis: 88px;">
                    <img src="{{ $vehicle->featured_image_url }}" alt="">
                </div>
                <div class="min-w-0">
                    <span class="adm-page-head__eyebrow"><i class="bi bi-pencil-square"></i> Editing vehicle</span>
                    <h2 class="adm-page-head__title text-break">{{ $vehicle->title }}</h2>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <span class="adm-pill adm-pill--{{ $statusTone }}">{{ $vehicle->status }}</span>
                        <span class="adm-chip">{{ $vehicle->formatted_price }}</span>
                        <span class="adm-chip"><i class="bi bi-images"></i> {{ $vehicle->images->count() }} photos</span>
                    </div>
                </div>
            </div>
            <div class="adm-page-head__actions">
                <a href="{{ route('admin.cars.index') }}" class="btn btn-ghost">
                    <i class="bi bi-arrow-left"></i> Back to Vehicles
                </a>
                <a href="{{ route('cars.show', $vehicle->id) }}" target="_blank" rel="noopener" class="btn btn-outline-danger">
                    <i class="bi bi-box-arrow-up-right"></i> View Live Listing
                </a>
            </div>
        </div>

        {{-- Existing Images Management Section --}}
        <section class="adm-card adm-section">
            <header class="adm-section__head">
                <span class="adm-section__num"><i class="bi bi-images"></i></span>
                <div>
                    <h3 class="adm-section__title">Current Vehicle Images ({{ $vehicle->images->count() }})</h3>
                    <p class="adm-section__sub">Manage active Cloudinary media, change primary image, or delete individual photos.</p>
                </div>
            </header>

            <div class="adm-section__body">
                @if($vehicle->images->isEmpty())
                    <div class="adm-info" style="background: rgba(245,158,11,.07); border-color: rgba(245,158,11,.3);">
                        <i class="bi bi-exclamation-circle-fill" style="color: var(--rn-warning);"></i>
                        <span>No images are currently uploaded for this vehicle. Please upload photos below.</span>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($vehicle->images as $img)
                            <div class="col-xl-3 col-md-4 col-6">
                                <div class="adm-media {{ $img->is_primary ? 'is-primary' : '' }}">
                                    <div class="adm-media__img">
                                        <img src="{{ $img->image_url }}" alt="Vehicle Image" loading="lazy">
                                        @if($img->is_primary)
                                            <span class="adm-media__badge"><i class="bi bi-star-fill"></i> Primary</span>
                                        @endif
                                    </div>

                                    <div class="adm-media__row">
                                        {{-- Set as primary form --}}
                                        @if(!$img->is_primary)
                                            <form action="{{ route('admin.cars.images.primary', [$vehicle->id, $img->id]) }}" method="POST" class="flex-fill">
                                                @csrf
                                                <button type="submit" class="btn btn-ghost btn-sm w-100">
                                                    <i class="bi bi-star"></i> Make Primary
                                                </button>
                                            </form>
                                        @else
                                            <span class="flex-fill small text-secondary ps-1"><i class="bi bi-check2-circle text-danger"></i> Card thumbnail</span>
                                        @endif

                                        {{-- Delete Image (confirm modal -> DELETE admin.cars.images.destroy) --}}
                                        <button type="button" class="btn btn-outline-danger btn-icon btn-sm flex-shrink-0" data-tip="Delete photo" aria-label="Delete photo"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteConfirmModal"
                                                data-delete-url="{{ route('admin.cars.images.destroy', [$vehicle->id, $img->id]) }}"
                                                data-delete-heading="Delete this photo?"
                                                data-delete-message="Are you sure you want to delete this image?"
                                                data-delete-note="It will be permanently removed from Cloudinary and the database."
                                                data-delete-confirm="Yes, Delete Photo">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Main Vehicle Edit Form --}}
        <form action="{{ route('admin.cars.update', $vehicle->id) }}" method="POST" enctype="multipart/form-data" id="editVehicleForm">
            @csrf
            @method('PUT')

            {{-- 1. Vehicle Information --}}
            <section class="adm-card adm-section">
                <header class="adm-section__head">
                    <span class="adm-section__num"><i class="bi bi-info-circle-fill"></i></span>
                    <div>
                        <h3 class="adm-section__title">1. Basic Vehicle Details</h3>
                        <p class="adm-section__sub">Title, make, model, year and price shown on the listing card.</p>
                    </div>
                </header>

                <div class="adm-section__body">
                    <div class="row g-3 g-lg-4">
                        <div class="col-md-12">
                            <label for="title" class="form-label">Vehicle Title <span class="adm-req">*</span></label>
                            <input type="text" name="title" id="title"
                                   class="form-control form-control-admin @error('title') is-invalid @enderror"
                                   value="{{ old('title', $vehicle->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <label for="brand" class="form-label">Brand / Make <span class="adm-req">*</span></label>
                            <input type="text" name="brand" id="brand"
                                   class="form-control form-control-admin @error('brand') is-invalid @enderror"
                                   value="{{ old('brand', $vehicle->brand) }}" required>
                            @error('brand')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <label for="model" class="form-label">Model <span class="adm-req">*</span></label>
                            <input type="text" name="model" id="model"
                                   class="form-control form-control-admin @error('model') is-invalid @enderror"
                                   value="{{ old('model', $vehicle->model) }}" required>
                            @error('model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 col-sm-12">
                            <label for="trim" class="form-label">Trim / Edition</label>
                            <input type="text" name="trim" id="trim"
                                   class="form-control form-control-admin @error('trim') is-invalid @enderror"
                                   value="{{ old('trim', $vehicle->trim) }}">
                            @error('trim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="year" class="form-label">Year of Manufacture (YOM) <span class="adm-req">*</span></label>
                            <input type="number" name="year" id="year"
                                   class="form-control form-control-admin @error('year') is-invalid @enderror"
                                   value="{{ old('year', $vehicle->year) }}" required min="1950" max="{{ date('Y') + 2 }}">
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="price" class="form-label">Price (LKR) <span class="adm-req">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rs.</span>
                                <input type="number" step="0.01" name="price" id="price"
                                       class="form-control form-control-admin @error('price') is-invalid @enderror"
                                       value="{{ old('price', $vehicle->price) }}" required min="0">
                            </div>
                            @error('price')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 col-sm-6">
                            <label for="condition" class="form-label">Condition <span class="adm-req">*</span></label>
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
                            <label for="body_type" class="form-label">Body Type <span class="adm-req">*</span></label>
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
            </section>

            {{-- 2. Technical Specifications & Location --}}
            <section class="adm-card adm-section">
                <header class="adm-section__head">
                    <span class="adm-section__num"><i class="bi bi-gear-fill"></i></span>
                    <div>
                        <h3 class="adm-section__title">2. Technical Specifications &amp; Location</h3>
                        <p class="adm-section__sub">Engine, gearbox, fuel, mileage, location and publication status.</p>
                    </div>
                </header>

                <div class="adm-section__body">
                    <div class="row g-3 g-lg-4">
                        <div class="col-md-4 col-sm-6">
                            <label for="engine_capacity" class="form-label">Engine Capacity</label>
                            <input type="text" name="engine_capacity" id="engine_capacity"
                                   class="form-control form-control-admin @error('engine_capacity') is-invalid @enderror"
                                   value="{{ old('engine_capacity', $vehicle->engine_capacity) }}">
                            @error('engine_capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <label for="transmission" class="form-label">Transmission <span class="adm-req">*</span></label>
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
                            <label for="fuel_type" class="form-label">Fuel Type <span class="adm-req">*</span></label>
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
                            <label for="mileage" class="form-label">Mileage (KM) <span class="adm-req">*</span></label>
                            <div class="input-group">
                                <input type="number" name="mileage" id="mileage"
                                       class="form-control form-control-admin @error('mileage') is-invalid @enderror"
                                       value="{{ old('mileage', $vehicle->mileage) }}" required min="0">
                                <span class="input-group-text">km</span>
                            </div>
                            @error('mileage')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <label for="location" class="form-label">Location <span class="adm-req">*</span></label>
                            <input type="text" name="location" id="location"
                                   class="form-control form-control-admin @error('location') is-invalid @enderror"
                                   value="{{ old('location', $vehicle->location) }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <label for="status" class="form-label">Publication Status <span class="adm-req">*</span></label>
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
                            <label for="description" class="form-label">Vehicle Description &amp; Seller Notes</label>
                            <textarea name="description" id="description" rows="5"
                                      class="form-control form-control-admin @error('description') is-invalid @enderror">{{ old('description', $vehicle->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </section>

            {{-- 3. Add More Images to Cloudinary --}}
            <section class="adm-card adm-section">
                <header class="adm-section__head">
                    <span class="adm-section__num"><i class="bi bi-cloud-plus-fill"></i></span>
                    <div>
                        <h3 class="adm-section__title">3. Upload Additional Images</h3>
                        <p class="adm-section__sub">Select new photos to append to this vehicle's Cloudinary gallery.</p>
                    </div>
                </header>

                <div class="adm-section__body">
                    <label for="editImagesInput" class="form-label">Add New Photos</label>
                    <div class="adm-dropzone adm-dropzone--compact @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" data-dropzone>
                        <input type="file" name="images[]" id="editImagesInput"
                               class="@error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                               multiple accept="image/jpeg,image/png,image/jpg,image/webp">
                        <span class="adm-dropzone__icon"><i class="bi bi-cloud-plus-fill"></i></span>
                        <span class="adm-dropzone__title">Drop more photos here, or <span>browse</span></span>
                        <span class="adm-dropzone__hint">New images will be uploaded to Cloudinary upon saving.</span>
                        <span class="adm-dropzone__files" data-dropzone-files></span>
                    </div>
                    @error('images')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @error('images.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <div id="newImagesPreview" class="mt-4" style="display: none;">
                        <div class="fw-semibold text-white small mb-3">New Photos to Upload:</div>
                        <div id="newPreviewGrid" class="row g-3"></div>
                    </div>
                </div>
            </section>

            {{-- Save Actions --}}
            <div class="adm-savebar">
                <div class="adm-savebar__info"><i class="bi bi-pencil-fill"></i> Editing <strong class="text-white text-truncate" style="max-width: 280px;">{{ $vehicle->title }}</strong></div>
                <div class="adm-savebar__actions">
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-ghost">
                        <i class="bi bi-arrow-left"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-rn" id="updateVehicleBtn">
                        <i class="bi bi-check2-circle"></i> Update Vehicle Details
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
                col.className = 'col-xl-3 col-md-4 col-6';

                const card = document.createElement('div');
                card.className = 'adm-media';

                const imgWrap = document.createElement('div');
                imgWrap.className = 'adm-media__img adm-media__img--sm';

                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = '';
                imgWrap.appendChild(img);

                const badge = document.createElement('span');
                badge.className = 'adm-media__badge adm-media__badge--dark';
                badge.textContent = 'New';
                imgWrap.appendChild(badge);

                const label = document.createElement('div');
                label.className = 'adm-media__name mb-0';
                label.textContent = file.name;

                card.appendChild(imgWrap);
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
                updateBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Saving Changes & Uploading...';
            }
        });
    }
});
</script>
@endpush
