@extends('layouts.pos')

@section('content')
<div class="space-y-6 max-w-md mx-auto">
    
    <!-- Action buttons -->
    <div class="no-print flex items-center justify-between gap-3">
        <a href="/kasir/transaksi" class="flex items-center gap-2 px-3 py-1.5 bg-brand-200/50 hover:bg-brand-200 text-brand-700 dark:text-brand-300 rounded-lg text-xs font-bold transition">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            Back to Checkout
        </a>
        <button onclick="window.print()" class="flex items-center gap-2 px-4 py-1.5 bg-accent-500 hover:bg-accent-600 text-white rounded-lg text-xs font-bold transition shadow-sm">
            <i data-lucide="printer" class="w-3.5 h-3.5"></i>
            Print Struk
        </button>
    </div>

    <!-- Thermal Struk Card Mockup -->
    <div class="bg-white text-black p-6 rounded-2xl border border-brand-200 shadow-md font-mono text-xs space-y-4 print:border-0 print:shadow-none print:p-0">
        
        <div class="text-center space-y-1">
            <h2 class="font-outfit font-black text-base uppercase">DELICIOUS BITES RESTO</h2>
            <p>SPH Plaza Main Floor, Jakarta</p>
            <p class="text-[10px]">Telp: 021-99887766</p>
        </div>

        <div class="border-t border-dashed border-gray-400 my-2"></div>

        <!-- Order details -->
        <div class="space-y-1">
            <div class="flex justify-between">
                <span>Receipt:</span>
                <span class="font-bold">{{ $order->kode_struk }}</span>
            </div>
            <div class="flex justify-between">
                <span>Date:</span>
                <span>{{ \Carbon\Carbon::parse($order->created_at)->format('d-M-Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Table:</span>
                <span>Table {{ $order->nomor_meja }}</span>
            </div>
            <div class="flex justify-between">
                <span>Cashier:</span>
                <span>{{ $order->kasir_name ?? 'System' }}</span>
            </div>
        </div>

        <div class="border-t border-dashed border-gray-400 my-2"></div>

        <!-- Ordered Items list -->
        <div class="space-y-2">
            @foreach($details as $d)
                <div>
                    <div class="flex justify-between font-bold">
                        <span>{{ $d->nama_menu }}</span>
                        <span>Rp {{ number_format($d->subtotal) }}</span>
                    </div>
                    <div class="text-[10px] text-gray-600 pl-2">
                        {{ $d->jumlah }} x Rp {{ number_format($d->harga_satuan) }}
                        @if($d->catatan)
                            <span class="italic block">• Catatan: "{{ $d->catatan }}"</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="border-t border-dashed border-gray-400 my-2"></div>

        <!-- Totals -->
        <div class="space-y-1">
            <div class="flex justify-between">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($order->total_harga) }}</span>
            </div>
            <div class="flex justify-between">
                <span>Tax (10%):</span>
                <span>Rp {{ number_format($order->pajak) }}</span>
            </div>
            <div class="flex justify-between font-bold text-sm">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($order->total_bayar) }}</span>
            </div>
            <div class="flex justify-between uppercase">
                <span>Payment Method:</span>
                <span>{{ $order->metode_pembayaran }}</span>
            </div>
        </div>

        <div class="border-t border-dashed border-gray-400 my-2"></div>

        <div class="text-center space-y-1 text-[10px] italic">
            <p>Thank you for dining with us!</p>
            <p>Hope to see you again soon.</p>
        </div>

    </div>

</div>
@endsection
