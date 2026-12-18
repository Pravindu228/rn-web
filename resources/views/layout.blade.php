<!DOCTYPE html>
<html lang="en-LK">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    @include('partials.seo')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('rn-favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('rn-favicon.ico') }}">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script>document.documentElement.classList.add('rn-js');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="rn-body bg-black text-white @yield('body_class')">

    <a href="#main" class="rn-skip">Skip to content</a>

    @include('partials.navbar')

    @if(session('success') || session('error'))
        <div class="container">
            @if(session('success'))
                <div class="rn-flash alert alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill"></i> <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="rn-flash rn-flash--error alert alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> <span>{{ session('error') }}</span>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    @endif

    <main id="main" class="rn-main">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Floating WhatsApp Action Button --}}
    <a href="https://wa.me/94774884304?text={{ urlencode('Hello RN Enterprises, I would like to inquire about your vehicles.') }}"
       class="whatsapp-float"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat with us on WhatsApp"
       title="Chat with us on WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <button type="button" class="rn-top" data-back-to-top aria-label="Back to top">
        <i class="bi bi-arrow-up"></i>
    </button>

    @stack('scripts')
</body>
</html>
