<!DOCTYPE html>
<html lang="id" data-theme="emerald" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TPQ Annur Bogor - Taman Pendidikan Al-Qur'an & Monitoring Santri</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-100 text-base-content font-sans antialiased">
    @php
        $dashboardRoute = null;
        if (Auth::check()) {
            if (Auth::user()->isSuperAdmin()) {
                $dashboardRoute = route('superadmin.dashboard');
            } elseif (Auth::user()->isGuru()) {
                $dashboardRoute = route('guru.dashboard');
            } else {
                $dashboardRoute = route('parent.dashboard');
            }
        }
    @endphp

    <!-- Navbar -->
    <header class="navbar bg-base-100/95 backdrop-blur-md border-b border-base-200 sticky top-0 z-40 px-4 lg:px-8">
        <div class="max-w-6xl mx-auto w-full flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="p-2 rounded-xl bg-emerald-700 text-white shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <div class="font-black text-base tracking-wide text-emerald-900 leading-none">TPQ ANNUR</div>
                    <div class="text-[11px] text-base-content/60 font-medium mt-0.5">Ciapus, Tamansari</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-base-content/80">
                <a href="#tentang" class="hover:text-emerald-700 transition-colors">Tentang</a>
                <a href="#fitur" class="hover:text-emerald-700 transition-colors">Fitur Sistem</a>
                <a href="#program" class="hover:text-emerald-700 transition-colors">Program</a>
                <a href="#kontak" class="hover:text-emerald-700 transition-colors">Kontak</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ $dashboardRoute }}" class="btn btn-sm bg-emerald-700 hover:bg-emerald-800 border-none text-white font-bold shadow-sm">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm bg-emerald-700 hover:bg-emerald-800 border-none text-white font-bold shadow-sm px-5">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 text-white">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                <defs>
                    <pattern id="islamic-grid" width="48" height="48" patternUnits="userSpaceOnUse">
                        <path d="M24 0 L48 24 L24 48 L0 24 Z" fill="none" stroke="white" stroke-width="1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#islamic-grid)" />
            </svg>
        </div>

        <div class="relative max-w-6xl mx-auto px-4 lg:px-8 py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/15 text-xs font-medium text-emerald-100">
                    <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                    Izin Operasional Kemenag: Kd.10.02/4/PP.00.8/042/2021
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight">
                    Membina Generasi Qur'ani dengan Pendidikan & Monitoring Digital
                </h1>

                <p class="text-emerald-100/90 text-sm sm:text-base max-w-2xl leading-relaxed">
                    Taman Pendidikan Al-Qur'an (TPQ) Annur Bogor menghadirkan pembelajaran Al-Qur'an terstruktur
                    mulai dari Jilid 1–6 hingga Tahfidz, terintegrasi dengan pencatatan presensi harian,
                    setoran hafalan, dan rapor digital untuk wali santri.
                </p>

                <div class="flex flex-wrap gap-3 pt-2">
                    @auth
                        <a href="{{ $dashboardRoute }}" class="btn bg-white text-emerald-900 hover:bg-emerald-50 border-none font-bold shadow-lg px-6">
                            Buka Dashboard Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn bg-white text-emerald-900 hover:bg-emerald-50 border-none font-bold shadow-lg px-6">
                            Masuk ke Portal Sistem
                        </a>
                    @endauth
                    <a href="#program" class="btn btn-outline border-white/40 text-white hover:bg-white/10 hover:border-white">
                        Lihat Program Belajar
                    </a>
                </div>
            </div>

            <!-- Live Stats Card -->
            <div class="lg:col-span-5">
                <div class="card bg-white/10 backdrop-blur-md border border-white/20 shadow-2xl">
                    <div class="card-body p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-white/15 pb-3">
                            <div>
                                <div class="text-xs uppercase tracking-wider text-emerald-200 font-semibold">Ringkasan Data TPQ</div>
                                <div class="text-lg font-bold text-white">TPQ Annur Bogor</div>
                            </div>
                            <span class="badge bg-emerald-500/30 text-emerald-100 border-emerald-400/30 font-semibold">Aktif</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-4 rounded-xl bg-white/10 border border-white/10">
                                <div class="text-xs text-emerald-100/80">Santri Aktif</div>
                                <div class="text-3xl font-black text-white mt-1">{{ $stats['santri_aktif'] }}</div>
                            </div>
                            <div class="p-4 rounded-xl bg-white/10 border border-white/10">
                                <div class="text-xs text-emerald-100/80">Guru / Ustadz</div>
                                <div class="text-3xl font-black text-white mt-1">{{ $stats['total_guru'] }}</div>
                            </div>
                            <div class="p-4 rounded-xl bg-white/10 border border-white/10">
                                <div class="text-xs text-emerald-100/80">Referensi Surah</div>
                                <div class="text-3xl font-black text-white mt-1">{{ $stats['total_surah'] }}</div>
                            </div>
                            <div class="p-4 rounded-xl bg-white/10 border border-white/10">
                                <div class="text-xs text-emerald-100/80">Rapor Digital</div>
                                <div class="text-xl font-black text-emerald-200 mt-2">PDF Bulanan</div>
                            </div>
                        </div>

                        <p class="text-xs text-emerald-100/80 leading-relaxed">
                            Terhubung langsung untuk Kepala TPQ, Ustadz/Ustadzah, dan Wali Santri dalam satu portal terpadu.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Section -->
    <section id="tentang" class="py-16 bg-base-100 border-b border-base-200">
        <div class="max-w-6xl mx-auto px-4 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div class="space-y-4">
                    <span class="badge badge-success badge-outline font-semibold text-xs">Tentang TPQ Annur</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-base-content">
                        Sinergi Guru dan Orang Tua dalam Memantau Perkembangan Santri
                    </h2>
                    <p class="text-sm sm:text-base text-base-content/75 leading-relaxed">
                        TPQ Annur Bogor berkomitmen menanamkan kecintaan terhadap Al-Qur'an sejak dini.
                        Melalui Sistem Informasi Monitoring ini, setiap kehadiran santri dan setoran hafalan
                        tercatat rapi sehingga orang tua dapat mendampingi muraja'ah anak di rumah dengan tepat.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="card bg-base-200/60 border border-base-300">
                        <div class="card-body p-4">
                            <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-black text-sm">1</div>
                            <h3 class="font-bold text-sm mt-2">Kepala TPQ (SuperAdmin)</h3>
                            <p class="text-xs text-base-content/70">Mengelola data guru, santri, wali santri, & rapor resmi.</p>
                        </div>
                    </div>
                    <div class="card bg-base-200/60 border border-base-300">
                        <div class="card-body p-4">
                            <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-black text-sm">2</div>
                            <h3 class="font-bold text-sm mt-2">Guru / Ustadz & Ustadzah</h3>
                            <p class="text-xs text-base-content/70">Mencatat presensi harian & penilaian setoran hafalan.</p>
                        </div>
                    </div>
                    <div class="card bg-base-200/60 border border-base-300">
                        <div class="card-body p-4">
                            <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-black text-sm">3</div>
                            <h3 class="font-bold text-sm mt-2">Wali Santri</h3>
                            <p class="text-xs text-base-content/70">Memantau progres anak & mengunduh rapor PDF.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur Sistem -->
    <section id="fitur" class="py-16 bg-base-200/50">
        <div class="max-w-6xl mx-auto px-4 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="badge badge-success badge-outline font-semibold text-xs">Fitur Unggulan</span>
                <h2 class="text-2xl sm:text-3xl font-black text-base-content">Kemudahan Pencatatan & Monitoring</h2>
                <p class="text-sm text-base-content/70">Semua kebutuhan administrasi harian TPQ Annur dalam satu sistem yang praktis.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="card bg-base-100 shadow-sm border border-base-300">
                    <div class="card-body p-6 space-y-2">
                        <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                        </div>
                        <h3 class="font-bold text-lg">Presensi Harian & Rekap</h3>
                        <p class="text-xs sm:text-sm text-base-content/70 leading-relaxed">
                            Pengisian absensi massal yang cepat (Hadir, Izin, Sakit, Alpa) lengkap dengan rekap persentase kehadiran per bulan.
                        </p>
                    </div>
                </div>

                <div class="card bg-base-100 shadow-sm border border-base-300">
                    <div class="card-body p-6 space-y-2">
                        <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        </div>
                        <h3 class="font-bold text-lg">Setoran Ziyadah & Muraja'ah</h3>
                        <p class="text-xs sm:text-sm text-base-content/70 leading-relaxed">
                            Tersedia referensi lengkap 114 surah Al-Qur'an, rentang ayat, nilai kelancaran (Mumtaz, Jayyid, Mengulang), dan catatan tajwid.
                        </p>
                    </div>
                </div>

                <div class="card bg-base-100 shadow-sm border border-base-300">
                    <div class="card-body p-6 space-y-2">
                        <div class="w-11 h-11 rounded-xl bg-[#EBF2ED] text-[#2D5A3D] flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                        <h3 class="font-bold text-lg">Rapor Digital PDF</h3>
                        <p class="text-xs sm:text-sm text-base-content/70 leading-relaxed">
                            Wali santri dan pengurus dapat mencetak rapor perkembangan bulanan berformat PDF resmi secara instan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Pembelajaran -->
    <section id="program" class="py-16 bg-base-100 border-t border-base-200">
        <div class="max-w-6xl mx-auto px-4 lg:px-8 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="badge badge-success badge-outline font-semibold text-xs">Kurikulum</span>
                <h2 class="text-2xl sm:text-3xl font-black text-base-content">Jenjang Pembelajaran Santri</h2>
                <p class="text-sm text-base-content/70">Pembinaan berjenjang sesuai kemampuan membaca dan menghafal santri.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="card bg-emerald-50/70 border border-emerald-200">
                    <div class="card-body p-6">
                        <span class="badge badge-sm bg-emerald-700 text-white border-none font-bold">Jilid 1 – 6</span>
                        <h3 class="card-title text-lg font-bold mt-2 text-emerald-950">Kelas Iqra' / Jilid</h3>
                        <p class="text-xs sm:text-sm text-base-content/75">
                            Pembelajaran dasar pengenalan huruf hijaiyah, tanda baca, makharijul huruf, hingga kelancaran membaca rangkaian ayat.
                        </p>
                    </div>
                </div>

                <div class="card bg-teal-50/70 border border-teal-200">
                    <div class="card-body p-6">
                        <span class="badge badge-sm bg-teal-700 text-white border-none font-bold">Tartil</span>
                        <h3 class="card-title text-lg font-bold mt-2 text-teal-950">Kelas Al-Qur'an</h3>
                        <p class="text-xs sm:text-sm text-base-content/75">
                            Pendalaman bacaan Al-Qur'an secara tartil dengan penerapan hukum tajwid dan gharib secara konsisten.
                        </p>
                    </div>
                </div>

                <div class="card bg-amber-50/70 border border-amber-200">
                    <div class="card-body p-6">
                        <span class="badge badge-sm bg-amber-600 text-white border-none font-bold">Hafalan</span>
                        <h3 class="card-title text-lg font-bold mt-2 text-amber-950">Kelas Tahfidz</h3>
                        <p class="text-xs sm:text-sm text-base-content/75">
                            Program hafalan Al-Qur'an (Ziyadah) dan penguatan hafalan (Muraja'ah) dengan bimbingan ustadz/ustadzah pembimbing.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call To Action -->
    <section class="py-14 bg-gradient-to-r from-emerald-800 to-teal-700 text-white">
        <div class="max-w-4xl mx-auto px-4 text-center space-y-4">
            <h2 class="text-2xl sm:text-3xl font-black">Siap Memantau Perkembangan Santri?</h2>
            <p class="text-sm sm:text-base text-emerald-100 max-w-xl mx-auto">
                Masuk menggunakan akun Kepala TPQ, Guru/Ustadzah, atau Wali Santri yang telah terdaftar.
            </p>
            <div class="pt-2">
                @auth
                    <a href="{{ $dashboardRoute }}" class="btn bg-white text-emerald-900 hover:bg-emerald-50 border-none font-bold px-8 shadow-lg">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn bg-white text-emerald-900 hover:bg-emerald-50 border-none font-bold px-8 shadow-lg">
                        Masuk Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Kontak & Footer -->
    <footer id="kontak" class="bg-base-200 border-t border-base-300 text-base-content">
        <div class="max-w-6xl mx-auto px-4 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="space-y-2">
                <div class="font-black text-base text-emerald-900">TPQ ANNUR BOGOR</div>
                <p class="text-xs text-base-content/70 leading-relaxed">
                    Taman Pendidikan Al-Qur'an Annur.<br>
                    Sistem Informasi Monitoring Hafalan dan Kehadiran Santri.
                </p>
            </div>

            <div class="space-y-2 text-xs text-base-content/75">
                <div class="font-bold text-sm text-base-content">Alamat & Kontak</div>
                <p>Ciapus, Kec. Tamansari, Kab. Bogor, Jawa Barat 16610</p>
                <p>Telp / WhatsApp: <span class="font-semibold">0812-0000-0000</span></p>
            </div>

            <div class="space-y-2 text-xs text-base-content/75">
                <div class="font-bold text-sm text-base-content">Akses Sistem</div>
                <ul class="space-y-1">
                    <li><a href="{{ route('login') }}" class="link link-hover text-emerald-800 font-semibold">Login Portal TPQ</a></li>
                    <li><a href="#program" class="link link-hover">Program Pembelajaran</a></li>
                    <li><a href="#fitur" class="link link-hover">Fitur Monitoring</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-base-300 py-4 text-center text-xs text-base-content/60">
            © {{ date('Y') }} TPQ Annur Bogor. Hak cipta dilindungi.
        </div>
    </footer>
</body>
</html>
