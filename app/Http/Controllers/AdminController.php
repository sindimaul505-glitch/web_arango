<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class AdminController extends Controller
{
    public function dashboard()
    {
        // HITUNG DATA
        $totalProduk = Product::count();
        $totalKategori = Category::count();
        $totalOrder = Order::count();
        $totalPendapatan = Order::sum('total');

        // AMBIL ORDER TERBARU
        $orders = Order::latest()->take(5)->get();

        // KIRIM KE VIEW
        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalOrder',
            'totalPendapatan',
            'orders'
        ));
    }
}