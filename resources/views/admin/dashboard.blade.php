@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')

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
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
            <div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Selamat Datang, {{ auth()->user()->name ?? 'Administrator' }}</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Sistem berjalan dengan optimal. Berikut ringkasan performa hari ini.</div>
        </div>
        <div class="header-actions flex items-center gap-2 flex-wrap w-full sm:w-auto">
            <button class="date-btn flex items-center gap-2 bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs sm:text-[13.5px] font-sans font-medium text-slate-800 cursor-pointer">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
                {{ \Carbon\Carbon::now()->format('M d, Y') }}
            </button>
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
                    <a href="{{ route('admin.reports.export', ['format' => 'pdf']) }}" class="flex items-center gap-2 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 no-underline">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                        </svg>
                        Export PDF
                    </a>
                    <a href="{{ route('admin.reports.export', ['format' => 'csv']) }}" class="flex items-center gap-2 px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 no-underline">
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

    <!-- Stats Row -->
    <div class="grid grid-cols-1 xl:grid-cols-[1fr_auto_auto] gap-4 mb-4">

        <!-- Bar Chart Card -->
        <div class="chart-card bg-white rounded-2xl p-4 sm:p-6 border border-slate-200">
            <div class="chart-label text-[10px] sm:text-[11px] font-bold tracking-[0.12em] text-blue-600 uppercase">Submission Trend</div>
            <div class="chart-title font-sans text-lg sm:text-xl lg:text-[22px] font-extrabold text-[#0f2057] mt-1">Monthly Growth</div>
            <div class="bar-chart flex items-end gap-1 sm:gap-2 h-[80px] sm:h-[100px] my-4 sm:my-5 mx-0">
                @forelse($normalizedSubmissions as $index => $data)
                    <div class="bar flex-1 rounded-t-md transition-colors duration-200 cursor-pointer hover:bg-blue-400 {{ $index === count($normalizedSubmissions) - 1 ? 'active bg-blue-600' : 'bg-slate-200' }}" 
                         style="height: {{ $data['height'] ?: 5 }}%"
                         title="{{ $data['month'] }}: {{ $data['count'] }} submissions"></div>
                @empty
                    @for($i = 0; $i < 8; $i++)
                        <div class="bar flex-1 rounded-t-md bg-slate-200 transition-colors duration-200 cursor-pointer hover:bg-blue-400" style="height: 10%"></div>
                    @endfor
                @endforelse
            </div>
            <div class="chart-footer flex items-center justify-between">
                <div class="chart-growth font-sans text-base sm:text-[18px] font-extrabold text-[#0f2057]">
                    <span class="text-xs sm:text-sm font-normal font-sans text-slate-500">
                        @if($growthPercentage >= 0)+@endif{{ $growthPercentage }}% vs last month
                    </span>
                </div>
                <span class="active-badge bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-lg px-2 sm:px-3 py-1 text-[10px] sm:text-xs font-bold font-sans">Active</span>
            </div>
        </div>

        <!-- Total Users -->
        <div class="stat-card-user bg-gradient-to-br from-blue-600 to-[#0f2057] rounded-2xl p-4 sm:p-6 text-white min-w-[175px] relative overflow-hidden">
            <div class="stat-icon w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-white/15 flex items-center justify-center mb-4 sm:mb-5">
                <svg width="16" height="16" class="sm:w-[19px] sm:h-[19px]" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            </div>
            <div class="stat-label text-[10px] sm:text-xs font-medium text-white/70 mb-1 sm:mb-1.5">Total Users</div>
            <div class="stat-value font-sans text-2xl sm:text-[34px] font-extrabold leading-none text-white">{{ number_format($stats['total_users']) }}</div>
            <div class="stat-badge inline-flex items-center gap-1 mt-2 sm:mt-3 bg-white/15 rounded-full px-2 py-0.5 sm:px-2.5 sm:py-1 text-[10px] sm:text-[11.5px] font-semibold">
                <svg width="10" height="10" class="sm:w-3 sm:h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                +{{ $stats['new_users_this_week'] }} new <span class="opacity-70 font-normal hidden sm:inline">this week</span>
            </div>
        </div>

        <!-- Total Manuscripts -->
        <div class="stat-card-plain bg-white rounded-2xl p-4 sm:p-6 border border-slate-200 min-w-[175px]">
            <div class="stat-icon w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-[#f0f3fa] flex items-center justify-center mb-4 sm:mb-5">
                <svg width="16" height="16" class="sm:w-[19px] sm:h-[19px]" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                </svg>
            </div>
            <div class="stat-label text-[10px] sm:text-xs font-medium text-slate-500 mb-1 sm:mb-1.5">Total Manuscripts</div>
            <div class="stat-value font-sans text-2xl sm:text-[34px] font-extrabold leading-none text-[#0f2057]">{{ number_format($stats['total_manuscripts']) }}</div>
            <div class="stat-sub text-[10px] sm:text-xs text-slate-500 mt-1.5 sm:mt-2.5">{{ number_format($stats['pending_approval']) }} <span class="text-blue-600 font-semibold">In Review</span></div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-3.5 mb-6">
        <a href="{{ route('admin.users.index') }}" class="qa-card bg-white rounded-xl border border-slate-200 p-3 sm:p-4 flex items-center justify-between cursor-pointer transition-all duration-150 shadow-card-hover hover:border-blue-600 no-underline">
            <div class="qa-left flex items-center gap-2 sm:gap-3">
                <div class="qa-icon w-9 h-9 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-[#f0f3fa] flex items-center justify-center">
                    <svg width="18" height="18" class="sm:w-5 sm:h-5" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="8.5" cy="7" r="4" />
                        <line x1="20" y1="8" x2="20" y2="14" />
                        <line x1="23" y1="11" x2="17" y2="11" />
                    </svg>
                </div>
                <div>
                    <div class="qa-title text-xs sm:text-sm font-semibold text-slate-800">User Management</div>
                    <div class="qa-sub text-[10px] sm:text-xs text-slate-500 mt-0.5">{{ $stats['pending_user_approvals'] }} Pending</div>
                </div>
            </div>
            <div class="qa-arrow w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-[#f0f3fa] flex items-center justify-center">
                <svg width="12" height="12" class="sm:w-3.5 sm:h-3.5" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" />
                </svg>
            </div>
        </a>

        <a href="{{ route('admin.manuscripts.index', ['status' => 'submitted']) }}" class="qa-card bg-white rounded-xl border border-slate-200 p-3 sm:p-4 flex items-center justify-between cursor-pointer transition-all duration-150 shadow-card-hover hover:border-blue-600 border-l-4 border-l-red-500 no-underline">
            <div class="qa-left flex items-center gap-2 sm:gap-3">
                <div class="qa-icon w-9 h-9 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-[#f0f3fa] flex items-center justify-center">
                    <svg width="18" height="18" class="sm:w-5 sm:h-5" fill="none" stroke="#ef4444" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </div>
                <div>
                    <div class="qa-title text-xs sm:text-sm font-semibold text-slate-800">Pending Approvals</div>
                    <div class="qa-sub text-[10px] sm:text-xs text-slate-500 mt-0.5">{{ $stats['pending_approval'] }} Reviews</div>
                </div>
            </div>
            <div class="qa-arrow w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-[#f0f3fa] flex items-center justify-center">
                <svg width="12" height="12" class="sm:w-3.5 sm:h-3.5" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" />
                </svg>
            </div>
        </a>

        <a href="{{ route('admin.manuscripts.index', ['status' => 'published']) }}" class="qa-card bg-white rounded-xl border border-slate-200 p-3 sm:p-4 flex items-center justify-between cursor-pointer transition-all duration-150 shadow-card-hover hover:border-blue-600 sm:col-span-2 lg:col-span-1 no-underline">
            <div class="qa-left flex items-center gap-2 sm:gap-3">
                <div class="qa-icon w-9 h-9 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-[#f0f3fa] flex items-center justify-center">
                    <svg width="18" height="18" class="sm:w-5 sm:h-5" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                    </svg>
                </div>
                <div>
                    <div class="qa-title text-xs sm:text-sm font-semibold text-slate-800">Active Journals</div>
                    <div class="qa-sub text-[10px] sm:text-xs text-slate-500 mt-0.5">{{ number_format($stats['active_journals']) }} Published</div>
                </div>
            </div>
            <div class="qa-arrow w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-[#f0f3fa] flex items-center justify-center">
                <svg width="12" height="12" class="sm:w-3.5 sm:h-3.5" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" />
                </svg>
            </div>
        </a>
    </div>

    <!-- Bottom Row -->
    <div class="grid grid-cols-1 xl:grid-cols-[1fr_300px] gap-4">

        <!-- Activity Log -->
        <div class="log-card bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="log-header px-4 sm:px-5.5 py-4 sm:py-5 flex items-center justify-between border-b border-slate-200">
                <div class="log-title font-sans text-sm sm:text-[17px] font-extrabold text-[#0f2057]">Log Aktivitas</div>
                <a href="{{ route('admin.activity-logs.index') }}" class="view-all text-xs sm:text-[13px] font-semibold text-blue-600 cursor-pointer">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="log-table w-full min-w-[600px] border-collapse">
                    <thead>
                        <tr>
                            <th class="bg-slate-50 px-3 sm:px-4 py-2 sm:py-2.5 text-[10px] sm:text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 text-left border-b border-slate-200">Action</th>
                            <th class="bg-slate-50 px-3 sm:px-4 py-2 sm:py-2.5 text-[10px] sm:text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 text-left border-b border-slate-200">User</th>
                            <th class="bg-slate-50 px-3 sm:px-4 py-2 sm:py-2.5 text-[10px] sm:text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 text-left border-b border-slate-200 hidden md:table-cell">Time</th>
                            <th class="bg-slate-50 px-3 sm:px-4 py-2 sm:py-2.5 text-[10px] sm:text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 text-left border-b border-slate-200">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentActivity as $activity)
                            @php
                                $statusClass = match(true) {
                                    str_contains(strtolower($activity->description ?? ''), 'success') || str_contains(strtolower($activity->description ?? ''), 'approved') || str_contains(strtolower($activity->description ?? ''), 'published') => 'status-success bg-emerald-50 text-emerald-600',
                                    str_contains(strtolower($activity->description ?? ''), 'pending') || str_contains(strtolower($activity->description ?? ''), 'revision') => 'status-pending bg-amber-50 text-amber-600',
                                    str_contains(strtolower($activity->description ?? ''), 'failed') || str_contains(strtolower($activity->description ?? ''), 'rejected') || str_contains(strtolower($activity->description ?? ''), 'blocked') => 'status-blocked bg-red-50 text-red-600',
                                    default => 'status-info bg-blue-50 text-blue-600'
                                };
                                
                                $statusText = match(true) {
                                    str_contains(strtolower($activity->description ?? ''), 'success') || str_contains(strtolower($activity->description ?? ''), 'approved') || str_contains(strtolower($activity->description ?? ''), 'published') => 'SUCCESS',
                                    str_contains(strtolower($activity->description ?? ''), 'pending') || str_contains(strtolower($activity->description ?? ''), 'revision') => 'PENDING',
                                    str_contains(strtolower($activity->description ?? ''), 'failed') || str_contains(strtolower($activity->description ?? ''), 'rejected') || str_contains(strtolower($activity->description ?? ''), 'blocked') => 'BLOCKED',
                                    default => 'INFO'
                                };

                                $iconClass = match(true) {
                                    str_contains(strtolower($activity->description ?? ''), 'success') || str_contains(strtolower($activity->description ?? ''), 'approved') || str_contains(strtolower($activity->description ?? ''), 'published') => 'bg-emerald-50 stroke-[#059669]',
                                    str_contains(strtolower($activity->description ?? ''), 'pending') || str_contains(strtolower($activity->description ?? ''), 'revision') => 'bg-amber-50 stroke-[#d97706]',
                                    str_contains(strtolower($activity->description ?? ''), 'failed') || str_contains(strtolower($activity->description ?? ''), 'rejected') || str_contains(strtolower($activity->description ?? ''), 'blocked') => 'bg-red-50 stroke-[#dc2626]',
                                    default => 'bg-blue-50 stroke-[#2563eb]'
                                };
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 sm:px-4 py-3 sm:py-3.5 text-xs sm:text-[13.5px] border-b border-slate-200 align-middle">
                                    <div class="log-action flex items-center gap-2 sm:gap-2.5">
                                        <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full {{ $iconClass }} flex items-center justify-center shrink-0">
                                            @if(str_contains(strtolower($activity->description ?? ''), 'success') || str_contains(strtolower($activity->description ?? ''), 'approved') || str_contains(strtolower($activity->description ?? ''), 'published'))
                                                <svg width="11" height="11" class="sm:w-3 sm:h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            @elseif(str_contains(strtolower($activity->description ?? ''), 'pending') || str_contains(strtolower($activity->description ?? ''), 'revision'))
                                                <svg width="11" height="11" class="sm:w-3 sm:h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                </svg>
                                            @elseif(str_contains(strtolower($activity->description ?? ''), 'failed') || str_contains(strtolower($activity->description ?? ''), 'rejected') || str_contains(strtolower($activity->description ?? ''), 'blocked'))
                                                <svg width="11" height="11" class="sm:w-3 sm:h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                    <circle cx="12" cy="12" r="10" />
                                                    <line x1="12" y1="8" x2="12" y2="12" />
                                                    <line x1="12" y1="16" x2="12.01" y2="16" />
                                                </svg>
                                            @else
                                                <svg width="11" height="11" class="sm:w-3 sm:h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                                    <circle cx="9" cy="7" r="4" />
                                                </svg>
                                            @endif
                                        </span>
                                        <span class="font-semibold hidden sm:inline">{{ Str::limit($activity->description ?? 'Unknown Activity', 30) }}</span>
                                        <span class="font-semibold sm:hidden">{{ Str::limit($activity->description ?? 'Unknown', 15) }}</span>
                                    </div>
                                </td>
                                <td class="px-3 sm:px-4 py-3 sm:py-3.5 text-[11px] sm:text-[13.5px] text-slate-500 border-b border-slate-200">{{ $activity->user->name ?? 'System' }}</td>
                                <td class="px-3 sm:px-4 py-3 sm:py-3.5 text-[11px] sm:text-[13.5px] text-slate-500 border-b border-slate-200 hidden md:table-cell">{{ $activity->created_at->diffForHumans() }}</td>
                                <td class="px-3 sm:px-4 py-3 sm:py-3.5 text-[11px] sm:text-[13.5px] border-b border-slate-200">
                                    <span class="log-status {{ $statusClass }} px-2 py-0.5 sm:px-2.5 sm:py-0.5 rounded-md text-[10px] sm:text-[11px] font-bold font-sans tracking-wide">{{ $statusText }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-500">No recent activity found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- System Health -->
        <div class="health-card bg-white rounded-2xl border border-slate-200 p-4 sm:p-5.5">
            <div class="health-title font-sans text-sm sm:text-[17px] font-extrabold text-[#0f2057] mb-4 sm:mb-5">System Health</div>

            <div class="health-item mb-4 sm:mb-4.5">
                <div class="health-row flex items-center justify-between mb-1 sm:mb-1.5">
                    <span class="health-label text-[11px] sm:text-[13px] font-medium text-slate-800">Storage Usage</span>
                    <span class="health-value text-[11px] sm:text-[13px] font-semibold text-slate-500">72%</span>
                </div>
                <div class="progress-bar h-1.5 rounded bg-slate-200 overflow-hidden">
                    <div class="progress-fill h-full rounded" style="width:72%;background:linear-gradient(90deg,#2563eb,#60a5fa);"></div>
                </div>
                <div class="text-[10px] sm:text-[11.5px] text-slate-500 mt-1 sm:mt-1.5">1.8 TB of 2.5 TB</div>
            </div>

            <div class="health-item mb-4 sm:mb-4.5">
                <div class="health-row flex items-center justify-between mb-1 sm:mb-1.5">
                    <span class="health-label text-[11px] sm:text-[13px] font-medium text-slate-800">Server Load</span>
                    <span class="health-value optimal text-[11px] sm:text-[13px] font-semibold text-emerald-500">Optimal</span>
                </div>
                <div class="server-dots flex gap-1 mt-1">
                    <div class="s-dot flex-1 h-1.5 rounded bg-emerald-500"></div>
                    <div class="s-dot flex-1 h-1.5 rounded bg-emerald-500"></div>
                    <div class="s-dot flex-1 h-1.5 rounded bg-green-500" style="width:28px;"></div>
                    <div class="s-dot flex-1 h-1.5 rounded bg-slate-200"></div>
                    <div class="s-dot flex-1 h-1.5 rounded bg-slate-200"></div>
                </div>
            </div>

            <div class="reports-section mt-4 sm:mt-4.5">
                <div class="reports-label text-[10px] font-bold tracking-[0.12em] text-slate-500 uppercase mb-2 sm:mb-2.5">Quick Reports</div>
                <a href="{{ route('admin.reports.index') }}?type=users" class="report-item flex items-center justify-between p-2 sm:p-3 rounded-lg border border-slate-200 mb-1.5 sm:mb-2 cursor-pointer transition-colors duration-150 hover:border-blue-600 no-underline">
                    <div class="report-left flex items-center gap-2 sm:gap-2.5">
                        <div class="report-icon w-7 h-7 sm:w-8.5 sm:h-8.5 rounded-lg bg-[#f0f3fa] flex items-center justify-center">
                            <svg width="14" height="14" class="sm:w-4 sm:h-4" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                                <line x1="18" y1="20" x2="18" y2="10" />
                                <line x1="12" y1="20" x2="12" y2="4" />
                                <line x1="6" y1="20" x2="6" y2="14" />
                            </svg>
                        </div>
                        <span class="report-name text-[11px] sm:text-[13px] font-semibold text-slate-800 hidden sm:inline">User Growth Report</span>
                        <span class="report-name text-[11px] sm:text-[13px] font-semibold text-slate-800 sm:hidden">User Growth</span>
                    </div>
                    <svg width="13" height="13" class="sm:w-3.5 sm:h-3.5" fill="none" stroke="#94a3b8" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                </a>
                <a href="{{ route('admin.reports.index') }}?type=manuscripts" class="report-item flex items-center justify-between p-2 sm:p-3 rounded-lg border border-slate-200 mb-1.5 sm:mb-2 cursor-pointer transition-colors duration-150 hover:border-blue-600 no-underline">
                    <div class="report-left flex items-center gap-2 sm:gap-2.5">
                        <div class="report-icon w-7 h-7 sm:w-8.5 sm:h-8.5 rounded-lg bg-[#f0f3fa] flex items-center justify-center">
                            <svg width="14" height="14" class="sm:w-4 sm:h-4" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                            </svg>
                        </div>
                        <span class="report-name text-[11px] sm:text-[13px] font-semibold text-slate-800 hidden sm:inline">Manuscript Report</span>
                        <span class="report-name text-[11px] sm:text-[13px] font-semibold text-slate-800 sm:hidden">Manuscript</span>
                    </div>
                    <svg width="13" height="13" class="sm:w-3.5 sm:h-3.5" fill="none" stroke="#94a3b8" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                </a>
            </div>

            <div class="uptime-banner mt-3 sm:mt-3 bg-[#1a3fa0] rounded-xl p-3 sm:p-4 flex items-center gap-2 sm:gap-3">
                <div class="uptime-icon w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                    <svg width="16" height="16" class="sm:w-[18px] sm:h-[18px]" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="3" width="20" height="14" rx="2" />
                        <line x1="8" y1="21" x2="16" y2="21" />
                        <line x1="12" y1="17" x2="12" y2="21" />
                    </svg>
                </div>
                <div>
                    <div class="uptime-title font-sans text-[11px] sm:text-[13px] font-bold text-white">Core Uptime</div>
                    <div class="uptime-sub text-[10px] sm:text-[11.5px] text-white/65 mt-0.5">99.98% · Stable</div>
                </div>
            </div>
        </div>
    </div>
@endsection