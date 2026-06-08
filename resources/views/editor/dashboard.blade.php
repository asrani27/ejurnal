@extends('layouts.master')

@section('title', 'Dashboard Editor')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Dashboard Editor</h1>
        <p class="text-slate-500 mt-1">Selamat datang di panel editor</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Jurnal Ditugaskan</p>
                    <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['assigned'] }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Menunggu Review</p>
                    <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['pending_review'] }}</p>
                </div>
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Revisi Required</p>
                    <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['revision_required'] }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Disetujui</p>
                    <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['approved'] }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Assigned Manuscripts --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100">
        <div class="p-5 border-b border-slate-100">
            <h2 class="text-lg font-semibold text-slate-800">Jurnal Terbaru</h2>
        </div>
        <div class="p-5">
            @if($assignedManuscripts->count() > 0)
                <div class="space-y-4">
                    @foreach($assignedManuscripts as $assignment)
                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg">
                            <div class="flex-1">
                                <h3 class="font-medium text-slate-800">{{ $assignment->manuscript->title }}</h3>
                                <p class="text-sm text-slate-500 mt-1">
                                    {{ $assignment->manuscript->author->name ?? 'Unknown' }} • 
                                    {{ $assignment->manuscript->category->name ?? 'Uncategorized' }}
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 text-xs font-medium rounded-full
                                    @if($assignment->status === 'assigned') bg-blue-100 text-blue-700
                                    @elseif($assignment->status === 'accepted') bg-amber-100 text-amber-700
                                    @else bg-green-100 text-green-700 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $assignment->status)) }}
                                </span>
                                <a href="{{ route('editor.journals.show', $assignment->manuscript) }}" 
                                   class="px-3 py-1.5 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    <p class="text-slate-500">Belum ada jurnal yang ditugaskan</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection