@extends('layouts.pos')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-outfit font-black text-2xl text-brand-900 dark:text-brand-50">Manage Categories</h1>
        <p class="text-xs text-brand-500">Configure dining menu categories (e.g. Makanan, Minuman).</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Add Category Form -->
        <div class="md:col-span-1 glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
            <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Add Category</h3>
            <form action="/admin/kategori/add" method="POST" class="space-y-3">
                @csrf
                <div class="space-y-1">
                    <label for="kategori" class="text-xs font-bold text-brand-500 uppercase">Category Name</label>
                    <input type="text" name="kategori" id="kategori" required placeholder="e.g. Desserts"
                        class="w-full px-3.5 py-2 bg-brand-50/50 dark:bg-brand-900/50 border border-brand-200 dark:border-brand-800 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-accent-400/50">
                </div>
                <button type="submit" class="w-full py-2 bg-accent-500 hover:bg-accent-600 text-white font-bold text-xs rounded-xl transition shadow">
                    Create Category
                </button>
            </form>
        </div>

        <!-- Categories List -->
        <div class="md:col-span-2 glass-card p-5 rounded-2xl border border-brand-200/50 dark:border-brand-850/50 space-y-4">
            <h3 class="font-outfit font-extrabold text-sm uppercase tracking-wider">Active Categories</h3>
            <div class="overflow-x-auto rounded-xl border border-brand-200 dark:border-brand-800">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-brand-100/60 dark:bg-brand-900/60 border-b border-brand-200 text-brand-650 font-bold uppercase">
                            <th class="p-3 w-20">ID</th>
                            <th class="p-3">Category Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategori as $cat)
                            <tr class="border-b border-brand-200/40 hover:bg-brand-100/10">
                                <td class="p-3 font-mono font-bold">#{{ $cat->id_kategori }}</td>
                                <td class="p-3 font-bold">{{ $cat->kategori }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
