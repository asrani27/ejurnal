@extends('layouts.master')

@section('title', 'Manajemen Editor')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Manajemen Editor</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Kelola semua akun editor sistem.</div>
        </div>
        <div class="header-actions flex items-center gap-2 flex-wrap w-full sm:w-auto">
            <a href="{{ route('admin.editors.create') }}" class="new-submission-btn flex items-center gap-2 bg-gradient-primary rounded-lg px-4 py-2.5 text-xs sm:text-[13px] font-sans font-bold text-white cursor-pointer shadow-btn transition-all duration-150 hover:-translate-y-0.5 no-underline">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Tambah Editor
            </a>
        </div>
    </div>

    <!-- Filter& Search -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6">
        <form method="GET" action="{{ route('admin.editors.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
            </div>
            <div class="w-full sm:w-40">
                <select name="is_active" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('is_active') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('is_active') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-[13px] font-semibold hover:bg-blue-700 transition-colors">
                Filter
            </button>
        </form>
    </div>

    <!-- Editors Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            @if($editors->count() > 0)
                <table class="w-full min-w-[700px] border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Nama</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Email</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 hidden md:table-cell">Role</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Status</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 hidden sm:table-cell">Terakhir Login</th>
                            <th class="px-5 py-3.5 text-right text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($editors as $editor)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center">
                                            <span class="text-[13px] font-bold text-emerald-600">{{ substr($editor->name, 0, 1) }}</span>
                                        </div>
                                        <span class="text-[13px] font-medium text-slate-800">{{ $editor->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="text-[12px] text-slate-600">{{ $editor->email }}</span>
                                </td>
                                <td class="px-5 py-4 hidden md:table-cell">
                                    <span class="bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-md text-[10px] font-bold">Editor</span>
                                </td>
                                <td class="px-5 py-4">
                                    @if($editor->is_active)
                                        <span class="bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-md text-[10px] font-bold">Aktif</span>
                                    @else
                                        <span class="bg-red-50 text-red-600 px-2.5 py-1 rounded-md text-[10px] font-bold">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 hidden sm:table-cell">
                                    <span class="text-[12px] text-slate-500">{{ $editor->last_login_at ? $editor->last_login_at->format('d M Y, H:i') : '-' }}</span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.editors.edit', $editor->id) }}" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center hover:bg-blue-100 hover:text-blue-600 transition-colors" title="Edit">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                            </svg>
                                        </a>
                                        @if($editor->id !== auth()->id())
                                            <form action="{{ route('admin.editors.destroy', $editor->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus editor ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center hover:bg-red-100 hover:text-red-600 transition-colors" title="Hapus">
                                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <polyline points="3 6 5 6 21 6" />
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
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
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </div>
                    <div class="empty-title text-[16px] font-semibold text-slate-700 mb-2">Belum Ada Editor</div>
                    <div class="empty-sub text-[13px] text-slate-500 mb-6">Mulai dengan menambahkan editor baru untuk mengelola jurnal</div>
                    <a href="{{ route('admin.editors.create') }}" class="inline-flex items-center gap-2 bg-gradient-primary text-white px-5 py-3 rounded-lg text-[13px] font-semibold no-underline hover:opacity-90 transition-opacity">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Tambah Editor
                    </a>
                </div>
            @endif
        </div>

        @if($editors->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $editors->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection
