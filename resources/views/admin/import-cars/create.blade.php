@extends('layouts.admin')

@section('title', 'Add Personal Import Vehicle')
@section('page_title', 'Add Personal Import Vehicle')
@section('page_subtitle', 'Upload vehicle photos and specifications for direct auction or permit importation')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="admin-card p-4 p-md-5">
            <form action="{{ route('admin.import-cars.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    {{-- Title --}}
                    <div class="col-md-12">
                        <label class="form-label text-white fw-semibold">Listing Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-admin @error('title') is-invalid @enderror" 
                               placeholder="e.g. Toyota Land Cruiser Prado TXL Modellista 2024" value="{{ old('title') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Brand --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">Brand / Make <span class="text-danger">*</span></label>
                        <input type="text" name="brand" class="form-control form-control-admin @error('brand') is-invalid @enderror" 
                               placeholder="e.g. Toyota, Honda, Benz" value="{{ old('brand') }}" required>
                        @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Model --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">Model <span class="text-danger">*</span></label>
                        <input type="text" name="model" class="form-control form-control-admin @error('model') is-invalid @enderror" 
                               placeholder="e.g. Prado, Vezel, C200" value="{{ old('model') }}" required>
                        @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Year (HIGHLIGHTED) --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">
                            Manufacture Year <span class="text-danger">*</span>
                            <span class="badge bg-danger ms-1">Highlight</span>
                        </label>
                        <input type="number" name="year" class="form-control form-control-admin @error('year') is-invalid @enderror" 
                               placeholder="e.g. 2024" value="{{ old('year', date('Y')) }}" required min="2000" max="{{ date('Y') + 2 }}">
                        @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Condition (HIGHLIGHTED) --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">
                            Condition <span class="text-danger">*</span>
                            <span class="badge bg-danger ms-1">Highlight</span>
                        </label>
                        <select name="condition" class="form-select form-select-admin @error('condition') is-invalid @enderror" required>
                            <option value="Brand New" {{ old('condition') == 'Brand New' ? 'selected' : '' }}>Brand New</option>
                            <option value="Reconditioned" {{ old('condition', 'Reconditioned') == 'Reconditioned' ? 'selected' : '' }}>Reconditioned</option>
                        </select>
                        @error('condition')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Auction Grade --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">Auction Grade</label>
                        <input type="text" name="auction_grade" class="form-control form-control-admin @error('auction_grade') is-invalid @enderror" 
                               placeholder="e.g. 4.5, 5.0, 6, S, or Brand New" value="{{ old('auction_grade', '4.5') }}">
                        @error('auction_grade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Mileage --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">Mileage (KM)</label>
                        <input type="number" name="mileage" class="form-control form-control-admin @error('mileage') is-invalid @enderror" 
                               placeholder="e.g. 15000 (0 for Brand New)" value="{{ old('mileage', 0) }}" min="0">
                        @error('mileage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Price (LKR) --}}
                    <div class="col-md-6 col-sm-12">
                        <label class="form-label text-white fw-semibold">Estimated Base Price (LKR)</label>
                        <input type="number" step="1000" name="price" class="form-control form-control-admin @error('price') is-invalid @enderror" 
                               placeholder="e.g. 18500000" value="{{ old('price') }}">
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_upwards_price" value="1" id="isUpwardsPrice" {{ old('is_upwards_price', 1) ? 'checked' : '' }}>
                            <label class="form-check-label text-white small" for="isUpwardsPrice">
                                Append <strong class="text-danger">"Upwards"</strong> to price (e.g. "Rs. 18,500,000 Upwards")
                            </label>
                        </div>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Price Custom Text Override --}}
                    <div class="col-md-6 col-sm-12">
                        <label class="form-label text-white fw-semibold">Custom Price Display Text (Optional)</label>
                        <input type="text" name="price_display_text" class="form-control form-control-admin @error('price_display_text') is-invalid @enderror" 
                               placeholder="e.g. Rs. 24.5M Upwards / Price on Inquiry" value="{{ old('price_display_text') }}">
                        <small class="text-secondary">If specified, this exact text will be displayed instead of numeric price.</small>
                    </div>

                    {{-- Fuel, Transmission, Country --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">Fuel Type</label>
                        <select name="fuel_type" class="form-select form-select-admin">
                            <option value="Petrol">Petrol</option>
                            <option value="Diesel">Diesel</option>
                            <option value="Hybrid">Hybrid</option>
                            <option value="Electric">Electric</option>
                            <option value="Plug-in Hybrid">Plug-in Hybrid</option>
                        </select>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">Transmission</label>
                        <select name="transmission" class="form-select form-select-admin">
                            <option value="Automatic">Automatic</option>
                            <option value="Manual">Manual</option>
                            <option value="CVT">CVT</option>
                            <option value="Tiptronic">Tiptronic</option>
                        </select>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">Import Origin Country</label>
                        <input type="text" name="country_source" class="form-control form-control-admin" 
                               placeholder="e.g. Japan, UK, Europe" value="{{ old('country_source', 'Japan') }}">
                    </div>

                    {{-- Images Upload (Up to 8 Images) --}}
                    <div class="col-12">
                        <label class="form-label text-white fw-semibold">
                            Vehicle Images (Upload multiple photos) <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="images[]" id="importImagesInput" multiple
                               class="form-control form-control-admin @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" 
                               accept="image/jpeg,image/png,image/jpg,image/webp" required onchange="previewImportImages(this)">
                        <small class="text-secondary">Select 1 to 8 high-resolution photos. You can specify display order and select which photo is primary.</small>
                        @error('images')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        @error('images.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                        {{-- Multi-image Preview Grid --}}
                        <div id="importPreviewsContainer" class="row g-3 mt-2 d-none"></div>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label class="form-label text-white fw-semibold">Vehicle Description & Auction Notes</label>
                        <textarea name="description" rows="3" class="form-control form-control-admin" 
                                  placeholder="Mention auction features, grade details, optional packages, or expected delivery timeline...">{{ old('description') }}</textarea>
                    </div>

                    {{-- Sort Order & Status --}}
                    <div class="col-md-6 col-sm-6">
                        <label class="form-label text-white fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control form-control-admin" value="{{ old('sort_order', 0) }}" min="0">
                        <small class="text-secondary">Lower values display first on homepage.</small>
                    </div>

                    <div class="col-md-6 col-sm-6">
                        <label class="form-label text-white fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select form-select-admin" required>
                            <option value="Active" selected>Active (Show on Public Site)</option>
                            <option value="Closed">Closed</option>
                            <option value="Hidden">Hidden</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-4 mt-4 border-top border-secondary border-opacity-25">
                    <a href="{{ route('admin.import-cars.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload & Publish Vehicle
                    </button>
                </div>
            </form>
        </div>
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
                    col.className = 'col-6 col-sm-4 col-md-3 position-relative';
                    col.innerHTML = `
                        <div class="p-2 border border-secondary rounded bg-black">
                            <div class="rounded overflow-hidden mb-2" style="height: 110px; background: #1a1a1a;">
                                <img src="${e.target.result}" class="w-100 h-100 object-fit-cover">
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="primary_image_index" value="${index}" ${index === 0 ? 'checked' : ''} id="p_${index}">
                                    <label class="form-check-label text-white small" for="p_${index}" style="font-size: 0.72rem;">Primary</label>
                                </div>
                                <span class="badge bg-secondary" style="font-size: 0.65rem;">Img #${index + 1}</span>
                            </div>
                            <div class="input-group input-group-sm mt-1">
                                <span class="input-group-text bg-dark text-secondary border-secondary px-2" style="font-size: 0.7rem;">Order</span>
                                <input type="number" name="image_sort_orders[${index}]" class="form-control form-control-sm bg-dark text-white border-secondary text-center" value="${index}" min="0">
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
</script>
@endpush
