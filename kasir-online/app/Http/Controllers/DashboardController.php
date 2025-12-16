<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            // Data untuk admin
            $totalCategories = \App\Models\Category::count();
            $totalProducts   = Product::count();
            $lowStockProducts = Product::where('stock', '<', 5)->count();
            $recentProducts = Product::latest()->take(6)->get();
            
            // Total transaksi hari ini
            $todayTransactions = Transaction::whereDate('created_at', Carbon::today())->count();

            return view('admin.dashboard', compact(
                'totalCategories',
                'totalProducts',
                'lowStockProducts',
                'recentProducts',
                'todayTransactions'
            ));
        }

        // Role kasir atau yang lain → langsung ke halaman POS kasir
        return view('kasir.dashboard');
    }
}