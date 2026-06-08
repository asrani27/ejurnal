<header
    class="topbar sticky top-0 z-40 bg-[#f0f3fa]/95 backdrop-blur-sm px-4 sm:px-4 py-3 border-b border-slate-200 flex items-center gap-3">
    <!-- Mobile Menu Toggle -->
    <button
        class="menu-toggle w-10 h-10 rounded-lg border border-slate-200 bg-white flex items-center justify-center cursor-pointer transition-colors duration-150 hover:border-blue-600 lg:hidden"
        id="menuToggle" onclick="toggleSidebar()">
        <svg width="20" height="20" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24">
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="18" x2="21" y2="18" />
        </svg>
    </button>
    <div
        class="search-box flex-1 max-w-[380px] flex items-center gap-2.5 bg-white border border-slate-200 rounded-lg px-3.5 py-2 transition-colors duration-150">
        <svg width="15" height="15" fill="none" stroke="#94a3b8" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
        </svg>
        <input type="text" placeholder="Cari manuskrip, user, atau log…"
            class="border-none outline-none bg-transparent font-sans text-[13.5px] text-slate-800 flex-1" />
    </div>
    <div class="topbar-actions ml-auto flex items-center gap-3">
        <button
            class="icon-btn w-9 h-9 rounded-lg border border-slate-200 bg-white flex items-center justify-center cursor-pointer relative transition-colors duration-150 hover:border-blue-600">
            <svg width="17" height="17" fill="none" stroke="#64748b" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
            </svg>
            <span
                class="notif-dot absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border-2 border-[#f0f3fa]"></span>
        </button>
        <button
            class="icon-btn w-9 h-9 rounded-lg border border-slate-200 bg-white flex items-center justify-center cursor-pointer relative transition-colors duration-150 hover:border-blue-600">
            <svg width="17" height="17" fill="none" stroke="#64748b" stroke-width="1.8" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" />
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                <line x1="12" y1="17" x2="12.01" y2="17" />
            </svg>
        </button>
        <div
            class="status-badge hidden sm:flex items-center gap-1.5 text-[13px] font-medium bg-white border border-slate-200 rounded-lg px-3.5 py-1.5">
            Status: <span class="text-slate-800 font-semibold">Online</span>
            <span class="status-dot w-2 h-2 rounded-full bg-emerald-500 animate-pulse-dot"></span>
        </div>
    </div>
</header>