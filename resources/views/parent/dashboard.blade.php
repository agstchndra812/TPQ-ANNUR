@extends('layouts.parent')

@section('title', 'Monitoring Perkembangan Santri')

@section('content')
<div class="space-y-6">
    <!-- Segmented Tab Pemilih Anak (tanpa prefix mentah L - / P -) -->
    @if($santriList->count() > 1)
        <div class="tpq-card p-3 sm:p-4">
            <span class="text-[11px] font-semibold text-[#78716C] uppercase tracking-wider mb-2 block">Pilih Ananda</span>
            <div class="flex flex-col sm:inline-flex sm:flex-row flex-wrap gap-1.5 p-1 bg-[#F3F1EC] rounded-lg border border-[#E2DFD7] w-full sm:w-auto">
                @foreach($santriList as $child)
                    @php
                        $isActive = $activeSantri && $activeSantri->id === $child->id;
                    @endphp
                    <a href="{{ route('parent.dashboard', ['santri_id' => $child->id]) }}"
                       class="px-3 py-2 sm:py-1.5 rounded-md text-xs font-semibold transition-colors flex items-center justify-between sm:justify-start gap-2 {{ $isActive ? 'bg-white text-[#1E402B] border border-[#E2DFD7] shadow-xs' : 'text-[#57534E] hover:text-[#1C1917]' }}">
                        <span class="truncate">{{ $child->nama_lengkap }}</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-medium shrink-0 {{ $isActive ? 'bg-[#EBF2ED] text-[#1E402B]' : 'bg-[#E2DFD7]/60 text-[#57534E]' }}">
                            {{ $child->jilid_kelas }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if(!$activeSantri)
        <div class="tpq-card text-center p-8">
            <div class="p-3 bg-[#FEF3C7] text-[#B45309] rounded-full w-12 h-12 mx-auto mb-3 flex items-center justify-center border border-[#F5D08A]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <h2 class="text-base font-bold text-[#1C1917]">Belum Ada Data Santri Terhubung</h2>
            <p class="text-xs text-[#78716C] max-w-sm mx-auto mt-1">Akun wali santri Anda belum dihubungkan ke data santri. Silakan hubungi ustadz/pengurus TPQ Annur untuk penautan akun.</p>
        </div>
    @else
        <!-- Profil Santri & Tombol Rapor PDF -->
        <div class="tpq-card p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3 sm:gap-4 min-w-0 w-full sm:w-auto">
                    <div class="w-12 h-12 rounded-xl bg-[#2D5A3D] flex items-center justify-center text-lg font-bold text-white shrink-0 select-none">
                        {{ strtoupper(mb_substr($activeSantri->nama_lengkap, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h1 class="text-lg sm:text-xl font-bold text-[#1C1917]">{{ $activeSantri->nama_lengkap }}</h1>
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-[#F3F1EC] text-[#57534E] border border-[#D6D2C9]">
                                {{ $activeSantri->jenis_kelamin === 'L' ? 'Putra' : 'Putri' }}
                            </span>
                        </div>
                        <div class="text-xs text-[#78716C] flex flex-wrap gap-x-2.5 gap-y-1 mt-1 tabular-nums">
                            <span>NIS: <b class="text-[#1C1917]">{{ $activeSantri->nis }}</b></span>
                            <span>•</span>
                            <span>Tingkat: <b class="text-[#2D5A3D]">{{ $activeSantri->jilid_kelas }}</b></span>
                            @if($activeSantri->tanggal_lahir)
                                <span>•</span>
                                <span>Lahir: <b class="text-[#1C1917]">{{ $activeSantri->tanggal_lahir->locale('id')->isoFormat('D MMM Y') }}</b></span>
                            @endif
                        </div>
                    </div>
                </div>

                <a href="{{ route('parent.rapor', [$activeSantri, 'bulan' => $currentMonth, 'tahun' => $currentYear]) }}" target="_blank" class="btn btn-sm btn-primary rounded-lg text-xs font-semibold shrink-0 w-full sm:w-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Unduh Rapor PDF ({{ $currentMonthName }})
                </a>
            </div>
        </div>

        <!-- Catatan Guru Terbaru (Ditonjolkan di Atas) -->
        @if($latestCatatanSetoran)
            <div class="tpq-card p-4 sm:p-5 border-l-4 border-l-[#2D5A3D]">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-1.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#2D5A3D]">Catatan Guru Terbaru</span>
                    <span class="text-[11px] text-[#78716C] tabular-nums">
                        Surah {{ $latestCatatanSetoran->surah->nama_surah }} • {{ $latestCatatanSetoran->tanggal_setoran->locale('id')->isoFormat('D MMM Y') }}
                    </span>
                </div>
                <p class="text-sm text-[#1C1917] leading-relaxed">
                    "{{ $latestCatatanSetoran->catatan }}"
                </p>
            </div>
        @endif

        <!-- Ringkasan Progres Visual -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Kehadiran Bulan Ini (Warna konsisten dengan Rekap Guru) -->
            <div class="tpq-card p-4">
                <span class="text-[11px] font-semibold text-[#78716C] uppercase tracking-wider">Kehadiran ({{ $currentMonthName }})</span>
                <div class="text-2xl mt-1">
                    @if($stats['totalPresensi'] > 0 && $stats['persentaseKehadiran'] !== null)
                        <x-attendance-badge :percentage="$stats['persentaseKehadiran']" size="lg" />
                    @else
                        <span class="font-bold text-[#78716C] tabular-nums">-</span>
                    @endif
                </div>
                @if($stats['totalPresensi'] > 0)
                    <div class="flex flex-wrap gap-1.5 mt-2 text-[11px] tabular-nums">
                        <span class="px-1.5 py-0.5 rounded bg-[#EBF2ED] text-[#1E402B] font-semibold">H: {{ $stats['totalHadir'] }}</span>
                        <span class="px-1.5 py-0.5 rounded bg-[#F3F1EC] text-[#57534E] font-semibold">I: {{ $stats['totalIzin'] }}</span>
                        <span class="px-1.5 py-0.5 rounded bg-[#FEF3C7] text-[#92400E] font-semibold">S: {{ $stats['totalSakit'] }}</span>
                        <span class="px-1.5 py-0.5 rounded bg-[#FEE2E2] text-[#991B1B] font-semibold">A: {{ $stats['totalAlpa'] }}</span>
                    </div>
                @else
                    <div class="text-[11px] text-[#78716C] mt-2 italic">Belum ada data presensi bulan ini</div>
                @endif
            </div>

            <!-- Setoran Ziyadah (Baru) -->
            <div class="tpq-card p-4">
                <span class="text-[11px] font-semibold text-[#78716C] uppercase tracking-wider">Hafalan Baru (Ziyadah)</span>
                <div class="text-2xl font-bold text-[#1C1917] mt-1 tabular-nums">
                    {{ $stats['totalZiyadah'] }} <span class="text-xs font-normal text-[#78716C]">Kali Setor</span>
                </div>
                <div class="text-[11px] text-[#57534E] mt-2 truncate">
                    @if($stats['latestZiyadah'])
                        Terakhir: <b class="text-[#1C1917]">{{ $stats['latestZiyadah']->surah->nama_surah }} ({{ $stats['latestZiyadah']->ayat_mulai }}–{{ $stats['latestZiyadah']->ayat_selesai }})</b>
                    @else
                        <span class="italic text-[#78716C]">Belum ada setoran</span>
                    @endif
                </div>
            </div>

            <!-- Setoran Muraja'ah (Pengulangan) -->
            <div class="tpq-card p-4">
                <span class="text-[11px] font-semibold text-[#78716C] uppercase tracking-wider">Muraja'ah (Pengulangan)</span>
                <div class="text-2xl font-bold text-[#1C1917] mt-1 tabular-nums">
                    {{ $stats['totalMurajaah'] }} <span class="text-xs font-normal text-[#78716C]">Kali Ulang</span>
                </div>
                <div class="text-[11px] text-[#57534E] mt-2 truncate">
                    @if($stats['latestMurajaah'])
                        Terakhir: <b class="text-[#1C1917]">{{ $stats['latestMurajaah']->surah->nama_surah }} ({{ $stats['latestMurajaah']->ayat_mulai }}–{{ $stats['latestMurajaah']->ayat_selesai }})</b>
                    @else
                        <span class="italic text-[#78716C]">Belum ada muraja'ah</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Riwayat Setoran Hafalan -->
        <div class="tpq-card p-5">
            <div class="mb-3">
                <h2 class="text-base font-bold text-[#1C1917]">Riwayat Setoran Hafalan</h2>
                <p class="text-xs text-[#78716C]">Catatan perkembangan hafalan dan evaluasi dari ustadz/ustadzah</p>
            </div>

            @if($recentSetoran->isEmpty())
                <div class="text-center py-8 text-[#78716C] text-xs italic">
                    Belum ada catatan setoran untuk santri ini.
                </div>
            @else
                <div class="divide-y divide-[#E2DFD7]">
                    @foreach($recentSetoran as $setoran)
                        <div class="py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                            <div class="space-y-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-bold text-sm text-[#1E402B]">
                                        Surah {{ $setoran->surah->nama_surah }}
                                    </span>
                                    <span class="text-xs font-medium text-[#57534E] tabular-nums">
                                        Ayat {{ $setoran->ayat_mulai }}–{{ $setoran->ayat_selesai }}
                                    </span>
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold {{ $setoran->jenis === 'ziyadah' ? 'bg-[#EBF2ED] text-[#1E402B]' : 'bg-[#F3F1EC] text-[#57534E]' }}">
                                        {{ $setoran->jenis === 'ziyadah' ? 'Ziyadah' : "Muraja'ah" }}
                                    </span>
                                </div>
                                @if($setoran->catatan)
                                    <div class="text-xs text-[#57534E] bg-[#FAF9F6] px-2.5 py-1.5 rounded-md border border-[#E2DFD7]">
                                        "{{ $setoran->catatan }}"
                                    </div>
                                @endif
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-1 shrink-0">
                                <x-nilai-badge :nilai="$setoran->nilai" variant="parent" />
                                <span class="text-[11px] text-[#78716C] tabular-nums">
                                    {{ $setoran->tanggal_setoran->locale('id')->isoFormat('D MMM Y') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Riwayat Presensi -->
        <div class="tpq-card p-5">
            <h2 class="text-base font-bold text-[#1C1917] mb-0.5">Riwayat Presensi Terakhir</h2>
            <p class="text-xs text-[#78716C] mb-3">Catatan kehadiran mengaji harian</p>

            @if($recentPresensi->isEmpty())
                <div class="text-center py-6 text-[#78716C] text-xs italic">
                    Belum ada data presensi tercatat.
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2">
                    @foreach($recentPresensi as $p)
                        @php
                            $statusClass = match($p->status) {
                                'Hadir' => 'bg-[#EBF2ED] text-[#1E402B] border-[#C2D6C8]',
                                'Izin' => 'bg-[#F3F1EC] text-[#57534E] border-[#D6D2C9]',
                                'Sakit' => 'bg-[#FEF3C7] text-[#92400E] border-[#F5D08A]',
                                default => 'bg-[#FEE2E2] text-[#991B1B] border-[#FCA5A5]',
                            };
                        @endphp
                        <div class="p-2.5 rounded-lg border border-[#E2DFD7] bg-[#FAF9F6] text-center">
                            <div class="text-xs font-semibold text-[#1C1917] tabular-nums">{{ $p->tanggal->format('d/m/Y') }}</div>
                            <div class="mt-1">
                                <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold border {{ $statusClass }}">{{ $p->status }}</span>
                            </div>
                            @if($p->keterangan)
                                <div class="text-[10px] text-[#78716C] truncate mt-1" title="{{ $p->keterangan }}">
                                    {{ $p->keterangan }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
