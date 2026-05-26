@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Manage Dining Tables</h1>
        <p class="text-xs text-brand-500">Configure tables, occupancy flags, and generate QR Code tokens.</p>
    </div>

    <!-- Add Table Form -->
    <div class="glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
        <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Create New Table</h3>
        <form action="/admin/meja/add" method="POST" class="flex gap-4 items-end max-w-md">
            @csrf
            <div class="flex-1 space-y-1">
                <label for="nomor_meja" class="text-xs font-bold text-brand-500 uppercase">Table Number</label>
                <input type="number" name="nomor_meja" id="nomor_meja" required placeholder="e.g. 6"
                    class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-accent-400">
            </div>
            <button type="submit" class="py-2 px-5 bg-accent-500 hover:bg-accent-600 text-white font-bold text-xs rounded-xl transition shadow">
                Create Table
            </button>
        </form>
    </div>

    <!-- Active Records & Trash Tabs -->
    <div class="space-y-4">
        
        <div class="flex border-b border-brand-200/50 dark:border-brand-850/50 gap-6 text-xs font-bold">
            <button onclick="switchMejaTab('active')" id="meja-tab-btn-active" class="meja-tab-btn pb-2 text-accent-500 border-b-2 border-accent-500 active">
                Active Tables ({{ $meja->count() }})
            </button>
            <button onclick="switchMejaTab('trash')" id="meja-tab-btn-trash" class="meja-tab-btn pb-2 text-brand-450 hover:text-brand-800">
                Trash Archive ({{ $trash->count() }})
            </button>
        </div>

        <!-- TAB 1: Active Tables -->
        <div id="panel-meja-active" class="meja-panel glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50">
            @if($meja->isEmpty())
                <div class="p-8 text-center text-xs text-brand-500">No active tables found.</div>
            @else
                <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                                <th class="p-3">ID</th>
                                <th class="p-3">Table Number</th>
                                <th class="p-3">QR Link</th>
                                <th class="p-3">Status</th>
                                <th class="p-3 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($meja as $m)
                                <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                                    <td class="p-3 font-mono">#{{ $m->id_meja }}</td>
                                    <td class="p-3 font-bold text-accent-500">Table {{ $m->nomor_meja }}</td>
                                    <td class="p-3">
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono text-[10px] bg-brand-100 dark:bg-brand-900 px-2 py-0.5 rounded border border-brand-200/50 text-brand-700 dark:text-brand-300 truncate max-w-[120px]">
                                                {{ $m->qrcode_token }}
                                            </span>
                                            <a href="/menu/{{ $m->qrcode_token }}" target="_blank" class="text-accent-500 hover:underline font-bold text-[10px]">
                                                Open Menu
                                            </a>
                                        </div>
                                    </td>
                                    <td class="p-3">
                                        @if($m->status === 'kosong')
                                            <span class="px-2 py-0.5 rounded bg-mix-500/10 text-mix-600 dark:text-mix-400 border border-mix-300/20 text-[9px] font-bold uppercase">Kosong</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-300/20 text-[9px] font-bold uppercase">Terisi</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-center flex justify-center gap-2">
                                        <a href="/admin/meja/regenerate-qr/{{ $m->id_meja }}" class="px-2.5 py-1 bg-brand-200/60 hover:bg-brand-200 text-brand-700 rounded font-bold text-[10px]">
                                            Regen QR
                                        </a>
                                        <a href="/admin/meja/delete/{{ $m->id_meja }}" onclick="return confirm('Soft-delete this table?')"
                                            class="px-2.5 py-1 bg-red-650 hover:bg-red-700 text-white rounded font-bold text-[10px]">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- TAB 2: Trash Archive -->
        <div id="panel-meja-trash" class="meja-panel hidden glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50">
            @if($trash->isEmpty())
                <div class="p-8 text-center text-xs text-brand-500">Trash archive is empty.</div>
            @else
                <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                                <th class="p-3">ID</th>
                                <th class="p-3">Table Number</th>
                                <th class="p-3">QR Link</th>
                                <th class="p-3">Deleted At</th>
                                <th class="p-3 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trash as $m)
                                <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                                    <td class="p-3 font-mono">#{{ $m->id_meja }}</td>
                                    <td class="p-3 font-bold text-accent-500">Table {{ $m->nomor_meja }}</td>
                                    <td class="p-3 font-mono text-[10px] text-brand-400">{{ $m->qrcode_token }}</td>
                                    <td class="p-3 text-red-600">{{ $m->deleted_at }}</td>
                                    <td class="p-3 text-center flex justify-center gap-2">
                                        <a href="/admin/meja/restore/{{ $m->id_meja }}" class="px-2.5 py-1 bg-mix-600 hover:bg-mix-750 text-white rounded font-bold text-[10px]">
                                            Restore
                                        </a>
                                        <a href="/admin/meja/force-delete/{{ $m->id_meja }}" onclick="return confirm('IRREVERSIBLE! Permanently delete this table?')"
                                            class="px-2.5 py-1 bg-red-650 hover:bg-red-750 text-white rounded font-bold text-[10px]">
                                            Delete Permanent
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
</div>
@endsection

@push('scripts')
<script>
    function switchMejaTab(tabId) {
        document.querySelectorAll('.meja-tab-btn').forEach(btn => {
            btn.className = "meja-tab-btn pb-2 text-brand-450 hover:text-brand-800";
        });
        document.querySelectorAll('.meja-panel').forEach(p => p.classList.add('hidden'));

        document.getElementById(`meja-tab-btn-${tabId}`).className = "meja-tab-btn pb-2 text-accent-500 border-b-2 border-accent-500 active";
        document.getElementById(`panel-meja-${tabId}`).classList.remove('hidden');
    }
</script>
@endpush
