@extends('layouts.admin')

@section('title', 'Happy Customers')
@section('page_title', 'Happy Customers Showcase')
@section('page_subtitle', 'Manage customer handover photos and delivery reviews shown on the homepage slider and full gallery')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50 px-3 py-2 rounded-pill fw-semibold">
            <i class="bi bi-people-fill me-1"></i> {{ $customers->total() }} Total Customers
        </span>
    </div>

    <a href="{{ route('admin.happy-customers.create') }}" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Add Happy Customer
    </a>
</div>

{{-- Search Card --}}
<div class="admin-card p-3 mb-4">
    <form method="GET" action="{{ route('admin.happy-customers.index') }}" class="row g-2 align-items-center">
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-dark border-secondary border-opacity-50 text-secondary">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" class="form-control form-control-admin" 
                       placeholder="Search by customer name, vehicle or story..." 
                       value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-secondary w-100 rounded-pill">Search</button>
            @if(request()->filled('search'))
                <a href="{{ route('admin.happy-customers.index') }}" class="btn btn-outline-secondary rounded-pill">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- Cards Grid --}}
<div class="row g-4">
    @forelse($customers as $c)
        <div class="col-xl-3 col-lg-4 col-md-6 col-12">
            <div class="admin-card h-100 d-flex flex-column overflow-hidden border border-secondary border-opacity-25 shadow-sm">
                <div class="position-relative" style="height: 220px; background: #000;">
                    <img src="{{ $c->image_url }}" alt="{{ $c->name }}" 
                         class="w-100 h-100 object-fit-cover" 
                         onerror="this.src='https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=800&q=80'">

                    <span class="position-absolute top-0 end-0 m-2 badge {{ $c->is_active ? 'bg-success' : 'bg-secondary' }} px-3 py-1 rounded-pill">
                        {{ $c->is_active ? 'Active' : 'Hidden' }}
                    </span>
                </div>

                <div class="p-3 d-flex flex-column flex-grow-1">
                    <h5 class="text-white fw-bold mb-1">{{ $c->name }}</h5>
                    @if($c->vehicle_name)
                        <div class="text-danger small fw-semibold mb-2">
                            <i class="bi bi-car-front-fill me-1"></i> {{ $c->vehicle_name }}
                        </div>
                    @endif

                    @if($c->story)
                        <p class="text-secondary small flex-grow-1 mb-3" style="line-height: 1.5;">
                            {{ Str::limit($c->story, 90) }}
                        </p>
                    @else
                        <div class="flex-grow-1"></div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-25">
                        <form action="{{ route('admin.happy-customers.toggle', $c->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $c->is_active ? 'btn-outline-warning' : 'btn-outline-success' }} rounded-pill px-2 py-0" title="Toggle visibility">
                                <small>{{ $c->is_active ? 'Hide' : 'Show' }}</small>
                            </button>
                        </form>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.happy-customers.edit', $c->id) }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form action="{{ route('admin.happy-customers.destroy', $c->id) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this customer record and its Cloudinary photo?');">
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
            <i class="bi bi-emoji-smile display-3 text-secondary mb-3 d-block"></i>
            <h4 class="text-white">No Happy Customers Found</h4>
            <p class="text-secondary">Start showcasing vehicle delivery handover photos by clicking "Add Happy Customer".</p>
            <a href="{{ route('admin.happy-customers.create') }}" class="btn btn-danger rounded-pill px-4 mt-2">
                Add First Customer
            </a>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $customers->links() }}
</div>
@endsection
