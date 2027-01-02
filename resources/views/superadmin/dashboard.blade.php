@extends('layouts.superadmin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <!-- Header 1 Baris -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E2DFD7]">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1C1917] tracking-tight">
                Ringkasan Operasional — {{ Auth::user()->name }}
            </h1>
            <p class="text-xs text-[#78716C] mt-1 tabular-nums">
                {{ $tanggalHariIni }} • Waktu Indonesia Barat (WIB)
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('superadmin.santri.create') }}" class="btn btn-sm btn-primary rounded-lg text-xs font-semibold">
                + Tambah Santri
            </a>
            <a href="{{ route('superadmin.guru.create') }}" class="btn btn-sm btn-outline btn-primary rounded-lg text-xs font-semibold">
                + Tambah Guru
            </a>
            <a href="{{ route('superadmin.laporan.index') }}" class="btn btn-sm btn-ghost border border-[#E2DFD7] bg-white hover:bg-[#F3F1EC] rounded-lg text-xs font-semibold text-[#57534E]">
                Cetak Rapor PDF
            </a>
        </div>
    </div>

    <!-- Fokus Perhatian Harian -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Status Presensi Hari Ini -->
        <div class="tpq-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#78716C]">Presensi Hari Ini</span>
                    @if($stats['presensi_hari_ini'] === 0)
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-[#FEF3C7] text-[#92400E] border border-[#F5D08A]">Belum Diisi</span>
                    @elseif($stats['presensi_hari_ini'] < $stats['santri_aktif'])
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-[#F3F1EC] text-[#57534E] border border-[#D6D2C9]">Sebagian</span>
                    @else
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-[#EBF2ED] text-[#1E402B] border border-[#C2D6C8]">Lengkap</span>
                    @endif
                </div>
                <div class="mt-3 flex items-baseline gap-2">
                    <span class="text-3xl font-bold text-[#1C1917] tabular-nums">{{ $stats['presensi_hari_ini'] }}</span>
                    <span class="text-sm text-[#78716C] tabular-nums">/ {{ $stats['santri_aktif'] }} santri aktif</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-[#E2DFD7] flex items-center justify-between text-xs text-[#57534E] tabular-nums">
                <span>Hadir: <b class="text-[#2D5A3D]">{{ $stats['hadir_hari_ini'] }}</b></span>
                <span>Alpa: <b class="{{ $stats['alpa_hari_ini'] > 0 ? 'text-[#B91C1C]' : 'text-[#57534E]' }}">{{ $stats['alpa_hari_ini'] }}</b></span>
            </div>
        </div>

        <!-- Rekap Setoran Bulan Ini -->
        <div class="tpq-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#78716C]">Setoran {{ $bulanIni }}</span>
                    <span class="text-xs text-[#78716C] tabular-nums">Total: <b class="text-[#1C1917]">{{ $rekapSetoran['total'] }}</b></span>
                </div>
                <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                    <div class="p-2 rounded-lg bg-[#EBF2ED] border border-[#C2D6C8]">
                        <div class="text-lg font-bold text-[#1E402B] tabular-nums">{{ $rekapSetoran['mumtaz'] }}</div>
                        <div class="text-[11px] text-[#2D5A3D] font-medium">Mumtaz</div>
                    </div>
                    <div class="p-2 rounded-lg bg-[#F3F1EC] border border-[#D6D2C9]">
                        <div class="text-lg font-bold text-[#1C1917] tabular-nums">{{ $rekapSetoran['jayyid'] }}</div>
                        <div class="text-[11px] text-[#57534E] font-medium">Jayyid</div>
                    </div>
                    <div class="p-2 rounded-lg bg-[#FEF3C7] border border-[#F5D08A]">
                        <div class="text-lg font-bold text-[#92400E] tabular-nums">{{ $rekapSetoran['mengulang'] }}</div>
                        <div class="text-[11px] text-[#B45309] font-medium">Mengulang</div>
                    </div>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-[#E2DFD7] text-xs text-[#78716C]">
                Evaluasi kelancaran hafalan bulan berjalan
            </div>
        </div>

        <!-- Santri Perlu Perhatian (Alpa >= 2 dalam 30 hari) -->
        <div class="tpq-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#78716C]">Santri Perlu Perhatian</span>
                    <span class="text-[11px] text-[#78716C]">30 hari terakhir</span>
                </div>
                @if($santriPerluPerhatian->isEmpty())
                    <p class="text-xs text-[#57534E] py-4">
                        Tidak ada santri dengan ketidakhadiran (Alpa) berulang dalam 30 hari terakhir.
                    </p>
                @else
                    <ul class="divide-y divide-[#E2DFD7]">
                        @foreach($santriPerluPerhatian as $santri)
                            <li class="py-2 flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <div class="font-semibold text-[#1C1917] truncate">{{ $santri->nama_lengkap }}</div>
                                    <div class="text-[11px] text-[#78716C]">{{ $santri->jilid_kelas }}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-[#FEE2E2] text-[#991B1B] border border-[#FCA5A5] font-semibold tabular-nums shrink-0">
                                    {{ $santri->alpa_count }}x Alpa
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div class="mt-3 pt-2 border-t border-[#E2DFD7] text-right">
                <a href="{{ route('superadmin.santri.index') }}" class="text-xs font-semibold text-[#2D5A3D] hover:underline">
                    Lihat Data Santri →
                </a>
            </div>
        </div>
    </div>

    <!-- Grafik Sederhana & Relevan -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- Tren Kehadiran 4 Minggu Terakhir -->
        <div class="tpq-card p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-[#1C1917]">Tren Kehadiran 4 Minggu Terakhir</h2>
                    <p class="text-xs text-[#78716C]">Persentase kehadiran (Hadir) per pekan</p>
                </div>
            </div>

            <div class="grid grid-cols-4 gap-2 sm:gap-3 items-end h-36 pt-4">
                @foreach($trenKehadiran as $week)
                    <div class="flex flex-col items-center justify-end h-full gap-1.5 min-w-0" title="{{ $week['total'] > 0 ? $week['total'].' presensi tercatat' : 'Belum ada data presensi' }}">
                        <span class="text-[11px] sm:text-xs font-semibold tabular-nums {{ $week['total'] > 0 ? 'text-[#1C1917]' : 'text-[#78716C]' }}">
                            {{ $week['total'] > 0 ? $week['percent'].'%' : '-' }}
                        </span>
                        <div class="w-full max-w-12 bg-[#F3F1EC] rounded-md h-24 flex items-end overflow-hidden border border-[#E2DFD7]">
                            @if($week['total'] > 0)
                                <div class="w-full bg-[#2D5A3D] rounded-t-sm transition-all" style="height: {{ $week['percent'] }}%"></div>
                            @endif
                        </div>
                        <span class="text-[10px] sm:text-[11px] text-[#78716C] tabular-nums text-center leading-tight">{{ $week['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Distribusi Santri per Jilid -->
        <div class="tpq-card p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-[#1C1917]">Distribusi Santri per Jilid / Kelas</h2>
                    <p class="text-xs text-[#78716C]">Sebaran {{ $stats['santri_aktif'] }} santri aktif saat ini</p>
                </div>
            </div>

            @if($distribusiJilid->isEmpty())
                <p class="text-xs text-[#78716C] py-6 text-center">Belum ada data santri aktif.</p>
            @else
                <div class="space-y-2.5">
                    @foreach($distribusiJilid as $row)
                        <div class="flex items-center gap-3 text-xs">
                            <span class="w-20 font-medium text-[#57534E] shrink-0">{{ $row['label'] }}</span>
                            <div class="flex-1 h-2.5 bg-[#F3F1EC] rounded-full overflow-hidden border border-[#E2DFD7]">
                                <div class="h-full bg-[#2D5A3D] rounded-full" style="width: {{ $row['percent'] }}%"></div>
                            </div>
                            <span class="w-16 text-right font-semibold text-[#1C1917] tabular-nums shrink-0">{{ $row['count'] }} ({{ $row['percent'] }}%)</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Ringkasan Master Data (Sekunder) -->
    <div class="tpq-card p-3 sm:p-4">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-4 sm:divide-x divide-[#E2DFD7]">
            <a href="{{ route('superadmin.santri.index') }}" class="flex items-center justify-between gap-2 p-2.5 sm:p-1 sm:px-2 border border-[#E2DFD7] sm:border-0 hover:bg-[#FAF9F6] rounded-lg transition-colors">
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#78716C]">Santri Aktif</div>
                    <div class="text-base sm:text-lg font-bold text-[#1C1917] tabular-nums">{{ $stats['santri_aktif'] }} <span class="text-xs font-normal text-[#78716C]">/ {{ $stats['total_santri'] }}</span></div>
                </div>
                <span class="text-xs text-[#2D5A3D] font-semibold shrink-0">→</span>
            </a>
            <a href="{{ route('superadmin.guru.index') }}" class="flex items-center justify-between gap-2 p-2.5 sm:p-1 sm:pl-4 border border-[#E2DFD7] sm:border-0 hover:bg-[#FAF9F6] rounded-lg transition-colors">
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#78716C]">Data Guru</div>
                    <div class="text-base sm:text-lg font-bold text-[#1C1917] tabular-nums">{{ $stats['total_guru'] }}</div>
                </div>
                <span class="text-xs text-[#2D5A3D] font-semibold shrink-0">→</span>
            </a>
            <a href="{{ route('superadmin.orang_tua.index') }}" class="flex items-center justify-between gap-2 p-2.5 sm:p-1 sm:pl-4 border border-[#E2DFD7] sm:border-0 hover:bg-[#FAF9F6] rounded-lg transition-colors">
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#78716C]">Data Wali Santri</div>
                    <div class="text-base sm:text-lg font-bold text-[#1C1917] tabular-nums">{{ $stats['total_orang_tua'] }}</div>
                </div>
                <span class="text-xs text-[#2D5A3D] font-semibold shrink-0">→</span>
            </a>
            <a href="{{ route('superadmin.surah.index') }}" class="flex items-center justify-between gap-2 p-2.5 sm:p-1 sm:pl-4 border border-[#E2DFD7] sm:border-0 hover:bg-[#FAF9F6] rounded-lg transition-colors">
                <div class="min-w-0">
                    <div class="text-[11px] font-medium text-[#78716C]">Referensi Surah</div>
                    <div class="text-base sm:text-lg font-bold text-[#1C1917] tabular-nums">{{ $stats['total_surah'] }}</div>
                </div>
                <span class="text-xs text-[#2D5A3D] font-semibold shrink-0">→</span>
            </a>
        </div>
    </div>
</div>
@endsection
