<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Game;
use App\Models\Transaction;
use App\Models\TransactionItem;

class TransactionController extends Controller
{
    public function pos()
    {
        $products = Product::where('stock', '>', 0)->latest()->get();
        $games = Game::where('is_active', true)->latest()->get();

        return view('kasir.pos', compact('products', 'games'));
    }

    public function cart()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('pos.index')->with('info', 'Keranjang masih kosong');
        }
        return view('kasir.cart', compact('cart'));
    }

    public function showCheckout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('pos.index')->with('error', 'Keranjang kosong!');
        }
        $total = $this->calculateTotal($cart);
        return view('kasir.checkout', compact('cart', 'total'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:product,game'
        ]);
        $cart = session('cart', []);
        $id = $request->product_id;
        $qty = $request->quantity;
        if ($request->type === 'game') {
            $game = Game::findOrFail($id);
            if (!$game->is_active) {
                return response()->json(['error' => 'Game tidak tersedia!'], 400);
            }
            if (isset($cart["game_{$id}"])) {
                return response()->json(['error' => 'Game sudah ada di keranjang!'], 400);
            }
            $cart["game_{$id}"] = [
                'name' => $game->name . ' (Game Digital)',
                'price' => $game->price,
                'quantity' => 1,
                'type' => 'game',
                'game_id' => $game->id,
                'itch_url' => $game->itch_url
            ];
        } else {
            $product = Product::findOrFail($id);
            $current = $cart[$id]['quantity'] ?? 0;
            $newQty = $current + $qty;
            if ($product->stock < $newQty) {
                return response()->json(['error' => "Stok {$product->name} tidak cukup! Tersisa {$product->stock}"], 400);
            }
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $newQty,
                'image' => $product->image,
                'type' => 'product'
            ];
        }
        session(['cart' => $cart]);
        return response()->json([
            'success' => true,
            'message' => 'Ditambahkan!',
            'total' => $this->calculateTotal($cart),
            'count' => count($cart)
        ]);
    }

    public function removeFromCart(Request $request)
    {
        $request->validate(['product_id' => 'required|string']);
        $cart = session('cart', []);
        unset($cart[$request->product_id]);
        session(['cart' => $cart]);
        return response()->json(['success' => true]);
    }

    public function clearCart()
    {
        session()->forget('cart');
        return response()->json(['success' => true]);
    }

    public function checkout(Request $request)
    {
        \Log::info('CHECKOUT MULAI - Cart: ' . json_encode(session('cart')));
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('pos.index')->with('error', 'Keranjang kosong!');
        }
        $total = $this->calculateTotal($cart);
        $paid = str_replace(',', '', $request->paid_amount ?? '0');
        $paid = (int) $paid;
        \Log::info('Total: ' . $total . ' | Paid: ' . $paid);
        if ($paid < $total) {
            \Log::warning('Uang kurang!', ['total' => $total, 'paid' => $paid]);
            return back()->with('error', 'Uang tidak cukup! Kurang Rp ' . number_format($total - $paid));
        }
        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'total_amount' => $total,
            'paid_amount' => $paid,
            'change_amount' => $paid - $total,
            'transaction_date' => now(),
        ]);
        \Log::info('Transaksi dibuat: ID ' . $transaction->id);
        foreach ($cart as $key => $item) {
            \Log::info('Processing item key: ' . $key, ['item' => $item]);
            if ($item['type'] === 'product') {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $key,
                    'game_id' => null,
                    'quantity' => $item['quantity'],
                    'price_at_sale' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                    'is_purchased' => false,
                ]);
                Product::where('id', $key)->decrement('stock', $item['quantity']);
            } else {
                if (!isset($item['game_id'])) {
                    \Log::error('GAME_ID GAK ADA DI CART! SKIP!', ['key' => $key, 'item' => $item]);
                    continue;
                }
                $saved = TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => null,
                    'game_id' => $item['game_id'],
                    'quantity' => 1,
                    'price_at_sale' => $item['price'],
                    'subtotal' => $item['price'],
                    'is_purchased' => true,
                    'notes' => "Game Digital: {$item['name']}"
                ]);
                \Log::info('GAME BERHASIL DISIMPAN KE DATABASE!', [
                    'game_id' => $item['game_id'],
                    'item_id' => $saved->id
                ]);
            }
        }
        session()->forget('cart');
        \Log::info('Checkout selesai - cart dihapus');
        return redirect()->route('transactions.receipt', $transaction->id)
                         ->with('success', 'Transaksi berhasil! Game digital bisa langsung dimainkan.');
    }

    public function receipt($id)
    {
        $transaction = Transaction::with(['items.product', 'items.game'])->findOrFail($id);
        return view('kasir.receipt', compact('transaction'));
    }

    public function history()
    {
        $transactions = Transaction::with('items')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(20);
        return view('kasir.history', compact('transactions'));
    }

    private function calculateTotal($cart)
    {
        return collect($cart)->sum(fn($i) => $i['price'] * ($i['quantity'] ?? 1));
    }
}