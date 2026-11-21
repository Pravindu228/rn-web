@extends('layouts.admin')

@section('title', 'Personal Import Vehicles')
@section('page_title', 'Personal Vehicle Import Inventory')
@section('page_subtitle', 'Manage vehicles available for direct personal import orders from Japan & Europe')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 px-3 py-2 rounded-pill fw-semibold">
            <i class="bi bi-airplane-engines me-1"></i> {{ $vehicles->total() }} Listed Import Cars
        </span>
    </div>

    <a href="{{ route('admin.import-cars.create') }}" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Add Import Vehicle
    </a>
</div>

{{-- Filters --}}
<div class="admin-card p-3 mb-4">
    <form method="GET" action="{{ route('admin.import-cars.index') }}" class="row g-2 align-items-center">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control form-control-admin" 
                   placeholder="Search title, brand, or model..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-admin">
                <option value="">All Statuses</option>
                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                <option value="Hidden" {{ request('status') == 'Hidden' ? 'selected' : '' }}>Hidden</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-secondary w-100 rounded-pill">Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.import-cars.index') }}" class="btn btn-outline-secondary rounded-pill">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- Vehicles Table / Cards --}}
<div class="row g-4">
    @forelse($vehicles as $v)
        <div class="col-xl-4 col-md-6 col-12">
            <div class="admin-card h-100 d-flex flex-column overflow-hidden border border-secondary border-opacity-25 shadow-sm">
                <div class="position-relative" style="height: 220px; background: #000;">
                    <img src="{{ $v->featured_image_url }}" alt="{{ $v->title }}" class="w-100 h-100 object-fit-cover">
                    <div class="position-absolute top-0 start-0 m-2 d-flex gap-1">
                        <span class="badge bg-danger text-white rounded-pill px-2 py-1 fw-bold">{{ $v->year }}</span>
                        <span class="badge bg-dark bg-opacity-75 text-warning border border-warning border-opacity-50 rounded-pill px-2 py-1 fw-bold">
                            {{ $v->condition }}
                        </span>
                        @if($v->auction_grade)
                            <span class="badge bg-primary text-white rounded-pill px-2 py-1 fw-semibold">
                                Grade: {{ $v->auction_grade }}
                            </span>
                        @endif
                    </div>

                    <span class="position-absolute top-0 end-0 m-2 badge {{ $v->status == 'Active' ? 'bg-success' : 'bg-secondary' }} px-3 py-1 rounded-pill">
                        {{ $v->status }}
                    </span>

                    <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75 text-light px-2 py-1 rounded">
                        <i class="bi bi-images me-1"></i> {{ $v->images->count() }} photos
                    </span>
                </div>

                <div class="p-3 d-flex flex-column flex-grow-1">
                    <h5 class="text-white fw-bold mb-1">{{ $v->title }}</h5>
                    <div class="text-danger fw-bold fs-6 mb-2">
                        {{ $v->formatted_price }}
                    </div>

                    <div class="row g-2 text-secondary small mb-3">
                        <div class="col-6">
                            <i class="bi bi-speedometer2 text-danger me-1"></i> {{ $v->formatted_mileage }}
                        </div>
                        <div class="col-6">
                            <i class="bi bi-fuel-pump text-danger me-1"></i> {{ $v->fuel_type ?? 'Petrol' }}
                        </div>
                        <div class="col-6">
                            <i class="bi bi-gear-wide-connected text-danger me-1"></i> {{ $v->transmission ?? 'Automatic' }}
                        </div>
                        <div class="col-6">
                            <i class="bi bi-globe text-danger me-1"></i> {{ $v->country_source ?? 'Japan' }}
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-2 mt-auto border-top border-secondary border-opacity-25">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle rounded-pill" type="button" data-bs-toggle="dropdown">
                                {{ $v->status }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark">
                                <li>
                                    <form action="{{ route('admin.import-cars.status', $v->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Active">
                                        <button class="dropdown-item text-success" type="submit">Set Active</button>
                                    </form>
                                </li>
                                <li>
                                    <form action="{{ route('admin.import-cars.status', $v->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Closed">
                                        <button class="dropdown-item text-warning" type="submit">Set Closed</button>
                                    </form>
                                </li>
                                <li>
                                    <form action="{{ route('admin.import-cars.status', $v->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Hidden">
                                        <button class="dropdown-item text-muted" type="submit">Set Hidden</button>
                                    </form>
                                </li>
                            </ul>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.import-cars.edit', $v->id) }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.import-cars.destroy', $v->id) }}" method="POST"
                                  onsubmit="return confirm('Delete this personal import vehicle and its photos from Cloudinary?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-airplane-engines display-3 text-secondary mb-3 d-block"></i>
            <h4 class="text-white">No Personal Import Vehicles Listed</h4>
            <p class="text-secondary">Add vehicles available for direct personal permit or auction orders.</p>
            <a href="{{ route('admin.import-cars.create') }}" class="btn btn-danger rounded-pill px-4 mt-2">
                Add First Import Vehicle
            </a>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $vehicles->links() }}
</div>
@endsection
