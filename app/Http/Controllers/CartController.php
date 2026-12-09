<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItems->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        if (! $product->is_active || $product->stock < 1) {
            return back()->with('error', 'Maaf, stok jajanan ini sedang habis.');
        }

        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $newQty = $cartItem ? $cartItem->quantity + 1 : 1;

        if ($newQty > $product->stock) {
            return back()->with('error', 'Jumlah di keranjang melebihi stok tersedia (' . $product->stock . ').');
        }

        if ($cartItem) {
            $cartItem->update(['quantity' => $newQty]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        return back()->with('success', $product->name . ' masuk ke keranjang!');
    }

    public function update(Request $request, Cart $cart)
    {
        abort_if($cart->user_id !== Auth::id(), 403);

        $request->validate(['quantity' => ['required', 'integer', 'min:1']]);

        if ($request->quantity > $cart->product->stock) {
            return back()->with('error', 'Stok ' . $cart->product->name . ' hanya tersisa ' . $cart->product->stock . '.');
        }

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function destroy(Cart $cart)
    {
        abort_if($cart->user_id !== Auth::id(), 403);

        $cart->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'payment_method' => ['required', 'in:qris,cash'],
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('catalog.index')->with('error', 'Keranjangmu masih kosong.');
        }

        try {
            $transaction = DB::transaction(function () use ($cartItems, $request) {
                $totalAmount = 0;

                foreach ($cartItems as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);

                    if (! $product || $product->stock < $item->quantity) {
                        throw new \Exception('Stok ' . ($product->name ?? 'produk') . ' tidak mencukupi.');
                    }

                    $totalAmount += $product->price * $item->quantity;
                }

                $transaction = Transaction::create([
                    'invoice_code' => 'BV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                    'user_id' => Auth::id(),
                    'total_amount' => $totalAmount,
                    'payment_method' => $request->payment_method,
                    'status' => 'pending',
                ]);

                foreach ($cartItems as $item) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price_at_purchase' => $item->product->price,
                    ]);

                    Product::where('id', $item->product_id)->decrement('stock', $item->quantity);
                }

                Cart::where('user_id', Auth::id())->delete();

                return $transaction;
            });

            return redirect()->route('transactions.show', $transaction)
                ->with('success', 'Checkout berhasil! Silakan selesaikan pembayaran.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function myTransactions()
    {
        $transactions = Transaction::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    public function showTransaction(Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);

        $transaction->load('items.product', 'user');

        // Jika metode QRIS, masih pending, dan belum punya snap_token -> minta ke Midtrans
        if ($transaction->payment_method === 'qris' && $transaction->status === 'pending' && empty($transaction->snap_token)) {
            $baseUrl = config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/v1/transactions'
                : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

            $response = Http::withoutVerifying()
                ->withBasicAuth(config('services.midtrans.server_key'), '')
                ->post($baseUrl, [
                    'transaction_details' => [
                        'order_id' => $transaction->invoice_code,
                        'gross_amount' => (int) $transaction->total_amount,
                    ],
                    'customer_details' => [
                        'first_name' => $transaction->user->name,
                        'email' => $transaction->user->email,
                    ],
                ]);

            if ($response->successful() && isset($response['token'])) {
                $transaction->update(['snap_token' => $response['token']]);
            }
        }

        return view('transactions.show', compact('transaction'));
    }

    public function checkStatus(Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);

        $baseUrl = config('services.midtrans.is_production')
            ? "https://api.midtrans.com/v2/{$transaction->invoice_code}/status"
            : "https://api.sandbox.midtrans.com/v2/{$transaction->invoice_code}/status";

        $response = Http::withoutVerifying()
            ->withBasicAuth(config('services.midtrans.server_key'), '')
            ->get($baseUrl);

        if ($response->successful()) {
            $status = $response['transaction_status'] ?? null;

            if (in_array($status, ['settlement', 'capture'])) {
                $transaction->update([
                    'status' => 'success',
                    'paid_at' => now(),
                ]);

                return back()->with('success', 'Pembayaran berhasil dikonfirmasi! Terima kasih sudah jujur di BinsVent.');
            }

            if (in_array($status, ['cancel', 'deny', 'expire'])) {
                $transaction->update(['status' => 'cancelled']);

                return back()->with('error', 'Pembayaran dibatalkan atau kedaluwarsa.');
            }
        }

        return back()->with('error', 'Pembayaran belum diterima oleh Midtrans. Silakan selesaikan scan QRIS terlebih dahulu.');
    }

    public function webhook(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        $hashed = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transaction = Transaction::where('invoice_code', $request->order_id)->first();
        if (! $transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        if (in_array($request->transaction_status, ['settlement', 'capture'])) {
            $transaction->update(['status' => 'success', 'paid_at' => now()]);
        } elseif (in_array($request->transaction_status, ['cancel', 'deny', 'expire'])) {
            $transaction->update(['status' => 'cancelled']);
        }

        return response()->json(['message' => 'OK']);
    }
}