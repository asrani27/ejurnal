@extends('layouts.master')

@section('title', 'Laporan')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Laporan</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Kelola dan lihat laporan sistem.</div>
        </div>
        <div class="header-actions flex items-center gap-2 flex-wrap w-full sm:w-auto">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="flex items-center gap-2">
                <select name="period" onchange="this.form.submit()" class="px-4 py-2.5 border border-slate-200 rounded-lg text-[13px] focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="week" {{ $period == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                    <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                    <option value="quarter" {{ $period == 'quarter' ? 'selected' : '' }}>Kuartal Ini</option>
                    <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Tahun Ini</option>
                </select>
            </form>
            <div class="relative inline-block">
                <button id="exportDropdownBtn" class="export-btn flex items-center gap-2 bg-gradient-primary rounded-lg px-3 py-2 text-xs sm:text-[13px] font-sans font-bold text-white cursor-pointer shadow-export transition-transform duration-150 hover:-translate-y-0.5">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    Export
                    <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" class="ml-1">
                        <polyline points="6 9 12 15 18 9" />
                    </svg>
                </button>
                <div id="exportDropdown" class="hidden absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50">
                    <a href="{{ route('admin.reports.export', ['format' => 'pdf', 'period' => $period]) }}" class="flex items-center gap-2 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 no-underline">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                        </svg>
                        Export PDF
                    </a>
                    <a href="{{ route('admin.reports.export', ['format' => 'csv', 'period' => $period]) }}" class="flex items-center gap-2 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 no-underline">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="8" y1="13" x2="16" y2="13" />
                            <line x1="8" y1="17" x2="16" y2="17" />
                        </svg>
                        Export CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('exportDropdownBtn');
        const dropdown = document.getElementById('exportDropdown');
        
        if (btn && dropdown) {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('hidden');
            });
            
            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target) && e.target !== btn) {
                    dropdown.classList.add('hidden');
                }
            });
        }
    });
    </script>
    @endpush

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                    </svg>
                </div>
                <div>
                    <div class="text-[10px] font-medium text-slate-500 uppercase tracking-wider">Total Naskah</div>
                    <div class="text-xl font-bold text-slate-800">{{ $manuscriptStats['total'] }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </div>
                <div>
                    <div class="text-[10px] font-medium text-slate-500 uppercase tracking-wider">Dipublikasi</div>
                    <div class="text-xl font-bold text-slate-800">{{ $manuscriptStats['published'] }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <div>
                    <div class="text-[10px] font-medium text-slate-500 uppercase tracking-wider">Total User</div>
                    <div class="text-xl font-bold text-slate-800">{{ $userStats['total'] }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
                <div>
                    <div class="text-[10px] font-medium text-slate-500 uppercase tracking-wider">Baru ({{ ucfirst($period) }})</div>
                    <div class="text-xl font-bold text-slate-800">{{ $userStats['new_this_period'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Manuscript Status Distribution -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-[15px] font-bold text-slate-800">Distribusi Status Naskah</h3>
            </div>
            <div class="space-y-3">
                @foreach([
                    'submitted' => ['label' => 'Submitted', 'color' => 'bg-blue-500'],
                    'under_review' => ['label' => 'Under Review', 'color' => 'bg-purple-500'],
                    'revision_required' => ['label' => 'Revisi', 'color' => 'bg-amber-500'],
                    'approved' => ['label' => 'Approved', 'color' => 'bg-emerald-500'],
                    'rejected' => ['label' => 'Rejected', 'color' => 'bg-red-500'],
                    'published' => ['label' => 'Published', 'color' => 'bg-teal-500'],
                ] as $key => $status)
                    @php
                        $count = $manuscriptStats[$key] ?? 0;
                        $percentage = $manuscriptStats['total'] > 0 ? ($count / $manuscriptStats['total']) * 100 : 0;
                    @endphp
                    <div class="flex items-center gap-3">
                        <span class="w-24 text-[12px] text-slate-600">{{ $status['label'] }}</span>
                        <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $status['color'] }} rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="w-8 text-right text-[12px] font-semibold text-slate-700">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- User Distribution -->
        <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-[15px] font-bold text-slate-800">Distribusi User</h3>
            </div>
            <div class="flex items-center justify-center gap-8 py-4">
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl font-bold text-blue-600">{{ $userStats['authors'] }}</span>
                    </div>
                    <span class="text-[11px] text-slate-500">Authors</span>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl font-bold text-purple-600">{{ $userStats['editors'] }}</span>
                    </div>
                    <span class="text-[11px] text-slate-500">Editors</span>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-2">
                        <span class="text-xl font-bold text-emerald-600">{{ $userStats['admins'] }}</span>
                    </div>
                    <span class="text-[11px] text-slate-500">Admins</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Submissions Chart -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-[15px] font-bold text-slate-800">Submission Bulanan (12 Bulan Terakhir)</h3>
        </div>
        <div class="flex items-end gap-2 h-40">
            @php
                $maxCount = max(array_column($monthlySubmissions, 'count')) ?: 1;
            @endphp
            @foreach($monthlySubmissions as $submission)
                <div class="flex-1 flex flex-col items-center gap-1">
                    <div class="w-full bg-blue-500 rounded-t-md transition-all duration-300 hover:bg-blue-600" style="height: {{ ($submission['count'] / $maxCount) * 120 }}px"></div>
                    <span class="text-[9px] text-slate-500">{{ $submission['month'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Category Distribution -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-[15px] font-bold text-slate-800">Distribusi Kategori</h3>
        </div>
        @if($categoryDistribution->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                @foreach($categoryDistribution as $category)
                    <div class="bg-slate-50 rounded-lg p-3 text-center">
                        <div class="text-lg font-bold text-slate-700">{{ $category->manuscripts_count }}</div>
                        <div class="text-[11px] text-slate-500 truncate">{{ $category->name }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-slate-500">
                <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                </svg>
                <p class="text-sm">Belum ada kategori</p>
            </div>
        @endif
    </div>

    <!-- Recent Submissions -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-slate-200">
            <h3 class="text-[15px] font-bold text-slate-800">Submission Terbaru</h3>
        </div>
        @if($recentSubmissions->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px]">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-5 py-3 text-left text-[10px] font-bold tracking-[0.1em] uppercase text-slate-500">Judul</th>
                            <th class="px-5 py-3 text-left text-[10px] font-bold tracking-[0.1em] uppercase text-slate-500">Author</th>
                            <th class="px-5 py-3 text-left text-[10px] font-bold tracking-[0.1em] uppercase text-slate-500">Kategori</th>
                            <th class="px-5 py-3 text-left text-[10px] font-bold tracking-[0.1em] uppercase text-slate-500">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentSubmissions as $manuscript)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <td class="px-5 py-3">
                                    <span class="text-[13px] text-slate-800 line-clamp-1">{{ $manuscript->title }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="text-[12px] text-slate-600">{{ $manuscript->author->name ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="text-[11px] bg-slate-100 text-slate-600 px-2 py-1 rounded">{{ $manuscript->category->name ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    @php
                                        $statusClasses = [
                                            'submitted' => 'bg-blue-50 text-blue-600',
                                            'under_review' => 'bg-purple-50 text-purple-600',
                                            'revision_required' => 'bg-amber-50 text-amber-600',
                                            'approved' => 'bg-emerald-50 text-emerald-600',
                                            'rejected' => 'bg-red-50 text-red-600',
                                            'published' => 'bg-teal-50 text-teal-600',
                                        ];
                                    @endphp
                                    <span class="text-[10px] font-bold px-2 py-1 rounded-md {{ $statusClasses[$manuscript->status] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ ucfirst(str_replace('_', ' ', $manuscript->status)) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-5 py-12 text-center text-slate-500">
                <p class="text-sm">Belum ada submission pada periode ini</p>
            </div>
        @endif
    </div>
@endsection