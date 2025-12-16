<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function pos()
    {
        $products = Product::where('stock', '>', 0)->latest()->get();
        $games = collect([]); // Empty games collection for now
        $cart = session('cart', []);
        $cartTotal = $this->calculateTotal($cart);
        // Keep show_checkout value from session (don't reset it)
        $showCheckout = session('show_checkout', false);

        return view('kasir.pos', compact('products', 'games', 'cart', 'cartTotal', 'showCheckout'));
    }

    /**
     * Tambah atau update item di keranjang
     * Menggunakan quantity ABSOLUT
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity'   => 'required|integer|min:1',
        ]);

        $id = $request->product_id;
        $quantity = $request->quantity;

        $product = Product::findOrFail($id);

        if ($product->stock < $quantity) {
            return response()->json([
                'error' => "Stok {$product->name} tidak cukup! Tersisa {$product->stock}."
            ], 400);
        }

        $cart = session('cart', []);

        $cart[$id] = [
            'name'     => $product->name,
            'price'    => $product->price,
            'quantity' => $quantity,
            'image'    => $product->image,
        ];

        session(['cart' => $cart]);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil ditambahkan ke keranjang!',
            'total'   => $this->calculateTotal($cart),
            'count'   => count($cart)
        ]);
    }

    /**
     * Proses checkout & pembayaran
     */
    public function checkout(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('pos.index')->with('error', 'Keranjang kosong!');
        }

        $total = $this->calculateTotal($cart);
        $paid  = (int) preg_replace('/[^0-9]/', '', $request->paid_amount ?? '0');

        if ($paid < $total) {
            session(['show_checkout' => true]);
            return redirect()->route('pos.index')->with('error', 'Uang tidak cukup! Kurang Rp ' . number_format($total - $paid));
        }

        // Simpan transaksi
        $transaction = Transaction::create([
            'user_id'       => auth()->id(),
            'total_amount'  => $total,
            'paid_amount'   => $paid,
            'change_amount' => $paid - $total,
            'transaction_date' => now(),
        ]);

        // Simpan detail item + kurangi stok
        foreach ($cart as $id => $item) {
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id'     => $id,
                'quantity'       => $item['quantity'],
                'price_at_sale'  => $item['price'],
                'subtotal'       => $item['price'] * $item['quantity'],
            ]);

            Product::where('id', $id)->decrement('stock', $item['quantity']);
        }

        // Kosongkan keranjang dan reset checkout mode
        session()->forget('cart');
        session()->forget('show_checkout');

        return redirect()->route('transactions.receipt', $transaction->id)
                         ->with('success', 'Transaksi berhasil! Silakan cek dan cetak struk di bawah.');
    }

    public function cart()
    {
        $cart = session('cart', []);
        return view('kasir.cart', compact('cart'));
    }

    public function showCheckout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('pos.index')->with('error', 'Keranjang kosong!');
        }
        session(['show_checkout' => true]);
        return redirect()->route('pos.index');
    }

    public function cancelCheckout()
    {
        session(['show_checkout' => false]);
        return redirect()->route('pos.index');
    }

    public function removeFromCart(Request $request)
    {
        $request->validate(['product_id' => 'required']);

        $cart = session('cart', []);
        unset($cart[$request->product_id]);
        session(['cart' => $cart]);

        return response()->json([
            'success' => true,
            'total'   => $this->calculateTotal($cart),
            'count'   => count($cart)
        ]);
    }

    public function clearCart()
    {
        session()->forget('cart');
        session()->forget('show_checkout');
        return response()->json(['success' => true]);
    }

    public function receipt($id)
    {
        $transaction = Transaction::with('items.product')->findOrFail($id);
        return view('kasir.receipt', compact('transaction'));
    }

    // Riwayat untuk kasir biasa (hanya transaksi sendiri)
    public function history()
    {
        $transactions = Transaction::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(20);
        return view('kasir.history', compact('transactions'));
    }

    // ==== BARU: RIWAYAT KHUSUS ADMIN ====
    public function adminHistory()
    {
        $today = Carbon::today();

        $transactions = Transaction::with(['items.product', 'user'])
            ->latest()
            ->paginate(25);

        // Statistik hari ini untuk ditampilkan di atas tabel
        $totalSalesToday = Transaction::whereDate('created_at', $today)->sum('total_amount');
        $totalTransactionsToday = Transaction::whereDate('created_at', $today)->count();
        $totalChangeToday = Transaction::whereDate('created_at', $today)->sum('change_amount');

        return view('admin.history', compact(
            'transactions',
            'totalSalesToday',
            'totalTransactionsToday',
            'totalChangeToday'
        ));
    }

    // ==== BARU: LAPORAN PENJUALAN KHUSUS ADMIN ====
    public function salesReport()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // Total keseluruhan
        $totalAllTime = Transaction::sum('total_amount');

        // Hari ini
        $salesToday = Transaction::whereDate('created_at', $today)->sum('total_amount');

        // Bulan ini
        $salesThisMonth = Transaction::where('created_at', '>=', $startOfMonth)->sum('total_amount');

        // Penjualan harian (30 hari terakhir)
        $dailySales = Transaction::selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->where('created_at', '>=', Carbon::now()->subDays(29))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        // Penjualan bulanan (12 bulan terakhir)
        $monthlySales = Transaction::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total_amount) as total')
            ->where('created_at', '>=', Carbon::now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        // Produk terlaris (all time, top 10)
        $topProducts = TransactionItem::selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_sales')
            ->with('product')
            ->whereHas('product') // Filter hanya produk yang masih ada
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        return view('admin.sales-report', compact(
            'totalAllTime',
            'salesToday',
            'salesThisMonth',
            'dailySales',
            'monthlySales',
            'topProducts'
        ));
    }

    // ==== EDIT TRANSAKSI (ADMIN) ====
    public function editTransaction($id)
    {
        $transaction = Transaction::with(['items.product', 'user'])->findOrFail($id);
        $products = Product::all();
        return view('admin.edit-transaction', compact('transaction', 'products'));
    }

    public function updateTransaction(Request $request, $id)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:0',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $transaction = Transaction::with('items.product')->findOrFail($id);

        // Kembalikan stok dari transaksi lama
        foreach ($transaction->items as $oldItem) {
            if ($oldItem->product) {
                Product::where('id', $oldItem->product_id)->increment('stock', $oldItem->quantity);
            }
        }

        // Hitung total baru
        $totalAmount = 0;
        foreach ($request->items as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        $paidAmount = $request->paid_amount;
        $changeAmount = $paidAmount - $totalAmount;

        // Update transaksi
        $transaction->update([
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'change_amount' => $changeAmount,
        ]);

        // Hapus item lama
        $transaction->items()->delete();

        // Simpan item baru & kurangi stok
        foreach ($request->items as $item) {
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price_at_sale' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);

            Product::where('id', $item['product_id'])->decrement('stock', $item['quantity']);
        }

        return redirect()->route('admin.history')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    // ==== HAPUS TRANSAKSI (ADMIN) ====
    public function deleteTransaction($id)
    {
        $transaction = Transaction::with('items')->findOrFail($id);

        // Kembalikan stok semua produk
        foreach ($transaction->items as $item) {
            if ($item->product) {
                Product::where('id', $item->product_id)->increment('stock', $item->quantity);
            }
        }

        // Hapus transaksi dan item-nya
        $transaction->items()->delete();
        $transaction->delete();

        return redirect()->route('admin.history')
            ->with('success', 'Transaksi berhasil dihapus!');
    }

    private function calculateTotal($cart)
    {
        return collect($cart)->sum(fn($item) => $item['price'] * ($item['quantity'] ?? 1));
    }
}