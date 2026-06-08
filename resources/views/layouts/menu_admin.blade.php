<div class="flex-1 px-2.5 py-4 overflow-y-auto">
    <a href="{{ route('admin.dashboard') }}"
        class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" />
            <rect x="14" y="14" width="7" height="7" rx="1" />
        </svg>
        Dashboard
    </a>
    <a href="{{ route('admin.users.index') }}"
        class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </svg>
        Manajemen User
    </a>
    <a href="{{ route('admin.editors.index') }}"
        class="nav-item {{ request()->routeIs('admin.editors.*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('admin.editors.*') ? 'text-white' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        </svg>
        Manajemen Editor
    </a>
    <a href="{{ route('admin.manuscripts.index') }}"
        class="nav-item {{ request()->routeIs('admin.manuscripts.*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('admin.manuscripts.*') ? 'text-white' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <polyline points="10 9 9 9 8 9" />
        </svg>
        Jurnal
    </a>
    <a href="{{ route('admin.reports.index') }}"
        class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('admin.reports.*') ? 'text-white' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <line x1="18" y1="20" x2="18" y2="10" />
            <line x1="12" y1="20" x2="12" y2="4" />
            <line x1="6" y1="20" x2="6" y2="14" />
        </svg>
        Laporan
    </a>

    <div class="text-[9.5px] font-bold tracking-[0.14em] text-slate-500 uppercase px-2.5 mb-1.5 mt-3">Repository
    </div>
    <a href="{{ route('admin.categories.index') }}"
        class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
        </svg>
        Kategori
    </a>
    <a href="{{ route('admin.activity-logs.index') }}"
        class="nav-item {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('admin.activity-logs.*') ? 'text-white' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <polyline points="1 4 1 10 7 10" />
            <path d="M3.51 15a9 9 0 1 0 .49-3.51" />
        </svg>
        Log Aktivitas
    </a>
</div>