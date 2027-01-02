@extends('layouts.guru')

@section('title', 'Rekapitulasi Presensi Santri')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-base-content">Rekapitulasi Presensi Santri</h1>
            <p class="text-xs text-base-content/60">Ringkasan kehadiran santri per bulan dan jilid kelas</p>
        </div>
        <a href="{{ route('guru.presensi.index') }}" class="btn btn-ghost btn-sm text-xs">
            ← Kembali ke Input Presensi
        </a>
    </div>

    <!-- Filter Card -->
    <div class="card bg-base-100 shadow-sm border border-base-300">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('guru.presensi.rekap') }}" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                <select name="bulan" class="select select-bordered select-sm w-full sm:w-auto text-xs">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                        </option>
                    @endfor
                </select>

                <select name="tahun" class="select select-bordered select-sm w-full sm:w-auto text-xs">
                    @for($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>

                <select name="jilid" class="select select-bordered select-sm w-full sm:w-auto text-xs">
                    <option value="">-- Semua Jilid --</option>
                    @foreach($daftarJilid as $j)
                        <option value="{{ $j }}" {{ $selectedJilid === $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>

                <div class="flex gap-2 w-full sm:w-auto">
                    <button type="submit" class="btn btn-sm btn-outline btn-primary text-xs flex-1 sm:flex-none">
                        Cari / Filter
                    </button>
                    @if($selectedJilid || $bulan != date('n') || $tahun != date('Y'))
                        <a href="{{ route('guru.presensi.rekap') }}" class="btn btn-sm btn-ghost text-xs">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        @php
            $totalSantri = $santriList->count();
            $totalHadir = 0;
            $totalIzin = 0;
            $totalSakit = 0;
            $totalAlpa = 0;
            
            foreach($santriList as $santri) {
                $totalHadir += $santri->presensi->where('status', 'Hadir')->count();
                $totalIzin += $santri->presensi->where('status', 'Izin')->count();
                $totalSakit += $santri->presensi->where('status', 'Sakit')->count();
                $totalAlpa += $santri->presensi->where('status', 'Alpa')->count();
            }
        @endphp

        <div class="tpq-card p-4">
            <div class="text-xs text-[#78716C]">Total Hadir</div>
            <div class="text-2xl font-bold text-[#2D5A3D] tabular-nums mt-1">{{ $totalHadir }}</div>
            <div class="text-[11px] text-[#78716C]">Kehadiran santri</div>
        </div>

        <div class="tpq-card p-4">
            <div class="text-xs text-[#78716C]">Total Izin</div>
            <div class="text-2xl font-bold text-[#57534E] tabular-nums mt-1">{{ $totalIzin }}</div>
            <div class="text-[11px] text-[#78716C]">Izin resmi</div>
        </div>

        <div class="tpq-card p-4">
            <div class="text-xs text-[#78716C]">Total Sakit</div>
            <div class="text-2xl font-bold text-[#B45309] tabular-nums mt-1">{{ $totalSakit }}</div>
            <div class="text-[11px] text-[#78716C]">Sakit</div>
        </div>

        <div class="tpq-card p-4">
            <div class="text-xs text-[#78716C]">Total Alpa</div>
            <div class="text-2xl font-bold text-[#B91C1C] tabular-nums mt-1">{{ $totalAlpa }}</div>
            <div class="text-[11px] text-[#78716C]">Tanpa keterangan</div>
        </div>
    </div>

    <!-- Rekap Table -->
    <div class="card bg-base-100 shadow-sm border border-base-300">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm">
                    <thead class="bg-base-200 text-base-content/70 text-xs">
                        <tr>
                            <th class="text-center">No</th>
                            <th>NIS</th>
                            <th>Nama Santri</th>
                            <th class="text-center">Jilid</th>
                            <th class="text-center bg-success/10">Hadir</th>
                            <th class="text-center bg-info/10">Izin</th>
                            <th class="text-center bg-warning/10">Sakit</th>
                            <th class="text-center bg-error/10">Alpa</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">% Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($santriList as $index => $santri)
                            @php
                                $hadir = $santri->presensi->where('status', 'Hadir')->count();
                                $izin = $santri->presensi->where('status', 'Izin')->count();
                                $sakit = $santri->presensi->where('status', 'Sakit')->count();
                                $alpa = $santri->presensi->where('status', 'Alpa')->count();
                                $total = $santri->presensi->count();
                                $persentase = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;
                            @endphp
                            <tr class="hover:bg-[#FAF9F6]">
                                <td class="text-xs text-[#78716C] text-center tabular-nums">{{ $index + 1 }}</td>
                                <td class="text-xs font-semibold text-[#1E402B] tabular-nums">{{ $santri->nis }}</td>
                                <td>
                                    <div class="font-semibold text-xs text-[#1C1917]">{{ $santri->nama_lengkap }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-medium bg-[#F3F1EC] text-[#57534E] border border-[#D6D2C9] whitespace-nowrap">{{ $santri->jilid_kelas }}</span>
                                </td>
                                <td class="text-center font-bold text-xs text-[#2D5A3D] tabular-nums">{{ $hadir }}</td>
                                <td class="text-center font-bold text-xs text-[#57534E] tabular-nums">{{ $izin }}</td>
                                <td class="text-center font-bold text-xs text-[#B45309] tabular-nums">{{ $sakit }}</td>
                                <td class="text-center font-bold text-xs text-[#B91C1C] tabular-nums">{{ $alpa }}</td>
                                <td class="text-center font-bold text-xs text-[#1C1917] tabular-nums">{{ $total }}</td>
                                <td class="text-center">
                                    @if($total > 0)
                                        <x-attendance-badge :percentage="$persentase" />
                                    @else
                                        <span class="text-xs text-[#78716C]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-8 text-base-content/50 text-xs">
                                    Tidak ada data presensi untuk periode yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
