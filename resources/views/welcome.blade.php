<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant POS — Interactive Project Documentation</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..900;1,400..900&family=Outfit:wght@300..900&family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet font-display-swap">

    <!-- Tailwind build or Vite directive -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- CSS Fallback / Custom overrides for Glassmorphism & Themes -->
    <style>
        /* Fallbacks in case Vite compiler delay occurs */
        :root {
            --glass-bg: rgba(253, 251, 247, 0.65);
            --glass-border: rgba(140, 98, 57, 0.12);
            --glass-blur: 16px;
        }

        .dark {
            --glass-bg: rgba(30, 22, 19, 0.75);
            --glass-border: rgba(230, 197, 148, 0.1);
        }

        .glass-panel {
            background-color: var(--glass-bg);
            backdrop-filter: blur(var(--glass-blur));
            -webkit-backdrop-filter: blur(var(--glass-blur));
            border: 1px solid var(--glass-border);
        }

        /* Markdown styling custom overrides for documentation feel */
        .prose h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            color: var(--color-brand-900);
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            border-bottom: 2px solid rgba(140, 98, 57, 0.1);
            padding-bottom: 0.5rem;
        }
        .prose h2 {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            color: var(--color-brand-800);
            margin-top: 2rem;
            margin-bottom: 0.75rem;
        }
        .prose h3 {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            color: var(--color-brand-700);
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .prose p {
            margin-bottom: 1rem;
            line-height: 1.7;
        }
        .prose ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1rem;
        }
        .prose li {
            margin-bottom: 0.25rem;
        }
        .prose table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
            font-size: 0.95rem;
            text-align: left;
        }
        .prose th {
            background-color: rgba(140, 98, 57, 0.08);
            padding: 0.75rem 1rem;
            font-weight: 600;
            border-bottom: 2px solid rgba(140, 98, 57, 0.15);
        }
        .prose td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid rgba(140, 98, 57, 0.08);
        }
        .prose tr:hover {
            background-color: rgba(140, 98, 57, 0.02);
        }
        .prose blockquote {
            border-left: 4px solid #c06c54;
            padding-left: 1rem;
            font-style: italic;
            margin: 1rem 0;
            background-color: rgba(192, 108, 84, 0.04);
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
            border-radius: 0 4px 4px 0;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(140, 98, 57, 0.25);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(140, 98, 57, 0.4);
        }

        /* Code block highlights and printing */
        @media print {
            .no-print {
                display: none !important;
            }
            .print-only {
                display: block !important;
            }
            body {
                background: white !important;
                color: black !important;
            }
            main {
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="font-sans antialiased bg-brand-50 text-brand-900 transition-colors duration-300 dark:bg-brand-900 dark:text-brand-100">

    <!-- Global Layout Wrapper -->
    <div class="min-h-screen flex flex-col md:flex-row relative">

        <!-- Sidebar Navigation Drawer (Desktop layout) -->
        <aside id="sidebar" class="no-print w-full md:w-80 md:fixed md:top-0 md:bottom-0 md:left-0 z-40 bg-brand-100/90 dark:bg-brand-950/90 backdrop-blur-xl border-b md:border-b-0 md:border-r border-brand-200/50 dark:border-brand-850/50 flex flex-col transition-transform duration-300 -translate-x-full md:translate-x-0">
            <!-- Sidebar Header -->
            <div class="p-6 border-b border-brand-200/50 dark:border-brand-850/50 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="text-3xl text-accent-500">🍽️</span>
                    <div>
                        <h1 class="font-outfit font-bold text-lg leading-tight tracking-tight text-brand-900 dark:text-brand-50">
                            Restaurant POS
                        </h1>
                        <span class="text-xs font-semibold px-2 py-0.5 bg-mix-100 dark:bg-mix-900/60 text-mix-700 dark:text-mix-300 rounded-full border border-mix-200/30">
                            Documentation v1.0
                        </span>
                    </div>
                </div>
                <!-- Mobile close menu button -->
                <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-brand-600 dark:text-brand-300 hover:bg-brand-200/50 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Search Area -->
            <div class="p-4 border-b border-brand-200/50 dark:border-brand-850/50 relative">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-brand-400 dark:text-brand-500">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input type="text" id="searchInput" placeholder="Search documentation... ('/' to focus)"
                        class="w-full pl-9 pr-8 py-2 text-sm bg-brand-50/70 dark:bg-brand-900/70 border border-brand-200 dark:border-brand-800 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-400/50 focus:border-accent-500 placeholder-brand-400 text-brand-800 dark:text-brand-100">
                    <kbd class="hidden sm:inline-block absolute right-2.5 top-2.5 px-1.5 py-0.2 bg-brand-200 dark:bg-brand-800 text-[10px] text-brand-500 rounded border border-brand-300/40">/</kbd>
                </div>
                <!-- Search Results Dropdown -->
                <div id="searchResults" class="hidden absolute left-4 right-4 mt-2 bg-brand-50 dark:bg-brand-950 border border-brand-200 dark:border-brand-800 rounded-lg shadow-xl z-50 max-h-60 overflow-y-auto p-2">
                </div>
            </div>

            <!-- Sidebar Nav Links -->
            <div class="flex-1 overflow-y-auto px-4 py-6 space-y-6">
                <!-- Navigation Sections generated dynamically via JS -->
                <nav id="navLinks" class="space-y-1">
                    <div class="animate-pulse space-y-2">
                        <div class="h-4 bg-brand-200 dark:bg-brand-850 rounded w-2/3"></div>
                        <div class="h-3 bg-brand-200 dark:bg-brand-850 rounded w-full"></div>
                        <div class="h-3 bg-brand-200 dark:bg-brand-850 rounded w-4/5"></div>
                    </div>
                </nav>
            </div>

            <!-- Sidebar Footer Settings -->
            <div class="p-4 border-t border-brand-200/50 dark:border-brand-850/50 bg-brand-100/40 dark:bg-brand-950/40 flex items-center justify-between">
                <!-- Theme Toggle -->
                <button onclick="toggleDarkMode()" class="flex items-center gap-2 p-2 text-sm font-medium text-brand-600 dark:text-brand-300 hover:bg-brand-200/50 dark:hover:bg-brand-850 rounded-lg w-full justify-center border border-brand-300/20 shadow-sm" title="Toggle Theme">
                    <span id="themeIconContainer">
                        <i id="themeIconSun" data-lucide="sun" class="w-4 h-4 hidden"></i>
                        <i id="themeIconMoon" data-lucide="moon" class="w-4 h-4"></i>
                    </span>
                    <span id="themeLabel">Dark Mode</span>
                </button>

                <!-- Print Page -->
                <button onclick="window.print()" class="ml-2 p-2 text-sm text-brand-600 dark:text-brand-300 hover:bg-brand-200/50 dark:hover:bg-brand-850 rounded-lg border border-brand-300/20 shadow-sm" title="Print Documentation">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                </button>
            </div>
        </aside>

        <!-- Main Content Area Container -->
        <main class="flex-1 md:ml-80 flex flex-col min-w-0 bg-brand-50/50 dark:bg-brand-900/30">

            <!-- Mobile Sticky Topbar -->
            <header class="no-print sticky top-0 z-30 md:hidden flex items-center justify-between p-4 bg-brand-100/90 dark:bg-brand-950/90 backdrop-blur-md border-b border-brand-200/50 dark:border-brand-850/50">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">🍽️</span>
                    <h1 class="font-outfit font-bold text-base tracking-tight text-brand-900 dark:text-brand-50">
                        POS Documentation
                    </h1>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="toggleDarkMode()" class="p-2 hover:bg-brand-200/50 dark:hover:bg-brand-850 rounded-lg">
                        <i data-lucide="moon" class="w-5 h-5 dark:hidden"></i>
                        <i data-lucide="sun" class="w-5 h-5 hidden dark:block text-amber-400"></i>
                    </button>
                    <button onclick="toggleMobileMenu()" class="p-2 text-brand-600 dark:text-brand-300 hover:bg-brand-200/50 rounded-lg">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                </div>
            </header>

            <!-- Scroll Progress Indicator -->
            <div class="no-print sticky top-0 md:top-0 z-30 w-full h-1 bg-brand-200/30 dark:bg-brand-850/30">
                <div id="scrollProgressBar" class="h-full bg-accent-500 w-0 transition-all duration-100"></div>
            </div>

            <!-- Page Inner Wrapper -->
            <div class="max-w-5xl w-full mx-auto px-4 sm:px-8 py-10">

                <!-- Header Welcome Banner -->
                <div class="mb-10 p-8 rounded-2xl glass-panel relative overflow-hidden flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                    <div class="absolute right-0 top-0 opacity-[0.03] dark:opacity-[0.05] pointer-events-none transform translate-x-12 -translate-y-6">
                        <i data-lucide="chef-hat" class="w-96 h-96 text-brand-900 dark:text-white"></i>
                    </div>
                    <div class="space-y-2 relative z-10">
                        <span class="text-xs font-bold uppercase tracking-wider text-accent-500">System Blueprint</span>
                        <h2 class="text-2xl sm:text-3xl font-outfit font-black tracking-tight text-brand-900 dark:text-brand-50">
                            Restaurant POS Web Interface
                        </h2>
                        <p class="text-sm text-brand-600 dark:text-brand-300 max-w-xl">
                            Explore the complete backend architecture, user roles, database schema definitions, and interactive queue flows. Use the helper widgets below to simulate operations.
                        </p>
                    </div>
                    <div class="flex flex-row sm:flex-col gap-2 relative z-10 shrink-0">
                        <a href="/login" class="px-4 py-2.5 text-xs font-semibold text-center text-white bg-accent-500 hover:bg-accent-600 active:bg-accent-700 rounded-xl transition shadow-lg shadow-accent-500/10 flex items-center justify-center gap-2">
                            <i data-lucide="play" class="w-3.5 h-3.5"></i>
                            Launch POS App
                        </a>
                        <a href="/menu/meja-1" target="_blank" class="px-4 py-2.5 text-xs font-semibold text-center text-brand-700 dark:text-brand-200 bg-brand-200/50 hover:bg-brand-200 dark:bg-brand-800 dark:hover:bg-brand-750 rounded-xl transition flex items-center justify-center gap-2">
                            <i data-lucide="qr-code" class="w-3.5 h-3.5 text-accent-500"></i>
                            Customer QR Menu
                        </a>
                    </div>
                </div>

                <!-- Interactive Playground Section -->
                <section id="interactive-playground" class="no-print mb-12 p-6 sm:p-8 rounded-2xl border border-brand-200/80 dark:border-brand-800/80 bg-brand-100/30 dark:bg-brand-950/20 backdrop-blur-xl space-y-6">
                    <div class="flex items-center gap-3 border-b border-brand-200/50 dark:border-brand-850/50 pb-4">
                        <div class="p-2.5 bg-accent-500/10 text-accent-500 rounded-xl">
                            <i data-lucide="terminal" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="font-outfit font-extrabold text-lg text-brand-900 dark:text-brand-50">Interactive Playground</h2>
                            <p class="text-xs text-brand-500 dark:text-brand-400">Simulate database tables, role rules, flows, and reports instantly.</p>
                        </div>
                    </div>

                    <!-- Tabs Selector -->
                    <div class="flex overflow-x-auto gap-2 p-1 bg-brand-200/40 dark:bg-brand-850/40 rounded-xl">
                        <button onclick="switchPlaygroundTab('db-tab')" id="db-tab-btn" class="playground-tab-btn shrink-0 flex items-center gap-2 px-4 py-2 text-xs font-bold rounded-lg transition-all text-brand-700 dark:text-brand-300 hover:bg-brand-200/50 dark:hover:bg-brand-800/50 [&.active]:bg-white dark:[&.active]:bg-brand-800 [&.active]:text-brand-900 dark:[&.active]:text-brand-50 [&.active]:shadow-sm active">
                            <i data-lucide="database" class="w-3.5 h-3.5"></i>
                            Database Visualizer
                        </button>
                        <button onclick="switchPlaygroundTab('matrix-tab')" id="matrix-tab-btn" class="playground-tab-btn shrink-0 flex items-center gap-2 px-4 py-2 text-xs font-bold rounded-lg transition-all text-brand-700 dark:text-brand-300 hover:bg-brand-200/50 dark:hover:bg-brand-800/50 [&.active]:bg-white dark:[&.active]:bg-brand-800 [&.active]:text-brand-900 dark:[&.active]:text-brand-50 [&.active]:shadow-sm">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                            Access Control Matrix
                        </button>
                        <button onclick="switchPlaygroundTab('flows-tab')" id="flows-tab-btn" class="playground-tab-btn shrink-0 flex items-center gap-2 px-4 py-2 text-xs font-bold rounded-lg transition-all text-brand-700 dark:text-brand-300 hover:bg-brand-200/50 dark:hover:bg-brand-800/50 [&.active]:bg-white dark:[&.active]:bg-brand-800 [&.active]:text-brand-900 dark:[&.active]:text-brand-50 [&.active]:shadow-sm">
                            <i data-lucide="git-merge" class="w-3.5 h-3.5"></i>
                            Interactive Flows
                        </button>
                        <button onclick="switchPlaygroundTab('simulators-tab')" id="simulators-tab-btn" class="playground-tab-btn shrink-0 flex items-center gap-2 px-4 py-2 text-xs font-bold rounded-lg transition-all text-brand-700 dark:text-brand-300 hover:bg-brand-200/50 dark:hover:bg-brand-800/50 [&.active]:bg-white dark:[&.active]:bg-brand-800 [&.active]:text-brand-900 dark:[&.active]:text-brand-50 [&.active]:shadow-sm">
                            <i data-lucide="layout" class="w-3.5 h-3.5"></i>
                            Dashboard Simulator
                        </button>
                    </div>

                    <!-- Tab Contents -->
                    <div class="pt-4 min-h-[300px]">
                        
                        <!-- TAB 1: Database Explorer -->
                        <div id="db-tab-content" class="playground-tab-panel space-y-4">
                            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                                <!-- Tables List -->
                                <div class="lg:col-span-1 flex flex-row lg:flex-col overflow-x-auto lg:overflow-x-visible gap-1 pb-2 lg:pb-0 lg:pr-2 border-b lg:border-b-0 lg:border-r border-brand-200/50 dark:border-brand-850/50 max-h-[320px] overflow-y-auto">
                                    <h3 class="hidden lg:block text-xs font-bold uppercase tracking-wider text-brand-400 dark:text-brand-500 mb-3 px-2">Tables</h3>
                                    <div id="dbTableMenu" class="flex flex-row lg:flex-col gap-1 w-full shrink-0">
                                        <!-- Built dynamically -->
                                    </div>
                                </div>
                                <!-- Table details -->
                                <div class="lg:col-span-3 space-y-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h3 id="dbDetailTitle" class="font-outfit font-black text-xl text-brand-900 dark:text-brand-50">users</h3>
                                            <p id="dbDetailDesc" class="text-xs text-brand-500 dark:text-brand-400">Stores system users and their roles for dashboard authentication.</p>
                                        </div>
                                        <button onclick="copySQLSchema()" class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-brand-200/60 dark:bg-brand-800/70 border border-brand-300/30 dark:border-brand-700/50 hover:bg-brand-200 dark:hover:bg-brand-700 text-brand-700 dark:text-brand-300 rounded-lg transition select-none">
                                            <i data-lucide="clipboard" class="w-3.5 h-3.5"></i>
                                            Copy SQL CREATE
                                        </button>
                                    </div>

                                    <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                                        <table class="w-full text-left border-collapse text-sm">
                                            <thead>
                                                <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 dark:border-brand-800 text-xs font-bold text-brand-600 dark:text-brand-400 uppercase">
                                                    <th class="p-3">Column</th>
                                                    <th class="p-3">Type</th>
                                                    <th class="p-3">Constraint</th>
                                                    <th class="p-3">Notes</th>
                                                </tr>
                                            </thead>
                                            <tbody id="dbDetailFields">
                                                <!-- Built dynamically -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 2: Access Matrix -->
                        <div id="matrix-tab-content" class="playground-tab-panel hidden space-y-4">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-brand-200/30 dark:border-brand-850/30 pb-3">
                                <div>
                                    <h3 class="font-outfit font-extrabold text-base text-brand-900 dark:text-brand-50">Role-Based Access Control (RBAC) Matrix</h3>
                                    <p class="text-xs text-brand-500 dark:text-brand-400">Explore modules accessible to each system role.</p>
                                </div>
                                <div class="relative w-full sm:w-64">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-brand-400 dark:text-brand-500">
                                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                                    </span>
                                    <input type="text" id="matrixSearch" onkeyup="filterMatrix()" placeholder="Filter modules..."
                                        class="w-full pl-9 pr-4 py-1.5 text-xs bg-brand-50 dark:bg-brand-900 border border-brand-200 dark:border-brand-800 rounded-lg focus:outline-none focus:ring-1 focus:ring-accent-400/50">
                                </div>
                            </div>

                            <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                                <table class="w-full text-left border-collapse text-xs md:text-sm">
                                    <thead>
                                        <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 dark:border-brand-800 text-brand-600 dark:text-brand-400 font-bold">
                                            <th class="p-3">Module</th>
                                            <th class="p-3 text-center">Customer</th>
                                            <th class="p-3 text-center">Kasir</th>
                                            <th class="p-3 text-center">Chef</th>
                                            <th class="p-3 text-center">Manager</th>
                                            <th class="p-3 text-center">Admin</th>
                                            <th class="p-3 text-center">Superadmin</th>
                                        </tr>
                                    </thead>
                                    <tbody id="matrixBody">
                                        <!-- Built dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB 3: Interactive Flows -->
                        <div id="flows-tab-content" class="playground-tab-panel hidden space-y-6">
                            <!-- Flow Selector -->
                            <div class="flex gap-2 border-b border-brand-200/30 dark:border-brand-850/30 pb-3">
                                <button onclick="switchFlowStep(1)" class="flow-selector-btn text-xs px-3 py-1.5 rounded-lg bg-brand-200/50 dark:bg-brand-800 hover:bg-brand-200 dark:hover:bg-brand-700 font-semibold text-brand-800 dark:text-brand-200 border border-brand-300/20 [&.active]:bg-accent-500 [&.active]:text-white active">
                                    1. QR Code Scan & Table Detection
                                </button>
                                <button onclick="switchFlowStep(2)" class="flow-selector-btn text-xs px-3 py-1.5 rounded-lg bg-brand-200/50 dark:bg-brand-800 hover:bg-brand-200 dark:hover:bg-brand-700 font-semibold text-brand-800 dark:text-brand-200 border border-brand-300/20 [&.active]:bg-accent-500 [&.active]:text-white">
                                    2. Authentication Flow
                                </button>
                                <button onclick="switchFlowStep(3)" class="flow-selector-btn text-xs px-3 py-1.5 rounded-lg bg-brand-200/50 dark:bg-brand-800 hover:bg-brand-200 dark:hover:bg-brand-700 font-semibold text-brand-800 dark:text-brand-200 border border-brand-300/20 [&.active]:bg-accent-500 [&.active]:text-white">
                                    3. Order Process Lane Flow
                                </button>
                            </div>

                            <!-- Flow 1 Content -->
                            <div id="flow-content-1" class="flow-panel space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                                    <!-- Step visualizer cards -->
                                    <div class="md:col-span-3 border border-brand-200 dark:border-brand-800 bg-white/40 dark:bg-brand-950/40 p-5 rounded-2xl space-y-4">
                                        <h4 class="font-outfit font-bold text-sm text-accent-500 uppercase tracking-wide">Interactive Step-by-Step Flow</h4>
                                        <div id="qrFlowStepper" class="space-y-4">
                                            <!-- Steps filled by JS -->
                                        </div>
                                    </div>
                                    
                                    <!-- Dynamic diagram state info card -->
                                    <div class="md:col-span-2 bg-brand-100/50 dark:bg-brand-900/60 p-5 border border-brand-200 dark:border-brand-800 rounded-2xl flex flex-col justify-between">
                                        <div class="space-y-3">
                                            <div class="flex items-center gap-2 text-mix-600 dark:text-mix-400 font-bold text-xs uppercase">
                                                <span class="inline-block w-2.5 h-2.5 rounded-full bg-mix-500 animate-ping"></span>
                                                System Simulator Status
                                            </div>
                                            <h5 id="qrFlowTitle" class="font-outfit font-extrabold text-base text-brand-900 dark:text-brand-50">Step 1: Customer Scans QR</h5>
                                            <p id="qrFlowDesc" class="text-xs text-brand-600 dark:text-brand-400 leading-relaxed">
                                                Customer arrives at physical table and scans the custom printed QR code with their mobile device camera.
                                            </p>
                                        </div>
                                        <div class="flex gap-2 pt-4">
                                            <button onclick="prevQrStep()" id="prevQrBtn" class="flex-1 px-3 py-1.5 text-xs font-semibold text-center text-brand-600 bg-brand-200/50 hover:bg-brand-200 dark:text-brand-300 dark:bg-brand-800 rounded-lg disabled:opacity-40" disabled>Previous</button>
                                            <button onclick="nextQrStep()" id="nextQrBtn" class="flex-1 px-3 py-1.5 text-xs font-semibold text-center text-white bg-accent-500 hover:bg-accent-600 rounded-lg">Next Step</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Flow 2 Content -->
                            <div id="flow-content-2" class="flow-panel hidden space-y-4">
                                <div class="bg-white/40 dark:bg-brand-950/40 p-6 border border-brand-200 dark:border-brand-800 rounded-2xl">
                                    <div class="flex flex-col md:flex-row items-center justify-around gap-6 py-6 relative">
                                        <!-- Step 1 -->
                                        <div class="flex flex-col items-center text-center space-y-2 max-w-[150px] relative z-10">
                                            <div class="w-12 h-12 bg-accent-500/10 text-accent-500 rounded-full flex items-center justify-center border-2 border-accent-500 shadow">
                                                <i data-lucide="log-in" class="w-5 h-5"></i>
                                            </div>
                                            <h5 class="font-outfit font-bold text-xs">1. Enter Credentials</h5>
                                            <p class="text-[10px] text-brand-500">Username/Email + Password on /login</p>
                                        </div>
                                        <div class="hidden md:block flex-1 h-0.5 bg-brand-300 dark:bg-brand-700 relative -mt-10"></div>
                                        <!-- Step 2 -->
                                        <div class="flex flex-col items-center text-center space-y-2 max-w-[150px] relative z-10">
                                            <div class="w-12 h-12 bg-mix-500/10 text-mix-600 dark:text-mix-400 rounded-full flex items-center justify-center border-2 border-mix-500 shadow">
                                                <i data-lucide="key" class="w-5 h-5"></i>
                                            </div>
                                            <h5 class="font-outfit font-bold text-xs">2. Authentication Check</h5>
                                            <p class="text-[10px] text-brand-500">Validation in users database table</p>
                                        </div>
                                        <div class="hidden md:block flex-1 h-0.5 bg-brand-300 dark:bg-brand-700 relative -mt-10"></div>
                                        <!-- Step 3 -->
                                        <div class="flex flex-col items-center text-center space-y-2 max-w-[150px] relative z-10">
                                            <div class="w-12 h-12 bg-brand-500/10 text-brand-600 dark:text-brand-400 rounded-full flex items-center justify-center border-2 border-brand-500 shadow">
                                                <i data-lucide="git-branch" class="w-5 h-5"></i>
                                            </div>
                                            <h5 class="font-outfit font-bold text-xs">3. Redirect by Role</h5>
                                            <p class="text-[10px] text-brand-500">Check id_role and forward to matching path</p>
                                        </div>
                                    </div>
                                    <div class="p-4 bg-brand-100/50 dark:bg-brand-900/50 border border-brand-200/50 dark:border-brand-800/50 rounded-xl mt-4">
                                        <h5 class="text-xs font-bold text-brand-800 dark:text-brand-200 mb-1">Authorization Middlewares:</h5>
                                        <p class="text-xs text-brand-600 dark:text-brand-400">
                                            Each dashboard group utilizes custom Laravel Route middleware checks (e.g. <code>/kasir/*</code> requires <code>Role::KASIR</code>). Customers bypass login completely via UUID session tokens.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Flow 3 Content -->
                            <div id="flow-content-3" class="flow-panel hidden space-y-4">
                                <div class="bg-white/40 dark:bg-brand-950/40 p-5 border border-brand-200 dark:border-brand-800 rounded-2xl">
                                    <h4 class="font-outfit font-bold text-sm text-brand-900 dark:text-brand-100 mb-4">Swimlane Lifecycle of an Order</h4>
                                    
                                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-center">
                                        <div class="border border-brand-200 dark:border-brand-800 rounded-xl p-3 bg-brand-100/30 dark:bg-brand-950/30">
                                            <span class="text-xs font-bold text-accent-500 uppercase">Customer Lane</span>
                                            <div class="mt-3 space-y-2">
                                                <div class="p-2 bg-white dark:bg-brand-900 text-xs border border-brand-200 dark:border-brand-850 rounded shadow-sm">Scan QR at Table</div>
                                                <div class="p-2 bg-white dark:bg-brand-900 text-xs border border-brand-200 dark:border-brand-850 rounded shadow-sm">Select Items & Submit</div>
                                            </div>
                                        </div>

                                        <div class="border border-brand-200 dark:border-brand-800 rounded-xl p-3 bg-brand-100/30 dark:bg-brand-950/30">
                                            <span class="text-xs font-bold text-brand-600 dark:text-brand-400 uppercase">System Lane</span>
                                            <div class="mt-3 space-y-2">
                                                <div class="p-2 bg-white dark:bg-brand-900 text-xs border border-brand-200 dark:border-brand-850 rounded shadow-sm">Resolve Table ID</div>
                                                <div class="p-2 bg-white dark:bg-brand-900 text-xs border border-brand-200 dark:border-brand-850 rounded shadow-sm">Save order as 'menunggu'</div>
                                                <div class="p-2 bg-white dark:bg-brand-900 text-xs border border-brand-200 dark:border-brand-850 rounded shadow-sm">Notify Cashier & Kitchen</div>
                                            </div>
                                        </div>

                                        <div class="border border-brand-200 dark:border-brand-800 rounded-xl p-3 bg-brand-100/30 dark:bg-brand-950/30">
                                            <span class="text-xs font-bold text-mix-600 dark:text-mix-400 uppercase">Kitchen Lane (Chef)</span>
                                            <div class="mt-3 space-y-2">
                                                <div class="p-2 bg-white dark:bg-brand-900 text-xs border border-brand-200 dark:border-brand-850 rounded shadow-sm">Mark status: 'dimasak'</div>
                                                <div class="p-2 bg-white dark:bg-brand-900 text-xs border border-brand-200 dark:border-brand-850 rounded shadow-sm">Mark status: 'selesai'</div>
                                            </div>
                                        </div>

                                        <div class="border border-brand-200 dark:border-brand-800 rounded-xl p-3 bg-brand-100/30 dark:bg-brand-950/30">
                                            <span class="text-xs font-bold text-amber-600 dark:text-amber-400 uppercase">Cashier Lane (Kasir)</span>
                                            <div class="mt-3 space-y-2">
                                                <div class="p-2 bg-white dark:bg-brand-900 text-xs border border-brand-200 dark:border-brand-850 rounded shadow-sm">Collect Cash/QRIS Payment</div>
                                                <div class="p-2 bg-white dark:bg-brand-900 text-xs border border-brand-200 dark:border-brand-850 rounded shadow-sm">Print Receipt</div>
                                                <div class="p-2 bg-white dark:bg-brand-900 text-xs border border-brand-200 dark:border-brand-850 rounded shadow-sm">Set Table status: 'kosong'</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 4: Dashboard Simulators -->
                        <div id="simulators-tab-content" class="playground-tab-panel hidden space-y-4">
                            <div class="flex flex-col sm:flex-row gap-4">
                                <!-- Role selector pills -->
                                <div class="flex sm:flex-col gap-1 overflow-x-auto sm:overflow-x-visible shrink-0 pb-2 sm:pb-0">
                                    <button onclick="switchSimulatorRole('chef')" id="sim-btn-chef" class="sim-role-btn text-left text-xs font-bold px-3 py-2 rounded-lg bg-brand-200/50 dark:bg-brand-800/50 hover:bg-brand-200 dark:hover:bg-brand-700 text-brand-700 dark:text-brand-300 [&.active]:bg-accent-500 [&.active]:text-white active">
                                        Chef Screen
                                    </button>
                                    <button onclick="switchSimulatorRole('kasir')" id="sim-btn-kasir" class="sim-role-btn text-left text-xs font-bold px-3 py-2 rounded-lg bg-brand-200/50 dark:bg-brand-800/50 hover:bg-brand-200 dark:hover:bg-brand-700 text-brand-700 dark:text-brand-300 [&.active]:bg-accent-500 [&.active]:text-white">
                                        Kasir Screen
                                    </button>
                                    <button onclick="switchSimulatorRole('manager')" id="sim-btn-manager" class="sim-role-btn text-left text-xs font-bold px-3 py-2 rounded-lg bg-brand-200/50 dark:bg-brand-800/50 hover:bg-brand-200 dark:hover:bg-brand-700 text-brand-700 dark:text-brand-300 [&.active]:bg-accent-500 [&.active]:text-white">
                                        Manager Dashboard
                                    </button>
                                    <button onclick="switchSimulatorRole('superadmin')" id="sim-btn-superadmin" class="sim-role-btn text-left text-xs font-bold px-3 py-2 rounded-lg bg-brand-200/50 dark:bg-brand-800/50 hover:bg-brand-200 dark:hover:bg-brand-700 text-brand-700 dark:text-brand-300 [&.active]:bg-accent-500 [&.active]:text-white">
                                        Superadmin Info
                                    </button>
                                </div>

                                <!-- Screen Container (mimicking tablet/desktop application views) -->
                                <div class="flex-1 bg-white dark:bg-brand-950 border border-brand-200 dark:border-brand-800 rounded-2xl p-5 min-h-[300px] shadow-inner relative overflow-hidden">
                                    
                                    <!-- Chef Live Simulator Screen -->
                                    <div id="sim-screen-chef" class="sim-screen-panel space-y-4">
                                        <div class="flex items-center justify-between border-b border-brand-200 dark:border-brand-800 pb-3">
                                            <div>
                                                <h4 class="font-outfit font-extrabold text-sm text-brand-900 dark:text-brand-50">Chef Active Kitchen Queue</h4>
                                                <p class="text-[10px] text-brand-500">Live detail_pesanan update queue dashboard</p>
                                            </div>
                                            <span class="flex items-center gap-1 text-[10px] bg-mix-100 dark:bg-mix-900/50 text-mix-700 dark:text-mix-300 px-2 py-0.5 rounded-full border border-mix-200/30">
                                                <span class="w-1.5 h-1.5 rounded-full bg-mix-500 animate-ping"></span>
                                                Auto-refreshing
                                            </span>
                                        </div>
                                        <div id="chefQueueList" class="space-y-2">
                                            <!-- Dynamically rendered -->
                                        </div>
                                    </div>

                                    <!-- Kasir Live Simulator Screen -->
                                    <div id="sim-screen-kasir" class="sim-screen-panel hidden space-y-4">
                                        <div class="flex items-center justify-between border-b border-brand-200 dark:border-brand-800 pb-3">
                                            <div>
                                                <h4 class="font-outfit font-extrabold text-sm text-brand-900 dark:text-brand-50">Kasir Shift & Reconciliation</h4>
                                                <p class="text-[10px] text-brand-500">Shift tracking and cash calculations</p>
                                            </div>
                                            <span class="text-xs font-bold text-accent-500 bg-accent-50 dark:bg-accent-950/40 px-2.5 py-0.5 rounded-lg border border-accent-100 dark:border-accent-900">Shift Active</span>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="space-y-3">
                                                <h5 class="text-xs font-bold text-brand-500 uppercase">Calculated Sales</h5>
                                                <div class="space-y-1">
                                                    <div class="flex justify-between text-xs"><span>Opening Cash:</span><span class="font-semibold">Rp 500,000</span></div>
                                                    <div class="flex justify-between text-xs"><span>Cash Sales:</span><span class="font-semibold text-mix-600 dark:text-mix-400">+Rp 320,000</span></div>
                                                    <div class="flex justify-between text-xs"><span>QRIS Sales:</span><span class="font-semibold text-mix-600 dark:text-mix-400">+Rp 450,000</span></div>
                                                    <div class="flex justify-between border-t border-brand-200 dark:border-brand-800 pt-1 text-xs font-bold"><span>Total Cash Expected:</span><span>Rp 820,000</span></div>
                                                </div>
                                            </div>
                                            <div class="space-y-3 p-3 bg-brand-100/30 dark:bg-brand-900/30 rounded-xl border border-brand-200/50 dark:border-brand-800/50">
                                                <h5 class="text-xs font-bold text-brand-700 dark:text-brand-300">Shift Reconciliation Check</h5>
                                                <div class="space-y-2">
                                                    <label class="block text-[10px] text-brand-500 font-semibold uppercase">Enter Cash on Hand at Shift End</label>
                                                    <div class="flex gap-2">
                                                        <input type="number" id="kasirActualCash" value="820000" oninput="calculateReconciliation()" class="flex-1 bg-white dark:bg-brand-900 border border-brand-200 dark:border-brand-800 text-xs px-2 py-1 rounded focus:outline-none focus:ring-1 focus:ring-accent-400">
                                                    </div>
                                                    <div id="reconResult" class="text-xs flex items-center justify-between font-bold text-mix-600 p-1.5 bg-mix-100/50 dark:bg-mix-900/30 rounded">
                                                        <span>Discrepancy (Selisih):</span>
                                                        <span>Rp 0 (Balanced)</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Manager Live Simulator Screen -->
                                    <div id="sim-screen-manager" class="sim-screen-panel hidden space-y-4">
                                        <div class="flex items-center justify-between border-b border-brand-200 dark:border-brand-800 pb-3">
                                            <div>
                                                <h4 class="font-outfit font-extrabold text-sm text-brand-900 dark:text-brand-50">Manager Sales Overview</h4>
                                                <p class="text-[10px] text-brand-500">Real-time revenue metrics dashboard</p>
                                            </div>
                                            <!-- Toggle Daily/Weekly/Monthly -->
                                            <div class="flex gap-1 p-0.5 bg-brand-100 dark:bg-brand-900 border border-brand-200 dark:border-brand-800 rounded-lg">
                                                <button onclick="toggleManagerGraph('daily')" id="m-btn-daily" class="manager-toggle-btn text-[9px] px-2 py-0.5 rounded font-bold bg-white dark:bg-brand-800 text-brand-900 dark:text-brand-50 active">Daily</button>
                                                <button onclick="toggleManagerGraph('weekly')" id="m-btn-weekly" class="manager-toggle-btn text-[9px] px-2 py-0.5 rounded font-bold text-brand-500">Weekly</button>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-3 gap-2">
                                            <div class="bg-brand-100/40 dark:bg-brand-900/40 p-2 border border-brand-200/50 dark:border-brand-800/50 rounded-xl text-center">
                                                <span class="text-[8px] text-brand-500 uppercase font-bold">Today</span>
                                                <h5 id="m-stat-today" class="text-xs sm:text-sm font-black text-accent-500">Rp 1.25M</h5>
                                            </div>
                                            <div class="bg-brand-100/40 dark:bg-brand-900/40 p-2 border border-brand-200/50 dark:border-brand-800/50 rounded-xl text-center">
                                                <span class="text-[8px] text-brand-500 uppercase font-bold">Orders</span>
                                                <h5 id="m-stat-orders" class="text-xs sm:text-sm font-black text-brand-700 dark:text-brand-300">42</h5>
                                            </div>
                                            <div class="bg-brand-100/40 dark:bg-brand-900/40 p-2 border border-brand-200/50 dark:border-brand-800/50 rounded-xl text-center">
                                                <span class="text-[8px] text-brand-500 uppercase font-bold">Avg Order</span>
                                                <h5 id="m-stat-avg" class="text-xs sm:text-sm font-black text-mix-600 dark:text-mix-400">Rp 29K</h5>
                                            </div>
                                        </div>
                                        <!-- SVG graph -->
                                        <div class="w-full h-24 border border-brand-200 dark:border-brand-800 rounded-xl relative overflow-hidden flex items-end px-3 py-1 bg-brand-50/50 dark:bg-brand-950/50">
                                            <!-- SVG Polyline Graph -->
                                            <svg class="w-full h-full text-accent-500" viewBox="0 0 300 80" preserveAspectRatio="none">
                                                <path id="managerChartPath" d="M 0 60 L 50 45 L 100 55 L 150 20 L 200 35 L 250 15 L 300 10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                                <!-- Gradient Area -->
                                                <path id="managerChartArea" d="M 0 60 L 50 45 L 100 55 L 150 20 L 200 35 L 250 15 L 300 10 L 300 80 L 0 80 Z" fill="currentColor" fill-opacity="0.08" stroke="none"></path>
                                            </svg>
                                            <div class="absolute bottom-1 left-2 text-[8px] text-brand-400">Mon</div>
                                            <div class="absolute bottom-1 right-2 text-[8px] text-brand-400">Sun (Today)</div>
                                        </div>
                                    </div>

                                    <!-- Superadmin Simulator Screen -->
                                    <div id="sim-screen-superadmin" class="sim-screen-panel hidden space-y-4">
                                        <div class="flex items-center justify-between border-b border-brand-200 dark:border-brand-800 pb-3">
                                            <div>
                                                <h4 class="font-outfit font-extrabold text-sm text-brand-900 dark:text-brand-50">Superadmin System Diagnostics</h4>
                                                <p class="text-[10px] text-brand-500">Core server operations monitoring panel</p>
                                            </div>
                                            <span class="text-[9px] bg-red-100 dark:bg-red-950/50 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-900 px-2 py-0.5 rounded font-bold">Secure Zone</span>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                                            <div class="space-y-2">
                                                <h5 class="font-semibold text-brand-500 uppercase text-[9px]">Server Information</h5>
                                                <div class="space-y-1.5">
                                                    <div class="flex justify-between"><span>DB Status:</span><span class="font-bold text-mix-600">Connected (MySQL 8)</span></div>
                                                    <div class="flex justify-between"><span>Database Size:</span><span class="font-bold">14.8 MB</span></div>
                                                    <div class="flex justify-between"><span>Active Backup Schedule:</span><span class="font-bold">Daily 03:00 AM</span></div>
                                                </div>
                                            </div>
                                            <div class="space-y-2 bg-brand-100/40 dark:bg-brand-900/40 p-2.5 border border-brand-200/50 dark:border-brand-800/50 rounded-xl">
                                                <h5 class="font-semibold text-brand-500 uppercase text-[9px]">Recent Action Logs</h5>
                                                <ul class="space-y-1 text-[10px] text-brand-700 dark:text-brand-300">
                                                    <li>• <span class="text-accent-500">superadmin</span> backed up database (10.0.0.12)</li>
                                                    <li>• <span class="text-accent-500">kasir_02</span> logged out (10.0.0.45)</li>
                                                    <li>• <span class="text-accent-500">admin</span> updated menu price of menu_id: 12</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </section>

                <!-- Document Main Body Area -->
                <article class="prose max-w-none bg-white dark:bg-brand-950 rounded-3xl p-6 sm:p-10 border border-brand-200/50 dark:border-brand-850/50 shadow-sm relative transition-all duration-300">
                    <!-- Dynamic Document HTML from markdown parser -->
                    <div id="documentationContent" class="space-y-6">
                        <div class="animate-pulse space-y-4">
                            <div class="h-6 bg-brand-200 dark:bg-brand-850 rounded w-1/3"></div>
                            <div class="h-4 bg-brand-200 dark:bg-brand-850 rounded w-full"></div>
                            <div class="h-4 bg-brand-200 dark:bg-brand-850 rounded w-full"></div>
                            <div class="h-4 bg-brand-200 dark:bg-brand-850 rounded w-5/6"></div>
                        </div>
                    </div>
                </article>

                <!-- Footer -->
                <footer class="no-print mt-12 py-6 border-t border-brand-200/40 dark:border-brand-850/40 flex flex-col sm:flex-row items-center justify-between text-xs text-brand-400 dark:text-brand-500 gap-4">
                    <p>© 2026 Restaurant POS Project. All rights reserved.</p>
                    <div class="flex gap-4">
                        <a href="#interactive-playground" class="hover:text-brand-600 dark:hover:text-brand-200 transition">Interactive Playground</a>
                        <span>•</span>
                        <a href="#restaurant-pos-system---project-documentation" class="hover:text-brand-600 dark:hover:text-brand-200 transition">Back to Top</a>
                    </div>
                </footer>

            </div>
        </main>
    </div>

    <!-- Script tags for CDNs (marked for markdown, lucide for icons) -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- UI State logic & Parser setup -->
    <script>
        // Inject markdown string from server
        const rawMarkdown = {!! json_encode($markdown) !!};

        // Schema explorer static data definitions
        const schemaData = {
            users: {
                name: "users",
                description: "Stores system users, passwords, emails, and their assigned roles for secure dashboard logging.",
                fields: [
                    { name: "id_user", type: "int(11)", key: "PK", notes: "Primary key for system users" },
                    { name: "username", type: "varchar(255)", key: "", notes: "Unique identifier for auth login" },
                    { name: "email", type: "varchar(255)", key: "", notes: "Active email address" },
                    { name: "password", type: "varchar(80)", key: "", notes: "Secure bcrypt-hashed password" },
                    { name: "id_role", type: "int(11)", key: "FK", references: "role.id_role", notes: "Points to user permissions role" },
                    { name: "created_at", type: "timestamp", key: "", notes: "Creation date logger" },
                    { name: "updated_at", type: "timestamp", key: "", notes: "Modification date logger" },
                    { name: "deleted_at", type: "timestamp", key: "", notes: "Soft delete column, allows users trash restore" }
                ]
            },
            role: {
                name: "role",
                description: "Defines system access roles such as superadmin, admin, manager, kasir, chef.",
                fields: [
                    { name: "id_role", type: "int(11)", key: "PK", notes: "Primary key identifier" },
                    { name: "role", type: "varchar(50)", key: "", notes: "Role slug string (e.g. 'superadmin')" }
                ]
            },
            aksess: {
                name: "aksess",
                description: "Permission lookup map linking specific module routes with individual user roles.",
                fields: [
                    { name: "id_akses", type: "int(11)", key: "PK", notes: "Primary key" },
                    { name: "id_role", type: "int(11)", key: "FK", references: "role.id_role", notes: "Granted user role relation" },
                    { name: "modul", type: "varchar(255)", key: "", notes: "Granted URL route module slug" },
                    { name: "allowed", type: "enum('0','1')", key: "", notes: "0 = Route Denied, 1 = Route Permitted" },
                    { name: "created_at", type: "timestamp", key: "", notes: "Creation timestamp" },
                    { name: "updated_at", type: "timestamp", key: "", notes: "Last update timestamp" },
                    { name: "deleted_at", type: "timestamp", key: "", notes: "Soft delete column" }
                ]
            },
            kategori: {
                name: "kategori",
                description: "Menu item categories such as Beverages, Main Dishes, Desserts, Appetizers.",
                fields: [
                    { name: "id_kategori", type: "int(11)", key: "PK", notes: "Primary key" },
                    { name: "kategori", type: "varchar(50)", key: "", notes: "Category label text" }
                ]
            },
            menu: {
                name: "menu",
                description: "Individual dishes/drinks details including names, prices, category maps, and photos.",
                fields: [
                    { name: "id_menu", type: "int(11)", key: "PK", notes: "Primary key" },
                    { name: "nama_menu", type: "varchar(255)", key: "", notes: "Display name of the dish" },
                    { name: "id_kategori", type: "int(11)", key: "FK", references: "kategori.id_kategori", notes: "Parent category link" },
                    { name: "foto", type: "varchar(255)", key: "", notes: "Menu image storage thumbnail path" },
                    { name: "harga", type: "int(11)", key: "", notes: "Item price value in IDR" },
                    { name: "status", type: "enum('habis', 'tersedia')", key: "", notes: "Menu status flag (out of stock/available)" },
                    { name: "created_at", type: "timestamp", key: "", notes: "Record creation logger" },
                    { name: "updated_at", type: "timestamp", key: "", notes: "Record modification logger" },
                    { name: "deleted_at", type: "timestamp", key: "", notes: "Soft delete flag" }
                ]
            },
            meja: {
                name: "meja",
                description: "Physical tables placed inside the restaurant, embedded with custom QR codes.",
                fields: [
                    { name: "id_meja", type: "int(11)", key: "PK", notes: "Primary key" },
                    { name: "nomor_meja", type: "int(11)", key: "", notes: "Numeric table label printed physically" },
                    { name: "qrcode_token", type: "varchar(255)", key: "", notes: "UUID code embedded inside physical table QR code" },
                    { name: "status", type: "enum('kosong', 'terisi')", key: "", notes: "Table occupancy code" },
                    { name: "created_at", type: "timestamp", key: "", notes: "Timestamp" },
                    { name: "updated_at", type: "timestamp", key: "", notes: "Timestamp" },
                    { name: "deleted_at", type: "timestamp", key: "", notes: "Soft delete flag" }
                ]
            },
            pesanan: {
                name: "pesanan",
                description: "Receipt headers detailing table assignments, pricing calculations, and cashier details.",
                fields: [
                    { name: "id_pesanan", type: "int(11)", key: "PK", notes: "Primary key" },
                    { name: "kode_struk", type: "varchar(255)", key: "", notes: "Generated transaction reference receipt code" },
                    { name: "id_meja", type: "int(11)", key: "FK", references: "meja.id_meja", notes: "Source dining table assignment" },
                    { name: "metode_pembayaran", type: "enum('cash', 'qris')", key: "", notes: "Cash or digital QRIS payment gateway code" },
                    { name: "total_harga", type: "int(11)", key: "", notes: "Sum total cost of all ordered lines" },
                    { name: "pajak", type: "int(11)", key: "", notes: "Calculated tax charge" },
                    { name: "total_bayar", type: "int(11)", key: "", notes: "Final payable invoice price" },
                    { name: "id_user", type: "int(11)", key: "FK", references: "users.id_user", notes: "Cashier user that finalized invoice" },
                    { name: "created_at", type: "timestamp", key: "", notes: "Transaction timestamps" },
                    { name: "deleted_at", type: "timestamp", key: "", notes: "Soft delete flag" }
                ]
            },
            detail_pesanan: {
                name: "detail_pesanan",
                description: "Order lines linking items, notes, status, and pricing back to a main order.",
                fields: [
                    { name: "id_detail", type: "int(11)", key: "PK", notes: "Primary key" },
                    { name: "id_pesanan", type: "int(11)", key: "FK", references: "pesanan.id_pesanan", notes: "Parent order header reference link" },
                    { name: "id_menu", type: "int(11)", key: "FK", references: "menu.id_menu", notes: "Ordered menu dish" },
                    { name: "jumlah", type: "int(11)", key: "", notes: "Quantity of items ordered" },
                    { name: "harga_satuan", type: "int(11)", key: "", notes: "Menu pricing saved at transaction time" },
                    { name: "subtotal", type: "int(11)", key: "", notes: "jumlah * harga_satuan sum value" },
                    { name: "catatan", type: "varchar(255)", key: "", notes: "Specific user directives (e.g. 'extra ice')" },
                    { name: "status", type: "enum('menunggu', 'dimasak', 'selesai')", key: "", notes: "Kitchen queue cooking process stage" },
                    { name: "created_at", type: "timestamp", key: "", notes: "Record created timestamp" },
                    { name: "updated_at", type: "timestamp", key: "", notes: "Record updated timestamp" },
                    { name: "deleted_at", type: "timestamp", key: "", notes: "Soft delete column" }
                ]
            },
            shift: {
                name: "shift",
                description: "Tracks cashier shift schedules, start/end cash balances and payment splits.",
                fields: [
                    { name: "id_shift", type: "int(11)", key: "PK", notes: "Primary key" },
                    { name: "id_user", type: "int(11)", key: "FK", references: "users.id_user", notes: "Active cashier user on duty" },
                    { name: "jam_mulai", type: "timestamp", key: "", notes: "Cashier shift start time stamp" },
                    { name: "jam_selesai", type: "timestamp", key: "", notes: "Cashier shift end time stamp" },
                    { name: "cash_masuk", type: "int(11)", key: "", notes: "Calculated cashier drawer cash intake" },
                    { name: "qris_masuk", type: "int(11)", key: "", notes: "Calculated QRIS digital payments total" },
                    { name: "total_masuk", type: "int(11)", key: "", notes: "cash_masuk + qris_masuk final sum" },
                    { name: "created_at", type: "timestamp", key: "", notes: "Shift created timestamp" },
                    { name: "updated_at", type: "timestamp", key: "", notes: "Shift updated timestamp" },
                    { name: "deleted_at", type: "timestamp", key: "", notes: "Soft delete column" }
                ]
            },
            activity_log: {
                name: "activity_log",
                description: "Superadmin audit tracking for administrative commands, updates, and shift status changes.",
                fields: [
                    { name: "id_log", type: "int(11)", key: "PK", notes: "Primary key" },
                    { name: "id_user", type: "int(11)", key: "FK", references: "users.id_user", notes: "Audit actor user reference" },
                    { name: "aktivitas", type: "varchar(255)", key: "", notes: "Action name slug" },
                    { name: "detail_aktivitas", type: "varchar(255)", key: "", notes: "Full textual logs explaining event" },
                    { name: "ip_address", type: "varchar(255)", key: "", notes: "Actor machine IP address" },
                    { name: "created_at", type: "timestamp", key: "", notes: "Log entry timestamp" },
                    { name: "deleted_at", type: "timestamp", key: "", notes: "Soft delete column" }
                ]
            },
            history_update: {
                name: "history_update",
                description: "Backup logger tracking data change sets by storing pre and post JSON strings.",
                fields: [
                    { name: "id_update", type: "int(11)", key: "PK", notes: "Primary key" },
                    { name: "table", type: "varchar(255)", key: "", notes: "Target database table" },
                    { name: "record_id", type: "int(11)", key: "", notes: "ID reference key inside target table" },
                    { name: "data_lama", type: "text", key: "", notes: "Pre-modified values stored as JSON string" },
                    { name: "data_baru", type: "text", key: "", notes: "Post-modified values stored as JSON string" },
                    { name: "created_at", type: "timestamp", key: "", notes: "Record updated timestamp" },
                    { name: "updated_at", type: "timestamp", key: "", notes: "Record updated timestamp" },
                    { name: "deleted_at", type: "timestamp", key: "", notes: "Soft delete column" }
                ]
            }
        };

        // Access matrix raw permissions rows
        const accessMatrixRows = [
            { module: "Menu (QR)", customer: true, kasir: false, chef: false, manager: false, admin: false, superadmin: false },
            { module: "Order Queue", customer: false, kasir: true, chef: true, manager: false, admin: true, superadmin: true },
            { module: "Proses Transaksi", customer: false, kasir: true, chef: false, manager: false, admin: true, superadmin: true },
            { module: "Cetak Struk", customer: false, kasir: true, chef: false, manager: false, admin: true, superadmin: true },
            { module: "Laporan Harian", customer: false, kasir: true, chef: false, manager: true, admin: true, superadmin: true },
            { module: "Laporan Mingguan", customer: false, kasir: false, chef: false, manager: true, admin: true, superadmin: true },
            { module: "Laporan Bulanan", customer: false, kasir: false, chef: false, manager: true, admin: true, superadmin: true },
            { module: "Laporan Transaksi", customer: false, kasir: false, chef: false, manager: true, admin: true, superadmin: true },
            { module: "Manage Kategori", customer: false, kasir: false, chef: false, manager: false, admin: true, superadmin: true },
            { module: "Manage Menu", customer: false, kasir: false, chef: false, manager: false, admin: true, superadmin: true },
            { module: "Manage Meja", customer: false, kasir: false, chef: false, manager: false, admin: true, superadmin: true },
            { module: "Manage Shift", customer: false, kasir: false, chef: false, manager: false, admin: true, superadmin: true },
            { module: "Manage Users", customer: false, kasir: false, chef: false, manager: false, admin: true, superadmin: true },
            { module: "Manage Pesanan", customer: false, kasir: false, chef: false, manager: false, admin: true, superadmin: true },
            { module: "Manage Role & Akses", customer: false, kasir: false, chef: false, manager: false, admin: false, superadmin: true },
            { module: "Activity Log", customer: false, kasir: false, chef: false, manager: false, admin: false, superadmin: true },
            { module: "Web Settings", customer: false, kasir: false, chef: false, manager: false, admin: false, superadmin: true },
            { module: "Backup Database", customer: false, kasir: false, chef: false, manager: false, admin: false, superadmin: true }
        ];

        // QR Stepper stages
        const qrSteps = [
            { step: 1, title: "1. Scan QR Code", desc: "Customer walks into restaurant, sits down at Table 5, and scans the physical table-top QR Code." },
            { step: 2, title: "2. Load Menu API Route", desc: "Mobile browser loads URL: <code>/menu/uuid-token-table5</code>. Laravel reads QR token securely." },
            { step: 3, title: "3. Resolve & Session Table ID", desc: "Laravel checks database, detects <code>id_meja = 5</code>, stores table ID in local session, and displays the public menu page." },
            { step: 4, title: "4. Place Order & Set Occupied", desc: "Customer adds dishes to order cart, hits submit. Database creates pesanan lines with table 5 ID. Table status automatically sets to <code>'terisi'</code>." },
            { step: 5, title: "5. Push Kitchen Notification", desc: "Chef's live order queue updates instantly, showing: 'Incoming Order: Table 5'." }
        ];
        let currentQrStepIndex = 0;

        // Chef dashboard live simulator items state
        let chefOrders = [
            { id: 101, table: "Table 3", item: "Nasi Goreng Spesial + Es Teh", time: "5 mins ago", status: "menunggu" },
            { id: 102, table: "Table 5", item: "Sate Ayam Madura x1", time: "2 mins ago", status: "dimasak" },
            { id: 103, table: "Table 1", item: "Ayam Bakar Taliwang x2", time: "Just now", status: "menunggu" }
        ];

        // Setup markdown engine and custom renderer
        window.addEventListener('DOMContentLoaded', () => {
            initializeMarkdownParser();
            initializeDatabaseTab();
            initializeAccessMatrixTab();
            initializeFlowsTab();
            initializeSimulatorTab();
            setupSearch();
            setupScrollTracking();
            lucide.createIcons();
            
            // Check local theme settings
            if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                setThemeButtonUI(true);
            } else {
                document.documentElement.classList.remove('dark');
                setThemeButtonUI(false);
            }
        });

        // Initialize Markdown & TOC
        function initializeMarkdownParser() {
            const renderer = new marked.Renderer();
            
            // Custom Table rendering with beautiful wraps
            renderer.table = (header, body) => {
                return `<div class="overflow-x-auto my-6 rounded-xl border border-brand-200 dark:border-brand-800 shadow-sm">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>${header}</thead>
                                <tbody>${body}</tbody>
                            </table>
                        </div>`;
            };

            // Custom Headings to generate IDs and anchor links
            renderer.heading = (text, level) => {
                // Generate a valid slug from heading text
                const slug = text.toLowerCase()
                    .replace(/<[^>]*>/g, '') // remove HTML tags
                    .replace(/[^\w\s-]/g, '') // remove special characters
                    .trim()
                    .replace(/[-\s]+/g, '-');
                
                return `<h${level} id="${slug}" class="group relative scroll-mt-20">
                            ${text}
                            <a href="#${slug}" class="absolute -left-5 opacity-0 group-hover:opacity-100 text-accent-500 transition-opacity pr-1 text-sm inline-block select-none" aria-label="Anchor">#</a>
                        </h${level}>`;
            };

            // Custom code block renderer with Copy button
            renderer.code = (code, language) => {
                const cleanCode = code.replace(/"/g, '&quot;');
                return `<div class="relative group my-6 overflow-hidden rounded-xl border border-brand-200 dark:border-brand-800 shadow-sm">
                            <div class="flex items-center justify-between px-4 py-2 bg-brand-100/50 dark:bg-brand-900/50 border-b border-brand-200 dark:border-brand-800 text-[10px] uppercase font-bold tracking-wider text-brand-500">
                                <span>${language || 'text'}</span>
                                <button onclick="copyToClipboard(this)" class="hover:text-accent-500 flex items-center gap-1 transition">
                                    <i data-lucide="clipboard" class="w-3.5 h-3.5"></i>
                                    Copy
                                </button>
                            </div>
                            <pre class="p-4 bg-brand-50 dark:bg-brand-950 overflow-x-auto font-mono text-xs text-brand-800 dark:text-brand-200"><code>${code}</code></pre>
                        </div>`;
            };

            marked.setOptions({ renderer });
            
            // Compile Markdown
            const htmlContent = marked.parse(rawMarkdown);
            document.getElementById('documentationContent').innerHTML = htmlContent;

            // Generate Sidebar TOC Links dynamically
            generateTOC();
        }

        // Generate Table of Contents in Sidebar
        function generateTOC() {
            const parser = new DOMParser();
            const doc = parser.parseFromString(marked.parse(rawMarkdown), 'text/html');
            const headings = doc.querySelectorAll('h1, h2, h3');
            
            const navLinksContainer = document.getElementById('navLinks');
            navLinksContainer.innerHTML = '';
            
            let currentGroup = null;

            headings.forEach(heading => {
                const text = heading.textContent.trim();
                // Skip the master title
                if (text.includes("Project Documentation") && heading.tagName === 'H1') return;

                const slug = text.toLowerCase()
                    .replace(/[^\w\s-]/g, '')
                    .trim()
                    .replace(/[-\s]+/g, '-');
                
                const isSub = heading.tagName === 'H3';
                const isH2 = heading.tagName === 'H2';

                const link = document.createElement('a');
                link.href = `#${slug}`;
                link.setAttribute('data-id', slug);
                link.className = `toc-link flex items-center transition-all duration-200 px-3 py-1.5 text-xs font-semibold rounded-lg hover:bg-brand-200/50 dark:hover:bg-brand-850 hover:text-brand-900 dark:hover:text-brand-50 border-l-2 border-transparent `;
                
                if (isH2) {
                    link.classList.add('text-brand-800', 'dark:text-brand-200', 'pl-3', 'mt-3', 'first:mt-0');
                    link.innerHTML = `<span class="truncate">${text}</span>`;
                } else if (isSub) {
                    link.classList.add('text-brand-500', 'dark:text-brand-400', 'pl-6', 'font-normal');
                    link.innerHTML = `<span class="truncate">${text}</span>`;
                } else {
                    link.classList.add('text-brand-900', 'dark:text-brand-50', 'pl-2', 'font-bold', 'text-sm', 'mt-4');
                    link.innerHTML = `<span class="truncate">${text}</span>`;
                }

                // Smooth scroll trigger
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    document.getElementById(slug).scrollIntoView({ behavior: 'smooth' });
                    toggleMobileMenu(false);
                });

                navLinksContainer.appendChild(link);
            });
        }

        // Database Schema Visualizer Helper functions
        function initializeDatabaseTab() {
            const tableNames = Object.keys(schemaData);
            const menuContainer = document.getElementById('dbTableMenu');
            menuContainer.innerHTML = '';

            tableNames.forEach((tbl, idx) => {
                const btn = document.createElement('button');
                btn.id = `db-btn-${tbl}`;
                btn.className = `db-table-btn text-left text-xs font-bold px-3 py-2 rounded-lg transition border border-transparent w-full ${idx === 0 ? 'bg-accent-500 text-white shadow-sm' : 'bg-brand-200/40 dark:bg-brand-850/50 hover:bg-brand-200 dark:hover:bg-brand-700 text-brand-700 dark:text-brand-300'}`;
                btn.innerHTML = `<div class="flex items-center justify-between"><span>${tbl}</span><i data-lucide="chevron-right" class="w-3.5 h-3.5 opacity-60"></i></div>`;
                btn.onclick = () => selectDatabaseTable(tbl);
                menuContainer.appendChild(btn);
            });

            // Set initial table details
            selectDatabaseTable(tableNames[0]);
        }

        function selectDatabaseTable(tableName) {
            // Update button styles
            document.querySelectorAll('.db-table-btn').forEach(btn => {
                btn.className = "db-table-btn text-left text-xs font-bold px-3 py-2 rounded-lg transition border border-transparent bg-brand-200/40 dark:bg-brand-850/50 hover:bg-brand-200 dark:hover:bg-brand-700 text-brand-700 dark:text-brand-300 w-full";
            });
            const activeBtn = document.getElementById(`db-btn-${tableName}`);
            if (activeBtn) {
                activeBtn.className = "db-table-btn text-left text-xs font-bold px-3 py-2 rounded-lg transition border border-transparent bg-accent-500 text-white shadow-sm w-full";
            }

            const data = schemaData[tableName];
            document.getElementById('dbDetailTitle').innerText = data.name;
            document.getElementById('dbDetailDesc').innerText = data.description;

            const fieldsContainer = document.getElementById('dbDetailFields');
            fieldsContainer.innerHTML = '';

            data.fields.forEach(f => {
                const tr = document.createElement('tr');
                tr.className = "border-b border-brand-200 dark:border-brand-800 hover:bg-brand-100/20 dark:hover:bg-brand-900/20 text-xs md:text-sm";
                
                let keyBadge = '';
                if (f.key === 'PK') {
                    keyBadge = `<span class="inline-flex items-center gap-0.5 px-2 py-0.5 bg-amber-500/10 text-amber-600 dark:text-amber-400 rounded border border-amber-300/30 text-[10px] font-bold">
                                    <i data-lucide="key" class="w-2.5 h-2.5"></i> PK
                                </span>`;
                } else if (f.key === 'FK') {
                    keyBadge = `<button onclick="selectDatabaseTable('${f.references.split('.')[0]}')" class="inline-flex items-center gap-0.5 px-2 py-0.5 bg-blue-500/10 text-blue-600 dark:text-blue-400 rounded border border-blue-300/30 text-[10px] font-bold hover:underline">
                                    <i data-lucide="link" class="w-2.5 h-2.5"></i> FK -> ${f.references}
                                </button>`;
                }

                let typeColor = 'text-brand-800 dark:text-brand-200';
                if (f.type.startsWith('int')) typeColor = 'text-mix-600 dark:text-mix-400 font-semibold';
                else if (f.type.startsWith('varchar') || f.type.startsWith('text')) typeColor = 'text-amber-700 dark:text-amber-400';
                else if (f.type.startsWith('timestamp')) typeColor = 'text-accent-600 dark:text-accent-400';

                tr.innerHTML = `
                    <td class="p-3 font-mono font-bold text-brand-900 dark:text-brand-50">${f.name}</td>
                    <td class="p-3 font-mono text-xs ${typeColor}">${f.type}</td>
                    <td class="p-3">${keyBadge}</td>
                    <td class="p-3 text-brand-600 dark:text-brand-400 text-xs">${f.notes}</td>
                `;
                fieldsContainer.appendChild(tr);
            });
            lucide.createIcons();
        }

        // Copy SQL representation helper
        function copySQLSchema() {
            const tableName = document.getElementById('dbDetailTitle').innerText;
            const data = schemaData[tableName];
            
            let query = `CREATE TABLE \`${tableName}\` (\n`;
            data.fields.forEach((f, idx) => {
                let line = `  \`${f.name}\` ${f.type.toUpperCase()}`;
                if (f.key === 'PK') line += ' NOT NULL AUTO_INCREMENT';
                
                // Add comma if not last
                line += (idx < data.fields.length - 1) ? ',' : '';
                
                // Append FK inline comments or keys
                if (f.key === 'PK') line += ' -- PRIMARY KEY';
                if (f.key === 'FK') line += ` -- FOREIGN KEY REFERENCES \`${f.references}\``;
                
                query += line + '\n';
            });
            
            if (data.fields.some(f => f.key === 'PK')) {
                const pkName = data.fields.find(f => f.key === 'PK').name;
                query += `  PRIMARY KEY (\`${pkName}\`)\n`;
            }
            query += `) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;`;

            // Write to Clipboard
            const el = document.createElement('textarea');
            el.value = query;
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);

            alert(`SQL schema for '${tableName}' copied to clipboard!`);
        }

        // Access matrix rendering
        function initializeAccessMatrixTab() {
            const body = document.getElementById('matrixBody');
            body.innerHTML = '';

            accessMatrixRows.forEach(row => {
                const tr = document.createElement('tr');
                tr.className = "border-b border-brand-200 dark:border-brand-800 hover:bg-brand-100/25 dark:hover:bg-brand-900/25 text-xs md:text-sm";
                tr.setAttribute('data-module', row.module.toLowerCase());

                tr.innerHTML = `
                    <td class="p-3 font-bold text-brand-800 dark:text-brand-100">${row.module}</td>
                    <td class="p-3 text-center">${row.customer ? '<i data-lucide="check" class="w-4 h-4 mx-auto text-mix-600"></i>' : '<span class="text-brand-300 dark:text-brand-700">—</span>'}</td>
                    <td class="p-3 text-center">${row.kasir ? '<i data-lucide="check" class="w-4 h-4 mx-auto text-mix-600"></i>' : '<span class="text-brand-300 dark:text-brand-700">—</span>'}</td>
                    <td class="p-3 text-center">${row.chef ? '<i data-lucide="check" class="w-4 h-4 mx-auto text-mix-600"></i>' : '<span class="text-brand-300 dark:text-brand-700">—</span>'}</td>
                    <td class="p-3 text-center">${row.manager ? '<i data-lucide="check" class="w-4 h-4 mx-auto text-mix-600"></i>' : '<span class="text-brand-300 dark:text-brand-700">—</span>'}</td>
                    <td class="p-3 text-center">${row.admin ? '<i data-lucide="check" class="w-4 h-4 mx-auto text-mix-600"></i>' : '<span class="text-brand-300 dark:text-brand-700">—</span>'}</td>
                    <td class="p-3 text-center">${row.superadmin ? '<i data-lucide="check" class="w-4 h-4 mx-auto text-mix-600"></i>' : '<span class="text-brand-300 dark:text-brand-700">—</span>'}</td>
                `;
                body.appendChild(tr);
            });
            lucide.createIcons();
        }

        function filterMatrix() {
            const query = document.getElementById('matrixSearch').value.toLowerCase();
            document.querySelectorAll('#matrixBody tr').forEach(tr => {
                const modulName = tr.getAttribute('data-module');
                if (modulName.includes(query)) {
                    tr.classList.remove('hidden');
                } else {
                    tr.classList.add('hidden');
                }
            });
        }

        // Stepper for Qr detection flow
        function initializeFlowsTab() {
            renderQrFlowStep();
        }

        function renderQrFlowStep() {
            const flowStepper = document.getElementById('qrFlowStepper');
            flowStepper.innerHTML = '';

            qrSteps.forEach((s, idx) => {
                const div = document.createElement('div');
                div.className = `flex gap-3 items-start p-3 rounded-xl transition ${idx === currentQrStepIndex ? 'bg-accent-500/10 border border-accent-300/30' : 'opacity-60'}`;
                
                const numBox = `<span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white shrink-0 ${idx === currentQrStepIndex ? 'bg-accent-500 shadow-md' : 'bg-brand-400'}">${s.step}</span>`;
                
                div.innerHTML = `
                    ${numBox}
                    <div>
                        <h5 class="text-xs font-bold text-brand-900 dark:text-brand-50">${s.title}</h5>
                        <p class="text-[10px] text-brand-500 mt-0.5">${s.desc.substring(0, 70)}...</p>
                    </div>
                `;
                flowStepper.appendChild(div);
            });

            // Set detail info card
            const currentItem = qrSteps[currentQrStepIndex];
            document.getElementById('qrFlowTitle').innerHTML = currentItem.title;
            document.getElementById('qrFlowDesc').innerHTML = currentItem.desc;

            // Enable / Disable buttons
            document.getElementById('prevQrBtn').disabled = currentQrStepIndex === 0;
            document.getElementById('nextQrBtn').disabled = currentQrStepIndex === qrSteps.length - 1;
        }

        function prevQrStep() {
            if (currentQrStepIndex > 0) {
                currentQrStepIndex--;
                renderQrFlowStep();
            }
        }

        function nextQrStep() {
            if (currentQrStepIndex < qrSteps.length - 1) {
                currentQrStepIndex++;
                renderQrFlowStep();
            }
        }

        function switchFlowStep(tabNum) {
            document.querySelectorAll('.flow-selector-btn').forEach((btn, idx) => {
                if (idx + 1 === tabNum) btn.classList.add('active');
                else btn.classList.remove('active');
            });
            document.querySelectorAll('.flow-panel').forEach((p, idx) => {
                if (idx + 1 === tabNum) p.classList.remove('hidden');
                else p.classList.add('hidden');
            });
        }

        // Playground Tab Controller
        function switchPlaygroundTab(tabId) {
            document.querySelectorAll('.playground-tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.playground-tab-panel').forEach(panel => panel.classList.add('hidden'));

            document.getElementById(tabId + '-btn').classList.add('active');
            document.getElementById(tabId + '-content').classList.remove('hidden');
            lucide.createIcons();
        }

        // Live Dashboard simulator views
        function initializeSimulatorTab() {
            renderChefSimulator();
        }

        function switchSimulatorRole(role) {
            document.querySelectorAll('.sim-role-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.sim-screen-panel').forEach(screen => screen.classList.add('hidden'));

            document.getElementById(`sim-btn-${role}`).classList.add('active');
            document.getElementById(`sim-screen-${role}`).classList.remove('hidden');
        }

        function renderChefSimulator() {
            const list = document.getElementById('chefQueueList');
            list.innerHTML = '';

            chefOrders.forEach(o => {
                const div = document.createElement('div');
                div.className = "p-3 bg-brand-100/40 dark:bg-brand-900/40 border border-brand-200 dark:border-brand-850 rounded-xl flex items-center justify-between text-xs";
                
                let btn = '';
                let statusBadge = '';

                if (o.status === 'menunggu') {
                    statusBadge = `<span class="px-2 py-0.5 rounded bg-accent-500/10 text-accent-500 border border-accent-200/30 text-[9px] font-bold uppercase">Pending</span>`;
                    btn = `<button onclick="updateChefStatus(${o.id}, 'dimasak')" class="px-2.5 py-1 text-[9px] font-bold bg-accent-500 hover:bg-accent-600 text-white rounded transition shadow-sm">Cook</button>`;
                } else if (o.status === 'dimasak') {
                    statusBadge = `<span class="px-2 py-0.5 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-300/30 text-[9px] font-bold uppercase">Cooking</span>`;
                    btn = `<button onclick="updateChefStatus(${o.id}, 'selesai')" class="px-2.5 py-1 text-[9px] font-bold bg-mix-600 hover:bg-mix-750 text-white rounded transition shadow-sm">Complete</button>`;
                } else {
                    statusBadge = `<span class="px-2 py-0.5 rounded bg-mix-500/10 text-mix-600 dark:text-mix-400 border border-mix-300/30 text-[9px] font-bold uppercase">Finished</span>`;
                    btn = `<span class="text-[10px] text-brand-400 font-bold">✓ Ready</span>`;
                }

                div.innerHTML = `
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-brand-800 dark:text-brand-200">${o.table}</span>
                            ${statusBadge}
                        </div>
                        <p class="text-[10px] text-brand-500">${o.item} • <span class="italic text-[9px]">${o.time}</span></p>
                    </div>
                    <div>${btn}</div>
                `;
                list.appendChild(div);
            });
        }

        function updateChefStatus(orderId, newStatus) {
            const index = chefOrders.findIndex(o => o.id === orderId);
            if (index !== -1) {
                chefOrders[index].status = newStatus;
                if (newStatus === 'dimasak') chefOrders[index].time = "Cooking started";
                else chefOrders[index].time = "Ready to serve";
                renderChefSimulator();
            }
        }

        // Cash reconciliation calculation
        function calculateReconciliation() {
            const actual = parseFloat(document.getElementById('kasirActualCash').value) || 0;
            const expected = 820000;
            const discrepancy = expected - actual;
            const resultBox = document.getElementById('reconResult');

            if (discrepancy === 0) {
                resultBox.className = "text-xs flex items-center justify-between font-bold text-mix-600 p-1.5 bg-mix-100/50 dark:bg-mix-900/30 rounded";
                resultBox.innerHTML = `<span>Discrepancy (Selisih):</span><span>Rp 0 (Balanced)</span>`;
            } else if (discrepancy > 0) {
                resultBox.className = "text-xs flex items-center justify-between font-bold text-red-600 p-1.5 bg-red-100/50 dark:bg-red-950/30 rounded";
                resultBox.innerHTML = `<span>Discrepancy (Shortage):</span><span>-Rp ${discrepancy.toLocaleString('en-US')}</span>`;
            } else {
                resultBox.className = "text-xs flex items-center justify-between font-bold text-amber-600 p-1.5 bg-amber-100/50 dark:bg-amber-900/30 rounded";
                resultBox.innerHTML = `<span>Discrepancy (Surplus):</span><span>+Rp ${Math.abs(discrepancy).toLocaleString('en-US')}</span>`;
            }
        }

        // Manager chart switch simulator
        function toggleManagerGraph(mode) {
            document.querySelectorAll('.manager-toggle-btn').forEach(btn => {
                btn.className = "manager-toggle-btn text-[9px] px-2 py-0.5 rounded font-bold text-brand-500";
            });
            document.getElementById(`m-btn-${mode}`).className = "manager-toggle-btn text-[9px] px-2 py-0.5 rounded font-bold bg-white dark:bg-brand-800 text-brand-900 dark:text-brand-50 active";

            const path = document.getElementById('managerChartPath');
            const area = document.getElementById('managerChartArea');

            if (mode === 'daily') {
                document.getElementById('m-stat-today').innerText = "Rp 1.25M";
                document.getElementById('m-stat-orders').innerText = "42";
                document.getElementById('m-stat-avg').innerText = "Rp 29K";
                path.setAttribute('d', "M 0 60 L 50 45 L 100 55 L 150 20 L 200 35 L 250 15 L 300 10");
                area.setAttribute('d', "M 0 60 L 50 45 L 100 55 L 150 20 L 200 35 L 250 15 L 300 10 L 300 80 L 0 80 Z");
            } else {
                document.getElementById('m-stat-today').innerText = "Rp 8.90M";
                document.getElementById('m-stat-orders').innerText = "310";
                document.getElementById('m-stat-avg').innerText = "Rp 28.7K";
                path.setAttribute('d', "M 0 45 L 50 55 L 100 30 L 150 50 L 200 15 L 250 25 L 300 5");
                area.setAttribute('d', "M 0 45 L 50 55 L 100 30 L 150 50 L 200 15 L 250 25 L 300 5 L 300 80 L 0 80 Z");
            }
        }

        // Fuzzy document search logic
        function setupSearch() {
            const searchInput = document.getElementById('searchInput');
            const resultsBox = document.getElementById('searchResults');
            
            // Build search dictionary
            const parser = new DOMParser();
            const doc = parser.parseFromString(marked.parse(rawMarkdown), 'text/html');
            const elements = doc.querySelectorAll('h1, h2, h3, p, li');
            const index = [];

            elements.forEach(el => {
                const text = el.textContent.trim();
                if (text.length < 5) return;
                
                // Get nearest header ID
                let nearestHeaderId = '';
                let prev = el.previousElementSibling;
                while (prev) {
                    if (['H1', 'H2', 'H3'].includes(prev.tagName)) {
                        nearestHeaderId = prev.textContent.toLowerCase()
                            .replace(/[^\w\s-]/g, '')
                            .trim()
                            .replace(/[-\s]+/g, '-');
                        break;
                    }
                    prev = prev.previousElementSibling;
                }

                index.push({
                    text: text,
                    tagName: el.tagName,
                    anchor: nearestHeaderId
                });
            });

            // Keyboard shortcut focus
            window.addEventListener('keydown', (e) => {
                if (e.key === '/') {
                    e.preventDefault();
                    searchInput.focus();
                }
            });

            searchInput.addEventListener('input', () => {
                const query = searchInput.value.toLowerCase().trim();
                if (query.length < 2) {
                    resultsBox.classList.add('hidden');
                    return;
                }

                const matches = index.filter(item => item.text.toLowerCase().includes(query)).slice(0, 5);
                
                if (matches.length === 0) {
                    resultsBox.innerHTML = `<div class="p-3 text-xs text-brand-400 text-center">No results found</div>`;
                } else {
                    resultsBox.innerHTML = matches.map(m => {
                        const hlText = m.text.replace(new RegExp(`(${query})`, 'gi'), '<mark class="bg-amber-200 dark:bg-amber-900 text-brand-900 dark:text-white">$1</mark>');
                        const badgeType = m.tagName.startsWith('H') ? 'Section' : 'Text';
                        const colorBadge = m.tagName.startsWith('H') ? 'bg-mix-100 text-mix-700' : 'bg-brand-200 text-brand-600';
                        return `
                            <a href="#${m.anchor || ''}" onclick="goToAnchor('${m.anchor || ''}')" class="block p-2 hover:bg-brand-100 dark:hover:bg-brand-900 rounded-lg border-b border-brand-200/50 dark:border-brand-850/50 last:border-b-0 transition text-xs">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="font-bold text-[10px] uppercase tracking-wide px-1.5 py-0.5 rounded ${colorBadge}">${badgeType}</span>
                                </div>
                                <p class="text-brand-600 dark:text-brand-350 line-clamp-2 leading-relaxed">${hlText}</p>
                            </a>
                        `;
                    }).join('');
                }
                resultsBox.classList.remove('hidden');
            });

            // Close search results clicking outside
            document.addEventListener('click', (e) => {
                if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
                    resultsBox.classList.add('hidden');
                }
            });
        }

        function goToAnchor(anchor) {
            document.getElementById('searchResults').classList.add('hidden');
            if (anchor) {
                setTimeout(() => {
                    const el = document.getElementById(anchor);
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth' });
                        // Add flash animation
                        el.classList.add('bg-accent-500/10');
                        setTimeout(() => el.classList.remove('bg-accent-500/10'), 2000);
                    }
                }, 100);
            }
        }

        // Scroll spy active toc link highlighting
        function setupScrollTracking() {
            const headings = document.querySelectorAll('.prose h1, .prose h2, .prose h3');
            const links = document.querySelectorAll('.toc-link');
            const scrollProgressBar = document.getElementById('scrollProgressBar');

            window.addEventListener('scroll', () => {
                // Progress bar calculation
                const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
                const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const scrolled = (winScroll / height) * 100;
                scrollProgressBar.style.width = scrolled + "%";

                // Scrollspy
                let currentActiveId = '';
                headings.forEach(heading => {
                    const top = heading.getBoundingClientRect().top;
                    if (top < 120) {
                        currentActiveId = heading.id;
                    }
                });

                if (currentActiveId) {
                    links.forEach(link => {
                        const linkId = link.getAttribute('data-id');
                        if (linkId === currentActiveId) {
                            link.classList.add('bg-brand-200/80', 'dark:bg-brand-850/80', 'text-accent-600', 'border-accent-500');
                        } else {
                            link.classList.remove('bg-brand-200/80', 'dark:bg-brand-850/80', 'text-accent-600', 'border-accent-500');
                        }
                    });
                }
            });
        }

        // Dark mode controller
        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.theme = isDark ? 'dark' : 'light';
            setThemeButtonUI(isDark);
        }

        function setThemeButtonUI(isDark) {
            const moonIcon = document.getElementById('themeIconMoon');
            const sunIcon = document.getElementById('themeIconSun');
            const label = document.getElementById('themeLabel');

            if (isDark) {
                moonIcon.classList.add('hidden');
                sunIcon.classList.remove('hidden');
                sunIcon.classList.add('text-amber-400');
                label.innerText = "Light Mode";
            } else {
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
                label.innerText = "Dark Mode";
            }
        }

        // Mobile drawer panel toggle
        function toggleMobileMenu(forcedState) {
            const sidebar = document.getElementById('sidebar');
            const isClosed = sidebar.classList.contains('-translate-x-full');
            
            const state = typeof forcedState === 'boolean' ? forcedState : isClosed;

            if (state) {
                sidebar.classList.remove('-translate-x-full');
            } else {
                sidebar.classList.add('-translate-x-full');
            }
        }

        // Clipboard helper
        function copyToClipboard(button) {
            const codeBlock = button.closest('.group').querySelector('code');
            const textarea = document.createElement('textarea');
            textarea.value = codeBlock.innerText;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);

            const origHTML = button.innerHTML;
            button.innerHTML = `<i data-lucide="check" class="w-3.5 h-3.5 text-mix-600"></i> Copied!`;
            lucide.createIcons();
            
            setTimeout(() => {
                button.innerHTML = origHTML;
                lucide.createIcons();
            }, 2000);
        }
    </script>
</body>
</html>
