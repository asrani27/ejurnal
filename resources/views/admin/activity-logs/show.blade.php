@extends('layouts.master')

@section('title', 'Detail Log Aktivitas')

@section('content')
    <!-- Page Header -->
    <div class="flex items-center gap-4 mb-7">
        <a href="{{ route('admin.activity-logs.index') }}" class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center hover:bg-slate-200 transition-colors">
            <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <polyline points="15 18 9 12 15 6" />
            </svg>
        </a>
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Detail Log Aktivitas</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">ID: {{ $activityLog->id }}</div>
        </div>
    </div>

    <!-- Detail Card -->
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-[10px] font-bold tracking-[0.1em] uppercase text-slate-500 mb-2">Waktu</label>
                <p class="text-[15px] font-medium text-slate-800">
                    {{ $activityLog->created_at->format('d M Y') }} pukul {{ $activityLog->created_at->format('H:i:s') }}
                </p>
            </div>

            <div>
                <label class="block text-[10px] font-bold tracking-[0.1em] uppercase text-slate-500 mb-2">User</label>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                        <span class="text-[11px] font-bold text-blue-600">{{ substr($activityLog->user->name ?? 'S', 0, 1) }}</span>
                    </div>
                    <span class="text-[15px] font-medium text-slate-800">{{ $activityLog->user->name ?? 'System' }}</span>
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold tracking-[0.1em] uppercase text-slate-500 mb-2">Modul</label>
                <span class="text-[13px] bg-slate-100 text-slate-600 px-3 py-1.5 rounded-lg">{{ ucfirst($activityLog->module) }}</span>
            </div>

            <div>
                <label class="block text-[10px] font-bold tracking-[0.1em] uppercase text-slate-500 mb-2">IP Address</label>
                <p class="text-[13px] font-mono text-slate-600">{{ $activityLog->ip_address ?? '-' }}</p>
            </div>

            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold tracking-[0.1em] uppercase text-slate-500 mb-2">Aktivitas</label>
                <p class="text-[15px] font-medium text-slate-800">{{ $activityLog->activity }}</p>
            </div>

            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold tracking-[0.1em] uppercase text-slate-500 mb-2">Deskripsi</label>
                <p class="text-[14px] text-slate-600 bg-slate-50 p-4 rounded-lg">{{ $activityLog->description ?? 'Tidak ada deskripsi' }}</p>
            </div>

            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold tracking-[0.1em] uppercase text-slate-500 mb-2">User Agent</label>
                <p class="text-[11px] font-mono text-slate-500 bg-slate-50 p-4 rounded-lg break-all">{{ $activityLog->user_agent ?? '-' }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3 mt-6 pt-6 border-t border-slate-200">
            <form method="POST" action="{{ route('admin.activity-logs.destroy', $activityLog->id) }}" onsubmit="return confirm('Hapus log ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2.5 text-[13px] font-semibold text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                    Hapus Log
                </button>
            </form>
        </div>
    </div>
@endsection