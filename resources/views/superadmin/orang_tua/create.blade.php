@extends('layouts.superadmin')

@section('title', 'Tambah Wali Santri (Orang Tua)')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-base-content">Tambah Wali Santri Baru</h1>
            <p class="text-xs text-base-content/60">Buat akun wali santri beserta data kontak untuk akses portal orang tua</p>
        </div>
        <a href="{{ route('superadmin.orang_tua.index') }}" class="btn btn-ghost btn-sm text-xs">
            ← Kembali
        </a>
    </div>

    <div class="card bg-base-100 shadow-sm border border-base-300">
        <div class="card-body p-6">
            <form method="POST" action="{{ route('superadmin.orang_tua.store') }}" class="space-y-4">
                @csrf

                <div class="p-3 rounded-lg bg-[#F3F1EC] border border-[#E2DFD7] text-xs text-[#57534E]">
                    Sistem akan membuat akun login yang dapat digunakan wali santri untuk memantau perkembangan anak.
                </div>

                <div class="divider text-xs font-bold text-base-content/70">DATA AKUN LOGIN</div>

                <div class="form-control">
                    <label class="label py-1">
                        <span class="label-text font-semibold text-xs">Nama Lengkap Wali Santri <span class="text-error">*</span></span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap orang tua / wali" class="input input-bordered input-sm w-full text-xs @error('name') input-error @enderror" />
                    @error('name')
                        <span class="text-error text-[11px] mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label py-1">
                            <span class="label-text font-semibold text-xs">Email <span class="text-error">*</span></span>
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@example.com" class="input input-bordered input-sm w-full text-xs @error('email') input-error @enderror" />
                        @error('email')
                            <span class="text-error text-[11px] mt-1">{{ $message }}</span>
                        @enderror
                        <label class="label py-0">
                            <span class="label-text-alt text-base-content/50">Digunakan untuk login ke sistem</span>
                        </label>
                    </div>

                    <div class="form-control">
                        <label class="label py-1">
                            <span class="label-text font-semibold text-xs">Kata Sandi <span class="text-error">*</span></span>
                        </label>
                        <input type="password" name="password" required placeholder="Minimal 6 karakter" class="input input-bordered input-sm w-full text-xs @error('password') input-error @enderror" />
                        @error('password')
                            <span class="text-error text-[11px] mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="divider text-xs font-bold text-base-content/70">DATA KONTAK</div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label py-1">
                            <span class="label-text font-semibold text-xs">Nomor HP / WhatsApp</span>
                        </label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" class="input input-bordered input-sm w-full text-xs @error('no_hp') input-error @enderror" />
                        @error('no_hp')
                            <span class="text-error text-[11px] mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-control">
                    <label class="label py-1">
                        <span class="label-text font-semibold text-xs">Alamat Lengkap</span>
                    </label>
                    <textarea name="alamat" rows="3" placeholder="Alamat rumah orang tua" class="textarea textarea-bordered textarea-sm w-full text-xs @error('alamat') textarea-error @enderror">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <span class="text-error text-[11px] mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-4 border-t border-[#E2DFD7]">
                    <a href="{{ route('superadmin.orang_tua.index') }}" class="btn btn-ghost btn-sm text-xs w-full sm:w-auto">Batal</a>
                    <button type="submit" class="btn btn-primary btn-sm rounded-lg text-xs font-semibold w-full sm:w-auto">
                        Buat Akun Wali Santri
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
