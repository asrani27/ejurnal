@extends('layouts.master')

@section('title', 'Jurnal Masuk')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Jurnal Masuk</h1>
        <p class="text-slate-500 mt-1">Kelola jurnal yang masuk untuk direview</p>
    </div>

    {{-- Filter & Search --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 mb-6">
        <div class="p-5">
            <form method="GET" action="{{ route('editor.journals.index') }}" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari judul atau nomor naskah..." 
                           class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                </div>
                <div class="w-48">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full px-4 py-2 rounded-lg border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all">
                        <option value="">Semua Status</option>
                        <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                        <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>Under Review</option>
                        <option value="revision_required" {{ request('status') == 'revision_required' ? 'selected' : '' }}>Revision Required</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Journal List --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-100">
        <div class="p-5">
            @if($journals->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">No. Naskah</th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Judul</th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Penulis</th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Kategori</th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Status</th>
                                <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Tanggal</th>
                                <th class="text-right py-3 px-4 text-sm font-semibold text-slate-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($journals as $journal)
                                <tr class="border-b border-slate-50 hover:bg-slate-50">
                                    <td class="py-3 px-4 text-sm text-slate-600">{{ $journal->manuscript_no }}</td>
                                    <td class="py-3 px-4">
                                        <p class="text-sm font-medium text-slate-800">{{ Str::limit($journal->title, 50) }}</p>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-slate-600">{{ $journal->author->name ?? 'Unknown' }}</td>
                                    <td class="py-3 px-4 text-sm text-slate-600">{{ $journal->category->name ?? '-' }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-3 py-1 text-xs font-medium rounded-full
                                            @if($journal->status === 'submitted') bg-blue-100 text-blue-700
                                            @elseif($journal->status === 'under_review') bg-amber-100 text-amber-700
                                            @elseif($journal->status === 'revision_required') bg-purple-100 text-purple-700
                                            @elseif($journal->status === 'approved') bg-green-100 text-green-700
                                            @else bg-red-100 text-red-700 @endif">
                                            {{ ucfirst(str_replace('_', ' ', $journal->status)) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-slate-500">{{ $journal->created_at->format('d M Y') }}</td>
                                    <td class="py-3 px-4 text-right">
                                        <a href="{{ route('editor.journals.show', $journal) }}" 
                                           class="px-3 py-1.5 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-block">
                                            Review
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $journals->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                    </svg>
                    <p class="text-slate-500">Belum ada jurnal masuk</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection