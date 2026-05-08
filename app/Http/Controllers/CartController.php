<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keranjang;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // 🛒 Tampilkan keranjang
    public function index()
    {
        $keranjangs = Keranjang::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('cart', compact('keranjangs'));
    }

    // ➕ Tambah ke keranjang
   public function add($id)
{
    $user_id = Auth::id();

    $item = Keranjang::where('user_id', $user_id)
        ->where('product_id', $id)
        ->first();

    if ($item) {
        $item->qty += 1;
        $item->save();
    } else {
        Keranjang::create([
            'user_id' => $user_id,
            'product_id' => $id,
            'qty' => 1
        ]);
    }

    return redirect()->back()->with('success', 'Produk masuk keranjang!');
}

    // ❌ Hapus item
    public function remove($id)
    {
        Keranjang::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Item dihapus');
    }
    public function updateQty(Request $request, $id)
{
    $item = Keranjang::where('id', $id)
        ->where('user_id', Auth::id())
        ->with('product')
        ->firstOrFail();

    $qty = $request->qty;

    if ($qty < 1) {
        $qty = 1;
    }

    $item->qty = $qty;
    $item->save();

    $total = $item->product->price * $item->qty;

    // hitung grand total
    $grandTotal = Keranjang::where('user_id', Auth::id())
        ->with('product')
        ->get()
        ->sum(function($i){
            return $i->product->price * $i->qty;
        });

    return response()->json([
        'qty' => $item->qty,
        'total' => $total,
        'grandTotal' => $grandTotal
    ]);
}
}