@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Laporan Bulanan</h1>
        <p class="text-xs text-brand-500">Monthly gross restaurant metrics overview for the current calendar year.</p>
    </div>

    <!-- Data Table -->
    <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
        <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Annual Monthly Sales Breakdown</h3>
        <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                        <th class="p-3">Month</th>
                        <th class="p-3">Total Orders Completed</th>
                        <th class="p-3">Total Gross Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $monthNames = [
                            '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
                            '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
                            '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'
                        ];
                    @endphp
                    @foreach($monthlyData as $row)
                        <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                            <td class="p-3 font-bold text-brand-800 dark:text-brand-205">
                                {{ $monthNames[$row->bln] ?? $row->bln }}
                            </td>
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
