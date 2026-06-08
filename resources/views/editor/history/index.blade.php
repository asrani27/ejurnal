@extends('layouts.master')

@section('title', 'Riwayat Review')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Riwayat Review</h1>
        <p class="text-slate-500 mt-1">Daftar jurnal yang telah Anda review</p>
    </div>

    {{-- History List --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100">
        <div class="p-5">
            @if($reviews->count() > 0)
                <div class="space-y-4">
                    @foreach($reviews as $review)
                        <div class="p-5 border border-slate-100 rounded-xl hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span class="px-3 py-1 text-xs font-medium rounded-full
                                            @if($review->decision === 'approved') bg-green-100 text-green-700
                                            @elseif($review->decision === 'minor_revision') bg-blue-100 text-blue-700
                                            @elseif($review->decision === 'major_revision') bg-amber-100 text-amber-700
                                            @else bg-red-100 text-red-700 @endif">
                                            {{ ucfirst(str_replace('_', ' ', $review->decision)) }}
                                        </span>
                                        <span class="text-xs text-slate-500">Skor: {{ $review->score }}/10</span>
                                        <span class="text-xs text-slate-500">{{ $review->reviewed_at->format('d M Y H:i') }}</span>
                                    </div>
                                    <h3 class="text-lg font-semibold text-slate-800 mb-1">{{ $review->manuscript->title }}</h3>
                                    <p class="text-sm text-slate-500 mb-2">
                                        oleh <span class="font-medium">{{ $review->manuscript->author->name ?? 'Unknown' }}</span>
                                        • {{ $review->manuscript->category->name ?? 'Uncategorized' }}
                                    </p>
                                    @if($review->comments)
                                        <p class="text-sm text-slate-600 italic">"{{ Str::limit($review->comments, 200) }}"</p>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <a href="{{ route('editor.reviews.show', $review->manuscript) }}" 
                                       class="px-4 py-2 text-sm bg-slate-100 text-slate-700 rounded-lg hover:bg-slate-200">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $reviews->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <p class="text-slate-500">Belum ada riwayat review</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection