@extends('layouts.master')

@section('title', 'Jurnal Saya')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Jurnal Saya</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Kelola semua naskah yang telah Anda buat.</div>
        </div>
        <div class="header-actions flex items-center gap-2 flex-wrap w-full sm:w-auto">
            <a href="{{ route('author.manuscripts.create') }}" class="new-submission-btn flex items-center gap-2 bg-gradient-primary rounded-lg px-4 py-2.5 text-xs sm:text-[13px] font-sans font-bold text-white cursor-pointer shadow-btn transition-all duration-150 hover:-translate-y-0.5 no-underline">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Naskah Baru
            </a>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6">
        <form method="GET" action="{{ route('author.manuscripts.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau nomor naskah..." class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
            </div>
            <div class="w-full sm:w-48">
                <select name="status" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>Sedang Ditinjau</option>
                    <option value="revision_required" {{ request('status') == 'revision_required' ? 'selected' : '' }}>Revisi</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Terbit</option>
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
                <table class="w-full min-w-[700px] border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">No. Naskah</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Judul</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 hidden md:table-cell">Kategori</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Status</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 hidden sm:table-cell">Tanggal</th>
                            <th class="px-5 py-3.5 text-right text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($manuscripts as $manuscript)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-4">
                                    <span class="text-[12px] font-mono font-semibold text-blue-600">{{ $manuscript->manuscript_no }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('author.manuscripts.show', $manuscript->id) }}" class="text-[13px] font-medium text-slate-800 hover:text-blue-600 no-underline line-clamp-2">
                                        {{ $manuscript->title }}
                                    </a>
                                </td>
                                <td class="px-5 py-4 hidden md:table-cell">
                                    <span class="text-[12px] text-slate-600">{{ $manuscript->category->name ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    @php
                                        $statusConfig = [
                                            'draft' => ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'label' => 'Draft'],
                                            'submitted' => ['bg' => 'bg-violet-50', 'text' => 'text-violet-600', 'label' => 'Submitted'],
                                            'under_review' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'label' => 'Ditinjau'],
                                            'revision_required' => ['bg' => 'bg-orange-50', 'text' => 'text-orange-600', 'label' => 'Revisi'],
                                            'approved' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'label' => 'Disetujui'],
                                            'rejected' => ['bg' => 'bg-red-50', 'text' => 'text-red-600', 'label' => 'Ditolak'],
                                            'published' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'label' => 'Terbit'],
                                        ];
                                        $status = $statusConfig[$manuscript->status] ?? ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'label' => $manuscript->status];
                                    @endphp
                                    <span class="{{ $status['bg'] }} {{ $status['text'] }} px-2.5 py-1 rounded-md text-[10px] font-bold">
                                        {{ $status['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 hidden sm:table-cell">
                                    <span class="text-[12px] text-slate-500">{{ $manuscript->created_at->format('d M Y') }}</span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('author.manuscripts.show', $manuscript->id) }}" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center hover:bg-blue-100 hover:text-blue-600 transition-colors" title="Lihat">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </a>
                                        @if(in_array($manuscript->status, ['draft', 'revision_required']))
                                            <a href="{{ route('author.manuscripts.edit', $manuscript->id) }}" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center hover:bg-blue-100 hover:text-blue-600 transition-colors" title="Edit">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                </svg>
                                            </a>
                                        @endif
                                        @if($manuscript->status === 'draft')
                                            <form action="{{ route('author.manuscripts.destroy', $manuscript->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus naskah ini?')">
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
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                        </svg>
                    </div>
                    <div class="empty-title text-[16px] font-semibold text-slate-700 mb-2">Belum Ada Naskah</div>
                    <div class="empty-sub text-[13px] text-slate-500 mb-6">Mulai dengan membuat naskah baru untuk dipublikasikan</div>
                    <a href="{{ route('author.manuscripts.create') }}" class="inline-flex items-center gap-2 bg-gradient-primary text-white px-5 py-3 rounded-lg text-[13px] font-semibold no-underline hover:opacity-90 transition-opacity">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Buat Naskah Baru
                    </a>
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