@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Order Queue List</h1>
            <p class="text-xs text-brand-500">Global active queue monitoring for cashier and kitchen operations.</p>
        </div>
    </div>

    @if($queue->isEmpty())
        <div class="p-12 text-center border border-dashed border-brand-300/60 dark:border-brand-800 rounded-3xl space-y-3">
            <span class="text-4xl">📋</span>
            <h3 class="font-outfit font-bold text-sm text-brand-850">Order Queue is Clear</h3>
            <p class="text-xs text-brand-500 max-w-xs mx-auto">No orders are currently pending in the kitchen queue.</p>
        </div>
    @else
        <div class="glass-card rounded-2xl border border-brand-200/50 dark:border-brand-850/50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs md:text-sm">
                    <thead>
                        <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 dark:border-brand-800 text-brand-650 font-bold uppercase">
                            <th class="p-4">Time</th>
                            <th class="p-4">Table</th>
                            <th class="p-4">Item Ordered</th>
                            <th class="p-4">Qty</th>
                            <th class="p-4">Catatan</th>
                            <th class="p-4">Status</th>
                            @if(in_array(Session::get('role'), ['chef', 'admin', 'superadmin']))
                                <th class="p-4 text-center">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($queue as $item)
                            <tr class="border-b border-brand-200/40 dark:border-brand-850/40 hover:bg-brand-100/10">
                                <td class="p-4 font-mono text-xs">{{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}</td>
                                <td class="p-4 font-bold text-accent-500">Table {{ $item->nomor_meja }}</td>
                                <td class="p-4 font-bold">{{ $item->nama_menu }}</td>
                                <td class="p-4">{{ $item->jumlah }}</td>
                                <td class="p-4 text-brand-500 italic">{{ $item->catatan ?? '—' }}</td>
                                <td class="p-4">
                                    @if($item->status === 'menunggu')
                                        <span class="px-2 py-0.5 rounded bg-accent-500/10 text-accent-600 border border-accent-300/20 text-[10px] font-bold uppercase">Pending</span>
                                    @elseif($item->status === 'dimasak')
                                        <span class="px-2 py-0.5 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-300/20 text-[10px] font-bold uppercase font-bold">Cooking</span>
                                    @endif
                                </td>
                                @if(in_array(Session::get('role'), ['chef', 'admin', 'superadmin']))
                                    <td class="p-4 text-center">
                                        @if($item->status === 'menunggu')
                                            <a href="/chef/update-status/{{ $item->id_detail }}/dimasak" class="px-3 py-1 bg-accent-500 hover:bg-accent-600 text-white font-bold rounded-lg text-[10px] transition">
                                                Start Cooking
                                            </a>
                                        @elseif($item->status === 'dimasak')
                                            <a href="/chef/update-status/{{ $item->id_detail }}/selesai" class="px-3 py-1 bg-mix-600 hover:bg-mix-750 text-white font-bold rounded-lg text-[10px] transition">
                                                Complete
                                            </a>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
