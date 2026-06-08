@extends('layouts.master')

@section('title', 'Status Persetujuan - E-Journal')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Status Persetujuan</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Pantau status naskah jurnal Anda</div>
        </div>
    </div>

    <!-- Manuscripts Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            @if($manuscripts->count() > 0)
                <table class="w-full min-w-[700px] border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Judul</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 hidden md:table-cell">Kategori</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Status</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 hidden sm:table-cell">Tanggal Submit</th>
                            <th class="px-5 py-3.5 text-left text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($manuscripts as $manuscript)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="text-[13px] font-medium text-slate-800 line-clamp-2">{{ Str::limit($manuscript->title, 50) }}</div>
                                    <span class="text-[12px] font-mono font-semibold text-blue-600">{{ $manuscript->manuscript_no }}</span>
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
                                            'revision' => ['bg' => 'bg-orange-50', 'text' => 'text-orange-600', 'label' => 'Revisi'],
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
                                    <span class="text-[12px] text-slate-500">{{ $manuscript->submission_date?->format('d M Y') ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('author.manuscripts.show', $manuscript->id) }}" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center hover:bg-blue-100 hover:text-blue-600 transition-colors" title="Lihat">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state px-5 py-16 text-center">
                    <div class="empty-icon w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-5">
                        <svg width="32" height="32" fill="none" stroke="#94a3b8" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="empty-title text-[16px] font-semibold text-slate-700 mb-2">Belum ada naskah</div>
                    <div class="empty-sub text-[13px] text-slate-500">Upload naskah pertama Anda</div>
                </div>
            @endif
        </div>
    </div>
@endsection