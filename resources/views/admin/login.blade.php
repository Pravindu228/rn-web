<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Authentication | RN Enterprises PVT LTD</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at top right, #1a0507, #0b0c10 70%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #ffffff;
            padding: 1.5rem;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: rgba(18, 22, 31, 0.95);
            backdrop-filter: blur(16px);
            border: 1px solid #232936;
            border-top: 3px solid #e50914;
            border-radius: 16px;
            padding: 2.5rem 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
        }

        .brand-heading {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: 0.5px;
        }

        .brand-heading span {
            color: #e50914;
        }

        .form-control-custom {
            background-color: #0d1117 !important;
            border: 1px solid #2d333b !important;
            color: #ffffff !important;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
        }

        .form-control-custom:focus {
            border-color: #e50914 !important;
            box-shadow: 0 0 0 3px rgba(229, 9, 20, 0.25) !important;
        }

        .btn-admin-login {
            background: linear-gradient(135deg, #e50914, #b80710);
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 0.8rem;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .btn-admin-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(229, 9, 20, 0.4);
            color: #ffffff;
        }
    </style>
</head>
<body>

    <div class="login-card">

        <div class="text-center mb-4">
            <div class="brand-heading mb-1">
                RN <span>ENTERPRISES</span>
            </div>
            <div class="text-secondary small text-uppercase tracking-wider" style="letter-spacing: 1px;">
                Authorized Staff Access
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 bg-success bg-opacity-25 text-white small py-2 px-3 mb-3 rounded-3">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 bg-danger bg-opacity-25 text-white small py-2 px-3 mb-3 rounded-3">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 bg-danger bg-opacity-25 text-white small py-2 px-3 mb-3 rounded-3">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label text-light small fw-semibold">Admin Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control form-control-custom"
                           value="{{ old('email') }}" required autofocus placeholder="admin@rnenterprises.com">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label text-light small fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control form-control-custom"
                           required placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input bg-dark border-secondary" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label text-secondary small" for="remember">
                        Remember Session
                    </label>
                </div>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-admin-login">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Authenticate & Enter
                </button>
            </div>

            <div class="text-center text-muted small mt-4 pt-3 border-top border-secondary border-opacity-25">
                <i class="bi bi-shield-lock-fill text-danger me-1"></i> Strictly Restricted Corporate Portal
            </div>

        </form>

    </div>

</body>
</html>
