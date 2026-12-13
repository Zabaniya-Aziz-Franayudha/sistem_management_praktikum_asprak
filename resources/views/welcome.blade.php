<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name', 'SIM-Praktikum') }}</title>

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
<body class="bg-[#FDFDFC] text-[#1b1b18] antialiased min-h-screen flex flex-col items-center justify-center p-6">

    <div class="w-full max-w-md">
        <!-- Header / Identitas Sistem -->
        <div class="text-center mb-8">
            <div class="w-11 h-11 rounded-lg bg-[#1b1b18] text-white flex items-center justify-center font-semibold text-base mx-auto mb-3 shadow-xs">
                SP
            </div>
            <h1 class="text-xl font-semibold tracking-tight text-[#1b1b18]">
                SIM-Praktikum
            </h1>
            <p class="text-xs text-[#706f6c] mt-1">
                Sistem Manajemen Praktikum &amp; Asisten Praktikum
            </p>
        </div>

        <!-- Card Login -->
        <div class="bg-white rounded-lg border border-[#e3e3e0] shadow-xs p-6 sm:p-8">
            <div class="mb-6">
                <h2 class="text-base font-semibold text-[#1b1b18]">Masuk ke Akun</h2>
                <p class="text-xs text-[#706f6c] mt-0.5">
                    Gunakan NIM untuk Mahasiswa/Asprak atau NIP/Username untuk Dosen &amp; Admin.
                </p>
            </div>

            {{-- Pesan Status / Error Umum --}}
            @if (session('status'))
                <div class="mb-4 px-3.5 py-2.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 px-3.5 py-2.5 rounded-md bg-red-50 border border-red-200 text-red-700 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}" class="space-y-4">
                @csrf

                <!-- Input NIM / NIP / Username -->
                <div>
                    <label for="nim" class="block text-xs font-medium text-[#1b1b18] mb-1.5">
                        NIM / NIP / Username
                    </label>
                    <input
                        id="nim"
                        type="text"
                        name="nim"
                        value="{{ old('nim') }}"
                        placeholder="Contoh: 2301234 atau admin_lab"
                        required
                        autofocus
                        autocomplete="username"
                        class="w-full px-3.5 py-2 text-sm rounded-md border @error('nim') border-red-400 @else border-[#e3e3e0] @enderror bg-white text-[#1b1b18] placeholder-[#a1a09a] focus:outline-none focus:border-[#1b1b18] transition-colors"
                    >
                </div>

                <!-- Input Password -->
                <div>
                    <label for="password" class="block text-xs font-medium text-[#1b1b18] mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                            class="w-full px-3.5 py-2 pr-10 text-sm rounded-md border border-[#e3e3e0] bg-white text-[#1b1b18] placeholder-[#a1a09a] focus:outline-none focus:border-[#1b1b18] transition-colors"
                        >
                        <button
                            type="button"
                            id="toggle-password"
                            aria-label="Tampilkan password"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-[#706f6c] hover:text-[#1b1b18] cursor-pointer"
                        >
                            <svg id="eye-open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eye-closed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Ingat Saya -->
                <div class="flex items-center justify-between pt-1">
                    <label for="remember" class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input
                            id="remember"
                            type="checkbox"
                            name="remember"
                            class="w-3.5 h-3.5 rounded border-[#e3e3e0] text-[#1b1b18] focus:ring-0"
                        >
                        <span class="text-xs text-[#706f6c]">Ingat sesi login</span>
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button
                    type="submit"
                    class="w-full py-2.5 px-4 rounded-md bg-[#1b1b18] hover:bg-black text-white text-sm font-medium transition-colors cursor-pointer mt-2"
                >
                    Masuk
                </button>
            </form>
        </div>

        <!-- Footer -->
        <p class="text-center text-[11px] text-[#706f6c] mt-6">
            &copy; {{ date('Y') }} Sistem Manajemen Praktikum &amp; Asprak
        </p>
    </div>

    <script>
        const toggleBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');

        toggleBtn?.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isHidden);
            eyeClosed.classList.toggle('hidden', !isHidden);
        });
    </script>
</body>
</html>