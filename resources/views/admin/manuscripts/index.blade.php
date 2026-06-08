@extends('layouts.master')

@section('title', 'Manajemen Jurnal')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Manajemen Jurnal</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Kelola jurnal yang diajukan oleh author.</div>
        </div>
        <div class="header-actions flex items-center gap-2 flex-wrap w-full sm:w-auto">
            <span class="text-[12px] text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg">
                Total: {{ $manuscripts->total() }} jurnal
            </span>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6">
        <form method="GET" action="{{ route('admin.manuscripts.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau nomor naskah..." class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
            </div>
            <div class="w-full sm:w-44">
                <select name="status" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>Semua Status</option>
                    <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>Under Review</option>
                    <option value="revision_required" {{ request('status') == 'revision_required' ? 'selected' : '' }}>Revisi</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>
            <div class="w-full sm:w-40">
                <select name="has_editor" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">Semua</option>
                    <option value="yes" {{ request('has_editor') == 'yes' ? 'selected' : '' }}>Sudah Ada Editor</option>
                    <option value="no" {{ request('has_editor') == 'no' ? 'selected' : '' }}>Belum Ada Editor</option>
                </select>
            </div>
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-[13px] font-semibold hover:bg-blue-700 transition-colors">
                Filter
            </button>
        </form>
    </div>

    <!-- Manuscripts Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            @if($manuscripts->count() > 0)
                <table class="w-full min-w-[900px] border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">No. Naskah</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Judul</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Author</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 hidden lg:table-cell">Kategori</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Editor</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Status</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 hidden sm:table-cell">Tanggal</th>
                            <th class="px-5 py-3.5 text-right text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($manuscripts as $manuscript)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-4">
                                    <span class="text-[12px] font-medium text-slate-600">{{ $manuscript->manuscript_no ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="max-w-xs">
                                        <span class="text-[13px] font-medium text-slate-800 line-clamp-2">{{ $manuscript->title }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center">
                                            <span class="text-[10px] font-bold text-blue-600">{{ substr($manuscript->author->name ?? 'N', 0, 1) }}</span>
                                        </div>
                                        <span class="text-[12px] text-slate-600">{{ $manuscript->author->name ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 hidden lg:table-cell">
                                    <span class="text-[11px] text-slate-500 bg-slate-100 px-2 py-1 rounded-md">{{ $manuscript->category->name ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    @if($manuscript->editor)
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center">
                                                <span class="text-[9px] font-bold text-emerald-600">{{ substr($manuscript->editor->name, 0, 1) }}</span>
                                            </div>
                                            <span class="text-[11px] text-slate-600">{{ $manuscript->editor->name }}</span>
                                            <span class="text-[9px] text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">Editor</span>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-amber-600 bg-amber-50 px-2.5 py-1 rounded-md">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="10" />
                                                <line x1="12" y1="8" x2="12" y2="12" />
                                                <line x1="12" y1="16" x2="12.01" y2="16" />
                                            </svg>
                                            Belum Ditugaskan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    @php
                                        $statusClasses = [
                                            'draft' => 'bg-slate-100 text-slate-600',
                                            'submitted' => 'bg-blue-50 text-blue-600',
                                            'under_review' => 'bg-purple-50 text-purple-600',
                                            'revision_required' => 'bg-amber-50 text-amber-600',
                                            'approved' => 'bg-emerald-50 text-emerald-600',
                                            'rejected' => 'bg-red-50 text-red-600',
                                            'published' => 'bg-teal-50 text-teal-600',
                                        ];
                                        $statusLabels = [
                                            'draft' => 'Draft',
                                            'submitted' => 'Submitted',
                                            'under_review' => 'Under Review',
                                            'revision_required' => 'Revisi',
                                            'approved' => 'Approved',
                                            'rejected' => 'Rejected',
                                            'published' => 'Published',
                                        ];
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold {{ $statusClasses[$manuscript->status] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ $statusLabels[$manuscript->status] ?? $manuscript->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 hidden sm:table-cell">
                                    <span class="text-[12px] text-slate-500">{{ $manuscript->submission_date ? $manuscript->submission_date->format('d M Y') : '-' }}</span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.manuscripts.show', $manuscript->id) }}" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center hover:bg-blue-100 hover:text-blue-600 transition-colors" title="Detail">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </a>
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
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                            <polyline points="10 9 9 9 8 9" />
                        </svg>
                    </div>
                    <div class="empty-title text-[16px] font-semibold text-slate-700 mb-2">Belum Ada Jurnal</div>
                    <div class="empty-sub text-[13px] text-slate-500">Jurnal yang diajukan oleh author akan muncul di sini</div>
                </div>
            @endif
        </div>

        @if($manuscripts->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $manuscripts->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection