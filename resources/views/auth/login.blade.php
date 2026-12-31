<!DOCTYPE html>
<html lang="id" data-theme="emerald">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - TPQ Annur Bogor</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF9F6] min-h-screen flex items-center justify-center p-4 font-sans text-[#1C1917] antialiased">
    <div class="max-w-md w-full">
        <!-- Back to Landing Page -->
        <div class="mb-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#57534E] hover:text-[#2D5A3D] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Beranda
            </a>
        </div>

        <!-- Logo & Header -->
        <div class="text-center mb-6">
            <div class="inline-flex p-3 bg-[#2D5A3D] rounded-xl mb-3 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h1 class="text-xl font-bold text-[#1C1917] tracking-wide">TPQ ANNUR BOGOR</h1>
            <p class="text-[#78716C] text-xs mt-1">Sistem Monitoring Perkembangan Hafalan & Presensi Santri</p>
        </div>

        <!-- Login Card -->
        <div class="tpq-card p-6 sm:p-8">
            <h2 class="text-lg font-bold text-[#1C1917] mb-0.5">Selamat Datang</h2>
            <p class="text-xs text-[#78716C] mb-5">Silakan masuk menggunakan akun terdaftar Anda</p>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div class="form-control">
                    <label for="email-field" class="label py-1">
                        <span class="label-text font-semibold text-xs text-[#1C1917]">Email / Akun</span>
                    </label>
                    <div class="tpq-input-group flex items-center gap-2 px-3 py-2 @error('email') border-[#B91C1C] @enderror">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 text-[#78716C] shrink-0"><path d="M2.5 3A1.5 1.5 0 0 0 1 4.5v.793c.026.009.051.02.076.032L7.674 8.51c.206.1.446.1.652 0l6.598-3.185A.755.755 0 0 1 15 5.293V4.5A1.5 1.5 0 0 0 13.5 3h-11Z" /><path d="M15 6.954 8.978 9.86a2.25 2.25 0 0 1-1.956 0L1 6.954V11.5A1.5 1.5 0 0 0 2.5 13h11a1.5 1.5 0 0 0 1.5-1.5V6.954Z" /></svg>
                        <input id="email-field" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" class="w-full bg-transparent text-sm text-[#1C1917] placeholder:text-[#A8A29E] border-0 p-0 focus:outline-none" />
                    </div>
                    @error('email')
                        <span class="text-[#B91C1C] text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-control">
                    <label for="password-field" class="label py-1">
                        <span class="label-text font-semibold text-xs text-[#1C1917]">Kata Sandi</span>
                    </label>
                    <div class="tpq-input-group flex items-center gap-2 px-3 py-2 @error('password') border-[#B91C1C] @enderror">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 text-[#78716C] shrink-0"><path fill-rule="evenodd" d="M14 6a4 4 0 0 1-4.899 3.899l-1.955 1.955a.5.5 0 0 1-.353.146H5v1.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-2.293a.5.5 0 0 1 .146-.353l3.955-3.955A4 4 0 1 1 14 6Zm-4-2a.75.75 0 0 0 0 1.5.5.5 0 0 1 .5.5.75.75 0 0 0 1.5 0 2 2 0 0 0-2-2Z" clip-rule="evenodd" /></svg>
                        <input id="password-field" type="password" name="password" required placeholder="••••••••" class="w-full bg-transparent text-sm text-[#1C1917] placeholder:text-[#A8A29E] border-0 p-0 focus:outline-none" />
                        <button type="button" onclick="togglePasswordVisibility()" class="text-[#78716C] hover:text-[#1C1917] p-0.5 shrink-0" aria-label="Tampilkan atau sembunyikan kata sandi" title="Tampilkan / Sembunyikan Kata Sandi">
                            <svg id="eye-open-icon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            <svg id="eye-closed-icon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-[#B91C1C] text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs py-1">
                    <label class="cursor-pointer inline-flex items-center gap-2">
                        <input type="checkbox" name="remember" class="checkbox checkbox-xs checkbox-primary rounded" />
                        <span class="text-xs text-[#57534E]">Ingat Saya</span>
                    </label>
                    <button type="button" onclick="document.getElementById('forgot-password-note').classList.toggle('hidden')" class="text-xs font-medium text-[#2D5A3D] hover:underline">
                        Lupa Kata Sandi?
                    </button>
                </div>

                <div id="forgot-password-note" class="hidden p-2.5 rounded-lg bg-[#FAF9F6] border border-[#E2DFD7] text-[11px] text-[#57534E]">
                    Untuk mengatur ulang kata sandi, silakan hubungi Kepala TPQ / Pengurus TPQ Annur Bogor.
                </div>

                <button type="submit" class="btn btn-primary w-full rounded-lg font-semibold text-sm">
                    Masuk ke Sistem
                </button>
            </form>

            <!-- Demo Login Fast Picker -->
            <div class="mt-6 pt-4 border-t border-[#E2DFD7]">
                <p class="text-[11px] font-semibold text-[#78716C] text-center mb-2">Login Cepat Demo (Pengujian):</p>
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <button type="button" onclick="fillAccount('kepala@tpqannur.com', 'admin123')" class="btn btn-outline btn-xs rounded-md border-[#CFCAC0] text-[#1C1917] hover:bg-[#F3F1EC]" title="Kepala TPQ / SuperAdmin">
                        Kepala TPQ
                    </button>
                    <button type="button" onclick="fillAccount('ustadzah.fatimah@tpqannur.com', 'guru123')" class="btn btn-outline btn-xs rounded-md border-[#C2D6C8] text-[#1E402B] hover:bg-[#EBF2ED]" title="Guru / Ustadzah">
                        Ustadzah
                    </button>
                    <button type="button" onclick="fillAccount('budi.rahman@gmail.com', 'ortu123')" class="btn btn-outline btn-xs rounded-md border-[#F5D08A] text-[#92400E] hover:bg-[#FEF3C7]" title="Wali Santri">
                        Wali Santri
                    </button>
                </div>
                <p class="text-[10px] text-center text-[#78716C] mt-2">
                    Klik salah satu peran di atas untuk mengisi email & kata sandi otomatis.
                </p>
            </div>
        </div>

        <p class="text-center text-xs text-[#78716C] mt-6">
            © {{ date('Y') }} TPQ Annur Bogor. Hak cipta dilindungi.
        </p>
    </div>

    <script>
        function fillAccount(email, pass) {
            document.getElementById('email-field').value = email;
            document.getElementById('password-field').value = pass;
        }

        function togglePasswordVisibility() {
            const input = document.getElementById('password-field');
            const eyeOpen = document.getElementById('eye-open-icon');
            const eyeClosed = document.getElementById('eye-closed-icon');
            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }
    </script>

    <!-- Alert Popup Component -->
    <x-alert-popup />
</body>
</html>
