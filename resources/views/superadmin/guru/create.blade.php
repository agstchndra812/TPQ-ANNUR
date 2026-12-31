@extends('layouts.superadmin')

@section('title', 'Tambah Guru Baru')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center gap-3">
        <a href="{{ route('superadmin.guru.index') }}" class="btn btn-ghost btn-sm btn-square">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-base-content">Tambah Guru Baru</h1>
            <p class="text-sm text-base-content/60 mt-1">Buat akun login baru untuk guru / ustadz TPQ</p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="tpq-card max-w-2xl p-5 sm:p-6">
        <form method="POST" action="{{ route('superadmin.guru.store') }}" class="space-y-4">
            @csrf

            <!-- Nama Lengkap -->
            <div class="form-control">
                <label class="label py-1">
                    <span class="label-text font-semibold text-xs">Nama Lengkap <span class="text-error">*</span></span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required class="input input-bordered input-sm w-full text-xs @error('name') input-error @enderror" placeholder="Nama lengkap guru" />
                @error('name')
                    <span class="text-error text-[11px] mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-control">
                <label class="label py-1">
                    <span class="label-text font-semibold text-xs">Email / Akun <span class="text-error">*</span></span>
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input input-bordered input-sm w-full text-xs @error('email') input-error @enderror" placeholder="email@example.com" />
                @error('email')
                    <span class="text-error text-[11px] mt-1">{{ $message }}</span>
                @enderror
                <span class="text-[11px] text-[#78716C] mt-1">Email ini akan digunakan untuk login</span>
            </div>

            <!-- Password -->
            <div class="form-control">
                <label class="label py-1">
                    <span class="label-text font-semibold text-xs">Kata Sandi <span class="text-error">*</span></span>
                </label>
                <input type="password" name="password" required class="input input-bordered input-sm w-full text-xs @error('password') input-error @enderror" placeholder="Minimal 6 karakter" />
                @error('password')
                    <span class="text-error text-[11px] mt-1">{{ $message }}</span>
                @enderror
                <span class="text-[11px] text-[#78716C] mt-1">Minimal 6 karakter</span>
            </div>

            <!-- Actions -->
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-4 border-t border-[#E2DFD7]">
                <a href="{{ route('superadmin.guru.index') }}" class="btn btn-ghost btn-sm text-xs w-full sm:w-auto">Batal</a>
                <button type="submit" class="btn btn-primary btn-sm rounded-lg text-xs font-semibold w-full sm:w-auto">
                    Simpan Data Guru
                </button>
            </div>
        </form>
    </div>

    <!-- Info Note -->
    <div class="p-4 rounded-lg bg-[#F3F1EC] border border-[#E2DFD7] max-w-2xl text-xs text-[#57534E]">
        <strong>Catatan:</strong> Akun guru hanya dapat mengakses menu presensi dan setoran hafalan. Untuk mengelola master data, gunakan akun Kepala TPQ (SuperAdmin).
    </div>
</div>
@endsection
