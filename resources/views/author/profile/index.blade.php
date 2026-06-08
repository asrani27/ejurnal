@extends('layouts.master')

@section('title', 'Profil Saya - E-Journal')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Profil Saya</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Kelola informasi profil Anda</div>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">
        <form action="{{ route('author.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all">
                    @error('name')
                    <p class="text-red-500 text-[12px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-2">Email</label>
                    <input type="email" value="{{ $user->email }}" disabled
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] bg-slate-50 text-slate-500">
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-2">Institusi</label>
                    <input type="text" name="institution" value="{{ old('institution', $profile->institution) }}"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all">
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-2">Departemen</label>
                    <input type="text" name="department" value="{{ old('department', $profile->department) }}"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all">
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-2">Jabatan Akademik</label>
                    <input type="text" name="academic_role" value="{{ old('academic_role', $profile->academic_role) }}"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all">
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-2">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[13px] font-semibold text-slate-700 mb-2">Biografi</label>
                    <textarea name="biography" rows="4"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all resize-none">{{ old('biography', $profile->biography) }}</textarea>
                </div>
            </div>

<div class="mt-6 flex justify-end">
                <button type="submit"
                    class="px-5 py-2.5 bg-blue-600 text-white text-[13px] font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Change Password Section -->
    <div class="mt-6 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">
        <h3 class="text-[15px] font-semibold text-slate-800 mb-4">Ubah Password</h3>
        <p class="text-[13px] text-slate-500 mb-4">Perbarui password akun Anda untuk menjaga keamanan.</p>
        <a href="{{ route('author.profile.password') }}" 
            class="inline-flex items-center gap-2 px-4 py-2.5 text-[13px] font-semibold text-white bg-slate-700 rounded-lg hover:bg-slate-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            Ubah Password
        </a>
    </div>
@endsection
