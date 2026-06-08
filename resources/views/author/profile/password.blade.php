@extends('layouts.master')

@section('title', 'Ubah Password - E-Journal')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Ubah Password</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Perbarui password akun Anda</div>
        </div>
        <a href="{{ route('author.profile.index') }}" 
           class="flex items-center gap-2 px-4 py-2 text-[13px] text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
    </div>

    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">
        <form action="{{ route('author.profile.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-5 max-w-lg">
                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-2">Password Saat Ini</label>
                    <input type="password" name="current_password" required
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all"
                        placeholder="Masukkan password saat ini">
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-2">Password Baru</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all"
                        placeholder="Masukkan password baru (min. 8 karakter)">
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all"
                        placeholder="Konfirmasi password baru">
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 text-white text-[13px] font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                        Update Password
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
