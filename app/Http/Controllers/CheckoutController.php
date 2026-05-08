<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart');

        if (!$cart) {
            return back()->with('error', 'Keranjang kosong');
        }

        return view('checkout', compact('cart'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'table_number' => 'required',
            'payment_method' => 'required',
            'bukti_pembayaran' => 'required_if:payment_method,transfer|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $cart = session('cart');
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        // upload bukti
        $bukti = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $bukti = $request->file('bukti_pembayaran')->store('bukti', 'public');
        }

        // simpan order
        $order = Order::create([
            'user_id' => auth()->id(),
            'customer_name' => auth()->user()->name,
            'table_number' => $request->table_number,
            'note' => $request->note,
            'payment_method' => $request->payment_method,
            'total' => $total,
            'bukti_pembayaran' => $bukti
        ]);

        // simpan detail
        foreach ($cart as $id => $item) {
            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'qty' => $item['qty'],
                'price' => $item['price'],
                'subtotal' => $item['price'] * $item['qty']
            ]);
        }

        session()->forget('cart');

        return redirect()->route('menu')->with('success', 'Order berhasil!');
    }
}