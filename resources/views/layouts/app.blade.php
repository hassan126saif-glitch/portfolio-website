<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      data-theme="{{ request()->cookie('theme', 'dark') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta name="description" content="Hassan Saif — Full Stack Laravel Developer. Building robust, production-ready web applications from database to deployment.">
    
    <title>@yield('title', 'Hassan Saif | Full Stack Laravel Developer')</title>

    <!-- Theme Pre-check Script (Avoids visual flashing of colors) -->
    <script>
        (function() {
            // Retrieve theme cookie using regex
            const savedTheme = (document.cookie.match(/^(?:.*;)?\s*theme\s*=\s*([^;]+)(?:.*)?$/) || [])[1];
            if (!savedTheme) {
                // Default to system settings if user hasn't toggled manually
                const prefersLight = window.matchMedia('(prefers-color-scheme: light)').matches;
                if (prefersLight) {
                    document.documentElement.setAttribute('data-theme', 'light');
                }
            }
        })();
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- CSS stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <!-- JS Script -->
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>

    @include('partials.navbar')

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>
