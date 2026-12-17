<nav class="navbar navbar-expand-xl navbar-dark custom-navbar sticky-top" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <div class="navbar-logo-wrapper me-2">
                <img src="{{ asset('images/brands/RN ENTERPRISES.png') }}" alt="RN Enterprises PVT LTD Logo" class="navbar-logo">
            </div>
            <span class="navbar-brand-text d-inline-flex align-items-center justify-content-center">RN <span class="nav-brand-highlight">ENTERPRISES PVT LTD</span></span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-xl-0 align-items-xl-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('cars*') || request()->is('browse-cars*') ? 'active' : '' }}" href="{{ url('/cars') }}">Browse Cars</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('import-cars*') ? 'active' : '' }}" href="{{ url('/import-cars') }}">
                        <span class="badge bg-danger me-1">Direct</span>Import Cars
                    </a>
                </li>
                <li class="nav-item calc-nav-item" data-calc-dropdown>
                    <div class="calc-nav-group">
                        <a class="nav-link calc-main-link {{ request()->is('calculator*') || request()->is('tax-calculator*') || request()->is('leasing-calculator*') ? 'active' : '' }}"
                           href="{{ route('calculator') }}">Calculator</a>
                        <button type="button"
                                class="calc-dropdown-toggle"
                                aria-expanded="false"
                                aria-haspopup="true"
                                aria-controls="calcDropdownMenu"
                                aria-label="Toggle Calculator menu">
                            <i class="bi bi-chevron-down calc-dropdown-arrow" aria-hidden="true"></i>
                        </button>
                    </div>
                    <ul class="calc-dropdown-menu" id="calcDropdownMenu" role="menu">
                        <li role="none">
                            <a class="calc-dropdown-link {{ request()->is('tax-calculator*') ? 'active' : '' }}"
                               href="{{ route('tax-calculator') }}"
                               role="menuitem">
                                <i class="bi bi-calculator-fill me-2" aria-hidden="true"></i>
                                <span>Tax Calculator</span>
                            </a>
                        </li>
                        <li role="none">
                            <a class="calc-dropdown-link {{ request()->is('leasing-calculator*') ? 'active' : '' }}"
                               href="{{ route('leasing-calculator') }}"
                               role="menuitem">
                                <i class="bi bi-bank2 me-2" aria-hidden="true"></i>
                                <span>Leasing Calculator</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('sell-car*') ? 'active' : '' }}" href="{{ url('/sell-car') }}">Sell Your Car</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about*') ? 'active' : '' }}" href="{{ url('/about') }}">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact*') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>