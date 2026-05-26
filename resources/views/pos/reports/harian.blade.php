@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Laporan Harian</h1>
            <p class="text-xs text-brand-500">Inspect operational sales summaries and reconciliation audits.</p>
        </div>
        <!-- Date picker -->
        <form action="" method="GET" class="flex gap-2">
            <input type="date" name="date" value="{{ $date }}"
                class="px-3 py-2 bg-white dark:bg-brand-900 border border-brand-200 dark:border-brand-800 rounded-xl text-xs font-bold text-brand-800 dark:text-brand-100 focus:outline-none focus:ring-1 focus:ring-accent-400">
            <button type="submit" class="px-4 py-2 bg-accent-500 hover:bg-accent-600 text-white rounded-xl text-xs font-bold transition">
                Filter
            </button>
        </form>
    </div>

    <!-- Summary cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-1">
            <span class="text-[10px] uppercase font-bold text-brand-450">Date Selected</span>
            <h3 class="font-outfit font-bold text-sm text-brand-900 dark:text-brand-50">{{ \Carbon\Carbon::parse($date)->format('d F Y') }}</h3>
        </div>
        <div class="glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-1">
            <span class="text-[10px] uppercase font-bold text-brand-450">Total Orders</span>
            <h3 class="font-outfit font-black text-lg text-brand-900 dark:text-brand-50">{{ $totalOrders }} orders</h3>
        </div>
        <div class="glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-1">
            <span class="text-[10px] uppercase font-bold text-brand-450">Cash Income</span>
            <h3 class="font-outfit font-black text-lg text-mix-600 dark:text-mix-400">Rp {{ number_format($cashIncome) }}</h3>
        </div>
        <div class="glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-1">
            <span class="text-[10px] uppercase font-bold text-brand-450">QRIS Income</span>
            <h3 class="font-outfit font-black text-lg text-blue-600 dark:text-blue-400">Rp {{ number_format($qrisIncome) }}</h3>
        </div>
    </div>

    <!-- Shifts and Reconciliation Table -->
    <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
        <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider text-brand-950">Cashier Shift Auditing</h3>
        
        @if($shifts->isEmpty())
            <div class="p-8 text-center border border-dashed border-brand-300/40 rounded-xl text-xs text-brand-500">
                No cashiers clocked shifts on this date.
            </div>
        @else
            <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                            <th class="p-3">Shift ID</th>
                            <th class="p-3">Cashier</th>
                            <th class="p-3">Start Time</th>
                            <th class="p-3">End Time</th>
                            <th class="p-3">Expected Cash</th>
                            <th class="p-3">Final Drawer Cash</th>
                            <th class="p-3">Reconciliation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shifts as $sf)
                            <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                                <td class="p-3 font-mono">#{{ $sf->id_shift }}</td>
                                <td class="p-3 font-bold">{{ $sf->username }}</td>
                                <td class="p-3">{{ \Carbon\Carbon::parse($sf->jam_mulai)->format('H:i') }}</td>
                                <td class="p-3">{{ $sf->jam_selesai ? \Carbon\Carbon::parse($sf->jam_selesai)->format('H:i') : 'Active' }}</td>
                                <td class="p-3">Rp {{ number_format($sf->total_masuk - $sf->qris_masuk) }}</td>
                                <td class="p-3">Rp {{ number_format($sf->cash_masuk) }}</td>
                                <td class="p-3 font-bold">
                                    @php
                                        // Expected cash in drawer = total_masuk - qris_masuk (opening cash + cash sales)
                                        $expected = $sf->total_masuk - $sf->qris_masuk;
                                        $diff = $sf->cash_masuk - $expected;
                                    @endphp
                                    @if($diff == 0)
                                        <span class="text-mix-600">✓ Balanced</span>
                                    @elseif($diff > 0)
                                        <span class="text-amber-600">Surplus (+Rp {{ number_format($diff) }})</span>
                                    @else
                                        <span class="text-red-650">Shortage (Rp {{ number_format($diff) }})</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
