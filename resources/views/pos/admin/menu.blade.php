@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Manage Menu Items</h1>
        <p class="text-xs text-brand-500">Add dishes, set prices, and manage active/trash items.</p>
    </div>

    <!-- Add Item Form -->
    <div class="glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
        <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Add New Menu Item</h3>
        <form action="/admin/menu/add" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf
            <div class="space-y-1">
                <label for="nama_menu" class="text-xs font-bold text-brand-500 uppercase">Item Name</label>
                <input type="text" name="nama_menu" id="nama_menu" required placeholder="e.g. Garlic Bread"
                    class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-accent-400">
            </div>
            
            <div class="space-y-1">
                <label for="id_kategori" class="text-xs font-bold text-brand-500 uppercase">Category</label>
                <select name="id_kategori" id="id_kategori" required
                    class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-accent-400">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id_kategori }}">{{ $cat->kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-1">
                <label for="harga" class="text-xs font-bold text-brand-500 uppercase">Price (Rp)</label>
                <input type="number" name="harga" id="harga" required placeholder="20000"
                    class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-xs focus:outline-none focus:ring-1 focus:ring-accent-400">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full py-2 bg-accent-500 hover:bg-accent-600 text-white font-bold text-xs rounded-xl transition shadow">
                    Create Menu Item
                </button>
            </div>
        </form>
    </div>

    <!-- Active Records & Trash Tabs -->
    <div class="space-y-4">
        
        <!-- Tab selector links -->
        <div class="flex border-b border-brand-200/50 dark:border-brand-850/50 gap-6 text-xs font-bold">
            <button onclick="switchMenuTab('active')" id="tab-btn-active" class="menu-tab-btn pb-2 text-accent-500 border-b-2 border-accent-500 active">
                Active Items ({{ $menus->count() }})
            </button>
            <button onclick="switchMenuTab('trash')" id="tab-btn-trash" class="menu-tab-btn pb-2 text-brand-450 hover:text-brand-800">
                Trash Archive ({{ $trash->count() }})
            </button>
        </div>

        <!-- TAB 1: Active Items -->
        <div id="panel-menu-active" class="menu-panel glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50">
            @if($menus->isEmpty())
                <div class="p-8 text-center text-xs text-brand-500">No active menu items found.</div>
            @else
                <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                                <th class="p-3">ID</th>
                                <th class="p-3">Name</th>
                                <th class="p-3">Category</th>
                                <th class="p-3">Price</th>
                                <th class="p-3">Status</th>
                                <th class="p-3 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menus as $m)
                                <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                                    <td class="p-3 font-mono">#{{ $m->id_menu }}</td>
                                    <td class="p-3">
                                        <!-- Inline edit form toggling / display -->
                                        <form action="/admin/menu/edit/{{ $m->id_menu }}" method="POST" id="edit-form-{{ $m->id_menu }}" class="flex items-center gap-2">
                                            @csrf
                                            <input type="text" name="nama_menu" value="{{ $m->nama_menu }}" required
                                                class="bg-transparent border-b border-transparent focus:border-brand-400 focus:outline-none px-1 font-bold text-brand-900 dark:text-brand-50">
                                    </td>
                                    <td class="p-3">
                                            <select name="id_kategori" class="bg-transparent focus:outline-none">
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id_kategori }}" {{ $m->id_kategori == $cat->id_kategori ? 'selected' : '' }}>
                                                        {{ $cat->kategori }}
                                                    </option>
                                                @endforeach
                                            </select>
                                    </td>
                                    <td class="p-3">
                                            <input type="number" name="harga" value="{{ $m->harga }}" required style="width: 80px"
                                                class="bg-transparent border-b border-transparent focus:border-brand-400 focus:outline-none px-1 text-accent-500 font-bold">
                                    </td>
                                    <td class="p-3">
                                            <select name="status" class="bg-transparent focus:outline-none">
                                                <option value="tersedia" {{ $m->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                                <option value="habis" {{ $m->status === 'habis' ? 'selected' : '' }}>Habis</option>
                                            </select>
                                    </td>
                                    <td class="p-3 text-center flex items-center justify-center gap-2">
                                            <button type="submit" class="px-2 py-1 bg-mix-500 hover:bg-mix-600 text-white rounded font-bold text-[10px]">
                                                Save
                                            </button>
                                        </form>
                                        <a href="/admin/menu/delete/{{ $m->id_menu }}" onclick="return confirm('Soft-delete item?')"
                                            class="px-2 py-1 bg-red-650 hover:bg-red-700 text-white rounded font-bold text-[10px]">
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
        <div id="panel-menu-trash" class="menu-panel hidden glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50">
            @if($trash->isEmpty())
                <div class="p-8 text-center text-xs text-brand-500">Trash archive is empty.</div>
            @else
                <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                                <th class="p-3">ID</th>
                                <th class="p-3">Name</th>
                                <th class="p-3">Category</th>
                                <th class="p-3">Price</th>
                                <th class="p-3">Deleted At</th>
                                <th class="p-3 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trash as $m)
                                <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                                    <td class="p-3 font-mono">#{{ $m->id_menu }}</td>
                                    <td class="p-3 font-bold">{{ $m->nama_menu }}</td>
                                    <td class="p-3">{{ $m->kategori }}</td>
                                    <td class="p-3 font-bold text-accent-500">Rp {{ number_format($m->harga) }}</td>
                                    <td class="p-3 text-red-600">{{ $m->deleted_at }}</td>
                                    <td class="p-3 text-center flex justify-center gap-2">
                                        <a href="/admin/menu/restore/{{ $m->id_menu }}" class="px-2.5 py-1 bg-mix-600 hover:bg-mix-750 text-white rounded font-bold text-[10px]">
                                            Restore
                                        </a>
                                        <a href="/admin/menu/force-delete/{{ $m->id_menu }}" onclick="return confirm('IRREVERSIBLE! Permanently delete this menu item?')"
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
    function switchMenuTab(tabId) {
        document.querySelectorAll('.menu-tab-btn').forEach(btn => {
            btn.className = "menu-tab-btn pb-2 text-brand-450 hover:text-brand-800";
        });
        document.querySelectorAll('.menu-panel').forEach(p => p.classList.add('hidden'));

        document.getElementById(`tab-btn-${tabId}`).className = "menu-tab-btn pb-2 text-accent-500 border-b-2 border-accent-500 active";
        document.getElementById(`panel-menu-${tabId}`).classList.remove('hidden');
    }
</script>
@endpush
