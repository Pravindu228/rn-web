<nav class="navbar navbar-expand-xl navbar-light rn-nav" data-bs-theme="light" data-rn-nav aria-label="Main">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}" aria-label="RN Enterprises PVT LTD – Home">
            <span class="rn-nav__logo">
                <img src="{{ asset('images/brands/RN ENTERPRISES.png') }}" alt="RN Enterprises PVT LTD Logo">
            </span>
            <span class="rn-nav__name">
                <strong>RN <span>ENTERPRISES</span></strong>
                <small>PVT LTD · Akuressa</small>
            </span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="rn-burger" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-xl-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('cars*') || request()->is('browse-cars*') ? 'active' : '' }}" href="{{ url('/cars') }}">Browse Cars</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('import-cars*') ? 'active' : '' }}" href="{{ url('/import-cars') }}">
                        <span class="rn-nav__tag">Direct</span> Import Cars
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
                                <i class="bi bi-calculator-fill" aria-hidden="true"></i>
                                <span>Tax Calculator</span>
                            </a>
                        </li>
                        <li role="none">
                            <a class="calc-dropdown-link {{ request()->is('leasing-calculator*') ? 'active' : '' }}"
                               href="{{ route('leasing-calculator') }}"
                               role="menuitem">
                                <i class="bi bi-bank2" aria-hidden="true"></i>
                                <span>Leasing Calculator</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('sell-car*') ? 'active' : '' }}" href="{{ url('/sell-car') }}">Sell Your Car</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about*') ? 'active' : '' }}" href="{{ url('/about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact*') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a>
                </li>
            </ul>
            <div class="rn-nav__cta">
                <a class="rn-nav__phone d-xl-none d-xxl-flex" href="tel:+94774884304">
                    <small>Call us</small>
                    <strong>077 488 4304</strong>
                </a>
                <a class="rn-btn rn-btn--primary rn-btn--sm" href="tel:+94774884304" aria-label="Call RN Enterprises">
                    <i class="bi bi-telephone-fill"></i> <span class="d-xxl-none">Call</span><span class="d-none d-xxl-inline">Call now</span>
                </a>
            </div>
        </div>
    </div>
</nav>
