<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System — Dashboard</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400..900&family=Outfit:wght@300..900&family=JetBrains+Mono:wght@100..800&display=swap" rel="stylesheet font-display-swap">

    <!-- Tailwind built styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- CSS Theme Helpers -->
    <style>
        :root {
            --glass-bg: rgba(253, 251, 247, 0.7);
            --glass-border: rgba(140, 98, 57, 0.12);
            --glass-blur: 12px;
        }

        .dark {
            --glass-bg: rgba(30, 22, 19, 0.8);
            --glass-border: rgba(230, 197, 148, 0.1);
        }

        .glass-card {
            background-color: var(--glass-bg);
            backdrop-filter: blur(var(--glass-blur));
            -webkit-backdrop-filter: blur(var(--glass-blur));
            border: 1px solid var(--glass-border);
        }

        /* Webkit Scrollbar */
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(140, 98, 57, 0.2);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(140, 98, 57, 0.35);
        }
    </style>
</head>
<body class="font-sans antialiased bg-brand-50 text-brand-900 transition-colors duration-300 dark:bg-brand-900 dark:text-brand-100 min-h-screen">

    <div class="flex flex-col md:flex-row min-h-screen">
        
        <!-- Sidebar Navigation -->
        <aside id="pos-sidebar" class="w-full md:w-64 bg-brand-100/90 dark:bg-brand-950/90 backdrop-blur-md border-b md:border-b-0 md:border-r border-brand-200/40 dark:border-brand-850/40 flex flex-col fixed md:sticky top-0 bottom-0 left-0 z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-200">
            
            <!-- Sidebar Header logo -->
            <div class="p-5 border-b border-brand-200/50 dark:border-brand-850/50 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">🍽️</span>
                    <div>
                        <h2 class="font-outfit font-black text-sm tracking-tight text-brand-900 dark:text-brand-50">POS Terminal</h2>
                        <span class="text-[10px] font-bold text-accent-500 bg-accent-500/10 px-1.5 py-0.2 rounded uppercase">
                            {{ Session::get('role') }}
                        </span>
                    </div>
                </div>
                <button onclick="toggleSidebarMenu()" class="md:hidden p-1.5 hover:bg-brand-200/50 rounded-lg text-brand-600 dark:text-brand-300">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto p-4 space-y-1">
                @php
                    $role = Session::get('role');
                    $userId = Session::get('user_id');
                    
                    // Fetch allowed modules for this role
                    $allowedModules = DB::table('aksess')
                        ->join('users', 'aksess.id_role', '=', 'users.id_role')
                        ->where('users.id_user', $userId)
                        ->where('aksess.allowed', '1')
                        ->pluck('aksess.modul')
                        ->toArray();

                    $navItems = [
                        ['title' => 'Dashboard', 'url' => "/{$role}/dashboard", 'icon' => 'layout-dashboard', 'show' => true],
                        ['title' => 'Order Queue', 'url' => "/{$role}/antrian", 'icon' => 'clipboard-list', 'show' => in_array('Order Queue', $allowedModules)],
                        ['title' => 'Transactions', 'url' => "/kasir/transaksi", 'icon' => 'wallet', 'show' => in_array('Proses Transaksi', $allowedModules)],
                        ['title' => 'Daily Report', 'url' => "/{$role}/laporan/harian", 'icon' => 'file-text', 'show' => in_array('Laporan Harian', $allowedModules)],
                        ['title' => 'Weekly Report', 'url' => "/{$role}/laporan/mingguan", 'icon' => 'trending-up', 'show' => in_array('Laporan Mingguan', $allowedModules)],
                        ['title' => 'Monthly Report', 'url' => "/{$role}/laporan/bulanan", 'icon' => 'calendar', 'show' => in_array('Laporan Bulanan', $allowedModules)],
                        ['title' => 'All Receipts', 'url' => "/{$role}/laporan/transaksi", 'icon' => 'files', 'show' => in_array('Laporan Transaksi', $allowedModules)],
                        ['title' => 'Menu Items', 'url' => "/admin/menu", 'icon' => 'coffee', 'show' => in_array('Manage Menu', $allowedModules)],
                        ['title' => 'Menu Categories', 'url' => "/admin/kategori", 'icon' => 'folder-open', 'show' => in_array('Manage Kategori', $allowedModules)],
                        ['title' => 'Dining Tables', 'url' => "/admin/meja", 'icon' => 'table', 'show' => in_array('Manage Meja', $allowedModules)],
                        ['title' => 'Shift History', 'url' => "/admin/shift", 'icon' => 'history', 'show' => in_array('Manage Shift', $allowedModules)],
                        ['title' => 'Manage Users', 'url' => "/admin/users", 'icon' => 'users', 'show' => in_array('Manage Users', $allowedModules)],
                        ['title' => 'Manage Orders', 'url' => "/admin/pesanan", 'icon' => 'settings', 'show' => in_array('Manage Pesanan', $allowedModules)],
                        ['title' => 'Role Rules', 'url' => "/superadmin/roles", 'icon' => 'shield-alert', 'show' => in_array('Manage Role & Akses', $allowedModules)],
                        ['title' => 'Activity Log', 'url' => "/superadmin/activity-log", 'icon' => 'file-lock', 'show' => in_array('Activity Log', $allowedModules)],
                        ['title' => 'System Settings', 'url' => "/superadmin/settings", 'icon' => 'sliders', 'show' => in_array('Web Settings', $allowedModules)],
                    ];
                @endphp

                @foreach($navItems as $item)
                    @if($item['show'])
                        <a href="{{ $item['url'] }}" class="flex items-center gap-3 px-3 py-2 text-xs font-semibold rounded-xl hover:bg-brand-200/50 dark:hover:bg-brand-850 text-brand-800 dark:text-brand-250 hover:text-brand-900 dark:hover:text-brand-50 transition {{ request()->is(substr($item['url'], 1)) ? 'bg-accent-500/10 text-accent-600 border border-accent-300/20' : '' }}">
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                            {{ $item['title'] }}
                        </a>
                    @endif
                @endphp
            </nav>

            <!-- Sidebar Footer Settings -->
            <div class="p-4 border-t border-brand-200/50 dark:border-brand-850/50 bg-brand-100/30 dark:bg-brand-950/30 space-y-2">
                <button onclick="togglePOSDarkMode()" class="w-full flex items-center justify-center gap-2 p-2 rounded-xl border border-brand-300/20 text-xs font-semibold hover:bg-brand-200/50 dark:hover:bg-brand-850">
                    <i data-lucide="moon" class="w-4 h-4 dark:hidden"></i>
                    <i data-lucide="sun" class="w-4 h-4 hidden dark:block text-amber-400"></i>
                    <span class="dark:hidden">Dark Mode</span>
                    <span class="hidden dark:inline">Light Mode</span>
                </button>
                <a href="/logout" class="w-full flex items-center justify-center gap-2 p-2 rounded-xl text-xs font-bold bg-accent-500/10 text-accent-600 hover:bg-accent-500 hover:text-white border border-accent-300/10 transition">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col min-w-0">
            
            <!-- Topbar Header -->
            <header class="no-print sticky top-0 z-30 flex items-center justify-between p-4 bg-brand-100/90 dark:bg-brand-950/90 backdrop-blur-md border-b border-brand-200/30 dark:border-brand-850/30">
                <div class="flex items-center gap-2">
                    <button onclick="toggleSidebarMenu()" class="md:hidden p-2 text-brand-600 dark:text-brand-350 hover:bg-brand-200/50 rounded-lg">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <span class="text-sm font-bold text-brand-700 dark:text-brand-300 hidden md:inline">
                        Welcome, {{ Session::get('username') }}
                    </span>
                </div>
                <div class="flex items-center gap-4 text-xs font-semibold">
                    <span class="text-brand-550">{{ date('l, d F Y') }}</span>
                    <a href="/" class="px-3 py-1.5 rounded-lg border border-brand-300/30 hover:bg-brand-200/40 text-brand-700 dark:text-brand-300">
                        View Docs
                    </a>
                </div>
            </header>

            <!-- Main Page Content Area -->
            <main class="flex-1 p-6 md:p-8 space-y-6">
                <!-- Alerts / Flashes -->
                @if(session('success'))
                    <div class="p-4 rounded-xl border border-mix-200/50 bg-mix-100/40 dark:bg-mix-900/10 text-mix-700 dark:text-mix-300 flex items-center gap-2 text-sm">
                        <i data-lucide="check-circle" class="w-4 h-4 shrink-0"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="p-4 rounded-xl border border-red-200/50 bg-red-100/40 dark:bg-red-900/10 text-red-700 dark:text-red-300 flex items-center gap-2 text-sm">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Lucide icons cdn -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            
            // Check stored theme
            if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        });

        function toggleSidebarMenu() {
            const sidebar = document.getElementById('pos-sidebar');
            const isClosed = sidebar.classList.contains('-translate-x-full');
            if (isClosed) sidebar.classList.remove('-translate-x-full');
            else sidebar.classList.add('-translate-x-full');
        }

        function togglePOSDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.theme = isDark ? 'dark' : 'light';
        }
    </script>
    @stack('scripts')
</body>
</html>
