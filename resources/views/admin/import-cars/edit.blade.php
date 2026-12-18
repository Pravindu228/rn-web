@extends('layouts.admin')

@section('title', 'Edit Personal Import Vehicle')
@section('page_title', 'Edit Personal Import Vehicle')
@section('page_subtitle', 'Update specifications, pricing, and gallery photos for: ' . $vehicle->title)

@section('content')
@php
    $tone = ['Active' => 'success', 'Closed' => 'warning', 'Hidden' => 'muted'][$vehicle->status] ?? 'muted';
@endphp
<div class="row justify-content-center">
    <div class="col-xxl-10">

        <div class="adm-page-head">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <div class="adm-thumb d-none d-sm-block" style="width: 88px; height: 64px; flex-basis: 88px;">
                    <img src="{{ $vehicle->featured_image_url }}" alt="">
                </div>
                <div class="min-w-0">
                    <span class="adm-page-head__eyebrow"><i class="bi bi-pencil-square"></i> Editing import vehicle</span>
                    <h2 class="adm-page-head__title text-break">{{ $vehicle->title }}</h2>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <span class="adm-pill adm-pill--{{ $tone }}">{{ $vehicle->status }}</span>
                        <span class="adm-chip">{{ $vehicle->formatted_price }}</span>
                        <span class="adm-chip"><i class="bi bi-images"></i> {{ $vehicle->images->count() }} photos</span>
                    </div>
                </div>
            </div>
            <div class="adm-page-head__actions">
                <a href="{{ route('admin.import-cars.index') }}" class="btn btn-ghost"><i class="bi bi-arrow-left"></i> Back to Imports</a>
                <a href="{{ route('import-cars.show', $vehicle->id) }}" target="_blank" rel="noopener" class="btn btn-outline-danger"><i class="bi bi-box-arrow-up-right"></i> View Listing</a>
            </div>
        </div>

        <form action="{{ route('admin.import-cars.update', $vehicle->id) }}" method="POST" enctype="multipart/form-data" id="importEditForm">
            @csrf
            @method('PUT')

            {{-- 1. Vehicle --}}
            <section class="adm-card adm-section">
                <header class="adm-section__head">
                    <span class="adm-section__num"><i class="bi bi-info-circle-fill"></i></span>
                    <div>
                        <h3 class="adm-section__title">1. Vehicle Details</h3>
                        <p class="adm-section__sub">Highlighted fields are shown prominently on the public import card.</p>
                    </div>
                </header>
                <div class="adm-section__body">
                    <div class="row g-3 g-lg-4">
                        {{-- Title --}}
                        <div class="col-md-12">
                            <label class="form-label" for="ic_title">Listing Title <span class="adm-req">*</span></label>
                            <input type="text" name="title" id="ic_title" class="form-control form-control-admin @error('title') is-invalid @enderror"
                                   value="{{ old('title', $vehicle->title) }}" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Brand --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_brand">Brand / Make <span class="adm-req">*</span></label>
                            <input type="text" name="brand" id="ic_brand" class="form-control form-control-admin @error('brand') is-invalid @enderror"
                                   value="{{ old('brand', $vehicle->brand) }}" required>
                            @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Model --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_model">Model <span class="adm-req">*</span></label>
                            <input type="text" name="model" id="ic_model" class="form-control form-control-admin @error('model') is-invalid @enderror"
                                   value="{{ old('model', $vehicle->model) }}" required>
                            @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Year (HIGHLIGHTED) --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_year">Manufacture Year <span class="adm-req">*</span> <span class="adm-tag">Highlight</span></label>
                            <input type="number" name="year" id="ic_year" class="form-control form-control-admin @error('year') is-invalid @enderror"
                                   value="{{ old('year', $vehicle->year) }}" required min="2000" max="{{ date('Y') + 2 }}">
                            @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Condition (HIGHLIGHTED) --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_condition">Condition <span class="adm-req">*</span> <span class="adm-tag">Highlight</span></label>
                            <select name="condition" id="ic_condition" class="form-select form-select-admin @error('condition') is-invalid @enderror" required>
                                <option value="Brand New" {{ old('condition', $vehicle->condition) == 'Brand New' ? 'selected' : '' }}>Brand New</option>
                                <option value="Reconditioned" {{ old('condition', $vehicle->condition) == 'Reconditioned' ? 'selected' : '' }}>Reconditioned</option>
                            </select>
                            @error('condition')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Auction Grade --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_grade">Auction Grade</label>
                            <input type="text" name="auction_grade" id="ic_grade" class="form-control form-control-admin @error('auction_grade') is-invalid @enderror"
                                   value="{{ old('auction_grade', $vehicle->auction_grade) }}">
                            @error('auction_grade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Mileage --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_mileage">Mileage (KM)</label>
                            <div class="input-group">
                                <input type="number" name="mileage" id="ic_mileage" class="form-control form-control-admin @error('mileage') is-invalid @enderror"
                                       value="{{ old('mileage', $vehicle->mileage) }}" min="0">
                                <span class="input-group-text">km</span>
                            </div>
                            @error('mileage')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>

            {{-- 2. Pricing --}}
            <section class="adm-card adm-section">
                <header class="adm-section__head">
                    <span class="adm-section__num"><i class="bi bi-cash-coin"></i></span>
                    <div>
                        <h3 class="adm-section__title">2. Pricing</h3>
                        <p class="adm-section__sub">Show a numeric estimate, or override it with your own text.</p>
                    </div>
                </header>
                <div class="adm-section__body">
                    <div class="row g-3 g-lg-4">
                        {{-- Price (LKR) --}}
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label" for="ic_price">Base Price (LKR)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs.</span>
                                <input type="number" step="1000" name="price" id="ic_price" class="form-control form-control-admin @error('price') is-invalid @enderror"
                                       value="{{ old('price', $vehicle->price) }}">
                            </div>
                            @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                            <div class="adm-toggle mt-3">
                                <label for="isUpwardsPrice" class="mb-0">
                                    <span class="adm-toggle__title">Append <span class="text-danger">"Upwards"</span> to price</span>
                                    <span class="adm-toggle__sub">e.g. "Rs. 18,500,000 Upwards"</span>
                                </label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" name="is_upwards_price" value="1" id="isUpwardsPrice" {{ old('is_upwards_price', $vehicle->is_upwards_price) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        {{-- Price Custom Text Override --}}
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label" for="ic_price_text">Custom Price Display Text (Optional)</label>
                            <input type="text" name="price_display_text" id="ic_price_text" class="form-control form-control-admin"
                                   placeholder="e.g. Rs. 24.5M Upwards" value="{{ old('price_display_text', $vehicle->price_display_text) }}">
                            <small class="adm-hint">If specified, this exact text will be displayed instead of numeric price.</small>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 3. Photos --}}
            <section class="adm-card adm-section">
                <header class="adm-section__head">
                    <span class="adm-section__num"><i class="bi bi-images"></i></span>
                    <div>
                        <h3 class="adm-section__title">3. Existing Photos &amp; Order</h3>
                        <p class="adm-section__sub">Set custom sort numbers (0, 1, 2...) to arrange photo order. Select radio to set primary image.</p>
                    </div>
                </header>
                <div class="adm-section__body">
                    <div class="row g-3">
                        @foreach($vehicle->images as $img)
                            <div class="col-6 col-md-4 col-xl-3 col-xxl-2">
                                <div class="adm-media {{ $img->is_primary ? 'is-primary' : '' }}">
                                    <div class="adm-media__img adm-media__img--sm">
                                        <img src="{{ $img->image_url }}" alt="" loading="lazy">
                                        @if($img->is_primary)
                                            <span class="adm-media__badge"><i class="bi bi-star-fill"></i> Primary</span>
                                        @endif
                                    </div>
                                    <div class="adm-media__row justify-content-between">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="primary_image_id" value="{{ $img->id }}" {{ $img->is_primary ? 'checked' : '' }} id="existing_p_{{ $img->id }}">
                                            <label class="form-check-label" for="existing_p_{{ $img->id }}">Primary</label>
                                        </div>
                                        @if($vehicle->images->count() > 1)
                                            <button type="button" class="btn btn-outline-danger btn-icon btn-sm" data-tip="Delete photo" aria-label="Delete photo"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteConfirmModal"
                                                    data-delete-url="{{ route('admin.import-cars.images.destroy', [$vehicle->id, $img->id]) }}"
                                                    data-delete-heading="Delete this photo?"
                                                    data-delete-message="Remove this photo from the import vehicle gallery?"
                                                    data-delete-note="It will be permanently removed from Cloudinary and the database. Unsaved changes on this page will be lost."
                                                    data-delete-confirm="Yes, Delete Photo">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        @endif
                                    </div>
                                    <div class="input-group input-group-sm mt-2">
                                        <span class="input-group-text">Order</span>
                                        <input type="number" name="existing_sort_orders[{{ $img->id }}]" class="form-control form-control-sm text-center" value="{{ $img->sort_order }}" min="0" aria-label="Display order">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <hr class="adm-divider my-4">

                    {{-- Upload Additional Photos --}}
                    <label class="form-label" for="importEditImagesInput">Upload Additional Photos</label>
                    <div class="adm-dropzone adm-dropzone--compact @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" data-dropzone>
                        <input type="file" name="images[]" id="importEditImagesInput" multiple
                               accept="image/jpeg,image/png,image/jpg,image/webp"
                               onchange="previewAdditionalImages(this)">
                        <span class="adm-dropzone__icon"><i class="bi bi-cloud-plus-fill"></i></span>
                        <span class="adm-dropzone__title">Drop more photos here, or <span>browse</span></span>
                        <span class="adm-dropzone__hint">Upload new images to append to the gallery. Uploaded to Cloudinary.</span>
                        <span class="adm-dropzone__files" data-dropzone-files></span>
                    </div>
                    @error('images')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @error('images.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                    {{-- Additional Previews --}}
                    <div id="additionalPreviewsContainer" class="row g-3 mt-2 d-none"></div>
                </div>
            </section>

            {{-- 4. Description & publishing --}}
            <section class="adm-card adm-section">
                <header class="adm-section__head">
                    <span class="adm-section__num"><i class="bi bi-megaphone-fill"></i></span>
                    <div>
                        <h3 class="adm-section__title">4. Description &amp; Publishing</h3>
                        <p class="adm-section__sub">Auction notes, homepage order and visibility.</p>
                    </div>
                </header>
                <div class="adm-section__body">
                    <div class="row g-3 g-lg-4">
                        <div class="col-12">
                            <label class="form-label" for="ic_desc">Vehicle Description &amp; Auction Notes</label>
                            <textarea name="description" id="ic_desc" rows="4" class="form-control form-control-admin">{{ old('description', $vehicle->description) }}</textarea>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <label class="form-label" for="ic_sort">Sort Order</label>
                            <input type="number" name="sort_order" id="ic_sort" class="form-control form-control-admin" value="{{ old('sort_order', $vehicle->sort_order) }}" min="0">
                            <small class="adm-hint">Lower values display first on homepage.</small>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <label class="form-label" for="ic_status">Status <span class="adm-req">*</span></label>
                            <select name="status" id="ic_status" class="form-select form-select-admin" required>
                                <option value="Active" {{ old('status', $vehicle->status) == 'Active' ? 'selected' : '' }}>Active (Show on Public Site)</option>
                                <option value="Closed" {{ old('status', $vehicle->status) == 'Closed' ? 'selected' : '' }}>Closed</option>
                                <option value="Hidden" {{ old('status', $vehicle->status) == 'Hidden' ? 'selected' : '' }}>Hidden</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>

            <div class="adm-savebar">
                <div class="adm-savebar__info"><i class="bi bi-pencil-fill"></i> Editing <strong class="text-white text-truncate" style="max-width: 280px;">{{ $vehicle->title }}</strong></div>
                <div class="adm-savebar__actions">
                    <a href="{{ route('admin.import-cars.index') }}" class="btn btn-ghost">Cancel</a>
                    <button type="submit" class="btn btn-rn" id="importUpdateBtn">
                        <i class="bi bi-check-circle-fill"></i> Update Import Vehicle
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewAdditionalImages(input) {
        const container = document.getElementById('additionalPreviewsContainer');
        container.innerHTML = '';
        if (input.files && input.files.length > 0) {
            container.classList.remove('d-none');
            const startIndex = {{ $vehicle->images->count() }};
            Array.from(input.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4 col-xl-3 col-xxl-2';
                    col.style.order = index;
                    col.innerHTML = `
                        <div class="adm-media">
                            <div class="adm-media__img adm-media__img--sm">
                                <img src="${e.target.result}" alt="">
                                <span class="adm-media__badge adm-media__badge--dark">New #${index + 1}</span>
                            </div>
                            <div class="input-group input-group-sm mt-2">
                                <span class="input-group-text">Order</span>
                                <input type="number" name="image_sort_orders[${index}]" class="form-control form-control-sm text-center" value="${startIndex + index}" min="0" aria-label="Display order for new image ${index + 1}">
                            </div>
                        </div>
                    `;
                    container.appendChild(col);
                };
                reader.readAsDataURL(file);
            });
        } else {
            container.classList.add('d-none');
        }
    }

    (function () {
        const f = document.getElementById('importEditForm');
        const b = document.getElementById('importUpdateBtn');
        if (f && b) {
            f.addEventListener('submit', function () {
                b.disabled = true;
                b.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Saving Changes...';
            });
        }
    })();
</script>
@endpush
