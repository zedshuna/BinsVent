<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Belanja — BinsVent</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-amber-50/40 text-stone-800 antialiased min-h-screen">

    <header class="sticky top-0 z-30 bg-white/85 backdrop-blur-md border-b border-amber-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-stone-600 hover:text-amber-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Katalog
            </a>
            <span class="text-base font-extrabold text-stone-900">Bins<span class="text-amber-600">Vent</span></span>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
        <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-stone-900">Riwayat Belanja</h1>
                <p class="text-xs text-stone-500 mt-1">Catatan transaksi mandiri dan bukti pembayaranmu di BinsVent.</p>
            </div>
            @if($transactions->where('status', 'pending')->count() > 0)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 text-amber-800 text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    {{ $transactions->where('status', 'pending')->count() }} Menunggu Pembayaran
                </span>
            @endif
        </div>

        @if($transactions->isEmpty())
            <div class="bg-white rounded-3xl border border-amber-100 p-12 text-center shadow-sm">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-stone-900">Belum ada riwayat transaksi</h2>
                <p class="text-sm text-stone-500 mt-1 mb-6">Semua transaksi QRIS dan tunaimu akan tersimpan rapi di sini.</p>
                <a href="{{ route('catalog.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-amber-500 text-white font-bold text-sm hover:bg-amber-600 shadow-sm shadow-amber-500/25 transition">
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($transactions as $trx)
                    <div class="bg-white rounded-2xl border {{ $trx->status === 'pending' ? 'border-amber-300 ring-1 ring-amber-200/70' : 'border-amber-100' }} p-5 shadow-sm hover:shadow-md transition">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="space-y-1.5 flex-1 min-w-[220px]">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-extrabold text-stone-900 text-sm sm:text-base">{{ $trx->invoice_code }}</span>
                                    @if($trx->status === 'success')
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700 uppercase">
                                            Lunas
                                        </span>
                                    @elseif($trx->status === 'cancelled' || $trx->status === 'expired')
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-100 text-red-700 uppercase">
                                            Dibatalkan
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 uppercase">
                                            Pending
                                        </span>
                                    @endif

                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-stone-100 text-stone-600 uppercase">
                                        {{ $trx->payment_method === 'qris' ? 'QRIS' : 'Tunai' }}
                                    </span>
                                </div>

                                <p class="text-xs text-stone-400">
                                    {{ $trx->created_at->format('d M Y, H:i') }} WIB
                                </p>

                                <p class="text-sm text-stone-700 pt-1">
                                    {{ $trx->items->map(fn ($i) => ($i->product->name ?? 'Produk') . ' (x' . $i->quantity . ')')->join(', ') }}
                                </p>
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-amber-100">
                                <p class="text-lg font-extrabold text-amber-600">
                                    Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                                </p>
                                <a href="{{ route('transactions.show', $trx) }}"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition
                                   {{ $trx->status === 'pending'
                                       ? 'bg-gradient-to-r from-amber-500 to-orange-600 text-white hover:from-amber-600 hover:to-orange-700 shadow-sm shadow-amber-500/25'
                                       : 'bg-stone-100 text-stone-700 hover:bg-stone-200' }}">
                                    {{ $trx->status === 'pending' ? 'Lanjut Bayar' : 'Lihat Struk' }}
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

</body>
</html>