@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">System Settings</h1>
        <p class="text-xs text-brand-500">Configure global restaurant settings and run system database backups.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Web Settings Form -->
        <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
            <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Restaurant Metadata</h3>
            
            <form action="" method="POST" onsubmit="event.preventDefault(); alert('Global configurations saved.')" class="space-y-3">
                <div class="space-y-1">
                    <label class="text-xs font-bold text-brand-500 uppercase">Restaurant Name</label>
                    <input type="text" value="Delicious Bites Resto"
                        class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none">
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-bold text-brand-500 uppercase">Contact Address</label>
                    <input type="text" value="SPH Plaza Main Floor, Jakarta"
                        class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-brand-500 uppercase">Tax Rate (%)</label>
                        <input type="number" value="10"
                            class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-brand-500 uppercase">Currency</label>
                        <input type="text" value="IDR (Rp)"
                            class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none">
                    </div>
                </div>

                <button type="submit" class="w-full py-2 bg-accent-500 hover:bg-accent-600 text-white font-bold text-xs rounded-xl transition shadow">
                    Save Web Configurations
                </button>
            </form>
        </div>

        <!-- Database Backups Control -->
        <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4 flex flex-col justify-between">
            <div class="space-y-3">
                <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Database Operations</h3>
                <p class="text-xs text-brand-500 leading-relaxed">
                    Triggering a backup will dump all schema tables (roles, users, category settings, menus, invoices, shift reconciliation sheets) into a compressed secure SQL backup file in the local server storage space.
                </p>
                
                <div class="p-3.5 bg-brand-100/50 dark:bg-brand-900/50 rounded-2xl border border-brand-200/20 text-xs space-y-1">
                    <div class="flex justify-between"><span>Backup driver:</span><span class="font-bold">Local Storage</span></div>
                    <div class="flex justify-between"><span>Last Backup Date:</span><span class="font-bold text-accent-500">Today (Auto scheduled)</span></div>
                </div>
            </div>

            <form action="/superadmin/settings/backup" method="POST" class="pt-4">
                @csrf
                <button type="submit" class="w-full py-2.5 bg-mix-600 hover:bg-mix-750 text-white font-bold text-xs rounded-xl transition shadow flex items-center justify-center gap-2">
                    <i data-lucide="download-cloud" class="w-4 h-4"></i>
                    Trigger Database SQL Backup Now
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
