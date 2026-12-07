<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin Dashboard') | RN Enterprises PVT LTD</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap 5 CSS via CDN & App CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --admin-bg: #0b0e14;
            --admin-sidebar: #12161f;
            --admin-card: #181d28;
            --admin-border: #232936;
            --admin-red: #e50914;
            --admin-text: #f0f3f8;
            --admin-text-muted: #8b949e;
        }

        body.admin-body {
            background-color: var(--admin-bg);
            color: var(--admin-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 260px;
            background-color: var(--admin-sidebar);
            border-right: 1px solid var(--admin-border);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .admin-main {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .admin-header {
            background-color: rgba(18, 22, 31, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--admin-border);
            position: sticky;
            top: 0;
            z-index: 1020;
            padding: 0.9rem 1.75rem;
        }

        .admin-brand {
            padding: 1.5rem 1.25rem 1.25rem;
            border-bottom: 1px solid var(--admin-border);
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #ffffff;
            text-decoration: none;
            display: block;
        }

        .admin-nav {
            padding: 1rem 0.75rem;
            flex: 1;
        }

        .admin-nav-item {
            display: flex;
            align-items: center;
            padding: 0.65rem 0.9rem;
            color: var(--admin-text-muted);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 0.35rem;
            font-weight: 500;
            font-size: 0.92rem;
            transition: all 0.2s ease;
        }

        .admin-nav-item i {
            font-size: 1.15rem;
            margin-right: 0.75rem;
            color: var(--admin-text-muted);
            transition: color 0.2s ease;
        }

        .admin-nav-item:hover {
            color: #ffffff;
            background-color: rgba(229, 9, 20, 0.1);
        }

        .admin-nav-item:hover i {
            color: var(--admin-red);
        }

        .admin-nav-item.active {
            color: #ffffff;
            background-color: var(--admin-red);
            font-weight: 600;
        }

        .admin-nav-item.active i {
            color: #ffffff;
        }

        .admin-card {
            background-color: var(--admin-card);
            border: 1px solid var(--admin-border);
            border-radius: 12px;
        }

        .stat-card {
            background-color: var(--admin-card);
            border: 1px solid var(--admin-border);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            border-color: rgba(229, 9, 20, 0.5);
        }

        .admin-table {
            color: var(--admin-text);
        }

        .admin-table thead th {
            background-color: #11151f;
            color: var(--admin-text-muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--admin-border);
            padding: 0.85rem 1rem;
        }

        .admin-table tbody td {
            background-color: transparent;
            border-bottom: 1px solid var(--admin-border);
            padding: 0.9rem 1rem;
            vertical-align: middle;
            color: var(--admin-text);
        }

        .admin-table tbody tr:hover td {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .form-control-admin,
        .form-select-admin {
            background-color: #121620 !important;
            border: 1px solid var(--admin-border) !important;
            color: #ffffff !important;
            border-radius: 8px;
            padding: 0.65rem 0.9rem;
        }

        .form-control-admin:focus,
        .form-select-admin:focus {
            border-color: var(--admin-red) !important;
            box-shadow: 0 0 0 2px rgba(229, 9, 20, 0.25) !important;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-main {
                margin-left: 0;
            }
        }
    </style>
    @stack('admin_styles')
</head>
<body class="admin-body">

    <!-- Admin Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="text-white">RN</span> <span class="text-danger">ENTERPRISES</span>
            <div class="small fw-normal text-muted" style="font-size: 0.72rem; letter-spacing: 1px;">MANAGEMENT PORTAL</div>
        </a>

        <div class="admin-nav">
            <div class="text-muted small text-uppercase px-3 mb-2" style="font-size: 0.7rem; letter-spacing: 0.8px;">Core</div>

            <a href="{{ route('admin.dashboard') }}" class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="text-muted small text-uppercase px-3 mt-3 mb-2" style="font-size: 0.7rem; letter-spacing: 0.8px;">Vehicles</div>

            <a href="{{ route('admin.cars.index') }}" class="admin-nav-item {{ request()->routeIs('admin.cars.index') ? 'active' : '' }}">
                <i class="bi bi-car-front-fill"></i> All Showroom Cars
            </a>

            <a href="{{ route('admin.cars.create') }}" class="admin-nav-item {{ request()->routeIs('admin.cars.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle-fill"></i> Add Showroom Car
            </a>

            <div class="text-muted small text-uppercase px-3 mt-3 mb-2" style="font-size: 0.7rem; letter-spacing: 0.8px;">Personal Imports</div>

            <a href="{{ route('admin.import-cars.index') }}" class="admin-nav-item {{ request()->routeIs('admin.import-cars.index') ? 'active' : '' }}">
                <i class="bi bi-airplane-engines-fill"></i> Import Vehicles
            </a>

            <a href="{{ route('admin.import-cars.create') }}" class="admin-nav-item {{ request()->routeIs('admin.import-cars.create') ? 'active' : '' }}">
                <i class="bi bi-plus-square-fill"></i> Add Import Vehicle
            </a>

            <div class="text-muted small text-uppercase px-3 mt-3 mb-2" style="font-size: 0.7rem; letter-spacing: 0.8px;">Tax Calculator</div>

            <a href="{{ route('admin.tax-rates.index') }}" class="admin-nav-item {{ request()->routeIs('admin.tax-rates.*') ? 'active' : '' }}">
                <i class="bi bi-calculator-fill"></i> Tax Rates
            </a>

            <div class="text-muted small text-uppercase px-3 mt-3 mb-2" style="font-size: 0.7rem; letter-spacing: 0.8px;">Customers</div>

            <a href="{{ route('admin.happy-customers.index') }}" class="admin-nav-item {{ request()->routeIs('admin.happy-customers.*') ? 'active' : '' }}">
                <i class="bi bi-emoji-smile-fill"></i> Happy Customers
            </a>

            <div class="text-muted small text-uppercase px-3 mt-3 mb-2" style="font-size: 0.7rem; letter-spacing: 0.8px;">Quick Links</div>

            <a href="{{ url('/') }}" target="_blank" class="admin-nav-item">
                <i class="bi bi-box-arrow-up-right"></i> View Public Website
            </a>
        </div>

        <!-- Sidebar User Footer -->
        <div class="p-3 border-top border-secondary border-opacity-25 bg-black bg-opacity-25">
            <div class="d-flex align-items-center mb-2">
                <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; font-weight: 700;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="text-white small fw-bold text-truncate">{{ auth()->user()->name ?? 'Administrator' }}</div>
                    <div class="text-muted small text-truncate" style="font-size: 0.75rem;">{{ auth()->user()->email ?? '' }}</div>
                </div>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-pill py-1 mt-1">
                    <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="admin-main">
        <!-- Top Navbar -->
        <header class="admin-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn btn-dark d-lg-none me-2" type="button" id="sidebarToggle" aria-label="Toggle sidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h4 class="text-white fw-bold mb-0" style="font-family: 'Outfit', sans-serif;">
                    @yield('page_title', 'Dashboard')
                </h4>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.cars.create') }}" class="btn btn-danger btn-sm px-3 rounded-pill fw-semibold shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Add Vehicle
                </a>

                <div class="dropdown">
                    <button class="btn btn-dark btn-sm rounded-pill px-3 dropdown-toggle border-secondary" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-fill text-danger me-1"></i> {{ auth()->user()->name ?? 'Admin' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow">
                        <li><h6 class="dropdown-header">{{ auth()->user()->email }}</h6></li>
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                        <li><a class="dropdown-item" href="{{ url('/') }}" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>Visit Website</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4 flex-grow-1">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 bg-success bg-opacity-25 text-success-emphasis mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 bg-danger bg-opacity-25 text-danger-emphasis mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 bg-danger bg-opacity-25 text-danger-emphasis mb-4" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-x-octagon-fill me-1"></i> Please check the form errors below:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')

        </main>

        <footer class="p-3 text-center text-muted small border-top border-secondary border-opacity-25">
            &copy; {{ date('Y') }} RN Enterprises PVT LTD &bull; Vehicle Inventory & Admin Management System
        </footer>
    </div>

    <!-- Global Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-danger fw-bold" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirm Vehicle Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Are you sure you want to delete this vehicle?</p>
                    <p class="text-warning fw-semibold mb-3" id="deleteVehicleTitle"></p>
                    <div class="alert alert-danger py-2 px-3 small border-0 bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-info-circle me-1"></i> This will permanently remove the vehicle record and all associated Cloudinary images. This action cannot be undone.
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteVehicleForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4">Yes, Delete Vehicle</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar toggle for mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const adminSidebar = document.getElementById('adminSidebar');
        if (sidebarToggle && adminSidebar) {
            sidebarToggle.addEventListener('click', () => {
                adminSidebar.classList.toggle('show');
            });
        }

        // Global Delete Modal trigger handler
        const deleteConfirmModal = document.getElementById('deleteConfirmModal');
        if (deleteConfirmModal) {
            deleteConfirmModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const deleteUrl = button.getAttribute('data-delete-url');
                const vehicleTitle = button.getAttribute('data-vehicle-title');

                const form = document.getElementById('deleteVehicleForm');
                const titleElem = document.getElementById('deleteVehicleTitle');

                if (form) form.action = deleteUrl;
                if (titleElem) titleElem.textContent = vehicleTitle;
            });
        }
    </script>

    @stack('admin_scripts')
</body>
</html>
