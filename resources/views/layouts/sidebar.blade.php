<aside class="sidebar fixed top-0 left-0 w-[230px] min-h-screen bg-white border-r border-slate-200 flex flex-col z-50"
    id="sidebar">
    <div class="px-5 py-6 border-b border-slate-200">
        <h1 class="font-sans text-[17px] font-extrabold text-[#0f2057] tracking-wide">E-Jurnal</h1>
        <p class="text-[9px] font-semibold tracking-[0.18em] text-slate-500 mt-0.5 uppercase">The Digital Curator</p>
    </div>

    @if (Auth::user()->role === 'Admin')
    @include('layouts.menu_admin')
    @elseif(Auth::user()->role === 'Editor')
    @include('layouts.menu_editor')
    @elseif(Auth::user()->role === 'Author')
    @include('layouts.menu_author')
    @endif


    <div class="px-4 py-3.5 border-t border-slate-200">
        <div class="flex items-center gap-2.5">
            <div
                class="avatar w-9 h-9 rounded-full bg-gradient-to-br from-blue-600 to-[#0f2057] flex items-center justify-center text-white font-sans text-[13px] font-bold shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
            <div class="flex-1">
                <div class="text-[13px] font-semibold text-slate-800">{{ Auth::user()->name }}</div>
                <div class="text-[11px] text-slate-500">{{ Auth::user()->role }}</div>
            </div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="button" onclick="confirmLogout()" class="cursor-pointer bg-transparent border-none p-0">
                    <svg width="16" height="16" fill="none" stroke="#94a3b8" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>

<script>
    function confirmLogout() {
        if (confirm('Apakah Anda yakin ingin keluar?')) {
            document.getElementById('logout-form').submit();
        }
    }
</script>
