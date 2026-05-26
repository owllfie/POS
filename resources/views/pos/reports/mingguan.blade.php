@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Laporan Mingguan</h1>
        <p class="text-xs text-brand-500">Weekly operational performance, total transactions, and earnings summaries.</p>
    </div>

    <!-- Simple Bar Chart -->
    <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
        <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Revenue Trend (Last 7 Days)</h3>
        
        @if($weeklyData->isEmpty())
            <div class="p-8 text-center text-xs text-brand-500">No weekly transaction data available.</div>
        @else
            <!-- Chart columns -->
            <div class="h-32 flex items-end justify-around gap-2 pt-4 px-2 border-b border-brand-200/50">
                @foreach($weeklyData as $data)
                    @php
                        // Normalise height against max revenue
                        $maxRev = $weeklyData->max('revenue') ?: 1;
                        $pct = min(100, intval(($data->revenue / $maxRev) * 100));
                    @endphp
                    <div class="flex-1 flex flex-col items-center gap-1 group">
                        <div class="w-full bg-accent-500 rounded-t-lg transition hover:bg-accent-600 relative" style="height: {{ max(5, $pct) }}px">
                            <span class="absolute -top-6 left-1/2 transform -translate-x-1/2 bg-brand-900 text-white text-[9px] px-1 py-0.5 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap">
                                Rp {{ number_format($data->revenue) }}
                            </span>
                        </div>
                        <span class="text-[9px] text-brand-450 font-bold font-mono">{{ date('d-M', strtotime($data->tgl)) }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Data Table -->
    <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
        <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Daily Sales Matrix</h3>
        <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                        <th class="p-3">Date</th>
                        <th class="p-3">Total Orders</th>
                        <th class="p-3">Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($weeklyData as $row)
                        <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                            <td class="p-3 font-mono font-bold">{{ date('l, d F Y', strtotime($row->tgl)) }}</td>
                            <td class="p-3">{{ $row->orders }} orders</td>
                            <td class="p-3 font-bold text-accent-500">Rp {{ number_format($row->revenue) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
