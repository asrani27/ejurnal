<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>E-Jurnal – @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    @yield('extra_styles')
</head>

<body class="font-sans min-h-screen" style="background: var(--bg); color: var(--text);">

    <!-- Sidebar Overlay (for mobile) -->
    <div class="sidebar-overlay fixed inset-0 bg-black/50 z-[45] hidden" id="sidebarOverlay" onclick="toggleSidebar()">
    </div>

    <!-- SIDEBAR -->
    @auth
        @include('layouts.sidebar')
    @endauth

    <!-- MAIN -->
    <main class="main ml-[230px] min-h-screen flex flex-col max-lg:ml-0">

        <!-- TOPBAR -->
        @include('layouts.navbar')

        <!-- CONTENT -->
        <div class="content px-8 py-7 flex-1 md:px-4 md:py-5 sm:px-4">
            @yield('content')
        </div>
    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('active');
            overlay.classList.toggle('hidden');
            
            // Prevent body scroll when sidebar is open on mobile
            if (sidebar.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }

        // Close sidebar when clicking on a nav item (mobile)
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                if (window.innerWidth <= 1024) {
                    const sidebar = document.getElementById('sidebar');
                    if (sidebar.classList.contains('active')) {
                        toggleSidebar();
                    }
                }
            });
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                sidebar.classList.remove('active');
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
            }
        });
    </script>

    @stack('scripts')

</body>

</html>
