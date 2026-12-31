<!DOCTYPE html>
<html lang="id" data-theme="emerald">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Guru TPQ Annur</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF9F6] min-h-screen font-sans text-[#1C1917] antialiased">
    <div class="drawer lg:drawer-open">
        <input id="guru-drawer" type="checkbox" class="drawer-toggle" />
        
        <!-- Page Content -->
        <div class="drawer-content flex flex-col min-h-screen min-w-0">
            <!-- Navbar -->
            <header class="navbar bg-white border-b border-[#E2DFD7] sticky top-0 z-30 px-3 sm:px-6 gap-2">
                <div class="flex-none lg:hidden">
                    <label for="guru-drawer" aria-label="open sidebar" class="btn btn-square btn-ghost btn-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-5 h-5 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </label>
                </div>
                
                <div class="flex-1 min-w-0 px-1 sm:px-2 flex items-center gap-2">
                    <span class="font-bold text-sm sm:text-base text-[#1E402B] truncate">TPQ Annur Bogor</span>
                    <span class="text-xs text-[#78716C] hidden md:inline shrink-0">Panel Guru / Ustadz</span>
                </div>

                <div class="flex-none flex gap-3 items-center pr-1">
                    <div class="text-right hidden sm:block">
                        <div class="font-semibold text-sm leading-tight text-[#1C1917]">{{ Auth::user()->name }}</div>
                        <span class="inline-block text-[11px] font-medium text-[#2D5A3D] bg-[#EBF2ED] border border-[#C2D6C8] px-1.5 py-0.5 rounded mt-0.5">Guru / Ustadz</span>
                    </div>
                    
                    <div class="dropdown dropdown-end">
                        <div tabindex="0" role="button" class="flex items-center justify-center w-9 h-9 rounded-full bg-[#2D5A3D] text-white font-semibold text-xs leading-none cursor-pointer hover:bg-[#234730] transition-colors select-none">
                            {{ Auth::user()->initials() }}
                        </div>
                        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-50 p-2 shadow-md bg-white rounded-lg w-56 border border-[#E2DFD7]">
                            <li class="menu-title px-3 py-2 border-b border-[#E2DFD7]">
                                <span class="font-semibold text-[#1C1917] block truncate">{{ Auth::user()->name }}</span>
                                <span class="text-xs text-[#78716C] block truncate font-normal">{{ Auth::user()->email }}</span>
                            </li>
                            <li class="mt-1">
                                <form method="POST" action="{{ route('logout') }}" class="w-full">
                                    @csrf
                                    <button type="submit" class="text-[#B91C1C] font-medium w-full text-left py-2 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                        Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 p-4 md:p-6 lg:p-8 max-w-7xl w-full mx-auto min-w-0">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="footer footer-center p-4 bg-white text-[#78716C] border-t border-[#E2DFD7] text-xs">
                <div>
                    <p>© {{ date('Y') }} TPQ Annur Bogor — Panel Guru</p>
                </div>
            </footer>
        </div>

        <!-- Sidebar / Drawer -->
        <div class="drawer-side z-40">
            <label for="guru-drawer" aria-label="close sidebar" class="drawer-overlay"></label>
            <aside class="bg-white border-r border-[#E2DFD7] w-68 max-w-[85vw] min-h-screen flex flex-col justify-between">
                <div>
                    <!-- Brand Logo -->
                    <div class="px-5 py-4 border-b border-[#E2DFD7] flex items-center gap-3 bg-[#2D5A3D] text-white">
                        <div class="p-2 bg-white/15 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="font-bold text-base tracking-wide leading-tight">TPQ ANNUR</h1>
                            <p class="text-[11px] text-white/80">Panel Guru / Ustadz</p>
                        </div>
                    </div>

                    <!-- Navigation Links -->
                    <ul class="menu p-3 gap-1 text-sm font-medium">
                        <li>
                            <a href="{{ route('guru.dashboard') }}" class="rounded-lg {{ request()->routeIs('guru.dashboard') ? 'bg-[#2D5A3D] text-white font-semibold' : 'text-[#57534E] hover:bg-[#F3F1EC]' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                                Dashboard
                            </a>
                        </li>

                        <li class="menu-title mt-3 text-[11px] font-semibold uppercase tracking-wider text-[#78716C]">Aktivitas Santri</li>
                        <li>
                            <details {{ request()->routeIs('guru.presensi.*') ? 'open' : '' }}>
                                <summary class="rounded-lg {{ request()->routeIs('guru.presensi.*') ? 'bg-[#F3F1EC] font-semibold text-[#1C1917]' : 'text-[#57534E]' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                                    Presensi Santri
                                </summary>
                                <ul>
                                    <li><a href="{{ route('guru.presensi.index') }}" class="rounded-lg {{ request()->routeIs('guru.presensi.index') ? 'bg-[#2D5A3D] text-white font-semibold' : 'text-[#57534E]' }}">Input Presensi Harian</a></li>
                                    <li><a href="{{ route('guru.presensi.rekap') }}" class="rounded-lg {{ request()->routeIs('guru.presensi.rekap') ? 'bg-[#2D5A3D] text-white font-semibold' : 'text-[#57534E]' }}">Rekapitulasi Presensi</a></li>
                                </ul>
                            </details>
                        </li>
                        <li>
                            <a href="{{ route('guru.setoran.index') }}" class="rounded-lg {{ request()->routeIs('guru.setoran.*') ? 'bg-[#2D5A3D] text-white font-semibold' : 'text-[#57534E] hover:bg-[#F3F1EC]' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                                Setoran Hafalan
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="p-4 border-t border-[#E2DFD7]">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-error btn-sm w-full rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>
        </div>
    </div>

    <!-- Alert Popup Component -->
    <x-alert-popup />
</body>
</html>
