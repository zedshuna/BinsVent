<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja — BinsVent</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-amber-50/40 text-stone-800 antialiased min-h-screen">

    <!-- Header Sederhana -->
    <header class="sticky top-0 z-30 bg-white/85 backdrop-blur-md border-b border-amber-100">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-stone-600 hover:text-amber-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Katalog
            </a>
            <span class="text-base font-extrabold text-stone-900">Bins<span class="text-amber-600">Vent</span></span>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold text-stone-900">Keranjang Belanja</h1>
            <p class="text-xs text-stone-500 mt-1">Pastikan jumlah jajanan sesuai dengan yang kamu ambil di rak kantin.</p>
        </div>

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

        @if($cartItems->isEmpty())
            <div class="bg-white rounded-3xl border border-amber-100 p-12 text-center shadow-sm">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-stone-900">Keranjangmu masih kosong</h2>
                <p class="text-sm text-stone-500 mt-1 mb-6">Yuk pilih jajanan favoritmu dulu di etalase BinsVent.</p>
                <a href="{{ route('catalog.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-amber-500 text-white font-bold text-sm hover:bg-amber-600 shadow-sm shadow-amber-500/25 transition">
                    Lihat Katalog Jajanan
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Kolom Kiri: Daftar Item -->
                <div class="lg:col-span-7 space-y-3.5">
                    @foreach($cartItems as $item)
                        <div class="bg-white rounded-2xl border border-amber-100 p-4 shadow-sm flex items-center gap-4">
                            <!-- Thumbnail Produk -->
                            <div class="w-20 h-20 rounded-xl bg-amber-50 overflow-hidden shrink-0">
                                @if($item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-amber-300 text-xs font-bold">BinsVent</div>
                                @endif
                            </div>

                            <!-- Info & Kontrol Qty -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <h3 class="font-bold text-stone-900 truncate">{{ $item->product->name }}</h3>
                                        <p class="text-xs text-stone-500 mt-0.5">
                                            Rp {{ number_format($item->product->price, 0, ',', '.') }} / pcs
                                        </p>
                                    </div>
                                    <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus item" class="p-1.5 rounded-lg text-stone-400 hover:text-red-600 hover:bg-red-50 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>

                                <div class="mt-3 flex items-center justify-between">
                                    <!-- Stepper - / + -->
                                    <div class="inline-flex items-center rounded-xl border border-amber-200 bg-amber-50/40 p-0.5">
                                        @if($item->quantity > 1)
                                            <form action="{{ route('cart.update', $item) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                                <button type="submit" class="w-7 h-7 rounded-lg flex items-center justify-center text-stone-700 hover:bg-white font-bold transition">&minus;</button>
                                            </form>
                                        @else
                                            <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-7 h-7 rounded-lg flex items-center justify-center text-red-500 hover:bg-white font-bold transition">&minus;</button>
                                            </form>
                                        @endif

                                        <span class="w-8 text-center text-sm font-bold text-stone-900">{{ $item->quantity }}</span>

                                        <form action="{{ route('cart.update', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                            <button type="submit" @disabled($item->quantity >= $item->product->stock)
                                                class="w-7 h-7 rounded-lg flex items-center justify-center font-bold transition
                                                {{ $item->quantity >= $item->product->stock ? 'text-stone-300 cursor-not-allowed' : 'text-stone-700 hover:bg-white' }}">+</button>
                                        </form>
                                    </div>

                                    <p class="font-extrabold text-amber-700 text-sm sm:text-base">
                                        Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Kolom Kanan: Ringkasan & Metode Bayar -->
                <div class="lg:col-span-5 lg:sticky lg:top-24">
                    <form action="{{ route('checkout') }}" method="POST" class="bg-white rounded-3xl border border-amber-100 p-6 shadow-sm">
                        @csrf
                        <h2 class="text-base font-bold text-stone-900 mb-4">Ringkasan Pembayaran</h2>

                        <div class="space-y-2 text-sm text-stone-600 pb-4 border-b border-amber-100">
                            <div class="flex justify-between">
                                <span>Total Item</span>
                                <span class="font-semibold text-stone-900">{{ $cartItems->sum('quantity') }} pcs</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pembeli</span>
                                <span class="font-semibold text-stone-900">{{ Auth::user()->name }}</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center py-4">
                            <span class="font-bold text-stone-900">Total Bayar</span>
                            <span class="text-2xl font-extrabold text-amber-600">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="mb-6">
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-500 mb-2.5">
                                Metode Pembayaran
                            </label>
                            <div class="space-y-2.5">
                                <label class="relative flex items-start gap-3 p-3.5 rounded-2xl border-2 border-amber-200 bg-amber-50/40 cursor-pointer has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50 transition">
                                    <input type="radio" name="payment_method" value="qris" checked class="mt-0.5 text-amber-600 focus:ring-amber-500">
                                    <div>
                                        <span class="block text-sm font-bold text-stone-900">QRIS Otomatis</span>
                                        <span class="block text-xs text-stone-500">Scan via e-wallet / mobile banking, langsung lunas.</span>
                                    </div>
                                </label>

                                <label class="relative flex items-start gap-3 p-3.5 rounded-2xl border-2 border-stone-200 cursor-pointer has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50 transition">
                                    <input type="radio" name="payment_method" value="cash" class="mt-0.5 text-amber-600 focus:ring-amber-500">
                                    <div>
                                        <span class="block text-sm font-bold text-stone-900">Tunai (Kotak Kejujuran)</span>
                                        <span class="block text-xs text-stone-500">Masukkan uang pas ke kotak uang kantin.</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 px-4 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-600 text-white font-bold text-sm hover:from-amber-600 hover:to-orange-700 shadow-md shadow-amber-500/25 active:scale-[0.99] transition">
                            Checkout & Ambil Jajanan
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </main>

</body>
</html>