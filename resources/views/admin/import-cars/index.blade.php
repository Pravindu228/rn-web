@extends('layouts.admin')

@section('title', 'Personal Import Vehicles')
@section('page_title', 'Personal Vehicle Import Inventory')
@section('page_subtitle', 'Manage vehicles available for direct personal import orders from Japan & Europe')

@section('content')
@php
    $tone = fn ($s) => ['Active' => 'success', 'Closed' => 'warning', 'Hidden' => 'muted'][$s] ?? 'muted';
@endphp

<div class="adm-page-head">
    <div>
        <span class="adm-page-head__eyebrow"><i class="bi bi-airplane-engines-fill"></i> Personal Imports</span>
        <h2 class="adm-page-head__title">Import Vehicle Listings</h2>
        <p class="adm-page-head__sub">Manage vehicles available for direct personal import orders from Japan &amp; Europe.</p>
    </div>
    <div class="adm-page-head__actions">
        <span class="adm-chip adm-chip--red"><i class="bi bi-airplane-engines"></i> <strong>{{ $vehicles->total() }}</strong> Listed Import Cars</span>
        <a href="{{ route('admin.import-cars.create') }}" class="btn btn-rn"><i class="bi bi-plus-lg"></i> Add Import Vehicle</a>
    </div>
</div>

{{-- Filters --}}
<div class="adm-card adm-card__body mb-4 py-3">
    <form method="GET" action="{{ route('admin.import-cars.index') }}" class="adm-toolbar" role="search">
        <div class="adm-search">
            <i class="bi bi-search"></i>
            <input type="text" name="search" class="form-control form-control-admin"
                   placeholder="Search title, brand, or model..." value="{{ request('search') }}" aria-label="Search import vehicles">
        </div>
        <select name="status" class="form-select form-select-admin" aria-label="Filter by status">
            <option value="">All Statuses</option>
            <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
            <option value="Hidden" {{ request('status') == 'Hidden' ? 'selected' : '' }}>Hidden</option>
        </select>
        <button type="submit" class="btn btn-rn"><i class="bi bi-funnel-fill"></i> Filter</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.import-cars.index') }}" class="btn btn-ghost"><i class="bi bi-x-lg"></i> Reset</a>
        @endif
    </form>
</div>

{{-- Vehicle cards --}}
<div class="row g-4">
    @forelse($vehicles as $v)
        <div class="col-xxl-3 col-xl-4 col-md-6 col-12">
            <article class="adm-gcard">
                <div class="adm-gcard__media">
                    <img src="{{ $v->featured_image_url }}" alt="{{ $v->title }}" loading="lazy">
                    <div class="adm-gcard__tl">
                        <span class="adm-badge adm-badge--red">{{ $v->year }}</span>
                        <span class="adm-badge adm-badge--gold">{{ $v->condition }}</span>
                        @if($v->auction_grade)
                            <span class="adm-badge">Grade: {{ $v->auction_grade }}</span>
                        @endif
                    </div>
                    <div class="adm-gcard__tr">
                        <span class="adm-pill adm-pill--{{ $tone($v->status) }}">{{ $v->status }}</span>
                    </div>
                    <div class="adm-gcard__br">
                        <span class="adm-badge"><i class="bi bi-images"></i> {{ $v->images->count() }} photos</span>
                    </div>
                </div>

                <div class="adm-gcard__body">
                    <h3 class="adm-gcard__title">{{ $v->title }}</h3>
                    <div class="adm-gcard__price">{{ $v->formatted_price }}</div>

                    <ul class="adm-specs">
                        <li><i class="bi bi-speedometer2"></i> {{ $v->formatted_mileage }}</li>
                        <li><i class="bi bi-fuel-pump"></i> {{ $v->fuel_type ?? 'Petrol' }}</li>
                        <li><i class="bi bi-gear-wide-connected"></i> {{ $v->transmission ?? 'Automatic' }}</li>
                        <li><i class="bi bi-globe"></i> {{ $v->country_source ?? 'Japan' }}</li>
                    </ul>

                    <div class="adm-gcard__foot">
                        <div class="dropdown">
                            <button class="btn btn-ghost btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="dropdown-dot" style="background: var(--rn-{{ $v->status === 'Active' ? 'success' : ($v->status === 'Closed' ? 'warning' : 'muted') }});"></span>
                                {{ $v->status }}
                            </button>
                            <ul class="dropdown-menu">
                                <li><h6 class="dropdown-header">Change status</h6></li>
                                <li>
                                    <form action="{{ route('admin.import-cars.status', $v->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Active">
                                        <button class="dropdown-item" type="submit"><span class="dropdown-dot" style="background: var(--rn-success)"></span> Set Active</button>
                                    </form>
                                </li>
                                <li>
                                    <form action="{{ route('admin.import-cars.status', $v->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Closed">
                                        <button class="dropdown-item" type="submit"><span class="dropdown-dot" style="background: var(--rn-warning)"></span> Set Closed</button>
                                    </form>
                                </li>
                                <li>
                                    <form action="{{ route('admin.import-cars.status', $v->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Hidden">
                                        <button class="dropdown-item" type="submit"><span class="dropdown-dot" style="background: var(--rn-muted)"></span> Set Hidden</button>
                                    </form>
                                </li>
                            </ul>
                        </div>

                        <div class="adm-actions">
                            <a href="{{ route('import-cars.show', $v->id) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-icon btn-sm" data-tip="View on website" aria-label="View on website">
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <a href="{{ route('admin.import-cars.edit', $v->id) }}" class="btn btn-ghost btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <button type="button" class="btn btn-outline-danger btn-icon btn-sm" data-tip="Delete" aria-label="Delete import vehicle"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteConfirmModal"
                                    data-delete-url="{{ route('admin.import-cars.destroy', $v->id) }}"
                                    data-vehicle-title="{{ $v->title }}"
                                    data-delete-heading="Delete Import Vehicle"
                                    data-delete-message="Delete this personal import vehicle and its photos from Cloudinary?">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="adm-card adm-empty">
                <div class="adm-empty__icon"><i class="bi bi-airplane-engines"></i></div>
                <h3 class="adm-empty__title">No Personal Import Vehicles Listed</h3>
                <p class="adm-empty__text">Add vehicles available for direct personal permit or auction orders.</p>
                <a href="{{ route('admin.import-cars.create') }}" class="btn btn-rn"><i class="bi bi-plus-lg"></i> Add First Import Vehicle</a>
            </div>
        </div>
    @endforelse
</div>

@if($vehicles->hasPages())
    <div class="mt-4 adm-pager">
        {{ $vehicles->links() }}
    </div>
@endif
@endsection
