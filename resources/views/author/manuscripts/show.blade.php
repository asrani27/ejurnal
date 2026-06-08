@extends('layouts.master')

@section('title', 'Detail Naskah')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Detail Naskah</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">
                <span class="font-mono text-blue-600 font-semibold">{{ $manuscript->manuscript_no }}</span>
            </div>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            @if(in_array($manuscript->status, ['draft', 'revision_required']))
                <a href="{{ route('author.manuscripts.edit', $manuscript->id) }}" class="flex items-center gap-2 px-4 py-2 border border-slate-200 rounded-xl text-[12px] font-semibold text-slate-600 hover:bg-slate-50 transition-colors no-underline">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                    </svg>
                    Edit
                </a>
            @endif
            @if($manuscript->status === 'draft')
                <form action="{{ route('author.manuscripts.destroy', $manuscript->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus naskah ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center gap-2 px-4 py-2 border border-red-200 rounded-xl text-[12px] font-semibold text-red-600 hover:bg-red-50 transition-colors">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <polyline points="3 6 5 6 21 6" />
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                        </svg>
                        Hapus
                    </button>
                </form>
            @endif
            @if($manuscript->status === 'draft')
                <form action="{{ route('author.manuscripts.submit', $manuscript->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin submit naskah ini? Setelah disubmit, Anda tidak dapat mengedit kembali.')">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 bg-gradient-primary rounded-xl px-4 py-2 text-[12px] font-bold text-white shadow-btn hover:-translate-y-0.5 transition-all">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <line x1="22" y1="2" x2="11" y2="13" />
                            <polygon points="22 2 15 22 11 13 2 9 22 2" />
                        </svg>
                        Submit Naskah
                    </button>
                </form>
            @endif
            @if($manuscript->status === 'revision_required')
                <form action="{{ route('author.manuscripts.submit-revision', $manuscript->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin submit revisi ini? Revisi Anda akan ditinjau kembali oleh editor.')">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 bg-gradient-primary rounded-xl px-4 py-2 text-[12px] font-bold text-white shadow-btn hover:-translate-y-0.5 transition-all">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <line x1="22" y1="2" x2="11" y2="13" />
                            <polygon points="22 2 15 22 11 13 2 9 22 2" />
                        </svg>
                        Submit Revisi
                    </button>
                </form>
            @endif
            <a href="{{ route('author.manuscripts.index') }}" class="flex items-center gap-2 text-slate-600 hover:text-slate-800 no-underline text-[12px] font-medium transition-colors">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <line x1="19" y1="12" x2="5" y2="12" />
                    <polyline points="12 19 5 12 12 5" />
                </svg>
                Kembali
            </a>
        </div>
    </div>

    <!-- Status Banner -->
    @php
        $statusConfig = [
            'draft' => ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'label' => 'Draft', 'icon' => 'M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7'],
            'submitted' => ['bg' => 'bg-violet-50', 'text' => 'text-violet-700', 'border' => 'border-violet-200', 'label' => 'Submitted', 'icon' => 'M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z'],
            'under_review' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200', 'label' => 'Sedang Ditinjau', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            'revision_required' => ['bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'border' => 'border-orange-200', 'label' => 'Revisi Diperlukan', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
            'approved' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200', 'label' => 'Disetujui', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            'rejected' => ['bg' => 'bg-red-50', 'text' => 'text-red-700', 'border' => 'border-red-200', 'label' => 'Ditolak', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
            'published' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'label' => 'Terbit', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ];
        $status = $statusConfig[$manuscript->status] ?? ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'label' => $manuscript->status, 'icon' => 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'];
    @endphp
    <div class=" {{ $status['bg'] }} {{ $status['border'] }} border rounded-2xl p-5 mb-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-white/80 flex items-center justify-center">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="{{ $status['text'] }}">
                    <path d="{{ $status['icon'] }}" />
                </svg>
            </div>
            <div class="flex-1">
                <div class="text-[11px] font-semibold {{ $status['text'] }} uppercase tracking-wide mb-0.5">Status Naskah</div>
                <div class="text-[16px] font-bold {{ $status['text'] }}">{{ $status['label'] }}</div>
            </div>
            @if($manuscript->status === 'draft')
                <div class="text-right">
                    <div class="text-[10px] text-slate-500 mb-1">Naskah masih dalam status draft</div>
                    <div class="text-[11px] text-slate-600">Submit untuk memulai proses review</div>
                </div>
            @elseif(in_array($manuscript->status, ['submitted', 'under_review']))
                <div class="text-right">
                    <div class="text-[10px] text-slate-500 mb-1">Sedang dalam proses review</div>
                    <div class="text-[11px] text-slate-600">Mohon tunggu hingga editor menyelesaikan review</div>
                </div>
            @elseif($manuscript->status === 'revision_required')
                <div class="text-right">
                    <div class="text-[10px] text-orange-500 mb-1">Revisi diperlukan</div>
                    <div class="text-[11px] text-orange-600">Silakan edit naskah Anda sesuai catatan editor</div>
                </div>
            @elseif($manuscript->status === 'approved')
                <div class="text-right">
                    <div class="text-[10px] text-blue-500 mb-1">Selamat!</div>
                    <div class="text-[11px] text-blue-600">Naskah Anda telah disetujui untuk publikasi</div>
                </div>
            @elseif($manuscript->status === 'published')
                <div class="text-right">
                    <div class="text-[10px] text-emerald-500 mb-1">Naskah telah terbit!</div>
                    <div class="text-[11px] text-emerald-600">{{ $manuscript->published_at ? 'Terbit pada ' . $manuscript->published_at->format('d M Y') : '' }}</div>
                </div>
            @endif
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        
        <!-- Left Column - Main Info -->
        <div class="xl:col-span-2 space-y-6">
            
            <!-- Manuscript Info Card -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                        <svg width="20" height="20" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-[15px] font-bold text-slate-800">Informasi Naskah</div>
                    </div>
                </div>

                <div class="space-y-5">
                    <!-- Title -->
                    <div>
                        <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Judul</div>
                        <div class="text-[14px] font-semibold text-slate-800 leading-relaxed">{{ $manuscript->title }}</div>
                    </div>

                    <!-- Abstract -->
                    <div>
                        <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Abstrak</div>
                        <div class="text-[13px] text-slate-600 leading-relaxed">{{ $manuscript->abstract }}</div>
                    </div>

                    <!-- Meta Info -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-slate-100">
                        <div>
                            <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Kategori</div>
                            <div class="text-[12px] font-medium text-slate-700">{{ $manuscript->category->name ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Tipe Review</div>
                            <div class="text-[12px] font-medium text-slate-700">
                                @if($manuscript->review_type === 'single_blind')
                                    Single Blind
                                @elseif($manuscript->review_type === 'double_blind')
                                    Double Blind
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Open Access</div>
                            <div class="text-[12px] font-medium text-slate-700">{{ $manuscript->open_access ? 'Ya' : 'Tidak' }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Submit</div>
                            <div class="text-[12px] font-medium text-slate-700">{{ $manuscript->submission_date ? $manuscript->submission_date->format('d M Y') : '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Keywords Card -->
            @if($manuscript->manuscriptKeywords->count() > 0)
                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-violet-100 flex items-center justify-center">
                            <svg width="20" height="20" fill="none" stroke="#7c3aed" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
                                <line x1="7" y1="7" x2="7.01" y2="7" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-[15px] font-bold text-slate-800">Kata Kunci</div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @foreach($manuscript->manuscriptKeywords as $keyword)
                            <span class="px-3 py-1.5 bg-violet-50 text-violet-700 rounded-lg text-[12px] font-medium">{{ $keyword->keyword }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Authors Card -->
            @if($manuscript->manuscriptAuthors->count() > 0)
                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <svg width="20" height="20" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-[15px] font-bold text-slate-800">Daftar Penulis</div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @foreach($manuscript->manuscriptAuthors as $index => $author)
                            <div class="flex items-start gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100">
                                <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600 text-[11px] font-bold shrink-0">
                                    {{ substr($author->name, 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[13px] font-semibold text-slate-800">{{ $author->name }}</span>
                                        @if($author->is_corresponding)
                                            <span class="px-2 py-0.5 bg-blue-100 text-blue-600 rounded text-[10px] font-bold">Correspondence</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $author->email }}</div>
                                    @if($author->institution)
                                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $author->institution }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Status History Card -->
            @if($manuscript->statusHistories->count() > 0)
                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
                            <svg width="20" height="20" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 8v4l3 3" />
                                <circle cx="12" cy="12" r="10" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-[15px] font-bold text-slate-800">Riwayat Status</div>
                        </div>
                    </div>

                    <div class="relative pl-4 border-l-2 border-slate-200 space-y-4">
                        @foreach($manuscript->statusHistories->sortByDesc('created_at') as $history)
                            <div class="relative pl-6">
                                <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-white border-2 border-blue-500"></div>
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="text-[12px] font-semibold text-slate-700">
                                            @php
                                                $statusLabels = [
                                                    'draft' => 'Draft',
                                                    'submitted' => 'Submitted',
                                                    'under_review' => 'Sedang Ditinjau',
                                                    'revision_required' => 'Revisi Diperlukan',
                                                    'approved' => 'Disetujui',
                                                    'rejected' => 'Ditolak',
                                                    'published' => 'Terbit',
                                                ];
                                                $oldLabel = $history->old_status ? ($statusLabels[$history->old_status] ?? $history->old_status) : 'Baru';
                                                $newLabel = $statusLabels[$history->new_status] ?? $history->new_status;
                                            @endphp
                                            {{ $oldLabel }} → {{ $newLabel }}
                                        </div>
                                        @if($history->remarks)
                                            <div class="text-[11px] text-slate-500 mt-1">{{ $history->remarks }}</div>
                                        @endif
                                    </div>
                                    <div class="text-[10px] text-slate-400 whitespace-nowrap">{{ $history->created_at->format('d M Y, H:i') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        <!-- Right Column - Sidebar -->
        <div class="space-y-6">
            
            <!-- Quick Info Card -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="text-[14px] font-bold text-slate-800 mb-4">Informasi</div>
                <div class="space-y-4">
                    <div>
                        <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">No. Naskah</div>
                        <div class="text-[13px] font-mono font-semibold text-blue-600">{{ $manuscript->manuscript_no }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Dibuat</div>
                        <div class="text-[12px] text-slate-700">{{ $manuscript->created_at->format('d M Y') }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Terakhir Diperbarui</div>
                        <div class="text-[12px] text-slate-700">{{ $manuscript->updated_at->format('d M Y, H:i') }}</div>
                    </div>
                    @if($manuscript->plagiarism_score !== null)
                        <div>
                            <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Plagiarism Score</div>
                            <div class="text-[12px] text-slate-700">{{ $manuscript->plagiarism_score }}%</div>
                        </div>
                    @endif
                    @if($manuscript->citation_score !== null)
                        <div>
                            <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Citation Score</div>
                            <div class="text-[12px] text-slate-700">{{ $manuscript->citation_score }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Files Card -->
            @if($manuscript->manuscriptFiles->count() > 0)
                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <div class="text-[14px] font-bold text-slate-800 mb-4">File Naskah</div>
                    <div class="space-y-3">
                        @foreach($manuscript->manuscriptFiles as $file)
                            <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg border border-slate-100">
                                <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center shrink-0">
                                    <svg width="18" height="18" fill="none" stroke="#ef4444" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-[12px] font-medium text-slate-700 truncate">{{ $file->filename }}</div>
                                    <div class="text-[10px] text-slate-500">{{ number_format($file->file_size / 1024, 2) }} KB</div>
                                </div>
                                <a href="#" class="text-blue-600 hover:text-blue-700">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                        <polyline points="7 10 12 15 17 10" />
                                        <line x1="12" y1="15" x2="12" y2="3" />
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Reviews Card -->
            @if($manuscript->manuscriptReviews->count() > 0)
                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <div class="text-[14px] font-bold text-slate-800 mb-4">Review</div>
                    <div class="space-y-4">
                        @foreach($manuscript->manuscriptReviews as $review)
                            <div class="p-3 bg-slate-50 rounded-lg border border-slate-100">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-semibold text-slate-600">Review #{{ $loop->iteration }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $review->created_at->format('d M Y') }}</span>
                                </div>
                                @if($review->recommendation)
                                    <div class="text-[11px] font-medium text-slate-700 mb-1">Rekomendasi: 
                                        <span class="capitalize">{{ $review->recommendation }}</span>
                                    </div>
                                @endif
                                @if($review->comments)
                                    <div class="text-[11px] text-slate-500 mt-2">{{ Str::limit($review->comments, 150) }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection