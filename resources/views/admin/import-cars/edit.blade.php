@extends('layouts.admin')

@section('title', 'Edit Personal Import Vehicle')
@section('page_title', 'Edit Personal Import Vehicle')
@section('page_subtitle', 'Update specifications, pricing, and gallery photos for: ' . $vehicle->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="admin-card p-4 p-md-5">
            <form action="{{ route('admin.import-cars.update', $vehicle->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    {{-- Title --}}
                    <div class="col-md-12">
                        <label class="form-label text-white fw-semibold">Listing Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-admin @error('title') is-invalid @enderror" 
                               value="{{ old('title', $vehicle->title) }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Brand --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">Brand / Make <span class="text-danger">*</span></label>
                        <input type="text" name="brand" class="form-control form-control-admin @error('brand') is-invalid @enderror" 
                               value="{{ old('brand', $vehicle->brand) }}" required>
                        @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Model --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">Model <span class="text-danger">*</span></label>
                        <input type="text" name="model" class="form-control form-control-admin @error('model') is-invalid @enderror" 
                               value="{{ old('model', $vehicle->model) }}" required>
                        @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Year (HIGHLIGHTED) --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">
                            Manufacture Year <span class="text-danger">*</span>
                            <span class="badge bg-danger ms-1">Highlight</span>
                        </label>
                        <input type="number" name="year" class="form-control form-control-admin @error('year') is-invalid @enderror" 
                               value="{{ old('year', $vehicle->year) }}" required min="2000" max="{{ date('Y') + 2 }}">
                        @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Condition (HIGHLIGHTED) --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">
                            Condition <span class="text-danger">*</span>
                            <span class="badge bg-danger ms-1">Highlight</span>
                        </label>
                        <select name="condition" class="form-select form-select-admin @error('condition') is-invalid @enderror" required>
                            <option value="Brand New" {{ old('condition', $vehicle->condition) == 'Brand New' ? 'selected' : '' }}>Brand New</option>
                            <option value="Reconditioned" {{ old('condition', $vehicle->condition) == 'Reconditioned' ? 'selected' : '' }}>Reconditioned</option>
                        </select>
                        @error('condition')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Auction Grade --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">Auction Grade</label>
                        <input type="text" name="auction_grade" class="form-control form-control-admin @error('auction_grade') is-invalid @enderror" 
                               value="{{ old('auction_grade', $vehicle->auction_grade) }}">
                        @error('auction_grade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Mileage --}}
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label text-white fw-semibold">Mileage (KM)</label>
                        <input type="number" name="mileage" class="form-control form-control-admin @error('mileage') is-invalid @enderror" 
                               value="{{ old('mileage', $vehicle->mileage) }}" min="0">
                        @error('mileage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Price (LKR) --}}
                    <div class="col-md-6 col-sm-12">
                        <label class="form-label text-white fw-semibold">Base Price (LKR)</label>
                        <input type="number" step="1000" name="price" class="form-control form-control-admin @error('price') is-invalid @enderror" 
                               value="{{ old('price', $vehicle->price) }}">
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_upwards_price" value="1" id="isUpwardsPrice" {{ old('is_upwards_price', $vehicle->is_upwards_price) ? 'checked' : '' }}>
                            <label class="form-check-label text-white small" for="isUpwardsPrice">
                                Append <strong class="text-danger">"Upwards"</strong> to price (e.g. "Rs. 18,500,000 Upwards")
                            </label>
                        </div>
                    </div>

                    {{-- Price Custom Text Override --}}
                    <div class="col-md-6 col-sm-12">
                        <label class="form-label text-white fw-semibold">Custom Price Display Text (Optional)</label>
                        <input type="text" name="price_display_text" class="form-control form-control-admin" 
                               placeholder="e.g. Rs. 24.5M Upwards" value="{{ old('price_display_text', $vehicle->price_display_text) }}">
                    </div>

                    {{-- Existing Photos Manager --}}
                    <div class="col-12">
                        <label class="form-label text-white fw-semibold mb-2">Existing Photos & Order</label>
                        <p class="text-secondary small mb-2">Set custom sort numbers (0, 1, 2...) to arrange photo order. Select radio to set primary image.</p>
                        <div class="row g-3">
                            @foreach($vehicle->images as $img)
                                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                    <div class="p-2 border rounded bg-black {{ $img->is_primary ? 'border-danger border-2' : 'border-secondary' }}">
                                        <div class="rounded overflow-hidden position-relative mb-2" style="height: 100px; background: #1a1a1a;">
                                            <img src="{{ $img->image_url }}" class="w-100 h-100 object-fit-cover">
                                            @if($img->is_primary)
                                                <span class="position-absolute top-0 start-0 badge bg-danger m-1" style="font-size: 0.65rem;">Primary</span>
                                            @endif
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="primary_image_id" value="{{ $img->id }}" {{ $img->is_primary ? 'checked' : '' }} id="existing_p_{{ $img->id }}">
                                                <label class="form-check-label text-white small" for="existing_p_{{ $img->id }}" style="font-size: 0.7rem;">Primary</label>
                                            </div>
                                            @if($vehicle->images->count() > 1)
                                                <button type="submit" form="delImgForm_{{ $img->id }}" class="btn btn-link text-danger p-0" title="Delete Photo">
                                                    <i class="bi bi-x-circle-fill"></i>
                                                </button>
                                            @endif
                                        </div>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-dark text-secondary border-secondary px-2" style="font-size: 0.7rem;">Order</span>
                                            <input type="number" name="existing_sort_orders[{{ $img->id }}]" class="form-control form-control-sm bg-dark text-white border-secondary text-center" value="{{ $img->sort_order }}" min="0">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Upload Additional Photos --}}
                    <div class="col-12">
                        <label class="form-label text-white fw-semibold">Upload Additional Photos</label>
                        <input type="file" name="images[]" multiple class="form-control form-control-admin" 
                               accept="image/jpeg,image/png,image/jpg,image/webp"
                               onchange="previewAdditionalImages(this)">
                        <small class="text-secondary">Upload new images to append to the gallery. Uploaded to Cloudinary.</small>

                        {{-- Additional Previews --}}
                        <div id="additionalPreviewsContainer" class="row g-3 mt-2 d-none"></div>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label class="form-label text-white fw-semibold">Vehicle Description & Auction Notes</label>
                        <textarea name="description" rows="3" class="form-control form-control-admin">{{ old('description', $vehicle->description) }}</textarea>
                    </div>

                    {{-- Sort Order & Status --}}
                    <div class="col-md-6 col-sm-6">
                        <label class="form-label text-white fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control form-control-admin" value="{{ old('sort_order', $vehicle->sort_order) }}" min="0">
                    </div>

                    <div class="col-md-6 col-sm-6">
                        <label class="form-label text-white fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select form-select-admin" required>
                            <option value="Active" {{ old('status', $vehicle->status) == 'Active' ? 'selected' : '' }}>Active (Show on Public Site)</option>
                            <option value="Closed" {{ old('status', $vehicle->status) == 'Closed' ? 'selected' : '' }}>Closed</option>
                            <option value="Hidden" {{ old('status', $vehicle->status) == 'Hidden' ? 'selected' : '' }}>Hidden</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-4 mt-4 border-top border-secondary border-opacity-25">
                    <a href="{{ route('admin.import-cars.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Update Import Vehicle
                    </button>
                </div>
            </form>

            {{-- Hidden delete forms for individual images --}}
            @foreach($vehicle->images as $img)
                @if($vehicle->images->count() > 1)
                    <form id="delImgForm_{{ $img->id }}" action="{{ route('admin.import-cars.images.destroy', [$vehicle->id, $img->id]) }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            @endforeach
        </div>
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
                    col.className = 'col-6 col-sm-4 col-md-3 position-relative';
                    col.innerHTML = `
                        <div class="p-2 border border-secondary rounded bg-black">
                            <div class="rounded overflow-hidden mb-2" style="height: 100px; background: #1a1a1a;">
                                <img src="${e.target.result}" class="w-100 h-100 object-fit-cover">
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="badge bg-secondary" style="font-size: 0.65rem;">New #${index + 1}</span>
                            </div>
                            <div class="input-group input-group-sm mt-1">
                                <span class="input-group-text bg-dark text-secondary border-secondary px-2" style="font-size: 0.7rem;">Order</span>
                                <input type="number" name="image_sort_orders[${index}]" class="form-control form-control-sm bg-dark text-white border-secondary text-center" value="${startIndex + index}" min="0">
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
