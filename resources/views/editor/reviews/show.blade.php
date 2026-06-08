@extends('layouts.master')

@section('title', 'Review Jurnal - ' . ($manuscript->manuscript_no ?? ''))

@section('content')
<div class="p-6">
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Review Jurnal</h1>
                <p class="text-slate-500 mt-1">{{ $manuscript->manuscript_no }}</p>
            </div>
            <a href="{{ route('editor.reviews.index') }}" class="px-4 py-2 text-sm bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200">
                Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Manuscript Details --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Detail Naskah</h2>
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-slate-500">Judul</label>
                        <p class="text-slate-800 font-medium mt-1">{{ $manuscript->title }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-slate-500">Penulis</label>
                            <p class="text-slate-800 mt-1">{{ $manuscript->author->name ?? 'Unknown' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-500">Kategori</label>
                            <p class="text-slate-800 mt-1">{{ $manuscript->category->name ?? '-' }}</p>
                        </div>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-500">Abstrak</label>
                        <p class="text-slate-700 mt-1 text-sm leading-relaxed">{{ $manuscript->abstract }}</p>
                    </div>
                </div>
            </div>

            {{-- Authors --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Penulis</h2>
                <div class="space-y-2">
                    @foreach($manuscript->manuscriptAuthors as $author)
                        <div class="flex items-center gap-2 text-sm">
                            <span class="font-medium text-slate-700">{{ $author->name }}</span>
                            <span class="text-slate-400">•</span>
                            <span class="text-slate-500">{{ $author->email }}</span>
                            @if($author->institution)
                                <span class="text-slate-400">•</span>
                                <span class="text-slate-500">{{ $author->institution }}</span>
                            @endif
                            @if($author->is_corresponding)
                                <span class="ml-2 px-2 py-0.5 text-xs bg-blue-100 text-blue-700 rounded">Corresponding</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Files --}}
            @if($manuscript->manuscriptFiles->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">File Naskah</h2>
                <div class="space-y-2">
                    @foreach($manuscript->manuscriptFiles as $file)
                        <a href="{{ Storage::url($file->file_path) }}" target="_blank" 
                           class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors">
                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                            </svg>
                            <div>
                                <p class="font-medium text-slate-700">{{ $file->file_name }}</p>
                                <p class="text-xs text-slate-500">{{ number_format($file->file_size / 1024, 2) }} KB</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Sidebar - Review Form --}}
        <div class="space-y-6">
            {{-- Status Info --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Status</h2>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 text-sm font-medium rounded-full
                        @if($manuscript->status === 'submitted') bg-blue-100 text-blue-700
                        @elseif($manuscript->status === 'under_review') bg-amber-100 text-amber-700
                        @elseif($manuscript->status === 'revision_required') bg-purple-100 text-purple-700
                        @elseif($manuscript->status === 'approved') bg-green-100 text-green-700
                        @else bg-red-100 text-red-700 @endif">
                        {{ ucfirst(str_replace('_', ' ', $manuscript->status)) }}
                    </span>
                </div>
            </div>

            {{-- Submit Review --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Kirim Review</h2>
                <form action="{{ route('editor.reviews.store', $manuscript) }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Skor (1-10)</label>
                            <input type="number" name="score" min="1" max="10" required
                                   class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                                   placeholder="1-10">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Keputusan</label>
                            <select name="decision" required
                                    class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                                <option value="">Pilih Keputusan</option>
                                <option value="approved">Approved</option>
                                <option value="minor_revision">Minor Revision</option>
                                <option value="major_revision">Major Revision</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Komentar</label>
                            <textarea name="comments" rows="4" required
                                      class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                                      placeholder="Berikan komentar review..."></textarea>
                        </div>
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Kirim Review
                        </button>
                    </div>
                </form>
            </div>

            {{-- Previous Reviews --}}
            @if($manuscript->manuscriptReviews->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Review Sebelumnya</h2>
                <div class="space-y-4">
                    @foreach($manuscript->manuscriptReviews as $review)
                        <div class="border-l-2 border-slate-200 pl-4">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-medium text-slate-700">{{ $review->user->name ?? 'Unknown' }}</span>
                                <span class="text-xs text-slate-500">{{ $review->reviewed_at->format('d M Y') }}</span>
                            </div>
                            <div class="text-xs text-slate-500 mb-2">Skor: {{ $review->score }}/10</div>
                            <p class="text-sm text-slate-600">{{ $review->comments }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection