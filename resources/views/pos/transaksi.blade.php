@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Process Table Checkouts</h1>
        <p class="text-xs text-brand-500">Collect payments for occupied tables to clear and empty their occupancy states.</p>
    </div>

    @if($unpaidOrders->isEmpty())
        <div class="p-12 text-center border border-dashed border-brand-300/60 dark:border-brand-800 rounded-3xl space-y-3">
            <span class="text-4xl">💰</span>
            <h3 class="font-outfit font-bold text-sm text-brand-850">All Tables Cleared</h3>
            <p class="text-xs text-brand-500 max-w-xs mx-auto">No unpaid table orders exist in the system right now.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($unpaidOrders as $order)
                @php
                    // Fetch items in order to display inside cashier card
                    $items = DB::table('detail_pesanan')
                        ->join('menu', 'detail_pesanan.id_menu', '=', 'menu.id_menu')
                        ->where('detail_pesanan.id_pesanan', $order->id_pesanan)
                        ->select('detail_pesanan.*', 'menu.nama_menu')
                        ->get();
                @endphp
                
                <div class="glass-card rounded-2xl p-5 border border-brand-200/50 dark:border-brand-850/50 space-y-4">
                    <div class="flex items-center justify-between border-b border-brand-200/30 dark:border-brand-850/30 pb-3">
                        <div>
                            <span class="text-[9px] uppercase font-bold text-brand-400">Order ID #{{ $order->id_pesanan }}</span>
                            <h3 class="font-outfit font-black text-base text-accent-500">Table {{ $order->nomor_meja }}</h3>
                        </div>
                        <span class="text-[10px] text-brand-500 font-mono">{{ \Carbon\Carbon::parse($order->created_at)->format('H:i') }}</span>
                    </div>

                    <!-- Items List -->
                    <div class="space-y-1.5 text-xs text-brand-700 dark:text-brand-300">
                        @foreach($items as $it)
                            <div class="flex justify-between">
                                <span>{{ $it->nama_menu }} <span class="text-accent-500 font-bold">x{{ $it->jumlah }}</span></span>
                                <span>Rp {{ number_format($it->subtotal) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pricing breakdown -->
                    <div class="border-t border-brand-200/30 pt-3 space-y-1 text-xs">
                        <div class="flex justify-between text-brand-500">
                            <span>Subtotal:</span>
                            <span>Rp {{ number_format($order->total_harga) }}</span>
                        </div>
                        <div class="flex justify-between text-brand-500">
                            <span>Pajak (10%):</span>
                            <span>Rp {{ number_format($order->pajak) }}</span>
                        </div>
                        <div class="flex justify-between font-black text-sm text-brand-900 dark:text-brand-50 pt-1">
                            <span>Total Payable:</span>
                            <span>Rp {{ number_format($order->total_bayar) }}</span>
                        </div>
                    </div>

                    <!-- Payment action form -->
                    <form action="/kasir/transaksi/bayar/{{ $order->id_pesanan }}" method="POST" class="space-y-2 pt-2">
                        @csrf
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-brand-500 uppercase block">Choose Payment Gateway</label>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="border border-brand-300/30 rounded-xl p-2.5 flex items-center gap-2 cursor-pointer hover:bg-brand-100/50 dark:hover:bg-brand-850">
                                    <input type="radio" name="metode_pembayaran" value="cash" required checked class="accent-accent-500">
                                    <span class="text-xs font-bold">💵 Cash</span>
                                </label>
                                <label class="border border-brand-300/30 rounded-xl p-2.5 flex items-center gap-2 cursor-pointer hover:bg-brand-100/50 dark:hover:bg-brand-850">
                                    <input type="radio" name="metode_pembayaran" value="qris" required class="accent-accent-500">
                                    <span class="text-xs font-bold">📱 QRIS</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-2 bg-accent-500 hover:bg-accent-600 text-white font-bold text-xs rounded-xl transition shadow">
                            Complete Payment & Print Struk
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
