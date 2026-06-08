@extends('layouts.master')

@section('title', 'Review Jurnal - ' . ($manuscript->manuscript_no ?? ''))

@section('content')
<div class="p-6">
    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Review Jurnal</h1>
            <p class="text-slate-500 mt-1">No. Naskah: {{ $manuscript->manuscript_no }}</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-4 py-2 text-sm font-medium rounded-full
                @if($manuscript->status === 'submitted') bg-blue-100 text-blue-700
                @elseif($manuscript->status === 'under_review') bg-amber-100 text-amber-700
                @elseif($manuscript->status === 'revision_required') bg-purple-100 text-purple-700
                @elseif($manuscript->status === 'approved') bg-green-100 text-green-700
                @elseif($manuscript->status === 'published') bg-emerald-100 text-emerald-700
                @else bg-red-100 text-red-700 @endif">
                {{ ucfirst(str_replace('_', ' ', $manuscript->status)) }}
            </span>
            <a href="{{ route('editor.journals.index') }}" class="px-4 py-2 text-sm bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200">
                ← Kembali
            </a>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Manuscript Info --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Informasi Naskah</h2>
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-slate-500">Judul</label>
                        <p class="text-slate-800 mt-1 font-medium">{{ $manuscript->title }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-slate-500">Kategori</label>
                            <p class="text-slate-800 mt-1">{{ $manuscript->category->name ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-500">Tipe Review</label>
                            <p class="text-slate-800 mt-1">{{ ucfirst($manuscript->review_type) }}</p>
                        </div>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-500">Abstrak</label>
                        <p class="text-slate-700 mt-1 text-sm leading-relaxed">{{ $manuscript->abstract }}</p>
                    </div>
                    @if($manuscript->plagiarism_score)
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-slate-500">Plagiarism Score</label>
                            <p class="text-slate-800 mt-1">
                                <span class="{{ $manuscript->plagiarism_score > 20 ? 'text-red-600 font-bold' : 'text-green-600' }}">
                                    {{ $manuscript->plagiarism_score }}%
                                </span>
                            </p>
                        </div>
                        @if($manuscript->citation_score)
                        <div>
                            <label class="text-sm font-medium text-slate-500">Citation Score</label>
                            <p class="text-slate-800 mt-1">{{ $manuscript->citation_score }}</p>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            {{-- Authors --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Penulis</h2>
                <div class="space-y-3">
                    @foreach($manuscript->manuscriptAuthors as $author)
                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                            <div>
                                <p class="font-medium text-slate-800">{{ $author->name }}</p>
                                <p class="text-sm text-slate-500">{{ $author->email }}</p>
                                @if($author->institution)
                                    <p class="text-sm text-slate-500">{{ $author->institution }}</p>
                                @endif
                            </div>
                            @if($author->is_corresponding)
                                <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded">Corresponding</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Keywords --}}
            @if($manuscript->manuscriptKeywords->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Kata Kunci</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($manuscript->manuscriptKeywords as $keyword)
                        <span class="px-3 py-1 text-sm bg-slate-100 text-slate-700 rounded-full">{{ $keyword->keyword }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Files --}}
            @if($manuscript->manuscriptFiles->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">File Naskah</h2>
                <div class="space-y-3">
                    @foreach($manuscript->manuscriptFiles as $file)
                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                                <div>
                                    <p class="font-medium text-slate-800">{{ $file->file_name }}</p>
                                    <p class="text-sm text-slate-500">{{ number_format($file->file_size / 1024, 2) }} KB</p>
                                </div>
                            </div>
                            <a href="{{ Storage::url($file->file_path) }}" target="_blank" 
                               class="px-3 py-1.5 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Download
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Catatan / Notes Section --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Catatan Editor</h2>
                
                {{-- Add Note Form --}}
                <form action="{{ route('editor.journals.note', $manuscript) }}" method="POST" class="mb-6">
                    @csrf
                    <div class="space-y-3">
                        <textarea name="note" rows="3" 
                                  class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none" 
                                  placeholder="Tambahkan catatan untuk jurnal ini..." required></textarea>
                        <div class="flex items-center gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_visible_author" value="1" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                <span class="text-sm text-slate-600">Tampilkan ke penulis</span>
                            </label>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Simpan Catatan
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Notes List --}}
                @if($manuscript->manuscriptNotes->count() > 0)
                    <div class="space-y-3">
                        <h3 class="text-sm font-medium text-slate-500">Riwayat Catatan</h3>
                        @foreach($manuscript->manuscriptNotes as $note)
                            <div class="p-3 bg-slate-50 rounded-lg border-l-4 {{ $note->is_visible_author ? 'border-blue-500' : 'border-slate-300' }}">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-slate-700">{{ $note->user->name ?? 'Unknown' }}</span>
                                    <div class="flex items-center gap-2">
                                        @if($note->is_visible_author)
                                            <span class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 rounded">Visible ke Penulis</span>
                                        @endif
                                        <span class="text-xs text-slate-400">{{ $note->created_at->format('d M Y, H:i') }}</span>
                                    </div>
                                </div>
                                <p class="text-sm text-slate-600">{{ $note->note }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-400 italic">Belum ada catatan.</p>
                @endif
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Editor Role Info --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Info Editor</h2>
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Role Anda</span>
                        <span class="px-2 py-1 text-xs font-medium rounded {{ $assignment->is_primary ? 'bg-purple-100 text-purple-700' : 'bg-slate-100 text-slate-700' }}">
                            {{ $assignment->is_primary ? 'Editor Utama' : 'Editor' }}
                        </span>
                    </div>
                    @if($allEditors->count() > 1)
                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-sm text-slate-500">Editor Lainnya:</span>
                            <ul class="mt-1 space-y-1">
                                @foreach($allEditors as $editorAssignment)
                                    @if($editorAssignment->editor_id !== auth()->id())
                                        <li class="text-sm text-slate-600">
                                            • {{ $editorAssignment->editor->name ?? 'Unknown' }}
                                            @if($editorAssignment->is_primary)
                                                <span class="text-xs text-purple-600">(Editor Utama)</span>
                                            @endif
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Action Panel --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Aksi Review</h2>
                
                {{-- Request Revision --}}
                <div class="mb-4 p-4 bg-purple-50 rounded-lg">
                    <h3 class="text-sm font-medium text-purple-800 mb-2">Meminta Revisi</h3>
                    <form action="{{ route('editor.journals.revision', $manuscript) }}" method="POST">
                        @csrf
                        <textarea name="revision_notes" rows="3" 
                                  class="w-full px-3 py-2 rounded-lg border border-purple-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-100 outline-none text-sm mb-3" 
                                  placeholder="Jelaskan revisi yang diperlukan..." required></textarea>
                        <button type="submit" class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-sm">
                            Minta Revisi
                        </button>
                    </form>
                </div>

                {{-- Approve --}}
                <div class="mb-4 p-4 bg-green-50 rounded-lg">
                    <h3 class="text-sm font-medium text-green-800 mb-2">Setujui Jurnal</h3>
                    <form action="{{ route('editor.journals.approve', $manuscript) }}" method="POST">
                        @csrf
                        <textarea name="approval_notes" rows="2" 
                                  class="w-full px-3 py-2 rounded-lg border border-green-200 focus:border-green-500 focus:ring-2 focus:ring-green-100 outline-none text-sm mb-3" 
                                  placeholder="Catatan persetujuan (opsional)..."></textarea>
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">
                            ✓ Approve
                        </button>
                    </form>
                </div>

                {{-- Reject --}}
                <div class="mb-4 p-4 bg-red-50 rounded-lg">
                    <h3 class="text-sm font-medium text-red-800 mb-2">Tolak Jurnal</h3>
                    <form action="{{ route('editor.journals.reject', $manuscript) }}" method="POST">
                        @csrf
                        <textarea name="rejection_reason" rows="3" 
                                  class="w-full px-3 py-2 rounded-lg border border-red-200 focus:border-red-500 focus:ring-2 focus:ring-red-100 outline-none text-sm mb-3" 
                                  placeholder="Alasan penolakan..." required></textarea>
                        <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm">
                            ✗ Reject
                        </button>
                    </form>
                </div>

                {{-- Publish (Only for Primary Editor) --}}
                @if($assignment->is_primary && $manuscript->status === 'approved')
                <div class="p-4 bg-emerald-50 rounded-lg border-2 border-emerald-200">
                    <h3 class="text-sm font-medium text-emerald-800 mb-2">Publikasi Jurnal</h3>
                    <p class="text-xs text-emerald-600 mb-3">Sebagai Editor Utama, Anda dapat mempublikasikan jurnal ini.</p>
                    <form action="{{ route('editor.journals.publish', $manuscript) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium">
                            📢 Publish Jurnal
                        </button>
                    </form>
                </div>
                @elseif($assignment->is_primary && $manuscript->status !== 'approved')
                <div class="p-4 bg-slate-50 rounded-lg">
                    <p class="text-xs text-slate-500">Jurnal harus disetujui terlebih dahulu sebelum dipublikasikan.</p>
                </div>
                @elseif(!$assignment->is_primary)
                <div class="p-4 bg-slate-50 rounded-lg">
                    <p class="text-xs text-slate-500">Hanya Editor Utama yang dapat mempublikasikan jurnal.</p>
                </div>
                @endif
            </div>

            {{-- Review History --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Riwayat Status</h2>
                @if($manuscript->statusHistories->count() > 0)
                    <div class="space-y-3">
                        @foreach($manuscript->statusHistories as $history)
                            <div class="border-l-2 border-slate-200 pl-4">
                                <div class="flex items-center justify-between">
                                    <span class="px-2 py-0.5 text-xs font-medium rounded
                                        @if($history->new_status === 'submitted') bg-blue-100 text-blue-700
                                        @elseif($history->new_status === 'under_review') bg-amber-100 text-amber-700
                                        @elseif($history->new_status === 'revision_required') bg-purple-100 text-purple-700
                                        @elseif($history->new_status === 'approved') bg-green-100 text-green-700
                                        @elseif($history->new_status === 'published') bg-emerald-100 text-emerald-700
                                        @else bg-red-100 text-red-700 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $history->new_status)) }}
                                    </span>
                                    <span class="text-xs text-slate-400">{{ $history->created_at->format('d M Y') }}</span>
                                </div>
                                @if($history->remarks)
                                    <p class="text-sm text-slate-500 mt-1">{{ Str::limit($history->remarks, 100) }}</p>
                                @endif
                                <p class="text-xs text-slate-400 mt-1">by {{ $history->changedByUser->name ?? 'System' }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500">Belum ada riwayat.</p>
                @endif
            </div>

            {{-- Reviews from Reviewers --}}
            @if($manuscript->manuscriptReviews->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Review Reviewer</h2>
                <div class="space-y-4">
                    @foreach($manuscript->manuscriptReviews as $review)
                        <div class="p-3 bg-slate-50 rounded-lg">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-slate-800">{{ $review->user->name ?? 'Unknown' }}</span>
                                <span class="text-xs text-slate-500">{{ $review->reviewed_at->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-1 text-xs font-medium rounded
                                    @if($review->decision === 'approved') bg-green-100 text-green-700
                                    @elseif($review->decision === 'minor_revision') bg-blue-100 text-blue-700
                                    @elseif($review->decision === 'major_revision') bg-purple-100 text-purple-700
                                    @else bg-red-100 text-red-700 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $review->decision)) }}
                                </span>
                                @if($review->score)
                                    <span class="text-xs text-slate-500">Score: {{ $review->score }}</span>
                                @endif
                            </div>
                            @if($review->comments)
                                <p class="text-sm text-slate-600 italic">"{{ $review->comments }}"</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection