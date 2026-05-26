@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Audit Activity Logs</h1>
        <p class="text-xs text-brand-500">Track and inspect all terminal user operations, logins, database writes, and checkouts.</p>
    </div>

    <div class="glass-card p-6 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
        <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider text-brand-950">System Logs History</h3>
        
        @if($logs->isEmpty())
            <div class="p-8 text-center text-xs text-brand-500">No activity logged in database yet.</div>
        @else
            <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                            <th class="p-3">Log ID</th>
                            <th class="p-3">User</th>
                            <th class="p-3">Activity</th>
                            <th class="p-3">Details</th>
                            <th class="p-3">IP Address</th>
                            <th class="p-3">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $lg)
                            <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                                <td class="p-3 font-mono">#{{ $lg->id_log }}</td>
                                <td class="p-3 font-bold text-accent-500">{{ $lg->username }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 bg-brand-100 dark:bg-brand-900 rounded text-[10px] font-bold">
                                        {{ $lg->aktivitas }}
                                    </span>
                                </td>
                                <td class="p-3 text-brand-700 dark:text-brand-300">{{ $lg->detail_aktivitas }}</td>
                                <td class="p-3 font-mono text-[10px]">{{ $lg->ip_address }}</td>
                                <td class="p-3">{{ \Carbon\Carbon::parse($lg->created_at)->format('d-M-Y H:i:s') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
