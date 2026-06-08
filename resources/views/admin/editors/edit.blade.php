@extends('layouts.master')

@section('title', 'Edit Editor')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Edit Editor</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Perbarui informasi akun editor.</div>
        </div>
        <a href="{{ route('admin.editors.index') }}" class="flex items-center gap-2 text-slate-600 hover:text-slate-800 no-underline text-[13px] font-medium transition-colors">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <line x1="19" y1="12" x2="5" y2="12" />
                <polyline points="12 19 5 12 12 5" />
            </svg>
            Kembali
        </a>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.editors.update', $editor->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Account Info Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                    <svg width="20" height="20" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <div>
                    <div class="text-[15px] font-bold text-slate-800">Informasi Akun</div>
                    <div class="text-[11px] text-slate-500">Nama, email, dan password editor</div>
                </div>
            </div>

            <div class="space-y-5">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-[12px] font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $editor->name) }}" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                        placeholder="Masukkan nama lengkap">
                    @error('name')
                        <p class="mt-1.5 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-[12px] font-semibold text-slate-700 mb-1.5">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $editor->email) }}" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                        placeholder="editor@example.com">
                    @error('email')
                        <p class="mt-1.5 text-[11px] text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="password" class="block text-[12px] font-semibold text-slate-700 mb-1.5">
                            Password Baru
                        </label>
                        <input type="password" id="password" name="password"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('password') border-red-500 @enderror"
                            placeholder="Kosongkan jika tidak diubah">
                        <p class="mt-1.5 text-[10px] text-slate-500">Minimal 8 karakter. Kosongkan jika tidak ingin mengubah password.</p>
                        @error('password')
                            <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-[12px] font-semibold text-slate-700 mb-1.5">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                            placeholder="Ulangi password baru">
                    </div>
                </div>

                <!-- Active Status -->
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $editor->is_active) ? 'checked' : '' }}
                        class="w-4.5 h-4.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                    <label for="is_active" class="text-[12px] font-medium text-slate-700 cursor-pointer">
                        Akun aktif (dapat login)
                    </label>
                </div>
            </div>
        </div>

        <!-- Role Info Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                    <svg width="20" height="20" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    </svg>
                </div>
                <div>
                    <div class="text-[15px] font-bold text-slate-800">Role</div>
                    <div class="text-[11px] text-slate-500">Level akses editor</div>
                </div>
            </div>
            <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <span class="text-[14px] font-bold text-emerald-600">E</span>
                    </div>
                    <div>
                        <div class="text-[13px] font-bold text-emerald-700">Editor</div>
                        <div class="text-[11px] text-emerald-600">Mengelola jurnal masuk dan proses review</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.editors.index') }}" class="px-6 py-3 border border-slate-200 rounded-xl text-[13px] font-semibold text-slate-600 hover:bg-slate-50 transition-colors no-underline">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 bg-gradient-primary rounded-xl text-[13px] font-bold text-white shadow-btn hover:-translate-y-0.5 transition-all">
                Perbarui Editor
            </button>
        </div>
    </form>
@endsection
