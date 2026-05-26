@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Management Terminal</h1>
        <p class="text-xs text-brand-500">Monitor daily restaurant operations, revenues, table states and system rules.</p>
    </div>

    <!-- Metrics Cards Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        
        <div class="glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-2">
            <span class="text-xs font-bold text-brand-450 uppercase">Today's Revenue</span>
            <h2 class="font-outfit font-black text-xl sm:text-2xl text-accent-500">Rp {{ number_format($metrics['revenue_today']) }}</h2>
            <p class="text-[9px] text-brand-400">Total invoice payments received today</p>
        </div>

        <div class="glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-2">
            <span class="text-xs font-bold text-brand-450 uppercase">Orders Completed</span>
            <h2 class="font-outfit font-black text-xl sm:text-2xl text-brand-800 dark:text-brand-100">{{ $metrics['orders_today'] }}</h2>
            <p class="text-[9px] text-brand-400">Total finalized cashier transactions</p>
        </div>

        <div class="glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-2">
            <span class="text-xs font-bold text-brand-450 uppercase">Kitchen Queue</span>
            <h2 class="font-outfit font-black text-xl sm:text-2xl text-mix-600 dark:text-mix-400">{{ $metrics['pending_orders'] }} items</h2>
            <p class="text-[9px] text-brand-400">Items currently cooking or waiting</p>
        </div>

        <div class="glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-2">
            <span class="text-xs font-bold text-brand-450 uppercase">Active Tables</span>
            <h2 class="font-outfit font-black text-xl sm:text-2xl text-amber-600 dark:text-amber-400">{{ $metrics['active_tables'] }} tables</h2>
            <p class="text-[9px] text-brand-400">Dining tables marked as occupied</p>
        </div>

    </div>

    <!-- Quick Links Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
            <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Reports & Auditing</h3>
            <div class="grid grid-cols-2 gap-3">
                <a href="/{{ $user->role }}/laporan/harian" class="p-3 bg-brand-100/40 hover:bg-brand-200/40 rounded-xl border border-brand-200/45 text-center text-xs font-bold block">
                    Daily Report
                </a>
                <a href="/{{ $user->role }}/laporan/mingguan" class="p-3 bg-brand-100/40 hover:bg-brand-200/40 rounded-xl border border-brand-200/45 text-center text-xs font-bold block">
                    Weekly Report
                </a>
                <a href="/{{ $user->role }}/laporan/bulanan" class="p-3 bg-brand-100/40 hover:bg-brand-200/40 rounded-xl border border-brand-200/45 text-center text-xs font-bold block">
                    Monthly Report
                </a>
                <a href="/{{ $user->role }}/laporan/transaksi" class="p-3 bg-brand-100/40 hover:bg-brand-200/40 rounded-xl border border-brand-200/45 text-center text-xs font-bold block">
                    Transaction Log
                </a>
            </div>
        </div>

        <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
            <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Operation Controls</h3>
            <div class="grid grid-cols-2 gap-3">
                @if($user->role === 'superadmin')
                    <a href="/superadmin/roles" class="p-3 bg-accent-500/5 hover:bg-accent-500/10 rounded-xl border border-accent-300/10 text-center text-xs font-bold block text-accent-600">
                        Permissions Matrix
                    </a>
                    <a href="/superadmin/activity-log" class="p-3 bg-brand-100/40 hover:bg-brand-200/40 rounded-xl border border-brand-200/45 text-center text-xs font-bold block">
                        Activity Logs
                    </a>
                @endif
                <a href="/admin/menu" class="p-3 bg-brand-100/40 hover:bg-brand-200/40 rounded-xl border border-brand-200/45 text-center text-xs font-bold block">
                    Manage Menus
                </a>
                <a href="/admin/meja" class="p-3 bg-brand-100/40 hover:bg-brand-200/40 rounded-xl border border-brand-200/45 text-center text-xs font-bold block">
                    Manage Tables
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
