<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ config('kafe.name') }} — {{ config('kafe.tagline') }} in {{ config('kafe.location') }}">

    <title>@yield('title', config('kafe.name'))</title>

    <script>
        (() => {
            try {
                const stored = localStorage.getItem('thekafe_theme');
                const theme = stored === 'dark' || stored === 'light' ? stored : 'light';
                document.documentElement.classList.toggle('dark', theme === 'dark');
                document.documentElement.dataset.theme = theme;
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|playfair-display:500,600,700,800|dancing-script:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="icon" href="{{ asset(config('kafe.logo')) }}" type="image/jpeg">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important}</style>
    @stack('head')
</head>
<body class="font-sans antialiased bg-[#FFF6F9] text-[#3D1B28] dark:bg-[#17040E] dark:text-white">
    @include('partials.navbar')

    @if (session('success'))
        <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-200 dark:ring-emerald-800/60">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @stack('scripts')
</body>
</html>
