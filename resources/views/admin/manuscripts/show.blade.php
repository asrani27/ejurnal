@extends('layouts.master')

@section('title', 'Detail Jurnal')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('admin.manuscripts.index') }}" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center hover:bg-slate-200 transition-colors no-underline">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                </a>
                <div>
                    <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Detail Jurnal</div>
                    <div class="text-xs sm:text-sm text-slate-500">{{ $manuscript->manuscript_no ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
        <div class="header-actions flex items-center gap-2 flex-wrap w-full sm:w-auto">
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
            <span class="px-3 py-1.5 rounded-lg text-[11px] font-bold {{ $statusClasses[$manuscript->status] ?? 'bg-slate-100 text-slate-600' }}">
                {{ $statusLabels[$manuscript->status] ?? $manuscript->status }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Manuscript Info -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="text-[14px] font-bold text-slate-800 mb-4">Informasi Naskah</h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Judul</label>
                        <p class="text-[14px] text-slate-800 mt-1">{{ $manuscript->title }}</p>
                    </div>
                    <div>
                        <label class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Abstrak</label>
                        <p class="text-[13px] text-slate-600 mt-1 leading-relaxed">{{ $manuscript->abstract }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kategori</label>
                            <p class="text-[13px] text-slate-700 mt-1">{{ $manuscript->category->name ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Open Access</label>
                            <p class="text-[13px] text-slate-700 mt-1">{{ $manuscript->open_access ? 'Ya' : 'Tidak' }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Skor Plagiarisme</label>
                            <p class="text-[13px] text-slate-700 mt-1">{{ $manuscript->plagiarism_score ? $manuscript->plagiarism_score . '%' : '-' }}</p>
                        </div>
                        <div>
                            <label class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Skor Sitasi</label>
                            <p class="text-[13px] text-slate-700 mt-1">{{ $manuscript->citation_score ?? '-' }}</p>
                        </div>
                    </div>
                    <div>
                        <label class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kata Kunci</label>
                        <div class="flex flex-wrap gap-2 mt-2">
                            @forelse($manuscript->manuscriptKeywords as $keyword)
                                <span class="bg-blue-50 text-blue-600 px-2.5 py-1 rounded-md text-[11px] font-medium">{{ $keyword->keyword }}</span>
                            @empty
                                <span class="text-[12px] text-slate-400">Tidak ada kata kunci</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Authors -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="text-[14px] font-bold text-slate-800 mb-4">Author</h3>
                <div class="space-y-3">
                    @forelse($manuscript->manuscriptAuthors as $ma)
                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <span class="text-[12px] font-bold text-blue-600">{{ substr($ma->author_name, 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="text-[13px] font-medium text-slate-800">{{ $ma->author_name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $ma->author_email }}</p>
                            </div>
                            @if($ma->is_corresponding)
                                <span class="ml-auto bg-amber-100 text-amber-700 px-2 py-0.5 rounded text-[10px] font-bold">Corresponding</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-[13px] text-slate-500">Tidak ada author</p>
                    @endforelse
                </div>
            </div>

            <!-- Files -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="text-[14px] font-bold text-slate-800 mb-4">File</h3>
                <div class="space-y-2">
                    @forelse($manuscript->manuscriptFiles as $file)
                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[13px] font-medium text-slate-700">{{ $file->file_name }}</p>
                                    <p class="text-[11px] text-slate-500">{{ strtoupper($file->file_type) }}</p>
                                </div>
                            </div>
                            <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center hover:bg-blue-100 hover:text-blue-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" y1="15" x2="12" y2="3" />
                                </svg>
                            </a>
                        </div>
                    @empty
                        <p class="text-[13px] text-slate-500">Tidak ada file</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Editor Assignment -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="text-[14px] font-bold text-slate-800 mb-4">Editor</h3>
                
                <!-- Assigned Editors List -->
                @if($manuscript->manuscriptAssignments->count() > 0)
                    <div class="mb-4 space-y-2">
                        <label class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Editor Ditugaskan</label>
                        @foreach($manuscript->manuscriptAssignments as $assignment)
                            <div class="p-3 rounded-xl {{ $assignment->is_primary ? 'bg-emerald-50 border border-emerald-200' : 'bg-slate-50' }}">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full {{ $assignment->is_primary ? 'bg-emerald-100' : 'bg-slate-200' }} flex items-center justify-center">
                                        <span class="text-[12px] font-bold {{ $assignment->is_primary ? 'text-emerald-600' : 'text-slate-600' }}">{{ substr($assignment->editor->name, 0, 1) }}</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-[13px] font-medium text-slate-800 truncate">{{ $assignment->editor->name }}</p>
                                        <p class="text-[11px] text-slate-500 truncate">{{ $assignment->editor->email }}</p>
                                    </div>
                                    @if($assignment->is_primary)
                                        <span class="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded text-[10px] font-bold">Utama</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 mt-2">
                                    @if(!$assignment->is_primary)
                                        <form action="{{ route('admin.manuscripts.set-primary-editor', $manuscript->id) }}" method="POST" class="flex-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="assignment_id" value="{{ $assignment->id }}">
                                            <button type="submit" class="w-full px-3 py-1.5 bg-blue-600 text-white rounded-lg text-[11px] font-semibold hover:bg-blue-700 transition-colors">
                                                Jadikan Utama
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.manuscripts.remove-editor', [$manuscript->id, $assignment->id]) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus editor ini dari naskah?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-[11px] font-semibold hover:bg-red-100 transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Add Editor Form -->
                <form action="{{ route('admin.manuscripts.assign-editor', $manuscript->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <label class="block text-[12px] font-semibold text-slate-600 mb-2">Tambah Editor</label>
                        <select name="editor_id" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" required>
                            <option value="">-- Pilih Editor --</option>
                            @foreach($editors as $editor)
                                @php
                                    $isAssigned = $manuscript->manuscriptAssignments->contains('editor_id', $editor->id);
                                @endphp
                                <option value="{{ $editor->id }}" {{ $isAssigned ? 'disabled' : '' }}>
                                    {{ $editor->name }} ({{ $editor->email }}){{ $isAssigned ? ' - Sudah Ditugaskan' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('editor_id')
                            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg text-[13px] font-semibold hover:bg-blue-700 transition-colors">
                        Tambah Editor
                    </button>
                </form>

                @if($manuscript->manuscriptAssignments->count() > 0)
                    <p class="text-[10px] text-slate-400 mt-3 text-center">Editor utama dapat mempublish jurnal</p>
                @endif
            </div>

            <!-- Submission Info -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="text-[14px] font-bold text-slate-800 mb-4">Informasi Pengajuan</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-[12px] text-slate-500">Tanggal Submit</span>
                        <span class="text-[12px] font-medium text-slate-700">{{ $manuscript->submission_date ? $manuscript->submission_date->format('d M Y') : '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[12px] text-slate-500">Review Type</span>
                        <span class="text-[12px] font-medium text-slate-700">{{ ucfirst($manuscript->review_type ?? '-') }}</span>
                    </div>
                    @if($manuscript->published_at)
                        <div class="flex justify-between items-center">
                            <span class="text-[12px] text-slate-500">Tanggal Publikasi</span>
                            <span class="text-[12px] font-medium text-slate-700">{{ $manuscript->published_at->format('d M Y') }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Status History -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="text-[14px] font-bold text-slate-800 mb-4">Riwayat Status</h3>
                <div class="space-y-3">
                    @forelse($manuscript->statusHistories()->orderBy('created_at', 'desc')->take(5)->get() as $history)
                        <div class="flex gap-3">
                            <div class="w-2 h-2 rounded-full bg-blue-500 mt-2 shrink-0"></div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded {{ $statusClasses[$history->new_status] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ $statusLabels[$history->new_status] ?? $history->new_status }}
                                    </span>
                                </div>
                                @if($history->remarks)
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $history->remarks }}</p>
                                @endif
                                <p class="text-[10px] text-slate-400 mt-1">{{ $history->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-[12px] text-slate-400">Belum ada riwayat</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection