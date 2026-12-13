<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - {{ config('app.name', 'SIM-Praktikum') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="bg-[#FDFDFC] text-[#1b1b18] antialiased">
    <div class="min-h-screen flex">
        {{-- 1. Bagian Sidebar --}}
        @include('layouts.partials.sidebar')

        {{-- Wrapper Kanan (Navbar + Content) --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- 2. Bagian Navbar --}}
            @include('layouts.partials.navbar')

            {{-- 3. Bagian Content Dinamis --}}
            <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-6 px-4 py-3 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-[#e3e3e0] bg-white px-6 py-4 text-xs text-[#706f6c] flex items-center justify-between">
                <span>&copy; {{ date('Y') }} Sistem Manajemen Praktikum &amp; Asprak</span>
                <span>Laravel v{{ Illuminate\Foundation\Application::VERSION }}</span>
            </footer>
        </div>
    </div>

    <!-- Script Toggle Sidebar Mobile -->
    <script>
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const openBtn = document.getElementById('sidebar-open');
        const closeBtn = document.getElementById('sidebar-close');

        function toggleSidebar(show) {
            if (show) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        openBtn?.addEventListener('click', () => toggleSidebar(true));
        closeBtn?.addEventListener('click', () => toggleSidebar(false));
        backdrop?.addEventListener('click', () => toggleSidebar(false));
    </script>
</body>
</html>