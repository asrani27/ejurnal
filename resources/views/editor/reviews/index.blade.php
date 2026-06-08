@extends('layouts.master')

@section('title', 'Review Jurnal')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Review Jurnal</h1>
        <p class="text-slate-500 mt-1">Kelola dan berikan review pada jurnal</p>
    </div>

    {{-- Journal List --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100">
        <div class="p-5">
            @if($manuscripts->count() > 0)
            <div class="space-y-4">
                @foreach($manuscripts as $manuscript)
                <div class="p-5 border border-slate-100 rounded-xl hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="px-3 py-1 text-xs font-medium rounded-full
                                            @if($manuscript->status === 'submitted') bg-blue-100 text-blue-700
                                            @elseif($manuscript->status === 'under_review') bg-amber-100 text-amber-700
                                            @elseif($manuscript->status === 'revision_required') bg-purple-100 text-purple-700
                                            @elseif($manuscript->status === 'approved') bg-green-100 text-green-700
                                            @else bg-red-100 text-red-700 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $manuscript->status)) }}
                                </span>
                                <span class="text-xs text-slate-500">{{ $manuscript->manuscript_no }}</span>
                            </div>
                            <h3 class="text-lg font-semibold text-slate-800 mb-1">{{ $manuscript->title }}</h3>
                            <p class="text-sm text-slate-500 mb-2">
                                oleh <span class="font-medium">{{ $manuscript->author->name ?? 'Unknown' }}</span>
                                • {{ $manuscript->category->name ?? 'Uncategorized' }}
                            </p>
                            <p class="text-sm text-slate-600 line-clamp-2">{{ Str::limit($manuscript->abstract, 150) }}
                            </p>
                        </div>
                        <div class="ml-4">
                            <a href="{{ route('editor.journals.show', $manuscript) }}"
                                class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Review
                            </a>
                        </div>
                    </div>
                    @if($manuscript->manuscriptKeywords->count() > 0)
                    <div class="flex flex-wrap gap-2 mt-3">
                        @foreach($manuscript->manuscriptKeywords->take(5) as $keyword)
                        <span class="px-2 py-0.5 text-xs bg-slate-100 text-slate-600 rounded">{{ $keyword->keyword
                            }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            <div class="mt-4">
                {{ $manuscripts->links() }}
            </div>
            @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                </svg>
                <p class="text-slate-500">Belum ada jurnal untuk direview</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection