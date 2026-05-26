<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Menu — Table {{ $meja->nomor_meja }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .category-pill.active {
            background-color: var(--color-accent-500);
            color: white;
        }
    </style>
</head>
<body class="font-sans antialiased bg-brand-50 text-brand-900 transition-colors duration-300 dark:bg-brand-900 dark:text-brand-100 min-h-screen pb-32">

    <!-- Header Banner -->
    <header class="sticky top-0 z-20 bg-brand-100/90 dark:bg-brand-950/90 backdrop-blur-md border-b border-brand-200/40 dark:border-brand-850/40 p-4">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-3xl">🍽️</span>
                <div>
                    <h1 class="font-outfit font-black text-base tracking-tight text-brand-900 dark:text-brand-50">Delicious Bites</h1>
                    <span class="text-[10px] font-bold px-2 py-0.5 bg-mix-500/10 text-mix-600 dark:text-mix-400 rounded-full border border-mix-300/15">
                        Table {{ $meja->nomor_meja }} (Active)
                    </span>
                </div>
            </div>
            <span class="text-xs text-brand-550 italic">Scan QR Order</span>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-6 space-y-8">
        
        <!-- Flash messages -->
        @if(session('success'))
            <div class="p-4 rounded-2xl border border-mix-200/50 bg-mix-100/40 dark:bg-mix-900/10 text-mix-700 dark:text-mix-300 flex items-center gap-2 text-sm shadow">
                <i data-lucide="check-circle" class="w-5 h-5 text-mix-600 shrink-0"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Category Filters -->
        <div class="flex gap-2 overflow-x-auto pb-2 border-b border-brand-200/30 dark:border-brand-850/30">
            <button onclick="filterCategory(0)" id="cat-pill-0" class="category-pill active shrink-0 px-4 py-1.5 text-xs font-bold rounded-full bg-brand-200/50 dark:bg-brand-800 text-brand-700 dark:text-brand-300 transition">
                All Items
            </button>
            @foreach($categories as $cat)
                <button onclick="filterCategory({{ $cat->id_kategori }})" id="cat-pill-{{ $cat->id_kategori }}" class="category-pill shrink-0 px-4 py-1.5 text-xs font-bold rounded-full bg-brand-200/50 dark:bg-brand-800 text-brand-700 dark:text-brand-300 transition">
                    {{ $cat->kategori }}
                </button>
            @endforeach
        </div>

        <!-- Menu Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($menus as $menu)
                <div class="menu-card border border-brand-200/50 dark:border-brand-850/50 rounded-2xl bg-white/40 dark:bg-brand-950/40 p-4 flex gap-4 transition hover:shadow-md" data-category="{{ $menu->id_kategori }}">
                    <div class="w-20 h-20 bg-brand-200/50 dark:bg-brand-850 rounded-xl flex items-center justify-center text-3xl shrink-0">
                        {{ $menu->id_kategori == 1 ? '🍔' : '🍹' }}
                    </div>
                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between">
                                <h3 class="font-outfit font-bold text-sm text-brand-900 dark:text-brand-50">{{ $menu->nama_menu }}</h3>
                                @if($menu->status === 'habis')
                                    <span class="text-[8px] font-bold bg-red-100 text-red-600 px-1.5 py-0.2 rounded">Out of Stock</span>
                                @endif
                            </div>
                            <span class="text-xs font-black text-accent-500 mt-1 block">Rp {{ number_format($menu->harga) }}</span>
                        </div>

                        @if($menu->status === 'tersedia')
                            <!-- Quantity selector -->
                            <div class="flex items-center justify-end gap-2 mt-2">
                                <button onclick="adjustQty({{ $menu->id_menu }}, -1, '{{ $menu->nama_menu }}', {{ $menu->harga }})" class="w-7 h-7 bg-brand-200/80 dark:bg-brand-800 rounded-lg text-xs font-bold flex items-center justify-center hover:bg-brand-200">-</button>
                                <span id="qty-val-{{ $menu->id_menu }}" class="text-xs font-bold w-6 text-center">0</span>
                                <button onclick="adjustQty({{ $menu->id_menu }}, 1, '{{ $menu->nama_menu }}', {{ $menu->harga }})" class="w-7 h-7 bg-brand-200/80 dark:bg-brand-800 rounded-lg text-xs font-bold flex items-center justify-center hover:bg-brand-200">+</button>
                            </div>
                            <!-- Note input -->
                            <div class="mt-2 hidden" id="note-container-{{ $menu->id_menu }}">
                                <input type="text" id="note-val-{{ $menu->id_menu }}" placeholder="Add special request (e.g. no spicy)" oninput="updateItemNote({{ $menu->id_menu }})"
                                    class="w-full px-2.5 py-1 bg-brand-100/50 dark:bg-brand-900/50 border border-brand-200/40 dark:border-brand-800/40 rounded-lg text-[10px] focus:outline-none">
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

    </main>

    <!-- Floating Cart Checkout Drawer -->
    <div id="cart-drawer" class="fixed bottom-0 left-0 right-0 z-30 p-4 bg-brand-100/95 dark:bg-brand-950/95 backdrop-blur-md border-t border-brand-200/60 dark:border-brand-800/60 shadow-2xl transform translate-y-full transition-transform duration-300">
        <div class="max-w-4xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="w-full sm:w-auto">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-accent-500 uppercase">Your Cart</span>
                    <span id="cart-count" class="bg-accent-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">0 items</span>
                </div>
                <div class="flex items-baseline gap-2 mt-1">
                    <span id="cart-total" class="text-lg font-black text-brand-900 dark:text-brand-50">Rp 0</span>
                    <span class="text-[9px] text-brand-400 font-semibold">(Incl. 10% tax)</span>
                </div>
            </div>
            
            <form action="/menu/{{ $meja->qrcode_token }}" method="POST" id="checkout-form" class="w-full sm:w-auto flex gap-2">
                @csrf
                <div id="hidden-cart-inputs"></div>
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-accent-500 hover:bg-accent-600 text-white font-bold text-sm rounded-xl transition shadow-lg shadow-accent-500/10">
                    Place Table Order
                </button>
            </form>
        </div>
    </div>

    <!-- Lucide CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        let cart = {};

        window.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });

        function filterCategory(catId) {
            document.querySelectorAll('.category-pill').forEach(btn => btn.classList.remove('active'));
            document.getElementById(`cat-pill-${catId}`).classList.add('active');

            document.querySelectorAll('.menu-card').forEach(card => {
                const cardCat = parseInt(card.getAttribute('data-category'));
                if (catId === 0 || cardCat === catId) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        function adjustQty(menuId, amount, name, price) {
            if (!cart[menuId]) {
                cart[menuId] = { qty: 0, name: name, price: price, note: "" };
            }

            cart[menuId].qty += amount;
            if (cart[menuId].qty <= 0) {
                delete cart[menuId];
                document.getElementById(`qty-val-${menuId}`).innerText = 0;
                document.getElementById(`note-container-${menuId}`).classList.add('hidden');
                document.getElementById(`note-val-${menuId}`).value = "";
            } else {
                document.getElementById(`qty-val-${menuId}`).innerText = cart[menuId].qty;
                document.getElementById(`note-container-${menuId}`).classList.remove('hidden');
            }

            updateCartUI();
        }

        function updateItemNote(menuId) {
            if (cart[menuId]) {
                cart[menuId].note = document.getElementById(`note-val-${menuId}`).value;
                updateCartUI();
            }
        }

        function updateCartUI() {
            let total = 0;
            let itemsCount = 0;
            let hiddenContainer = document.getElementById('hidden-cart-inputs');
            hiddenContainer.innerHTML = '';

            Object.keys(cart).forEach(id => {
                const item = cart[id];
                const sub = item.qty * item.price;
                total += sub;
                itemsCount += item.qty;

                // Create hidden inputs for form submission
                hiddenContainer.innerHTML += `
                    <input type="hidden" name="cart[${id}][qty]" value="${item.qty}">
                    <input type="hidden" name="cart[${id}][note]" value="${item.note}">
                `;
            });

            // Calculate 10% tax
            const tax = Math.round(total * 0.1);
            const grandTotal = total + tax;

            document.getElementById('cart-count').innerText = `${itemsCount} items`;
            document.getElementById('cart-total').innerText = `Rp ${grandTotal.toLocaleString()}`;

            const drawer = document.getElementById('cart-drawer');
            if (itemsCount > 0) {
                drawer.classList.remove('translate-y-full');
            } else {
                drawer.classList.add('translate-y-full');
            }
        }
    </script>
</body>
</html>
