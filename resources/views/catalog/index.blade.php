<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BinsVent — Kantin Kejujuran</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-amber-50/40 text-stone-800 antialiased min-h-screen pb-24 sm:pb-12">

    <!-- Navbar -->
    <nav class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-amber-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-2">
            <!-- Brand -->
            <a href="{{ route('catalog.index') }}" class="flex items-center gap-2 shrink-0">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 text-white flex items-center justify-center font-extrabold text-sm shadow-sm shadow-amber-500/25">
                    BV
                </div>
                <span class="text-lg font-extrabold tracking-tight text-stone-900">
                    Bins<span class="text-amber-600">Vent</span>
                </span>
            </a>

            <!-- Menu Kanan (Responsif Mobile & Desktop) -->
            <div class="flex items-center gap-1.5 sm:gap-3 text-xs sm:text-sm">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="/admin"
                           class="inline-flex items-center gap-1.5 px-2.5 sm:px-3.5 py-2 rounded-xl bg-amber-100 text-amber-900 font-bold hover:bg-amber-200 transition shrink-0">
                            <svg class="w-4 h-4 text-amber-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                            </svg>
                            <span class="sm:hidden">Admin</span>
                            <span class="hidden sm:inline">Panel Admin</span>
                        </a>
                    @endif

                    <a href="{{ route('transactions.index') }}"
                       title="Riwayat Belanja"
                       class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-2 rounded-xl text-stone-600 hover:bg-amber-50 hover:text-amber-700 font-semibold transition shrink-0">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span class="hidden sm:inline">Riwayat</span>
                    </a>

                    <a href="{{ route('cart.index') }}"
                       class="inline-flex items-center gap-1.5 px-2.5 sm:px-3.5 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 text-white font-bold hover:from-amber-600 hover:to-orange-700 shadow-sm shadow-amber-500/20 transition shrink-0">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <span class="hidden sm:inline">Keranjang</span>
                        <span class="px-1.5 py-0.5 text-[11px] rounded-lg bg-white/25 font-extrabold">
                            {{ $cartCount ?? 0 }}
                        </span>
                    </a>

                    <span class="hidden lg:inline text-xs font-semibold text-stone-500 pl-1">
                        {{ auth()->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" title="Keluar"
                                class="inline-flex items-center gap-1 px-2 sm:px-2.5 py-2 rounded-xl text-stone-400 hover:text-red-600 hover:bg-red-50 font-semibold transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span class="hidden md:inline">Keluar</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3 py-2 rounded-xl text-stone-700 hover:text-amber-700 hover:bg-amber-50 font-semibold transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 text-white font-bold hover:from-amber-600 hover:to-orange-700 shadow-sm shadow-amber-500/20 transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 pt-6 sm:pt-8">

        <!-- Banner Kantin Kejujuran -->
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-500 via-amber-500 to-orange-600 text-white p-6 sm:p-8 shadow-md shadow-amber-900/10 mb-6">
            <div class="relative z-10 max-w-2xl">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white/20 backdrop-blur-sm mb-3">
                    Kantin Kejujuran Kampus
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                    Ambil Jajananmu, Bayar Mandiri dengan Jujur
                </h1>
                <p class="text-xs sm:text-sm text-amber-50 mt-2 leading-relaxed">
                    1. Pilih jajanan di etalase &bull; 2. Masukkan ke keranjang &bull; 3. Bayar via QRIS otomatis atau uang pas di kotak kejujuran.
                </p>
            </div>
        </section>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-5 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <!-- Live Search & Filter Stok -->
        <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between mb-6">
            <div class="relative flex-1 max-w-md">
                <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input id="searchInput" type="text" placeholder="Cari nama jajanan..."
                       class="w-full pl-10 pr-4 py-2.5 text-sm rounded-2xl bg-white border border-amber-200/80 focus:border-amber-500 focus:ring-amber-500 shadow-sm">
            </div>

            <div class="flex items-center gap-2">
                <button type="button" data-filter="all"
                        class="filter-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-white shadow-sm transition">
                    Semua
                </button>
                <button type="button" data-filter="available"
                        class="filter-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-white text-stone-600 border border-amber-200/80 hover:bg-amber-50 transition">
                    Tersedia Saja
                </button>
            </div>
        </div>

        <!-- Daftar Produk -->
        @if($products->isEmpty())
            <div class="bg-white rounded-3xl border border-amber-100 p-12 text-center shadow-sm">
                <p class="text-stone-500 font-medium">Belum ada jajanan yang tersedia saat ini.</p>
            </div>
        @else
            <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-5">
                @foreach($products as $product)
                    <div class="product-card group bg-white rounded-2xl sm:rounded-3xl border border-amber-100 shadow-sm hover:shadow-md hover:border-amber-300 transition overflow-hidden flex flex-col"
                         data-name="{{ strtolower($product->name) }}"
                         data-stock="{{ $product->stock }}">

                        <!-- Foto Produk -->
                        <div class="relative aspect-square sm:aspect-[4/3] bg-amber-50 overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-amber-300 font-extrabold text-sm">
                                    BinsVent
                                </div>
                            @endif

                            <!-- Badge Stok -->
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold backdrop-blur-sm shadow-sm
                                {{ $product->stock > 3 ? 'bg-white/90 text-stone-700' : ($product->stock > 0 ? 'bg-amber-500 text-white' : 'bg-red-500 text-white') }}">
                                {{ $product->stock > 0 ? 'Stok ' . $product->stock : 'Habis' }}
                            </span>
                        </div>

                        <!-- Detail & Tombol -->
                        <div class="p-3.5 sm:p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h2 class="font-bold text-sm sm:text-base text-stone-900 line-clamp-2 leading-snug">
                                    {{ $product->name }}
                                </h2>
                                <p class="text-amber-600 font-extrabold text-sm sm:text-lg mt-1.5">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            </div>

                            <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-3.5">
                                @csrf
                                <button type="submit"
                                        @disabled($product->stock < 1)
                                        class="w-full py-2 sm:py-2.5 px-3 rounded-xl text-xs sm:text-sm font-bold transition
                                        {{ $product->stock > 0
                                            ? 'bg-amber-500 text-white hover:bg-amber-600 active:scale-[0.98] shadow-sm shadow-amber-500/20'
                                            : 'bg-stone-100 text-stone-400 cursor-not-allowed' }}">
                                    {{ $product->stock > 0 ? '+ Keranjang' : 'Stok Habis' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="emptySearch" class="hidden bg-white rounded-3xl border border-amber-100 p-10 text-center shadow-sm mt-4">
                <p class="text-stone-500 text-sm font-medium">Jajanan yang kamu cari tidak ditemukan.</p>
            </div>
        @endif
    </main>

    <!-- Bilah Keranjang Melayang Khusus Mobile -->
    @auth
        @if(($cartCount ?? 0) > 0)
            <div class="fixed bottom-4 inset-x-4 z-30 sm:hidden">
                <a href="{{ route('cart.index') }}"
                   class="flex items-center justify-between px-5 py-3.5 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-600 text-white shadow-lg shadow-amber-600/30 font-bold text-sm">
                    <span class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-lg bg-white/25 text-xs font-extrabold">{{ $cartCount }}</span>
                        item di keranjang
                    </span>
                    <span>Checkout &rarr;</span>
                </a>
            </div>
        @endif
    @endauth

    <!-- Script Live Search & Filter -->
    <script>
        const searchInput = document.getElementById('searchInput');
        const filterBtns = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.product-card');
        const emptySearch = document.getElementById('emptySearch');
        let currentFilter = 'all';

        function applyFilters() {
            const keyword = (searchInput?.value || '').toLowerCase().trim();
            let visibleCount = 0;

            cards.forEach(card => {
                const name = card.dataset.name || '';
                const stock = parseInt(card.dataset.stock || '0', 10);
                const matchesName = name.includes(keyword);
                const matchesStock = currentFilter === 'all' || stock > 0;

                if (matchesName && matchesStock) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            if (emptySearch) {
                emptySearch.classList.toggle('hidden', visibleCount > 0);
            }
        }

        searchInput?.addEventListener('input', applyFilters);

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                currentFilter = btn.dataset.filter;
                filterBtns.forEach(b => {
                    const active = b.dataset.filter === currentFilter;
                    b.className = active
                        ? 'filter-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-white shadow-sm transition'
                        : 'filter-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-white text-stone-600 border border-amber-200/80 hover:bg-amber-50 transition';
                });
                applyFilters();
            });
        });
    </script>
</body>
</html>