@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Chef Kitchen Queue</h1>
            <p class="text-xs text-brand-500">View and update cooking progress for table orders in real-time.</p>
        </div>
        <span class="flex items-center gap-1.5 text-xs bg-mix-500/10 text-mix-600 dark:text-mix-400 px-3 py-1 rounded-xl border border-mix-300/15">
            <span class="w-1.5 h-1.5 rounded-full bg-mix-500 animate-ping"></span>
            Auto refresh
        </span>
    </div>

    @if($queue->isEmpty())
        <div class="p-12 text-center border border-dashed border-brand-300/60 dark:border-brand-800 rounded-3xl space-y-3">
            <span class="text-4xl">🍳</span>
            <h3 class="font-outfit font-bold text-sm text-brand-850">Kitchen Queue is Clear!</h3>
            <p class="text-xs text-brand-500 max-w-xs mx-auto">No orders are waiting to be cooked right now. Take a break!</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($queue as $item)
                <div class="glass-card rounded-2xl p-5 border border-brand-200/50 dark:border-brand-850/50 flex flex-col justify-between gap-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] uppercase font-bold tracking-wider text-brand-400">Order ID #{{ $item->id_pesanan }}</span>
                            <span class="text-xs font-bold text-accent-500 bg-accent-500/10 px-2 py-0.5 rounded-lg border border-accent-300/25">
                                Table {{ $item->nomor_meja }}
                            </span>
                        </div>
                        <div>
                            <h3 class="font-outfit font-black text-base text-brand-900 dark:text-brand-50">
                                {{ $item->nama_menu }} <span class="text-accent-500">x{{ $item->jumlah }}</span>
                            </h3>
                            @if($item->catatan)
                                <div class="mt-2 p-2 bg-brand-100/50 dark:bg-brand-900/50 rounded-xl border border-brand-200/20 text-xs italic text-brand-600 dark:text-brand-350">
                                    Catatan: "{{ $item->catatan }}"
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-brand-200/30 dark:border-brand-850/30 pt-3 text-xs">
                        <span class="text-brand-450 italic">{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</span>
                        
                        <div>
                            @if($item->status === 'menunggu')
                                <a href="/chef/update-status/{{ $item->id_detail }}/dimasak" class="px-4 py-2 font-bold bg-accent-500 hover:bg-accent-600 text-white rounded-xl transition shadow shadow-accent-500/10">
                                    Start Cook
                                </a>
                            @elseif($item->status === 'dimasak')
                                <a href="/chef/update-status/{{ $item->id_detail }}/selesai" class="px-4 py-2 font-bold bg-mix-600 hover:bg-mix-750 text-white rounded-xl transition shadow shadow-mix-500/10">
                                    Finish Cook
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
