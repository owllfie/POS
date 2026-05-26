@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Laporan Transaksi</h1>
        <p class="text-xs text-brand-500">History receipt list log containing detailed invoice records.</p>
    </div>

    <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
        <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Transaction Invoice History</h3>
        
        @if($transactions->isEmpty())
            <div class="p-8 text-center text-xs text-brand-500">No transactions recorded yet.</div>
        @else
            <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                            <th class="p-3">Receipt Code</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Table</th>
                            <th class="p-3">Cashier</th>
                            <th class="p-3">Subtotal</th>
                            <th class="p-3">Tax</th>
                            <th class="p-3">Total Paid</th>
                            <th class="p-3">Payment</th>
                            <th class="p-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $tx)
                            <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                                <td class="p-3 font-mono font-bold">{{ $tx->kode_struk }}</td>
                                <td class="p-3">{{ \Carbon\Carbon::parse($tx->created_at)->format('d-M-Y H:i') }}</td>
                                <td class="p-3 font-bold text-accent-500">Table {{ $tx->nomor_meja }}</td>
                                <td class="p-3 font-semibold">{{ $tx->username ?? 'System' }}</td>
                                <td class="p-3">Rp {{ number_format($tx->total_harga) }}</td>
                                <td class="p-3 text-brand-450">Rp {{ number_format($tx->pajak) }}</td>
                                <td class="p-3 font-bold">Rp {{ number_format($tx->total_bayar) }}</td>
                                <td class="p-3 uppercase font-mono font-bold">{{ $tx->metode_pembayaran }}</td>
                                <td class="p-3 text-center">
                                    <a href="/kasir/struk/{{ $tx->id_pesanan }}" class="px-2.5 py-1 bg-brand-200/60 hover:bg-brand-200 text-brand-700 rounded transition font-bold text-[10px]">
                                        Open Struk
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
@endsection
