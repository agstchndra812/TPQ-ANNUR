@extends('layouts.guru')

@section('title', 'Dashboard Guru')

@section('content')
<div class="space-y-6">
    <!-- Header 1 Baris (tanpa duplikasi gelar Ustadz/ah) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E2DFD7]">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1C1917] tracking-tight">
                {{ Auth::user()->guruGreeting() }}
            </h1>
            <p class="text-xs text-[#78716C] mt-1 tabular-nums">
                {{ $tanggalHariIni }} • Waktu Indonesia Barat (WIB)
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('guru.presensi.index') }}" class="btn btn-sm btn-primary rounded-lg text-xs font-semibold">
                Input Presensi
            </a>
            <a href="{{ route('guru.setoran.create') }}" class="btn btn-sm btn-outline btn-primary rounded-lg text-xs font-semibold">
                + Catat Setoran
            </a>
        </div>
    </div>

    <!-- 2 Aksi Utama Saat Mengajar -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Kartu 1: Presensi Hari Ini -->
        <div class="tpq-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <h2 class="text-base font-bold text-[#1C1917]">Presensi Hari Ini</h2>
                    @if($presensiSudahDisimpan)
                        <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#EBF2ED] text-[#1E402B] border border-[#C2D6C8] tabular-nums">
                            Sudah disimpan pukul {{ $waktuSimpanPresensi }} WIB
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#FEF3C7] text-[#92400E] border border-[#F5D08A]">
                            Belum disimpan
                        </span>
                    @endif
                </div>

                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-3xl font-bold text-[#1C1917] tabular-nums">{{ $stats['presensi_hari_ini'] }}</span>
                    <span class="text-sm text-[#78716C] tabular-nums">/ {{ $stats['total_santri'] }} santri aktif tercatat</span>
                </div>
                <p class="text-xs text-[#57534E] mt-1 tabular-nums">
                    @if($presensiSudahDisimpan)
                        Hadir hari ini: <b class="text-[#2D5A3D]">{{ $stats['hadir_hari_ini'] }} santri</b>
                    @else
                        Catat kehadiran santri sebelum memulai sesi setoran.
                    @endif
                </p>
            </div>

            <div class="mt-5 pt-4 border-t border-[#E2DFD7] flex flex-wrap gap-2">
                <a href="{{ route('guru.presensi.index') }}" class="btn btn-sm btn-primary rounded-lg text-xs font-semibold">
                    {{ $presensiSudahDisimpan ? 'Perbarui Presensi' : 'Input Presensi Sekarang' }}
                </a>
                <a href="{{ route('guru.presensi.rekap') }}" class="btn btn-sm btn-ghost border border-[#E2DFD7] rounded-lg text-xs font-semibold text-[#57534E]">
                    Rekap Bulanan
                </a>
            </div>
        </div>

        <!-- Kartu 2: Input Setoran Cepat -->
        <div class="tpq-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-[#1C1917]">Setoran Hafalan Hari Ini</h2>
                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#F3F1EC] text-[#57534E] border border-[#D6D2C9] tabular-nums">
                        {{ $stats['setoran_hari_ini'] }} Setoran
                    </span>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="p-3 rounded-lg bg-[#FAF9F6] border border-[#E2DFD7]">
                        <div class="text-xs text-[#78716C]">Ziyadah (Baru)</div>
                        <div class="text-2xl font-bold text-[#1C1917] tabular-nums mt-0.5">{{ $stats['ziyadah_hari_ini'] }}</div>
                    </div>
                    <div class="p-3 rounded-lg bg-[#FAF9F6] border border-[#E2DFD7]">
                        <div class="text-xs text-[#78716C]">Muraja'ah (Ulang)</div>
                        <div class="text-2xl font-bold text-[#1C1917] tabular-nums mt-0.5">{{ $stats['murajaah_hari_ini'] }}</div>
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-[#E2DFD7] flex flex-wrap gap-2">
                <a href="{{ route('guru.setoran.create') }}" class="btn btn-sm btn-primary rounded-lg text-xs font-semibold">
                    + Catat Setoran Cepat
                </a>
                <a href="{{ route('guru.setoran.index') }}" class="btn btn-sm btn-ghost border border-[#E2DFD7] rounded-lg text-xs font-semibold text-[#57534E]">
                    Daftar Setoran
                </a>
            </div>
        </div>
    </div>

    <!-- Daftar Fokus: Santri Perlu Perhatian & Setoran Hari Ini -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- Santri yang Perlu Perhatian -->
        <div class="tpq-card p-5">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-sm font-bold text-[#1C1917]">Santri yang Perlu Perhatian</h2>
                    <p class="text-xs text-[#78716C]">Status Mengulang atau belum setor lebih dari 7 hari</p>
                </div>
            </div>

            @if($santriPerluPerhatian->isEmpty())
                <div class="py-8 text-center text-xs text-[#78716C]">
                    Semua santri aktif terpantau lancar dan rutin menyetor hafalan.
                </div>
            @else
                <ul class="divide-y divide-[#E2DFD7]">
                    @foreach($santriPerluPerhatian as $item)
                        <li class="py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-[#1C1917] truncate">
                                    {{ $item['santri']->nama_lengkap }}
                                    <span class="font-normal text-[#78716C]">({{ $item['santri']->jilid_kelas }})</span>
                                </div>
                                <div class="text-[11px] text-[#78716C] truncate">{{ $item['detail'] }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold shrink-0 border {{ $item['tone'] === 'warning' ? 'bg-[#FEF3C7] text-[#92400E] border-[#F5D08A]' : 'bg-[#F3F1EC] text-[#57534E] border-[#D6D2C9]' }}">
                                {{ $item['alasan'] }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Setoran Terbaru Hari Ini -->
        <div class="tpq-card p-5">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-sm font-bold text-[#1C1917]">Setoran Tercatat Hari Ini</h2>
                    <p class="text-xs text-[#78716C]">5 pencatatan setoran terbaru</p>
                </div>
                <a href="{{ route('guru.setoran.index') }}" class="text-xs font-semibold text-[#2D5A3D] hover:underline">
                    Semua →
                </a>
            </div>

            @if($setoranHariIni->isEmpty())
                <div class="py-8 text-center text-xs text-[#78716C]">
                    Belum ada setoran yang dicatat hari ini.
                </div>
            @else
                <ul class="divide-y divide-[#E2DFD7]">
                    @foreach($setoranHariIni as $setoran)
                        <li class="py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-[#1C1917] truncate">{{ $setoran->santri->nama_lengkap }}</div>
                                <div class="text-[11px] text-[#78716C] truncate">
                                    {{ $setoran->surah->nama_surah }} • Ayat {{ $setoran->ayat_mulai }}–{{ $setoran->ayat_selesai }}
                                    ({{ $setoran->jenis === 'ziyadah' ? 'Ziyadah' : "Muraja'ah" }})
                                </div>
                            </div>
                            <x-nilai-badge :nilai="$setoran->nilai" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
