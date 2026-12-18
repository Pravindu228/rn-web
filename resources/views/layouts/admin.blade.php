<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#060709">
    <title>@yield('title', 'Admin Dashboard') | RN Enterprises PVT LTD</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brands/RN ENTERPRISES.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Admin styles (Bootstrap + tokens + admin theme) and app JS (imports Bootstrap JS) --}}
    @vite(['resources/css/admin.css', 'resources/js/app.js'])

    @stack('admin_styles')
</head>
<body class="adm-body">
    <a href="#adminContent" class="visually-hidden-focusable">Skip to content</a>

    @php
        $adminUser = auth()->user();
        $adminName = $adminUser->name ?? 'Administrator';
        $adminInitial = strtoupper(substr($adminName, 0, 1));

        $section = match (true) {
            request()->routeIs('admin.cars.*') => ['Showroom Cars', route('admin.cars.index')],
            request()->routeIs('admin.import-cars.*') => ['Personal Imports', route('admin.import-cars.index')],
            request()->routeIs('admin.tax-rates.*') => ['Tax Rates', route('admin.tax-rates.index')],
            request()->routeIs('admin.happy-customers.*') => ['Happy Customers', route('admin.happy-customers.index')],
            default => null,
        };
    @endphp

    <!-- Sidebar -->
    <aside class="adm-sidebar" id="adminSidebar" aria-label="Admin navigation">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.dashboard') }}" class="adm-brand">
                <img src="{{ asset('images/brands/RN ENTERPRISES.png') }}" alt="" class="adm-brand__logo" width="46" height="46">
                <span>
                    <span class="adm-brand__name">RN <span>ENTERPRISES</span></span>
                    <span class="adm-brand__tag">Management Portal</span>
                </span>
            </a>
            <button type="button" class="btn btn-ghost btn-icon btn-sm adm-sidebar__close me-3" id="sidebarClose" aria-label="Close menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="adm-nav">
            <span class="adm-nav__label">Overview</span>
            <a href="{{ route('admin.dashboard') }}" class="adm-nav__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <span class="adm-nav__label">Showroom</span>
            <a href="{{ route('admin.cars.index') }}" class="adm-nav__link {{ request()->routeIs('admin.cars.index', 'admin.cars.edit') ? 'is-active' : '' }}">
                <i class="bi bi-car-front-fill"></i> All Showroom Cars
            </a>
            <a href="{{ route('admin.cars.create') }}" class="adm-nav__link {{ request()->routeIs('admin.cars.create') ? 'is-active' : '' }}">
                <i class="bi bi-plus-circle-fill"></i> Add Showroom Car
            </a>

            <span class="adm-nav__label">Personal Imports</span>
            <a href="{{ route('admin.import-cars.index') }}" class="adm-nav__link {{ request()->routeIs('admin.import-cars.index', 'admin.import-cars.edit') ? 'is-active' : '' }}">
                <i class="bi bi-airplane-engines-fill"></i> Import Vehicles
            </a>
            <a href="{{ route('admin.import-cars.create') }}" class="adm-nav__link {{ request()->routeIs('admin.import-cars.create') ? 'is-active' : '' }}">
                <i class="bi bi-plus-square-fill"></i> Add Import Vehicle
            </a>

            <span class="adm-nav__label">Tools &amp; Content</span>
            <a href="{{ route('admin.tax-rates.index') }}" class="adm-nav__link {{ request()->routeIs('admin.tax-rates.*') ? 'is-active' : '' }}">
                <i class="bi bi-calculator-fill"></i> Tax Rates
            </a>
            <a href="{{ route('admin.happy-customers.index') }}" class="adm-nav__link {{ request()->routeIs('admin.happy-customers.*') ? 'is-active' : '' }}">
                <i class="bi bi-emoji-smile-fill"></i> Happy Customers
            </a>

            <span class="adm-nav__label">Quick Links</span>
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="adm-nav__link">
                <i class="bi bi-globe2"></i> View Public Website
                <i class="bi bi-box-arrow-up-right adm-nav__ext" aria-hidden="true"></i>
            </a>
        </nav>

        <div class="adm-sidebar__foot">
            <div class="adm-profile mb-2">
                <div class="adm-avatar">{{ $adminInitial }}</div>
                <div class="overflow-hidden">
                    <div class="adm-profile__name text-truncate">{{ $adminName }}</div>
                    <div class="adm-profile__mail text-truncate">{{ $adminUser->email ?? '' }}</div>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                    <i class="bi bi-box-arrow-right"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>
    <div class="adm-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

    <!-- Main -->
    <div class="adm-main">
        <header class="adm-topbar">
            <button class="btn btn-ghost btn-icon adm-burger" type="button" id="sidebarToggle" aria-label="Open menu" aria-controls="adminSidebar" aria-expanded="false">
                <i class="bi bi-list fs-5"></i>
            </button>

            <div class="adm-topbar__titles">
                <ol class="adm-crumbs" aria-label="Breadcrumb">
                    <li><a href="{{ route('admin.dashboard') }}"><i class="bi bi-house-door-fill" style="font-size:.75rem"></i> Admin</a></li>
                    @if($section)
                        <li><i class="bi bi-chevron-right"></i></li>
                        <li><a href="{{ $section[1] }}">{{ $section[0] }}</a></li>
                    @endif
                    @hasSection('page_subtitle')
                        <li class="d-none d-xl-flex"><i class="bi bi-chevron-right"></i></li>
                        <li class="d-none d-xl-block text-truncate" style="max-width: 420px;">@yield('page_subtitle')</li>
                    @endif
                </ol>
                <h1 class="adm-topbar__title">
                    @hasSection('page_title')
                        @yield('page_title')
                    @else
                        @yield('title', 'Dashboard')
                    @endif
                </h1>
            </div>

            <div class="adm-topbar__actions">
                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm adm-hide-xs d-none d-md-inline-flex">
                    <i class="bi bi-globe2"></i> View website
                </a>
                <a href="{{ route('admin.cars.create') }}" class="btn btn-rn btn-sm" aria-label="Add vehicle">
                    <i class="bi bi-plus-lg"></i><span class="d-none d-sm-inline">Add Vehicle</span>
                </a>

                <div class="dropdown">
                    <button class="adm-user-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                        <span class="adm-avatar adm-avatar--sm">{{ $adminInitial }}</span>
                        <span class="d-none d-lg-inline text-truncate" style="max-width: 140px;">{{ $adminUser->name ?? 'Admin' }}</span>
                        <i class="bi bi-chevron-down d-none d-sm-inline"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end mt-2" style="min-width: 240px;">
                        <li><h6 class="dropdown-header text-truncate">{{ $adminUser->email ?? '' }}</h6></li>
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-1x2"></i>Dashboard</a></li>
                        <li><a class="dropdown-item" href="{{ url('/') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i>Visit Website</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="adm-content" id="adminContent">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert adm-alert adm-alert--success alert-dismissible fade show" role="alert">
                    <span class="adm-alert__icon"><i class="bi bi-check-lg"></i></span>
                    <div class="pt-1">{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert adm-alert adm-alert--danger alert-dismissible fade show" role="alert">
                    <span class="adm-alert__icon"><i class="bi bi-exclamation-triangle-fill"></i></span>
                    <div class="pt-1">{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert adm-alert adm-alert--danger alert-dismissible fade show" role="alert">
                    <span class="adm-alert__icon"><i class="bi bi-x-octagon-fill"></i></span>
                    <div class="pt-1">
                        <strong>Please check the form errors below:</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="adm-footer">
            <span>&copy; {{ date('Y') }} RN Enterprises PVT LTD</span>
            <span>Vehicle Inventory &amp; Admin Management System</span>
        </footer>
    </div>

    <!-- Global Delete Confirmation Modal.
         Trigger with: data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
         data-delete-url="..." data-vehicle-title="..."
         optional: data-delete-heading, data-delete-message, data-delete-confirm -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-4 pt-5 text-center">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="adm-modal-icon"><i class="bi bi-trash3-fill"></i></div>
                    <h2 class="h5 fw-bold mb-2" id="deleteModalLabel">Confirm Vehicle Deletion</h2>
                    <p class="text-secondary mb-2" id="deleteModalMessage">Are you sure you want to delete this vehicle?</p>
                    <p class="fw-semibold mb-3" style="color: var(--rn-gold);" id="deleteVehicleTitle"></p>
                    <div class="adm-info text-start" style="background: rgba(229,9,20,.06); border-color: var(--rn-red-line);">
                        <i class="bi bi-info-circle-fill" style="color: var(--rn-red-400);"></i>
                        <span id="deleteModalNote">This will permanently remove the record and all associated Cloudinary images. This action cannot be undone.</span>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2">
                    <button type="button" class="btn btn-ghost flex-fill" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteVehicleForm" method="POST" action="" class="flex-fill m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" id="deleteModalConfirm">Yes, Delete Vehicle</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            // ---- Sidebar (off-canvas on mobile) ----
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.getElementById('sidebarToggle');
            const closeBtn = document.getElementById('sidebarClose');
            const backdrop = document.getElementById('sidebarBackdrop');

            const setSidebar = (open) => {
                if (!sidebar) return;
                sidebar.classList.toggle('show', open);
                if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                document.body.style.overflow = open ? 'hidden' : '';
            };

            if (toggle) toggle.addEventListener('click', () => setSidebar(!sidebar.classList.contains('show')));
            if (closeBtn) closeBtn.addEventListener('click', () => setSidebar(false));
            if (backdrop) backdrop.addEventListener('click', () => setSidebar(false));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && sidebar && sidebar.classList.contains('show')) setSidebar(false);
            });
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 992 && sidebar && sidebar.classList.contains('show')) setSidebar(false);
            });

            // ---- Global delete modal ----
            const deleteConfirmModal = document.getElementById('deleteConfirmModal');
            if (deleteConfirmModal) {
                const defaults = {
                    heading: 'Confirm Vehicle Deletion',
                    message: 'Are you sure you want to delete this vehicle?',
                    note: 'This will permanently remove the record and all associated Cloudinary images. This action cannot be undone.',
                    confirm: 'Yes, Delete Vehicle',
                };
                deleteConfirmModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    if (!button) return;
                    const d = button.dataset;

                    const form = document.getElementById('deleteVehicleForm');
                    if (form) form.action = d.deleteUrl || '';

                    document.getElementById('deleteVehicleTitle').textContent = d.vehicleTitle || '';
                    document.getElementById('deleteModalLabel').textContent = d.deleteHeading || defaults.heading;
                    document.getElementById('deleteModalMessage').textContent = d.deleteMessage || defaults.message;
                    document.getElementById('deleteModalNote').textContent = d.deleteNote || defaults.note;
                    document.getElementById('deleteModalConfirm').textContent = d.deleteConfirm || defaults.confirm;
                });
                const deleteForm = document.getElementById('deleteVehicleForm');
                if (deleteForm) {
                    deleteForm.addEventListener('submit', function () {
                        const btn = document.getElementById('deleteModalConfirm');
                        if (btn) {
                            btn.disabled = true;
                            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Deleting...';
                        }
                    });
                }
            }

            // ---- Drag & drop zones (the real file input covers the zone) ----
            document.querySelectorAll('[data-dropzone]').forEach((zone) => {
                const input = zone.querySelector('input[type="file"]');
                const out = zone.querySelector('[data-dropzone-files]');
                if (!input) return;

                ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.add('is-dragover')));
                ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.remove('is-dragover')));

                input.addEventListener('change', () => {
                    if (!out) return;
                    const n = input.files ? input.files.length : 0;
                    out.textContent = n === 0 ? '' : (n === 1 ? input.files[0].name : n + ' files selected');
                });
            });

            // ---- Status pill selects: keep colour in sync ----
            document.querySelectorAll('.adm-status-select').forEach((sel) => {
                sel.addEventListener('change', () => { sel.dataset.status = sel.value; });
            });
        })();
    </script>

    @stack('admin_scripts')
    @stack('scripts')
</body>
</html>
