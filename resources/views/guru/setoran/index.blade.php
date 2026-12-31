@extends('layouts.guru')

@section('title', 'Catatan Setoran Hafalan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1C1917]">Catatan Setoran Hafalan</h1>
            <p class="text-xs text-[#78716C]">Pencatatan hafalan baru (Ziyadah) dan pengulangan hafalan (Muraja'ah)</p>
        </div>
        <a href="{{ route('guru.setoran.create') }}" class="btn btn-primary btn-sm rounded-lg font-semibold text-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Catat Setoran Baru
        </a>
    </div>

    <!-- Filter Card -->
    <div class="tpq-card p-4">
        <form method="GET" action="{{ route('guru.setoran.index') }}" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama santri..." class="input input-bordered input-sm w-full sm:flex-1 text-xs" />
            
            <select name="santri_id" class="select select-bordered select-sm w-full sm:w-auto text-xs">
                <option value="">-- Semua Santri --</option>
                @foreach($santriList as $s)
                    <option value="{{ $s->id }}" {{ $selectedSantri == $s->id ? 'selected' : '' }}>
                        {{ $s->nama_lengkap }} ({{ $s->jilid_kelas }})
                    </option>
                @endforeach
            </select>

            <select name="jenis" class="select select-bordered select-sm w-full sm:w-auto text-xs">
                <option value="">-- Semua Jenis --</option>
                <option value="ziyadah" {{ $selectedJenis === 'ziyadah' ? 'selected' : '' }}>Ziyadah (Baru)</option>
                <option value="murajaah" {{ $selectedJenis === 'murajaah' ? 'selected' : '' }}>Muraja'ah (Ulang)</option>
            </select>

            <div class="flex gap-2 w-full sm:w-auto">
                <button type="submit" class="btn btn-sm btn-outline btn-primary rounded-lg text-xs flex-1 sm:flex-none">
                    Cari / Filter
                </button>
                @if($selectedSantri || $selectedJenis || $search)
                    <a href="{{ route('guru.setoran.index') }}" class="btn btn-sm btn-ghost rounded-lg text-xs">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="tpq-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead class="text-xs">
                    <tr>
                        <th class="text-center w-12">No</th>
                        <th class="text-center w-28">Tanggal</th>
                        <th>Nama Santri</th>
                        <th>Surah & Ayat</th>
                        <th class="text-center">Jenis</th>
                        <th class="text-center">Penilaian</th>
                        <th>Catatan</th>
                        <th class="text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($setoranList as $index => $setoran)
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="text-xs text-[#78716C] text-center tabular-nums">{{ $setoranList->firstItem() + $index }}</td>
                            <td class="text-xs font-medium text-center text-[#1C1917] tabular-nums whitespace-nowrap">
                                {{ $setoran->tanggal_setoran->format('d/m/Y') }}
                            </td>
                            <td>
                                <div class="font-semibold text-xs text-[#1C1917]">{{ $setoran->santri->nama_lengkap }}</div>
                                <div class="text-[11px] text-[#78716C]">{{ $setoran->santri->jilid_kelas }}</div>
                            </td>
                            <td>
                                <div class="font-semibold text-xs text-[#1E402B]">
                                    Surah {{ $setoran->surah->nama_surah }}
                                </div>
                                <div class="text-[11px] text-[#78716C] tabular-nums">
                                    @if($setoran->ayat_mulai && $setoran->ayat_selesai)
                                        Ayat {{ $setoran->ayat_mulai }}–{{ $setoran->ayat_selesai }}
                                    @else
                                        -
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold border {{ $setoran->jenis === 'ziyadah' ? 'bg-[#EBF2ED] text-[#1E402B] border-[#C2D6C8]' : 'bg-[#F3F1EC] text-[#57534E] border-[#D6D2C9]' }}">
                                    {{ $setoran->jenis === 'ziyadah' ? 'Ziyadah' : "Muraja'ah" }}
                                </span>
                            </td>
                            <td class="text-center">
                                <x-nilai-badge :nilai="$setoran->nilai" />
                            </td>
                            <td class="text-xs text-[#57534E] max-w-xs">
                                @if($setoran->catatan && mb_strlen($setoran->catatan) > 45)
                                    <span title="{{ $setoran->catatan }}">{{ Str::limit($setoran->catatan, 45) }}</span>
                                    <button type="button"
                                            onclick='openCatatanModal(@json($setoran->santri->nama_lengkap), @json($setoran->surah->nama_surah), @json($setoran->catatan))'
                                            class="text-[11px] font-semibold text-[#2D5A3D] hover:underline ml-1">
                                        Baca
                                    </button>
                                @else
                                    {{ $setoran->catatan ?: '-' }}
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('guru.setoran.edit', $setoran) }}" class="btn btn-ghost btn-xs text-[#2D5A3D]" title="Ubah">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </a>
                                    <form method="POST" action="{{ route('guru.setoran.destroy', $setoran) }}" onsubmit="return confirm('Hapus riwayat setoran ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-xs text-[#B91C1C]" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-[#78716C] text-xs">
                                Belum ada data setoran hafalan yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($setoranList->hasPages())
            <div class="p-4 border-t border-[#E2DFD7]">
                {{ $setoranList->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Baca Catatan Lengkap -->
<dialog id="catatan-modal" class="modal">
    <div class="modal-box bg-white border border-[#E2DFD7] rounded-xl max-w-md">
        <h3 class="font-bold text-base text-[#1C1917]" id="modal-santri-title">Catatan Evaluasi</h3>
        <p class="text-xs text-[#78716C] mt-0.5" id="modal-surah-subtitle"></p>
        <div class="mt-4 p-3 rounded-lg bg-[#FAF9F6] border border-[#E2DFD7] text-sm text-[#1C1917] leading-relaxed" id="modal-catatan-body"></div>
        <div class="modal-action">
            <form method="dialog">
                <button class="btn btn-sm btn-primary rounded-lg text-xs">Tutup</button>
            </form>
        </div>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>tutup</button>
    </form>
</dialog>

<script>
    function openCatatanModal(santri, surah, catatan) {
        document.getElementById('modal-santri-title').textContent = 'Catatan untuk ' + santri;
        document.getElementById('modal-surah-subtitle').textContent = 'Surah ' + surah;
        document.getElementById('modal-catatan-body').textContent = catatan;
        document.getElementById('catatan-modal').showModal();
    }
</script>
@endsection
