<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PROWEB E-Kantin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/proweb.css') }}">
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        @yield('sidebar')
        <main class="main-area">
            @include('partials.topbar')
            <div class="page-content">
                @yield('content')
            </div>
        </main>
    </div>
    <script src="{{ asset('js/proweb.js') }}"></script>
    @stack('scripts')
</body>
</html>
