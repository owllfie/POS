@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Manage Orders</h1>
        <p class="text-xs text-brand-500">Global audit trail list for all physical table invoices and states.</p>
    </div>

    <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
        <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider text-brand-950">System Order Headers</h3>
        
        @if($pesanan->isEmpty())
            <div class="p-8 text-center text-xs text-brand-500">No order records found in database.</div>
        @else
            <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                            <th class="p-3">Order ID</th>
                            <th class="p-3">Struk Code</th>
                            <th class="p-3">Table</th>
                            <th class="p-3">Cashier</th>
                            <th class="p-3">Subtotal</th>
                            <th class="p-3">Tax (10%)</th>
                            <th class="p-3">Total paid</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pesanan as $ps)
                            <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                                <td class="p-3 font-mono">#{{ $ps->id_pesanan }}</td>
                                <td class="p-3 font-mono font-bold">{{ $ps->kode_struk ?? 'UNPAID' }}</td>
                                <td class="p-3 font-bold text-accent-500">Table {{ $ps->nomor_meja }}</td>
                                <td class="p-3 font-semibold">{{ $ps->username ?? '—' }}</td>
                                <td class="p-3">Rp {{ number_format($ps->total_harga) }}</td>
                                <td class="p-3 text-brand-450">Rp {{ number_format($ps->pajak) }}</td>
                                <td class="p-3 font-black">Rp {{ number_format($ps->total_bayar) }}</td>
                                <td class="p-3 font-bold">
                                    @if($ps->kode_struk)
                                        <span class="text-mix-600">Paid ({{ strtoupper($ps->metode_pembayaran) }})</span>
                                    @else
                                        <span class="text-red-650">Waiting checkout</span>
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
