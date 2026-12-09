<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $transaction->invoice_code }} — BinsVent</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>

    @if($transaction->payment_method === 'qris' && $transaction->status === 'pending')
        <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
                data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    @endif
</head>
<body class="bg-amber-50/40 text-stone-800 antialiased min-h-screen py-8 px-4">

    <main class="max-w-lg mx-auto">
        <!-- Navigasi Atas -->
        <div class="flex items-center justify-between mb-5">
            <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-stone-600 hover:text-amber-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Riwayat
            </a>
            <span class="text-sm font-extrabold text-stone-900">Bins<span class="text-amber-600">Vent</span></span>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <!-- Kartu Struk Digital -->
        <div class="bg-white rounded-3xl shadow-md shadow-amber-900/5 border border-amber-100 overflow-hidden">
            <!-- Banner Status Atas -->
            @if($transaction->status === 'success')
                <div class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-6 py-6 text-center">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-white/20 flex items-center justify-center mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <h1 class="text-lg font-extrabold">Pembayaran Lunas</h1>
                    <p class="text-xs text-emerald-100 mt-0.5">Terima kasih sudah berlaku jujur di BinsVent!</p>
                </div>
            @elseif($transaction->status === 'cancelled' || $transaction->status === 'expired')
                <div class="bg-gradient-to-r from-red-500 to-rose-600 text-white px-6 py-6 text-center">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-white/20 flex items-center justify-center mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <h1 class="text-lg font-extrabold">Transaksi Dibatalkan</h1>
                    <p class="text-xs text-red-100 mt-0.5">Stok jajanan telah dikembalikan ke etalase.</p>
                </div>
            @else
                <div class="bg-gradient-to-r from-amber-500 to-orange-600 text-white px-6 py-6 text-center">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-white/20 flex items-center justify-center mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <h1 class="text-lg font-extrabold">Menunggu Pembayaran</h1>
                    <p class="text-xs text-amber-100 mt-0.5">Selesaikan pembayaran mandiri untuk transaksi ini.</p>
                </div>
            @endif

            <!-- Isi Struk -->
            <div class="p-6">
                <!-- Info Meta -->
                <div class="grid grid-cols-2 gap-3 text-xs pb-5 border-b border-dashed border-amber-200">
                    <div>
                        <p class="text-stone-400">Kode Invoice</p>
                        <p class="font-extrabold text-stone-900 mt-0.5">{{ $transaction->invoice_code }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-stone-400">Waktu Checkout</p>
                        <p class="font-semibold text-stone-700 mt-0.5">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-stone-400">Pembeli</p>
                        <p class="font-semibold text-stone-700 mt-0.5">{{ $transaction->user->name }} ({{ $transaction->user->nim ?? '-' }})</p>
                    </div>
                    <div class="text-right">
                        <p class="text-stone-400">Metode Bayar</p>
                        <p class="font-bold text-amber-700 uppercase mt-0.5">
                            {{ $transaction->payment_method === 'qris' ? 'QRIS Otomatis' : 'Tunai (Kotak)' }}
                        </p>
                    </div>
                </div>

                <!-- Rincian Barang -->
                <div class="py-5 border-b border-dashed border-amber-200 space-y-3">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Rincian Jajanan</p>
                    @foreach($transaction->items as $item)
                        <div class="flex justify-between items-start text-sm">
                            <div>
                                <p class="font-semibold text-stone-900">{{ $item->product->name ?? 'Produk' }}</p>
                                <p class="text-xs text-stone-400">
                                    {{ $item->quantity }} x Rp {{ number_format($item->price_at_purchase, 0, ',', '.') }}
                                </p>
                            </div>
                            <span class="font-bold text-stone-800">
                                Rp {{ number_format($item->price_at_purchase * $item->quantity, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <!-- Total -->
                <div class="flex justify-between items-center py-5">
                    <span class="font-bold text-stone-900">Total Pembayaran</span>
                    <span class="text-2xl font-extrabold text-amber-600">
                        Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                    </span>
                </div>

                <!-- Aksi Pembayaran -->
                @if($transaction->status === 'pending')
                    @if($transaction->payment_method === 'qris')
                        <div class="space-y-2.5 mb-5">
                            @if($transaction->snap_token)
                                <button id="pay-button" type="button"
                                    class="w-full py-3.5 px-4 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-600 text-white font-bold text-sm hover:from-amber-600 hover:to-orange-700 shadow-md shadow-amber-500/25 transition">
                                    Bayar QRIS Sekarang
                                </button>
                            @else
                                <div class="p-3.5 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-xs">
                                    Gagal memuat sesi Midtrans. Pastikan konfigurasi kunci API di .env benar lalu refresh halaman.
                                </div>
                            @endif

                            <form id="check-status-form" action="{{ route('transactions.check-status', $transaction) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full py-3 px-4 rounded-2xl bg-amber-100 text-amber-900 font-bold text-xs hover:bg-amber-200 transition">
                                    Sudah Scan QRIS? Cek Status Pembayaran
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed mb-5">
                            Silakan masukkan uang pas sebesar <strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong> ke dalam <strong>Kotak Kejujuran BinsVent</strong>. Status transaksimu akan diubah menjadi Lunas setelah dicek oleh Admin.
                        </div>
                    @endif
                @elseif($transaction->status === 'success')
                    <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 text-center mb-5">
                        Terverifikasi lunas pada <strong>{{ $transaction->paid_at?->format('d M Y, H:i') }} WIB</strong>
                    </div>
                @endif

                <a href="{{ route('catalog.index') }}"
                   class="block text-center w-full py-3 rounded-2xl bg-stone-900 text-white text-sm font-bold hover:bg-stone-800 transition">
                    Kembali ke Katalog
                </a>
            </div>
        </div>
    </main>

    @if($transaction->payment_method === 'qris' && $transaction->status === 'pending' && $transaction->snap_token)
        <script>
            document.getElementById('pay-button').addEventListener('click', function () {
                window.snap.pay('{{ $transaction->snap_token }}', {
                    onSuccess: function () {
                        document.getElementById('check-status-form').submit();
                    },
                    onPending: function () {
                        alert('Silakan selesaikan pembayaran QRIS terlebih dahulu.');
                    },
                    onError: function () {
                        alert('Terjadi kesalahan saat memproses pembayaran.');
                    }
                });
            });
        </script>
    @endif

</body>
</html>