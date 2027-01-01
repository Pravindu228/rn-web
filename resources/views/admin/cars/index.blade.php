@extends('layouts.admin')

@section('title', 'Manage Vehicles')
@section('page_title', 'All Vehicle Inventory')

@section('content')

<div class="adm-page-head">
    <div>
        <span class="adm-page-head__eyebrow"><i class="bi bi-car-front-fill"></i> Showroom</span>
        <h2 class="adm-page-head__title">Vehicle Inventory</h2>
        <p class="adm-page-head__sub">Every showroom car, its price, photos and publication status. Change status inline &mdash; it saves instantly.</p>
    </div>
    <div class="adm-page-head__actions">
        <span class="adm-chip adm-chip--red"><i class="bi bi-collection-fill"></i> <strong>{{ $vehicles->total() }}</strong> records</span>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-rn"><i class="bi bi-plus-lg"></i> Add New Vehicle</a>
    </div>
</div>

<div class="adm-card overflow-hidden">
    {{-- Filter Toolbar --}}
    <div class="adm-card__head">
        <form method="GET" action="{{ route('admin.cars.index') }}" class="adm-toolbar w-100" role="search">
            <div class="adm-search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" class="form-control" placeholder="Search by title, brand, or model..." value="{{ request('search') }}" aria-label="Search vehicles">
            </div>

            <select name="brand" class="form-select" aria-label="Filter by brand" onchange="this.form.submit()">
                <option value="">All Brands</option>
                @foreach($brands as $b)
                    <option value="{{ $b }}" {{ request('brand') === $b ? 'selected' : '' }}>{{ $b }}</option>
                @endforeach
            </select>

            <select name="status" class="form-select" aria-label="Filter by status" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active (Public)</option>
                <option value="Sold" {{ request('status') === 'Sold' ? 'selected' : '' }}>Sold</option>
                <option value="Hidden" {{ request('status') === 'Hidden' ? 'selected' : '' }}>Hidden</option>
            </select>

            @if(request()->hasAny(['search', 'brand', 'status']))
                <a href="{{ route('admin.cars.index') }}" class="btn btn-ghost"><i class="bi bi-x-lg"></i> Reset</a>
            @endif
            <button type="submit" class="btn btn-rn"><i class="bi bi-funnel-fill"></i> Filter</button>
        </form>
    </div>

    {{-- Vehicle List Table --}}
    <div class="table-responsive">
        <table class="table adm-table adm-table--stack align-middle">
            <thead>
                <tr>
                    <th>Vehicle Details</th>
                    <th class="d-none d-xxl-table-cell">Brand &amp; Model</th>
                    <th>Price (LKR)</th>
                    <th class="d-none d-xxl-table-cell">Images</th>
                    <th>Status</th>
                    <th class="d-none d-xxl-table-cell">Date Added</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $car)
                    @include('admin.partials.vehicle-row', ['car' => $car, 'showImages' => true])
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="adm-empty">
                                <div class="adm-empty__icon"><i class="bi bi-car-front"></i></div>
                                <h3 class="adm-empty__title">No vehicles found</h3>
                                <p class="adm-empty__text">Nothing matches these filters yet. Add a vehicle to start building your showroom.</p>
                                <a href="{{ route('admin.cars.create') }}" class="btn btn-rn"><i class="bi bi-plus-lg"></i> Add Vehicle Now</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($vehicles->hasPages())
        <div class="adm-card__foot adm-pager">
            {{ $vehicles->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

@endsection
