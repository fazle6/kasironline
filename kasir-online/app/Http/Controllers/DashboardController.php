<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            // Data untuk admin
            $totalSales     = Transaction::sum('total_amount');
            $todaySales     = Transaction::whereDate('created_at', today())->sum('total_amount');
            $totalProducts  = Product::count();
            $recentTransactions = Transaction::with('user')->latest()->take(10)->get();

            return view('admin.dashboard', compact(
                'totalSales',
                'todaySales',
                'totalProducts',
                'recentTransactions'
            ));
        }

        // Role kasir atau yang lain → langsung ke halaman POS kasir
        return view('kasir.dashboard');
    }
}