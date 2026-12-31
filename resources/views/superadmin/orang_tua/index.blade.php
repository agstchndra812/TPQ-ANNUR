@extends('layouts.superadmin')

@section('title', 'Data Wali Santri')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1C1917]">Data Wali Santri</h1>
            <p class="text-xs text-[#78716C]">Kelola akun dan profil wali santri yang dapat memantau santri secara mandiri</p>
        </div>
        <a href="{{ route('superadmin.orang_tua.create') }}" class="btn btn-primary btn-sm rounded-lg font-semibold text-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Tambah Wali Santri
        </a>
    </div>

    <!-- Filter Card -->
    <div class="tpq-card p-4">
        <form method="GET" action="{{ route('superadmin.orang_tua.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama wali santri, email, atau no. HP..." class="input input-bordered input-sm w-full text-xs" />
            <button type="submit" class="btn btn-sm btn-outline btn-primary rounded-lg text-xs shrink-0">
                Cari Data
            </button>
            @if($search)
                <a href="{{ route('superadmin.orang_tua.index') }}" class="btn btn-sm btn-ghost rounded-lg text-xs shrink-0">Reset</a>
            @endif
        </form>
    </div>

    <!-- Table (tanpa overflow horizontal di desktop, badge rapi vertikal maks 2 + lainnya) -->
    <div class="tpq-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead class="text-xs">
                    <tr>
                        <th class="text-center w-12">No</th>
                        <th>Nama Wali Santri</th>
                        <th>Email Login</th>
                        <th class="text-center whitespace-nowrap">Nomor HP</th>
                        <th>Alamat</th>
                        <th>Santri Terhubung</th>
                        <th class="text-center w-24 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orangTuaList as $index => $ot)
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="text-xs text-[#78716C] text-center tabular-nums">{{ $orangTuaList->firstItem() + $index }}</td>
                            <td>
                                <div class="font-semibold text-xs text-[#1C1917]">{{ $ot->user->name ?? '-' }}</div>
                            </td>
                            <td class="text-xs text-[#57534E]">
                                {{ $ot->user->email ?? '-' }}
                            </td>
                            <td class="text-xs text-center text-[#57534E] tabular-nums whitespace-nowrap">
                                {{ $ot->no_hp ?? '-' }}
                            </td>
                            <td class="text-xs text-[#57534E] max-w-[180px] truncate" title="{{ $ot->alamat }}">
                                {{ $ot->alamat ?? '-' }}
                            </td>
                            <td class="min-w-[180px]">
                                @if($ot->santri->isNotEmpty())
                                    <div class="flex flex-col gap-1 items-start">
                                        @foreach($ot->santri->take(2) as $s)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-[#EBF2ED] text-[#1E402B] border border-[#C2D6C8] leading-snug">
                                                <span>{{ $s->nama_lengkap }}</span>
                                                <span class="text-[#78716C]">({{ $s->jilid_kelas }})</span>
                                            </span>
                                        @endforeach
                                        @if($ot->santri->count() > 2)
                                            @php
                                                $sisaList = $ot->santri->skip(2)->map(fn($s) => $s->nama_lengkap . ' (' . $s->jilid_kelas . ')')->implode(', ');
                                            @endphp
                                            <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-semibold bg-[#F3F1EC] text-[#57534E] border border-[#D6D2C9] cursor-help" title="{{ $sisaList }}">
                                                +{{ $ot->santri->count() - 2 }} lainnya
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-[11px] text-[#78716C] italic">Belum ada santri terhubung</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1">
                                    <a href="{{ route('superadmin.orang_tua.edit', $ot) }}" class="btn btn-ghost btn-xs text-[#2D5A3D]" title="Ubah">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </a>
                                    <form method="POST" action="{{ route('superadmin.orang_tua.destroy', $ot) }}" onsubmit="return confirm('Hapus data wali santri ini beserta akun loginnya?')" class="inline">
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
                            <td colspan="7" class="text-center py-8 text-[#78716C] text-xs">
                                Belum ada data wali santri terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orangTuaList->hasPages())
            <div class="p-4 border-t border-[#E2DFD7]">
                {{ $orangTuaList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
