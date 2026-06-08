<div class="flex-1 px-2.5 py-4 overflow-y-auto">
    <a href="{{ route('editor.dashboard') }}"
        class="nav-item {{ request()->routeIs('editor.dashboard') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('editor.dashboard') ? 'text-slate-100' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1" />
            <rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" />
            <rect x="14" y="14" width="7" height="7" rx="1" />
        </svg>
        Dashboard
    </a>
    <a href="{{ route('editor.journals.index') }}"
        class="nav-item {{ request()->routeIs('editor.journals.*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('editor.journals.*') ? 'text-slate-100' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <polyline points="10 9 9 9 8 9" />
        </svg>
        Jurnal Masuk
    </a>
    {{-- <a href="{{ route('editor.reviews.index') }}"
        class="nav-item {{ request()->routeIs('editor.reviews.*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('editor.reviews.*') ? 'text-slate-100' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
        </svg>
        Review Jurnal
    </a>
    <a href="{{ route('editor.history') }}"
        class="nav-item {{ request()->routeIs('editor.history*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('editor.history*') ? 'text-slate-100' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" />
            <polyline points="12 6 12 12 16 14" />
        </svg>
        Riwayat Review
    </a> --}}

    <div class="text-[9.5px] font-bold tracking-[0.14em] text-slate-500 uppercase px-2.5 mb-1.5 mt-3">Akun</div>
    <a href="{{ route('editor.profile.index') }}"
        class="nav-item {{ request()->routeIs('editor.profile.*') ? 'active' : '' }} flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('editor.profile.*') ? 'text-slate-100' : 'text-slate-500' }} cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
            <circle cx="12" cy="7" r="4" />
        </svg>
        Profil
    </a>
    {{-- <a href="#"
        class="nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-500 cursor-pointer transition-all duration-200 mb-0.5 no-underline hover:bg-blue-50 hover:text-blue-600">
        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="3" />
            <path
                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
        </svg>
        Pengaturan
    </a> --}}
</div>