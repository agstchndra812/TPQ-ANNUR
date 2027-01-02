<!DOCTYPE html>
<html lang="id" data-theme="emerald">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Wali Santri') - TPQ Annur Bogor</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-tpq-annur.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF9F6] min-h-screen font-sans text-[#1C1917] antialiased flex flex-col">
    <!-- Top Header -->
    <header class="bg-white border-b border-[#E2DFD7] sticky top-0 z-30">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-tpq-annur.jpg') }}" alt="Logo TPQ Annur Bogor" style="width:40px;height:40px;object-fit:cover;" class="rounded-full bg-white border border-[#E2DFD7] shrink-0" />
                <div>
                    <h1 class="font-bold text-base leading-tight text-[#1C1917]">TPQ Annur Bogor</h1>
                    <p class="text-xs text-[#78716C]">Portal Wali Santri</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2">
                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-[#EBF2ED] border border-[#C2D6C8] text-[#1E402B] font-semibold text-xs leading-none select-none">
                        {{ Auth::user()->initials() }}
                    </div>
                    <span class="text-xs font-medium text-[#57534E]">{{ Auth::user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline border-[#D6D2C9] text-[#57534E] hover:bg-[#FEE2E2] hover:text-[#991B1B] hover:border-[#FCA5A5] rounded-lg px-2.5 min-h-[34px] gap-1.5" title="Keluar" aria-label="Keluar">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        <span class="text-xs font-medium">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-1 max-w-4xl w-full mx-auto p-4 sm:p-6 pb-16 min-w-0">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer footer-center p-4 bg-white text-[#78716C] border-t border-[#E2DFD7] text-xs">
        <div>
            <p>© {{ date('Y') }} TPQ Annur Bogor — Layanan Monitoring Wali Santri</p>
        </div>
    </footer>

    <!-- Alert Popup Component -->
    <x-alert-popup />
</body>
</html>

