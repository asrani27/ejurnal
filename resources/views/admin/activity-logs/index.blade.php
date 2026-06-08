@extends('layouts.master')

@section('title', 'Log Aktivitas')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Log Aktivitas</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Riwayat aktivitas sistem dan user.</div>
        </div>
        <div class="header-actions flex items-center gap-2 flex-wrap w-full sm:w-auto">
            <span class="text-[12px] text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg">
                Total: {{ $logs->total() }} log
            </span>
            <form method="POST" action="{{ route('admin.activity-logs.clear-old') }}" onsubmit="return confirm('Hapus log yang lebih dari 90 hari?');">
                @csrf
                <button type="submit" class="px-4 py-2 text-[13px] font-semibold text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                    Clear Old Logs
                </button>
            </form>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6">
        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aktivitas atau deskripsi..." class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
            </div>
            <div class="w-full sm:w-40">
                <select name="module" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">Semua Modul</option>
                    @foreach($modules as $module)
                        <option value="{{ $module }}" {{ request('module') == $module ? 'selected' : '' }}>{{ ucfirst($module) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-full sm:w-36">
                <input type="date" name="from_date" value="{{ request('from_date') }}" placeholder="Dari Tanggal" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            </div>
            <div class="w-full sm:w-36">
                <input type="date" name="to_date" value="{{ request('to_date') }}" placeholder="Sampai Tanggal" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            </div>
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-[13px] font-semibold hover:bg-blue-700 transition-colors">
                Filter
            </button>
            <a href="{{ route('admin.activity-logs.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-lg text-[13px] font-semibold hover:bg-slate-200 transition-colors">
                Reset
            </a>
        </form>
    </div>

    <!-- Activity Logs Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            @if($logs->count() > 0)
                <table class="w-full min-w-[800px] border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Waktu</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">User</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Modul</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Aktivitas</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Deskripsi</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">IP Address</th>
                            <th class="px-5 py-3.5 text-right text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-4">
                                    <span class="text-[12px] text-slate-600">{{ $log->created_at->format('d M Y') }}</span>
                                    <span class="text-[11px] text-slate-400 block">{{ $log->created_at->format('H:i:s') }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center">
                                            <span class="text-[10px] font-bold text-blue-600">{{ substr($log->user->name ?? 'S', 0, 1) }}</span>
                                        </div>
                                        <span class="text-[12px] text-slate-600">{{ $log->user->name ?? 'System' }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="text-[11px] text-slate-500 bg-slate-100 px-2 py-1 rounded-md">{{ ucfirst($log->module) }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="text-[13px] font-medium text-slate-800">{{ $log->activity }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="text-[12px] text-slate-500 line-clamp-2 max-w-xs">{{ Str::limit($log->description, 50) }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="text-[11px] text-slate-400 font-mono">{{ $log->ip_address ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.activity-logs.show', $log->id) }}" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center hover:bg-blue-100 hover:text-blue-600 transition-colors" title="Detail">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.activity-logs.destroy', $log->id) }}" class="inline" onsubmit="return confirm('Hapus log ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center hover:bg-red-100 hover:text-red-600 transition-colors" title="Hapus">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <polyline points="3 6 5 6 21 6" />
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state px-5 py-16 text-center">
                    <div class="empty-icon w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-5">
                        <svg width="32" height="32" fill="none" stroke="#94a3b8" stroke-width="1.5" viewBox="0 0 24 24">
                            <polyline points="1 4 1 10 7 10" />
                            <path d="M3.51 15a9 9 0 1 0 .49-3.51" />
                        </svg>
                    </div>
                    <div class="empty-title text-[16px] font-semibold text-slate-700 mb-2">Belum Ada Log Aktivitas</div>
                    <div class="empty-sub text-[13px] text-slate-500">Aktivitas sistem dan user akan muncul di sini</div>
                </div>
            @endif
        </div>

        @if($logs->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $logs->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection