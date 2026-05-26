@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Cashier Terminal</h1>
        <p class="text-xs text-brand-500">Manage cashier shifts, calculate reconciling figures, and inspect shift orders.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Shift Control Panel -->
        <div class="lg:col-span-1 glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
            <h3 class="font-outfit font-extrabold text-sm text-brand-950 uppercase tracking-wider">Shift Control Center</h3>
            
            @if(!$activeShift)
                <!-- Form to Start Shift -->
                <form action="/kasir/shift/start" method="POST" class="space-y-3">
                    @csrf
                    <div class="p-3 bg-brand-100/30 dark:bg-brand-900/30 border border-brand-200/40 rounded-xl space-y-1.5 text-xs text-brand-500">
                        <span>Status:</span> <span class="font-bold text-red-600">Shift Closed</span>
                        <p>You must open a shift and record the opening drawer cash before processing table checkouts.</p>
                    </div>

                    <div class="space-y-1">
                        <label for="cash_awal" class="text-xs font-bold text-brand-500 uppercase">Opening Cash (Modal Awal)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs text-brand-400 font-bold">Rp</span>
                            <input type="number" name="cash_awal" id="cash_awal" required value="500000"
                                class="w-full pl-8 pr-4 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-accent-400/50">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2 bg-accent-500 hover:bg-accent-600 text-white font-bold text-sm rounded-xl transition shadow">
                        Open Shift Terminal
                    </button>
                </form>
            @else
                <!-- Active Shift Data -->
                <div class="space-y-4">
                    <div class="p-3 bg-mix-500/10 border border-mix-200/50 rounded-xl flex items-center justify-between text-xs font-bold text-mix-700 dark:text-mix-300">
                        <span>Status: Shift Open</span>
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-mix-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-mix-500"></span>
                        </span>
                    </div>

                    <div class="space-y-2 text-xs border-b border-brand-200/30 pb-3">
                        <div class="flex justify-between">
                            <span class="text-brand-500">Started At:</span>
                            <span class="font-bold">{{ \Carbon\Carbon::parse($activeShift->jam_mulai)->format('H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-brand-500">Opening Drawer Cash:</span>
                            <span class="font-bold">Rp {{ number_format($activeShift->cash_masuk) }}</span>
                        </div>
                    </div>

                    <!-- Computed Real-time sales expectation -->
                    @php
                        $cashSales = DB::table('pesanan')
                            ->where('id_user', $user->id_user)
                            ->where('metode_pembayaran', 'cash')
                            ->where('created_at', '>=', $activeShift->jam_mulai)
                            ->whereNull('deleted_at')
                            ->sum('total_bayar');

                        $qrisSales = DB::table('pesanan')
                            ->where('id_user', $user->id_user)
                            ->where('metode_pembayaran', 'qris')
                            ->where('created_at', '>=', $activeShift->jam_mulai)
                            ->whereNull('deleted_at')
                            ->sum('total_bayar');

                        $totalDrawerExpected = $activeShift->cash_masuk + $cashSales;
                    @endphp

                    <div class="space-y-1.5 text-xs">
                        <div class="flex justify-between">
                            <span class="text-brand-500">Shift Cash Sales:</span>
                            <span class="font-bold text-mix-600">+Rp {{ number_format($cashSales) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-brand-500">Shift QRIS Sales:</span>
                            <span class="font-bold text-mix-600">+Rp {{ number_format($qrisSales) }}</span>
                        </div>
                        <div class="flex justify-between border-t border-brand-200/50 pt-2 font-bold text-brand-900 dark:text-brand-50">
                            <span>Expected Cash Drawer:</span>
                            <span>Rp {{ number_format($totalDrawerExpected) }}</span>
                        </div>
                    </div>

                    <form action="/kasir/shift/end" method="POST" class="pt-2">
                        @csrf
                        <button type="submit" onclick="return confirm('Ensure all cash drawer amounts match expectance totals before checking out.')"
                            class="w-full py-2 bg-red-650 hover:bg-red-700 text-white font-bold text-sm rounded-xl transition shadow">
                            Close & End Shift
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Recent Transactions -->
        <div class="lg:col-span-2 glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
            <h3 class="font-outfit font-extrabold text-sm text-brand-950 uppercase tracking-wider">Your Shift Transactions</h3>

            @if(empty($recentOrders) || count($recentOrders) == 0)
                <div class="p-8 text-center border border-dashed border-brand-300/40 rounded-xl text-xs text-brand-500">
                    No orders processed during this shift yet.
                </div>
            @else
                <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                                <th class="p-3">Receipt Code</th>
                                <th class="p-3">Table</th>
                                <th class="p-3">Payment</th>
                                <th class="p-3">Total Amount</th>
                                <th class="p-3 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr class="border-b border-brand-200/50 hover:bg-brand-100/10">
                                    <td class="p-3 font-mono font-bold">{{ $order->kode_struk }}</td>
                                    <td class="p-3 font-bold text-accent-500">Table {{ $order->nomor_meja }}</td>
                                    <td class="p-3 uppercase">{{ $order->metode_pembayaran }}</td>
                                    <td class="p-3 font-bold">Rp {{ number_format($order->total_bayar) }}</td>
                                    <td class="p-3 text-center">
                                        <a href="/kasir/struk/{{ $order->id_pesanan }}" class="px-2.5 py-1 bg-brand-200/60 hover:bg-brand-200 text-brand-700 rounded transition font-bold text-[10px]">
                                            View Struk
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
