<div class="flex-1 px-2.5 py-4 overflow-y-auto">
    <a href="{{ route('author.dashboard') }}"
        class="nav-item {{ request()->routeIs('author.dashboard') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('author.dashboard') ? 'text-slate-100' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" />
            <rect x="14" y="14" width="7" height="7" rx="1" />
        </svg>
        Dashboard
    </a>
    <a href="{{ route('author.manuscripts.index') }}"
        class="nav-item {{ request()->routeIs('author.manuscripts.*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('author.manuscripts.*') ? 'text-slate-100' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
        </svg>
        Jurnal Saya
    </a>
    <a href="{{ route('author.status') }}"
        class="nav-item {{ request()->routeIs('author.status*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('author.status*') ? 'text-slate-100' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <polyline points="9 11 12 14 22 4" />
            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
        </svg>
        Status Persetujuan
    </a>
    <a href="{{ route('author.profile.index') }}"
        class="nav-item {{ request()->routeIs('author.profile.*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('author.profile.*') ? 'text-slate-100' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
            <circle cx="12" cy="7" r="4" />
        </svg>
        Profil
    </a>
</div>