@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Shift Audit Trail</h1>
        <p class="text-xs text-brand-500">View and inspect shift history logs and cash drawer reconciliation details.</p>
    </div>

    <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
        <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Completed & Active Cashier Shifts</h3>
        
        @if($shifts->isEmpty())
            <div class="p-8 text-center text-xs text-brand-500">No shift records found in the database.</div>
        @else
            <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                            <th class="p-3">Shift ID</th>
                            <th class="p-3">Cashier</th>
                            <th class="p-3">Start Date / Time</th>
                            <th class="p-3">End Date / Time</th>
                            <th class="p-3">Final Drawer Cash</th>
                            <th class="p-3">QRIS Sales</th>
                            <th class="p-3">Total Income</th>
                            <th class="p-3">Reconciliation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shifts as $sf)
                            <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                                <td class="p-3 font-mono">#{{ $sf->id_shift }}</td>
                                <td class="p-3 font-bold">{{ $sf->username }}</td>
                                <td class="p-3">{{ \Carbon\Carbon::parse($sf->jam_mulai)->format('d-M-Y H:i') }}</td>
                                <td class="p-3">{{ $sf->jam_selesai ? \Carbon\Carbon::parse($sf->jam_selesai)->format('d-M-Y H:i') : 'Active' }}</td>
                                <td class="p-3 font-bold text-accent-500">Rp {{ number_format($sf->cash_masuk) }}</td>
                                <td class="p-3">Rp {{ number_format($sf->qris_masuk) }}</td>
                                <td class="p-3 font-black">Rp {{ number_format($sf->total_masuk) }}</td>
                                <td class="p-3">
                                    @php
                                        // Expected total cash drawer = total_masuk - qris_masuk
                                        $expected = $sf->total_masuk - $sf->qris_masuk;
                                        $diff = $sf->cash_masuk - $expected;
                                    @endphp
                                    @if($sf->jam_selesai)
                                        @if($diff == 0)
                                            <span class="text-mix-600 font-bold">✓ Balanced</span>
                                        @elseif($diff > 0)
                                            <span class="text-amber-600 font-bold">Surplus (+Rp {{ number_format($diff) }})</span>
                                        @else
                                            <span class="text-red-650 font-bold">Shortage (Rp {{ number_format($diff) }})</span>
                                        @endif
                                    @else
                                        <span class="text-brand-450 italic">In progress...</span>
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
