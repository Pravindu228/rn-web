<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#f5f6fa">
    <title>Admin Authentication | RN Enterprises PVT LTD</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brands/RN ENTERPRISES.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/admin.css', 'resources/js/app.js'])
</head>
<body class="adm-login-body">

<div class="adm-login">
    {{-- Brand panel --}}
    <section class="adm-login__art" aria-hidden="true">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/brands/RN ENTERPRISES.png') }}" alt="" class="adm-login__logo">
            <div>
                <div class="adm-brand__name" style="font-size:1.15rem">RN <span>ENTERPRISES</span></div>
                <span class="adm-brand__tag">PVT LTD &middot; Sri Lanka</span>
            </div>
        </div>

        <div>
            <h1 class="adm-login__headline">Drive your<br><span>showroom</span> forward.</h1>
            <p class="adm-login__lead">Manage showroom inventory, personal imports, tax rates and customer stories &mdash; all from one secure control centre.</p>
        </div>

        <ul class="adm-login__features">
            <li class="adm-chip"><i class="bi bi-car-front-fill text-danger"></i> Inventory</li>
            <li class="adm-chip"><i class="bi bi-airplane-engines-fill text-danger"></i> Imports</li>
            <li class="adm-chip"><i class="bi bi-calculator-fill text-danger"></i> Tax engine</li>
            <li class="adm-chip"><i class="bi bi-cloud-check-fill text-danger"></i> Cloudinary media</li>
        </ul>
    </section>

    {{-- Form panel --}}
    <main class="adm-login__form-wrap">
        <div class="adm-login__card">
            <img src="{{ asset('images/brands/RN ENTERPRISES.png') }}" alt="RN Enterprises" class="adm-login__logo adm-login__card-logo">

            <span class="adm-page-head__eyebrow"><i class="bi bi-shield-lock-fill"></i> Authorized Staff Access</span>
            <h2 class="adm-login__title">Welcome back</h2>
            <p class="adm-login__sub">Sign in to the RN Enterprises management portal.</p>

            @if(session('success'))
                <div class="adm-alert adm-alert--success" role="status">
                    <span class="adm-alert__icon"><i class="bi bi-check-lg"></i></span>
                    <div class="pt-1">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="adm-alert adm-alert--danger" role="alert">
                    <span class="adm-alert__icon"><i class="bi bi-exclamation-triangle-fill"></i></span>
                    <div class="pt-1">{{ session('error') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="adm-alert adm-alert--danger" role="alert">
                    <span class="adm-alert__icon"><i class="bi bi-x-octagon-fill"></i></span>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" id="adminLoginForm">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Admin Email</label>
                    <div class="adm-field">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" id="email" class="form-control"
                               value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@rnenterprises.com">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="adm-field adm-field--pw">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" id="password" class="form-control"
                               required autocomplete="current-password" placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
                        <button type="button" class="adm-field__toggle" id="pwToggle" aria-label="Show password" aria-pressed="false">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                        <label class="form-check-label small" for="remember">Remember Session</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-rn btn-lg w-100" id="loginBtn">
                    <i class="bi bi-box-arrow-in-right"></i> Authenticate &amp; Enter
                </button>

                <div class="adm-login__secure">
                    <i class="bi bi-shield-lock-fill"></i> Strictly Restricted Corporate Portal
                </div>
            </form>
        </div>
    </main>
</div>

<script>
    (function () {
        const pw = document.getElementById('password');
        const t = document.getElementById('pwToggle');
        if (pw && t) {
            t.addEventListener('click', function () {
                const show = pw.type === 'password';
                pw.type = show ? 'text' : 'password';
                t.setAttribute('aria-pressed', show ? 'true' : 'false');
                t.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                t.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
            });
        }
        const f = document.getElementById('adminLoginForm');
        const b = document.getElementById('loginBtn');
        if (f && b) {
            f.addEventListener('submit', function () {
                b.disabled = true;
                b.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Signing in...';
            });
        }
    })();
</script>
</body>
</html>
