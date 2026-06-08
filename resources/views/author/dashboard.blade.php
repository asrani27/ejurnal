@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-7">
        <div>
<div class="page-title font-sans text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#0f2057] tracking-tight">Selamat Datang, {{ auth()->user()?->name ?? 'Author' }}</div>
            <div class="page-sub text-xs sm:text-sm text-slate-500 mt-1">Berikut ringkasan naskah Anda saat ini.</div>
        </div>
        <div class="header-actions flex items-center gap-2 flex-wrap w-full sm:w-auto">
            <a href="{{ route('author.manuscripts.create') }}" class="new-submission-btn flex items-center gap-2 bg-gradient-primary rounded-lg px-4 py-2.5 text-xs sm:text-[13px] font-sans font-bold text-white cursor-pointer shadow-btn transition-all duration-150 hover:-translate-y-0.5 no-underline">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Naskah Baru
            </a>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3 mb-6">
        
        <!-- Total Manuscripts -->
        <div class="stat-card bg-white rounded-xl p-4 border border-slate-200 relative overflow-hidden">
            <div class="stat-icon w-8 h-8 rounded-lg bg-[#f0f3fa] flex items-center justify-center mb-3">
                <svg width="16" height="16" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                </svg>
            </div>
            <div class="stat-label text-[10px] font-medium text-slate-500 mb-1">Total Naskah</div>
            <div class="stat-value font-sans text-2xl font-extrabold leading-none text-[#0f2057]">{{ $stats['total'] }}</div>
        </div>

        <!-- Draft -->
        <div class="stat-card bg-white rounded-xl p-4 border border-slate-200 relative overflow-hidden">
            <div class="stat-icon w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center mb-3">
                <svg width="16" height="16" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                </svg>
            </div>
            <div class="stat-label text-[10px] font-medium text-slate-500 mb-1">Draft</div>
            <div class="stat-value font-sans text-2xl font-extrabold leading-none text-slate-700">{{ $stats['draft'] }}</div>
        </div>

        <!-- Under Review -->
        <div class="stat-card bg-white rounded-xl p-4 border border-slate-200 relative overflow-hidden">
            <div class="stat-icon w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center mb-3">
                <svg width="16" height="16" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                </svg>
            </div>
            <div class="stat-label text-[10px] font-medium text-slate-500 mb-1">Sedang Ditinjau</div>
            <div class="stat-value font-sans text-2xl font-extrabold leading-none text-amber-600">{{ $stats['under_review'] }}</div>
        </div>

        <!-- Approved -->
        <div class="stat-card bg-white rounded-xl p-4 border border-slate-200 relative overflow-hidden">
            <div class="stat-icon w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center mb-3">
                <svg width="16" height="16" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
            </div>
            <div class="stat-label text-[10px] font-medium text-slate-500 mb-1">Disetujui</div>
            <div class="stat-value font-sans text-2xl font-extrabold leading-none text-blue-600">{{ $stats['approved'] }}</div>
        </div>

        <!-- Rejected -->
        <div class="stat-card bg-white rounded-xl p-4 border border-slate-200 relative overflow-hidden">
            <div class="stat-icon w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center mb-3">
                <svg width="16" height="16" fill="none" stroke="#ef4444" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="15" y1="9" x2="9" y2="15" />
                    <line x1="9" y1="9" x2="15" y2="15" />
                </svg>
            </div>
            <div class="stat-label text-[10px] font-medium text-slate-500 mb-1">Ditolak</div>
            <div class="stat-value font-sans text-2xl font-extrabold leading-none text-red-600">{{ $stats['rejected'] }}</div>
        </div>

        <!-- Published -->
        <div class="stat-card bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl p-4 text-white relative overflow-hidden">
            <div class="stat-icon w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center mb-3">
                <svg width="16" height="16" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                    <path d="M8 7h8M8 11h8M8 15h5" />
                </svg>
            </div>
            <div class="stat-label text-[10px] font-medium text-white/70 mb-1">Terbit</div>
            <div class="stat-value font-sans text-2xl font-extrabold leading-none text-white">{{ $stats['published'] }}</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
        <a href="{{ route('author.manuscripts.create') }}" class="qa-card bg-white rounded-xl border border-slate-200 p-4 flex items-center justify-between cursor-pointer transition-all duration-150 shadow-card-hover hover:border-blue-600 no-underline">
            <div class="qa-left flex items-center gap-3">
                <div class="qa-icon w-10 h-10 rounded-xl bg-[#f0f3fa] flex items-center justify-center">
                    <svg width="20" height="20" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                </div>
                <div>
                    <div class="qa-title text-sm font-semibold text-slate-800">Naskah Baru</div>
                    <div class="qa-sub text-[11px] text-slate-500 mt-0.5">Upload naskah</div>
                </div>
            </div>
            <div class="qa-arrow w-7 h-7 rounded-lg bg-[#f0f3fa] flex items-center justify-center">
                <svg width="14" height="14" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" />
                </svg>
            </div>
        </a>

        <a href="{{ route('author.manuscripts.index') }}" class="qa-card bg-white rounded-xl border border-slate-200 p-4 flex items-center justify-between cursor-pointer transition-all duration-150 shadow-card-hover hover:border-blue-600 no-underline">
            <div class="qa-left flex items-center gap-3">
                <div class="qa-icon w-10 h-10 rounded-xl bg-[#f0f3fa] flex items-center justify-center">
                    <svg width="20" height="20" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                    </svg>
                </div>
                <div>
                    <div class="qa-title text-sm font-semibold text-slate-800">Daftar Naskah</div>
                    <div class="qa-sub text-[11px] text-slate-500 mt-0.5">Lihat semua</div>
                </div>
            </div>
            <div class="qa-arrow w-7 h-7 rounded-lg bg-[#f0f3fa] flex items-center justify-center">
                <svg width="14" height="14" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" />
                </svg>
            </div>
        </a>

        <a href="{{ route('author.status') }}" class="qa-card bg-white rounded-xl border border-slate-200 p-4 flex items-center justify-between cursor-pointer transition-all duration-150 shadow-card-hover hover:border-blue-600 no-underline">
            <div class="qa-left flex items-center gap-3">
                <div class="qa-icon w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                    <svg width="20" height="20" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24">
                        <polyline points="9 11 12 14 22 4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                </div>
                <div>
                    <div class="qa-title text-sm font-semibold text-slate-800">Status</div>
                    <div class="qa-sub text-[11px] text-slate-500 mt-0.5">Cek persetujuan</div>
                </div>
            </div>
            <div class="qa-arrow w-7 h-7 rounded-lg bg-[#f0f3fa] flex items-center justify-center">
                <svg width="14" height="14" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" />
                </svg>
            </div>
        </a>

        <a href="{{ route('author.profile.index') }}" class="qa-card bg-white rounded-xl border border-slate-200 p-4 flex items-center justify-between cursor-pointer transition-all duration-150 shadow-card-hover hover:border-blue-600 no-underline">
            <div class="qa-left flex items-center gap-3">
                <div class="qa-icon w-10 h-10 rounded-xl bg-[#f0f3fa] flex items-center justify-center">
                    <svg width="20" height="20" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <div>
                    <div class="qa-title text-sm font-semibold text-slate-800">Profil</div>
                    <div class="qa-sub text-[11px] text-slate-500 mt-0.5">Data diri</div>
                </div>
            </div>
            <div class="qa-arrow w-7 h-7 rounded-lg bg-[#f0f3fa] flex items-center justify-center">
                <svg width="14" height="14" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="9 18 15 12 9 6" />
                </svg>
            </div>
        </a>
    </div>

    <!-- Main Content Row -->
    <div class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-5">
        
        <!-- Recent Manuscripts -->
        <div class="manuscripts-card bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="manuscripts-header px-5 py-4.5 flex items-center justify-between border-b border-slate-200">
                <div class="header-left">
                    <div class="manuscripts-title font-sans text-[17px] font-extrabold text-[#0f2057]">Naskah Terbaru</div>
                    <div class="manuscripts-sub text-[11px] text-slate-500 mt-0.5">Aktivitas naskah Anda baru-baru ini</div>
                </div>
                <a href="{{ route('author.manuscripts.index') }}" class="view-all text-[13px] font-semibold text-blue-600 cursor-pointer no-underline hover:text-blue-700">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                @if($recentManuscripts->count() > 0)
                    <table class="manuscripts-table w-full min-w-[550px] border-collapse">
                        <thead>
                            <tr>
                                <th class="bg-slate-50 px-4 py-3 text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 text-left border-b border-slate-200">Judul</th>
                                <th class="bg-slate-50 px-4 py-3 text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 text-left border-b border-slate-200 hidden md:table-cell">Kategori</th>
                                <th class="bg-slate-50 px-4 py-3 text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 text-left border-b border-slate-200">Status</th>
                                <th class="bg-slate-50 px-4 py-3 text-[10.5px] font-bold tracking-[0.1em] uppercase text-slate-500 text-left border-b border-slate-200 hidden sm:table-cell">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentManuscripts as $manuscript)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3.5 border-b border-slate-100">
                                        <a href="{{ route('author.manuscripts.show', $manuscript->id) }}" class="text-[13px] font-medium text-slate-800 hover:text-blue-600 no-underline line-clamp-1">
                                            {{ $manuscript->title }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3.5 text-[12px] text-slate-500 border-b border-slate-100 hidden md:table-cell">
                                        {{ $manuscript->category->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 border-b border-slate-100">
                                        @php
                                            $statusConfig = [
                                                'draft' => ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'label' => 'Draft'],
                                                'under_review' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'label' => 'Ditinjau'],
                                                'approved' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'label' => 'Disetujui'],
                                                'rejected' => ['bg' => 'bg-red-50', 'text' => 'text-red-600', 'label' => 'Ditolak'],
                                                'published' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'label' => 'Terbit'],
                                            ];
                                            $status = $statusConfig[$manuscript->status] ?? ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'label' => $manuscript->status];
                                        @endphp
                                        <span class="{{ $status['bg'] }} {{ $status['text'] }} px-2.5 py-1 rounded-md text-[10px] font-bold">
                                            {{ $status['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-[12px] text-slate-500 border-b border-slate-100 hidden sm:table-cell">
                                        {{ $manuscript->created_at->format('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state px-5 py-12 text-center">
                        <div class="empty-icon w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-4">
                            <svg width="28" height="28" fill="none" stroke="#94a3b8" stroke-width="1.5" viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                            </svg>
                        </div>
                        <div class="empty-title text-[15px] font-semibold text-slate-700 mb-1">Belum Ada Naskah</div>
                        <div class="empty-sub text-[12px] text-slate-500 mb-5">Mulai upload naskah pertama Anda</div>
                        <a href="{{ route('author.manuscripts.create') }}" class="inline-flex items-center gap-2 bg-gradient-primary text-white px-4 py-2.5 rounded-lg text-[13px] font-semibold no-underline hover:opacity-90">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                            Upload Naskah
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="space-y-4">
            
            <!-- Status Distribution -->
            <div class="status-card bg-white rounded-2xl border border-slate-200 p-5">
                <div class="status-title font-sans text-[15px] font-extrabold text-[#0f2057] mb-4">Distribusi Status</div>
                
                @php
                    $total = $stats['total'] > 0 ? $stats['total'] : 1;
                    $statusItems = [
                        ['label' => 'Draft', 'count' => $stats['draft'], 'color' => 'bg-slate-400', 'percent' => round($stats['draft'] / $total * 100)],
                        ['label' => 'Ditinjau', 'count' => $stats['under_review'], 'color' => 'bg-amber-500', 'percent' => round($stats['under_review'] / $total * 100)],
                        ['label' => 'Disetujui', 'count' => $stats['approved'], 'color' => 'bg-blue-500', 'percent' => round($stats['approved'] / $total * 100)],
                        ['label' => 'Ditolak', 'count' => $stats['rejected'], 'color' => 'bg-red-500', 'percent' => round($stats['rejected'] / $total * 100)],
                        ['label' => 'Terbit', 'count' => $stats['published'], 'color' => 'bg-emerald-500', 'percent' => round($stats['published'] / $total * 100)],
                    ];
                @endphp

                <div class="status-bars space-y-3">
                    @foreach($statusItems as $item)
                        <div class="status-bar-item">
                            <div class="bar-header flex items-center justify-between mb-1.5">
                                <span class="bar-label text-[11px] font-medium text-slate-700">{{ $item['label'] }}</span>
                                <span class="bar-count text-[11px] font-semibold text-slate-500">{{ $item['count'] }}</span>
                            </div>
                            <div class="bar-track h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="bar-fill h-full {{ $item['color'] }} rounded-full transition-all duration-500" style="width: {{ $item['percent'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Quick Guide -->
            <div class="guide-card bg-gradient-to-br from-blue-600 to-[#0f2057] rounded-2xl p-5 text-white relative overflow-hidden">
                <div class="guide-decoration absolute -top-10 -right-10 w-32 h-32 bg-white/5 rounded-full"></div>
                <div class="guide-title font-sans text-[15px] font-extrabold mb-3">Panduan Cepat</div>
                <div class="guide-steps space-y-3">
                    <div class="guide-step flex items-start gap-3">
                        <div class="step-number w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-[10px] font-bold shrink-0">1</div>
                        <div class="step-text text-[12px] text-white/85 leading-relaxed">Siapkan naskah dalam format PDF</div>
                    </div>
                    <div class="guide-step flex items-start gap-3">
                        <div class="step-number w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-[10px] font-bold shrink-0">2</div>
                        <div class="step-text text-[12px] text-white/85 leading-relaxed">Isi metadata naskah dengan lengkap</div>
                    </div>
                    <div class="guide-step flex items-start gap-3">
                        <div class="step-number w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-[10px] font-bold shrink-0">3</div>
                        <div class="step-text text-[12px] text-white/85 leading-relaxed">Tunggu proses review editor</div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="activity-card bg-white rounded-2xl border border-slate-200 p-5">
                <div class="activity-title font-sans text-[15px] font-extrabold text-[#0f2057] mb-4">Aktivitas Terakhir</div>
                <div class="activity-list space-y-3">
                    @forelse($recentManuscripts->take(3) as $manuscript)
                        <div class="activity-item flex items-start gap-3">
                            <div class="activity-icon w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center shrink-0">
                                @php
                                    $iconMap = [
                                        'draft' => ['bg' => 'bg-slate-100', 'stroke' => '#64748b', 'path' => 'M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7'],
                                        'under_review' => ['bg' => 'bg-amber-50', 'stroke' => '#d97706', 'path' => 'M12 8v4l3 3'],
                                        'approved' => ['bg' => 'bg-blue-50', 'stroke' => '#2563eb', 'path' => 'M22 11.08V12a10 10 0 1 1-5.93-9.14'],
                                        'rejected' => ['bg' => 'bg-red-50', 'stroke' => '#ef4444', 'path' => 'M18 6L6 18M6 6l12 12'],
                                        'published' => ['bg' => 'bg-emerald-50', 'stroke' => '#10b981', 'path' => 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20'],
                                    ];
                                    $icon = $iconMap[$manuscript->status] ?? ['bg' => 'bg-slate-100', 'stroke' => '#64748b', 'path' => 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'];
                                @endphp
                                <svg width="14" height="14" fill="none" stroke="{{ $icon['stroke'] }}" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="{{ $icon['path'] }}" />
                                </svg>
                            </div>
                            <div class="activity-content flex-1 min-w-0">
                                <div class="activity-title text-[12px] font-medium text-slate-800 line-clamp-1">{{ $manuscript->title }}</div>
                                <div class="activity-time text-[10px] text-slate-500 mt-0.5">{{ $manuscript->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-[12px] text-slate-500 py-4">Belum ada aktivitas</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection