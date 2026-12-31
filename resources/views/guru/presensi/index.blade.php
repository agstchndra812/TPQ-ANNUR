@extends('layouts.guru')

@section('title', 'Input Presensi Harian')

@section('content')
<div class="max-w-4xl mx-auto space-y-4">
    <!-- Header Ringkas -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 flex-wrap">
                <h1 class="text-xl sm:text-2xl font-bold text-[#1C1917]">Presensi Harian Santri</h1>
                @if($santriList->isNotEmpty())
                    @if($sudahDiisi)
                        <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#EBF2ED] text-[#1E402B] border border-[#C2D6C8] tabular-nums">
                            Sudah Disimpan{{ $waktuSimpan ? ' (pukul '.$waktuSimpan.' WIB)' : '' }}
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#FEF3C7] text-[#92400E] border border-[#F5D08A]">
                            Belum Disimpan (Default: Hadir)
                        </span>
                    @endif
                @endif
            </div>
            <p class="text-xs text-[#78716C] mt-0.5 tabular-nums">
                {{ \Carbon\Carbon::parse($tanggal)->locale('id')->isoFormat('dddd, D MMMM Y') }}
            </p>
            @if($santriList->isNotEmpty() && !$sudahDiisi)
                <p class="text-[11px] text-[#57534E] mt-1">
                    Semua santri otomatis terpilih <b>Hadir</b> sebagai draf awal. Ubah status jika ada yang Izin/Sakit/Alpa, lalu tekan <b>Simpan Presensi</b>.
                </p>
            @endif
        </div>

        <a href="{{ route('guru.presensi.rekap') }}" class="btn btn-outline btn-sm rounded-lg text-xs self-start sm:self-auto border-[#D6D2C9] text-[#57534E]">
            Lihat Rekap Bulanan
        </a>
    </div>

    <!-- Filter Otomatis -->
    <div class="card bg-base-100 shadow-sm border border-base-300">
        <div class="card-body p-3 sm:p-4">
            <form method="GET" action="{{ route('guru.presensi.index') }}" class="grid grid-cols-1 sm:flex sm:flex-wrap items-stretch sm:items-center gap-3">
                <div class="flex items-center gap-2 sm:flex-1 sm:min-w-44">
                    <label for="filter-tanggal" class="text-xs font-semibold text-base-content/70 w-14 sm:w-auto shrink-0">Tanggal</label>
                    <input id="filter-tanggal"
                           type="date"
                           name="tanggal"
                           value="{{ $tanggal }}"
                           onchange="this.form.submit()"
                           class="input input-bordered input-sm w-full text-xs" />
                </div>

                <div class="flex items-center gap-2 sm:flex-1 sm:min-w-44">
                    <label for="filter-jilid" class="text-xs font-semibold text-base-content/70 w-14 sm:w-auto shrink-0">Kelas</label>
                    <select id="filter-jilid"
                            name="jilid"
                            onchange="this.form.submit()"
                            class="select select-bordered select-sm w-full text-xs">
                        <option value="">Semua Jilid / Kelas</option>
                        @foreach($daftarJilid as $j)
                            <option value="{{ $j }}" {{ $selectedJilid === $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>

                @if($selectedJilid || $tanggal !== date('Y-m-d'))
                    <a href="{{ route('guru.presensi.index') }}" class="btn btn-ghost btn-sm text-xs w-full sm:w-auto">
                        Hari Ini
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Form Presensi -->
    <form method="POST" action="{{ route('guru.presensi.store') }}">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal }}" />
        @if($selectedJilid)
            <input type="hidden" name="jilid" value="{{ $selectedJilid }}" />
        @endif

        <div class="card bg-base-100 shadow-sm border border-base-300">
            <!-- Bar Ringkasan & Aksi Cepat -->
            @if($santriList->isNotEmpty())
                <div class="px-4 py-3 border-b border-base-200 flex flex-wrap items-center justify-between gap-2 bg-base-50">
                    <div class="flex flex-wrap items-center gap-1.5 text-xs tabular-nums">
                        <span class="px-2 py-0.5 rounded-md bg-[#EBF2ED] text-[#1E402B] border border-[#C2D6C8] font-semibold">Hadir: <span id="count-Hadir">0</span></span>
                        <span class="px-2 py-0.5 rounded-md bg-[#F3F1EC] text-[#57534E] border border-[#D6D2C9] font-semibold">Izin: <span id="count-Izin">0</span></span>
                        <span class="px-2 py-0.5 rounded-md bg-[#FEF3C7] text-[#92400E] border border-[#F5D08A] font-semibold">Sakit: <span id="count-Sakit">0</span></span>
                        <span class="px-2 py-0.5 rounded-md bg-[#FEE2E2] text-[#991B1B] border border-[#FCA5A5] font-semibold">Alpa: <span id="count-Alpa">0</span></span>
                    </div>

                    <button type="button" onclick="setSemuaHadir()" class="btn btn-xs btn-outline btn-primary rounded-md font-semibold">
                        ✓ Tandai Semua Hadir
                    </button>
                </div>
            @endif

            <!-- Daftar Santri -->
            <div class="divide-y divide-base-200">
                @forelse($santriList as $index => $santri)
                    @php
                        $presensi = $existingPresensi->get($santri->id);
                        $currentStatus = old("presensi.{$loop->index}.status", $presensi ? $presensi->status : 'Hadir');
                        $currentKeterangan = old("presensi.{$loop->index}.keterangan", $presensi ? $presensi->keterangan : '');
                    @endphp
                    <div class="p-3 sm:px-4 sm:py-3 hover:bg-base-200/40 transition-colors flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <input type="hidden" name="presensi[{{ $loop->index }}][santri_id]" value="{{ $santri->id }}" />

                        <!-- Identitas Ringkas Santri -->
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <span class="text-xs font-mono text-base-content/50 w-5 text-right shrink-0">{{ $index + 1 }}.</span>
                            <div class="min-w-0">
                                <div class="font-bold text-sm text-base-content truncate">{{ $santri->nama_lengkap }}</div>
                                <div class="text-[11px] text-base-content/60 flex items-center gap-1.5">
                                    <span>{{ $santri->jilid_kelas }}</span>
                                    <span>•</span>
                                    <span class="font-mono">{{ $santri->nis }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Pilihan Status & Catatan -->
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full md:w-auto shrink-0">
                            <div class="join grid grid-cols-4 sm:inline-flex w-full sm:w-auto">
                                <input class="join-item btn btn-sm px-1.5 sm:px-3 text-xs status-radio {{ $currentStatus === 'Hadir' ? 'btn-success text-white' : 'btn-outline' }}"
                                       type="radio"
                                       name="presensi[{{ $loop->index }}][status]"
                                       value="Hadir"
                                       aria-label="Hadir"
                                       {{ $currentStatus === 'Hadir' ? 'checked' : '' }} />
                                <input class="join-item btn btn-sm px-1.5 sm:px-3 text-xs status-radio {{ $currentStatus === 'Izin' ? 'btn-info text-white' : 'btn-outline' }}"
                                       type="radio"
                                       name="presensi[{{ $loop->index }}][status]"
                                       value="Izin"
                                       aria-label="Izin"
                                       {{ $currentStatus === 'Izin' ? 'checked' : '' }} />
                                <input class="join-item btn btn-sm px-1.5 sm:px-3 text-xs status-radio {{ $currentStatus === 'Sakit' ? 'btn-warning text-white' : 'btn-outline' }}"
                                       type="radio"
                                       name="presensi[{{ $loop->index }}][status]"
                                       value="Sakit"
                                       aria-label="Sakit"
                                       {{ $currentStatus === 'Sakit' ? 'checked' : '' }} />
                                <input class="join-item btn btn-sm px-1.5 sm:px-3 text-xs status-radio {{ $currentStatus === 'Alpa' ? 'btn-error text-white' : 'btn-outline' }}"
                                       type="radio"
                                       name="presensi[{{ $loop->index }}][status]"
                                       value="Alpa"
                                       aria-label="Alpa"
                                       {{ $currentStatus === 'Alpa' ? 'checked' : '' }} />
                            </div>

                            <input type="text"
                                   name="presensi[{{ $loop->index }}][keterangan]"
                                   value="{{ $currentKeterangan }}"
                                   placeholder="Catatan (opsional)"
                                   class="input input-bordered input-sm w-full sm:w-44 text-xs" />
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-base-content/50 text-sm">
                        Tidak ada santri aktif pada filter yang dipilih.
                    </div>
                @endforelse
            </div>

            <!-- Tombol Simpan -->
            @if($santriList->isNotEmpty())
                <div class="p-4 bg-base-100 border-t border-base-200 flex flex-col sm:flex-row justify-between items-center gap-3">
                    <span class="text-xs text-base-content/60">
                        Total <b>{{ $santriList->count() }}</b> santri aktif
                    </span>
                    <button type="submit" class="btn btn-primary rounded-lg text-white font-semibold btn-sm sm:btn-md w-full sm:w-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        Simpan Presensi
                    </button>
                </div>
            @endif
        </div>
    </form>
</div>

<script>
    const statusColorMap = {
        Hadir: 'btn-success',
        Izin: 'btn-info',
        Sakit: 'btn-warning',
        Alpa: 'btn-error',
    };

    function syncPresensiUI() {
        const counts = { Hadir: 0, Izin: 0, Sakit: 0, Alpa: 0 };

        document.querySelectorAll('.status-radio').forEach(radio => {
            Object.values(statusColorMap).forEach(cls => radio.classList.remove(cls));
            radio.classList.remove('text-white', 'btn-outline');

            if (radio.checked) {
                radio.classList.add(statusColorMap[radio.value], 'text-white');
                counts[radio.value]++;
            } else {
                radio.classList.add('btn-outline');
            }
        });

        Object.entries(counts).forEach(([status, total]) => {
            const el = document.getElementById('count-' + status);
            if (el) el.textContent = total;
        });
    }

    function setSemuaHadir() {
        document.querySelectorAll('input[type="radio"][value="Hadir"]').forEach(radio => {
            radio.checked = true;
        });
        syncPresensiUI();
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.status-radio').forEach(radio => {
            radio.addEventListener('change', syncPresensiUI);
        });
        syncPresensiUI();
    });
</script>
@endsection
