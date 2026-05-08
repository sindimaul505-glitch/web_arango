<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; 

class PageController extends Controller
{
    /**
     * Menampilkan Halaman Landing (Guest)
     */
    public function home() 
    {
        // Menggunakan get() dan take() lebih aman daripada paginate() saat debugging
        // Ambil 8 produk terbaru untuk ditampilkan di landing page
        $products = Product::latest()->take(8)->get(); 

        // Kita arahkan ke file 'landing.blade.php'
        // Ini untuk menghindari bentrok dengan 'member/home.blade.php'
        return view('landing', compact('products'));
    }

    /**
     * Menampilkan Halaman About
     */
    public function about() 
    {
        return view('about');
    }
    
    /**
     * Menampilkan Halaman Contact
     */
    public function contact() 
    {
        return view('contact');
    }
}