@extends('layouts.admin')

@section('title', 'Add Personal Import Vehicle')
@section('page_title', 'Add Personal Import Vehicle')
@section('page_subtitle', 'Upload vehicle photos and specifications for direct auction or permit importation')

@section('content')
<div class="row justify-content-center">
    <div class="col-xxl-10">

        <div class="adm-page-head">
            <div>
                <span class="adm-page-head__eyebrow"><i class="bi bi-airplane-engines-fill"></i> New import listing</span>
                <h2 class="adm-page-head__title">Add personal import vehicle</h2>
                <p class="adm-page-head__sub">Upload vehicle photos and specifications for direct auction or permit importation.</p>
            </div>
            <a href="{{ route('admin.import-cars.index') }}" class="btn btn-ghost"><i class="bi bi-arrow-left"></i> Back to Imports</a>
        </div>

        <form action="{{ route('admin.import-cars.store') }}" method="POST" enctype="multipart/form-data" id="importVehicleForm">
            @csrf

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
                                   placeholder="e.g. Toyota Land Cruiser Prado TXL Modellista 2024" value="{{ old('title') }}" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Brand --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_brand">Brand / Make <span class="adm-req">*</span></label>
                            <input type="text" name="brand" id="ic_brand" class="form-control form-control-admin @error('brand') is-invalid @enderror"
                                   placeholder="e.g. Toyota, Honda, Benz" value="{{ old('brand') }}" required>
                            @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Model --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_model">Model <span class="adm-req">*</span></label>
                            <input type="text" name="model" id="ic_model" class="form-control form-control-admin @error('model') is-invalid @enderror"
                                   placeholder="e.g. Prado, Vezel, C200" value="{{ old('model') }}" required>
                            @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Year (HIGHLIGHTED) --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_year">Manufacture Year <span class="adm-req">*</span> <span class="adm-tag">Highlight</span></label>
                            <input type="number" name="year" id="ic_year" class="form-control form-control-admin @error('year') is-invalid @enderror"
                                   placeholder="e.g. 2024" value="{{ old('year', date('Y')) }}" required min="2000" max="{{ date('Y') + 2 }}">
                            @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Condition (HIGHLIGHTED) --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_condition">Condition <span class="adm-req">*</span> <span class="adm-tag">Highlight</span></label>
                            <select name="condition" id="ic_condition" class="form-select form-select-admin @error('condition') is-invalid @enderror" required>
                                <option value="Brand New" {{ old('condition') == 'Brand New' ? 'selected' : '' }}>Brand New</option>
                                <option value="Reconditioned" {{ old('condition', 'Reconditioned') == 'Reconditioned' ? 'selected' : '' }}>Reconditioned</option>
                            </select>
                            @error('condition')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Auction Grade --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_grade">Auction Grade</label>
                            <input type="text" name="auction_grade" id="ic_grade" class="form-control form-control-admin @error('auction_grade') is-invalid @enderror"
                                   placeholder="e.g. 4.5, 5.0, 6, S, or Brand New" value="{{ old('auction_grade', '4.5') }}">
                            @error('auction_grade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Mileage --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_mileage">Mileage (KM)</label>
                            <div class="input-group">
                                <input type="number" name="mileage" id="ic_mileage" class="form-control form-control-admin @error('mileage') is-invalid @enderror"
                                       placeholder="e.g. 15000 (0 for Brand New)" value="{{ old('mileage', 0) }}" min="0">
                                <span class="input-group-text">km</span>
                            </div>
                            @error('mileage')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        {{-- Fuel, Transmission, Country --}}
                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_fuel">Fuel Type</label>
                            <select name="fuel_type" id="ic_fuel" class="form-select form-select-admin">
                                @foreach(['Petrol', 'Diesel', 'Hybrid', 'Electric', 'Plug-in Hybrid'] as $f)
                                    <option value="{{ $f }}" {{ old('fuel_type') === $f ? 'selected' : '' }}>{{ $f }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_trans">Transmission</label>
                            <select name="transmission" id="ic_trans" class="form-select form-select-admin">
                                @foreach(['Automatic', 'Manual', 'CVT', 'Tiptronic'] as $t)
                                    <option value="{{ $t }}" {{ old('transmission') === $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 col-sm-6">
                            <label class="form-label" for="ic_country">Import Origin Country</label>
                            <input type="text" name="country_source" id="ic_country" class="form-control form-control-admin"
                                   placeholder="e.g. Japan, UK, Europe" value="{{ old('country_source', 'Japan') }}">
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
                            <label class="form-label" for="ic_price">Estimated Base Price (LKR)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs.</span>
                                <input type="number" step="1000" name="price" id="ic_price" class="form-control form-control-admin @error('price') is-invalid @enderror"
                                       placeholder="e.g. 18500000" value="{{ old('price') }}">
                            </div>
                            @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                            <div class="adm-toggle mt-3">
                                <label for="isUpwardsPrice" class="mb-0">
                                    <span class="adm-toggle__title">Append <span class="text-danger">"Upwards"</span> to price</span>
                                    <span class="adm-toggle__sub">e.g. "Rs. 18,500,000 Upwards"</span>
                                </label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" name="is_upwards_price" value="1" id="isUpwardsPrice" {{ old('is_upwards_price', 1) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>

                        {{-- Price Custom Text Override --}}
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label" for="ic_price_text">Custom Price Display Text (Optional)</label>
                            <input type="text" name="price_display_text" id="ic_price_text" class="form-control form-control-admin @error('price_display_text') is-invalid @enderror"
                                   placeholder="e.g. Rs. 24.5M Upwards / Price on Inquiry" value="{{ old('price_display_text') }}">
                            @error('price_display_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="adm-hint">If specified, this exact text will be displayed instead of numeric price.</small>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 3. Images --}}
            <section class="adm-card adm-section">
                <header class="adm-section__head">
                    <span class="adm-section__num"><i class="bi bi-images"></i></span>
                    <div>
                        <h3 class="adm-section__title">3. Vehicle Images</h3>
                        <p class="adm-section__sub">Select 1 to 8 high-resolution photos. You can specify display order and select which photo is primary.</p>
                    </div>
                </header>
                <div class="adm-section__body">
                    <label class="form-label" for="importImagesInput">Vehicle Images (Upload multiple photos) <span class="adm-req">*</span></label>
                    <div class="adm-dropzone @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" data-dropzone>
                        <input type="file" name="images[]" id="importImagesInput" multiple
                               class="@error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/jpg,image/webp" required onchange="previewImportImages(this)">
                        <span class="adm-dropzone__icon"><i class="bi bi-cloud-arrow-up-fill"></i></span>
                        <span class="adm-dropzone__title">Drag &amp; drop photos here, or <span>browse</span></span>
                        <span class="adm-dropzone__hint">JPG, PNG, WEBP &middot; up to 8 photos &middot; Max 10MB each</span>
                        <span class="adm-dropzone__files" data-dropzone-files></span>
                    </div>
                    @error('images')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @error('images.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                    {{-- Multi-image Preview Grid --}}
                    <div id="importPreviewsContainer" class="row g-3 mt-2 d-none"></div>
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
                            <textarea name="description" id="ic_desc" rows="4" class="form-control form-control-admin"
                                      placeholder="Mention auction features, grade details, optional packages, or expected delivery timeline...">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <label class="form-label" for="ic_sort">Sort Order</label>
                            <input type="number" name="sort_order" id="ic_sort" class="form-control form-control-admin" value="{{ old('sort_order', 0) }}" min="0">
                            <small class="adm-hint">Lower values display first on homepage.</small>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <label class="form-label" for="ic_status">Status <span class="adm-req">*</span></label>
                            <select name="status" id="ic_status" class="form-select form-select-admin" required>
                                <option value="Active" {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>Active (Show on Public Site)</option>
                                <option value="Closed" {{ old('status') === 'Closed' ? 'selected' : '' }}>Closed</option>
                                <option value="Hidden" {{ old('status') === 'Hidden' ? 'selected' : '' }}>Hidden</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>

            <div class="adm-savebar">
                <div class="adm-savebar__info"><i class="bi bi-cloud-check-fill"></i> Photos upload to Cloudinary when you publish.</div>
                <div class="adm-savebar__actions">
                    <a href="{{ route('admin.import-cars.index') }}" class="btn btn-ghost">Cancel</a>
                    <button type="submit" class="btn btn-rn" id="importSubmitBtn">
                        <i class="bi bi-cloud-arrow-up-fill"></i> Upload &amp; Publish Vehicle
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImportImages(input) {
        const container = document.getElementById('importPreviewsContainer');
        container.innerHTML = '';
        if (input.files && input.files.length > 0) {
            container.classList.remove('d-none');
            Array.from(input.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4 col-xl-3';
                    col.style.order = index;
                    col.innerHTML = `
                        <div class="adm-media">
                            <div class="adm-media__img adm-media__img--sm">
                                <img src="${e.target.result}" alt="">
                                <span class="adm-media__badge adm-media__badge--dark">Img #${index + 1}</span>
                            </div>
                            <div class="adm-media__row justify-content-between">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="primary_image_index" value="${index}" ${index === 0 ? 'checked' : ''} id="p_${index}">
                                    <label class="form-check-label" for="p_${index}">Primary</label>
                                </div>
                            </div>
                            <div class="input-group input-group-sm mt-2">
                                <span class="input-group-text">Order</span>
                                <input type="number" name="image_sort_orders[${index}]" class="form-control form-control-sm text-center" value="${index}" min="0" aria-label="Display order for image ${index + 1}">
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
        const f = document.getElementById('importVehicleForm');
        const b = document.getElementById('importSubmitBtn');
        if (f && b) {
            f.addEventListener('submit', function () {
                b.disabled = true;
                b.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Uploading & Publishing...';
            });
        }
    })();
</script>
@endpush
