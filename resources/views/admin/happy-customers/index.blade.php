@extends('layouts.admin')

@section('title', 'Happy Customers')
@section('page_title', 'Happy Customers Showcase')
@section('page_subtitle', 'Manage customer handover photos and delivery reviews shown on the homepage slider and full gallery')

@section('content')
<div class="adm-page-head">
    <div>
        <span class="adm-page-head__eyebrow"><i class="bi bi-emoji-smile-fill"></i> Customers</span>
        <h2 class="adm-page-head__title">Happy Customers</h2>
        <p class="adm-page-head__sub">Manage customer handover photos and delivery reviews shown on the homepage slider and full gallery.</p>
    </div>
    <div class="adm-page-head__actions">
        <span class="adm-chip adm-chip--red"><i class="bi bi-people-fill"></i> <strong>{{ $customers->total() }}</strong> Total Customers</span>
        <a href="{{ route('admin.happy-customers.create') }}" class="btn btn-rn"><i class="bi bi-plus-lg"></i> Add Happy Customer</a>
    </div>
</div>

{{-- Search Card --}}
<div class="adm-card adm-card__body mb-4 py-3">
    <form method="GET" action="{{ route('admin.happy-customers.index') }}" class="adm-toolbar" role="search">
        <div class="adm-search">
            <i class="bi bi-search"></i>
            <input type="text" name="search" class="form-control form-control-admin"
                   placeholder="Search by customer name, vehicle or story..."
                   value="{{ request('search') }}" aria-label="Search customers">
        </div>
        <button type="submit" class="btn btn-rn"><i class="bi bi-search"></i> Search</button>
        @if(request()->filled('search'))
            <a href="{{ route('admin.happy-customers.index') }}" class="btn btn-ghost"><i class="bi bi-x-lg"></i> Reset</a>
        @endif
    </form>
</div>

{{-- Cards Grid --}}
<div class="row g-4">
    @forelse($customers as $c)
        <div class="col-xxl-3 col-lg-4 col-md-6 col-12">
            <article class="adm-gcard">
                <div class="adm-gcard__media">
                    <img src="{{ $c->image_url }}" alt="{{ $c->name }}" loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=800&q=80'">
                    <div class="adm-gcard__tr">
                        <span class="adm-pill adm-pill--{{ $c->is_active ? 'success' : 'muted' }}">{{ $c->is_active ? 'Active' : 'Hidden' }}</span>
                    </div>
                    @if(isset($c->sort_order))
                        <div class="adm-gcard__br">
                            <span class="adm-badge"><i class="bi bi-sort-numeric-down"></i> {{ $c->sort_order }}</span>
                        </div>
                    @endif
                </div>

                <div class="adm-gcard__body">
                    <h3 class="adm-gcard__title">{{ $c->name ?: 'Valued Customer' }}</h3>
                    @if($c->vehicle_name)
                        <div class="small fw-semibold text-danger mb-1">
                            <i class="bi bi-car-front-fill me-1"></i> {{ $c->vehicle_name }}
                        </div>
                    @endif

                    @if($c->story)
                        <p class="adm-quote flex-grow-1">{{ Str::limit($c->story, 90) }}</p>
                    @else
                        <div class="flex-grow-1"></div>
                    @endif

                    <div class="adm-gcard__foot">
                        <form action="{{ route('admin.happy-customers.toggle', $c->id) }}" method="POST" class="d-inline m-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $c->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}" title="Toggle visibility">
                                <i class="bi {{ $c->is_active ? 'bi-eye-slash' : 'bi-eye' }}"></i> {{ $c->is_active ? 'Hide' : 'Show' }}
                            </button>
                        </form>

                        <div class="adm-actions">
                            <a href="{{ route('admin.happy-customers.edit', $c->id) }}" class="btn btn-ghost btn-icon btn-sm" data-tip="Edit" aria-label="Edit customer">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button type="button" class="btn btn-outline-danger btn-icon btn-sm" data-tip="Delete" aria-label="Delete customer"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteConfirmModal"
                                    data-delete-url="{{ route('admin.happy-customers.destroy', $c->id) }}"
                                    data-vehicle-title="{{ $c->name }}{{ $c->vehicle_name ? ' – ' . $c->vehicle_name : '' }}"
                                    data-delete-heading="Delete Happy Customer"
                                    data-delete-message="Are you sure you want to delete this customer record and its Cloudinary photo?"
                                    data-delete-confirm="Yes, Delete">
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
                <div class="adm-empty__icon"><i class="bi bi-emoji-smile"></i></div>
                <h3 class="adm-empty__title">No Happy Customers Found</h3>
                <p class="adm-empty__text">Start showcasing vehicle delivery handover photos by clicking "Add Happy Customer".</p>
                <a href="{{ route('admin.happy-customers.create') }}" class="btn btn-rn"><i class="bi bi-plus-lg"></i> Add First Customer</a>
            </div>
        </div>
    @endforelse
</div>

@if($customers->hasPages())
    <div class="mt-4 adm-pager">
        {{ $customers->links() }}
    </div>
@endif
@endsection
