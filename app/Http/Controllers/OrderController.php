<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keranjang;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    // 🏠 MENU MEMBER
    public function index()
    {
        $products = Product::all();
        return view('member.home', compact('products'));
    }

    // 🧾 PROCESS CHECKOUT
    public function process(Request $request)
    {
        $request->validate([
            'table_number' => 'required',
            'payment_method' => 'required',
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $user = Auth::user();

        $items = Keranjang::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Keranjang kosong!');
        }

        DB::beginTransaction();

        try {
            $total = 0;

            foreach ($items as $item) {
                if (!$item->product) continue;

                if ($item->product->stock < $item->qty) {
                    return back()->with('error', 'Stok tidak cukup untuk ' . $item->product->name);
                }

                $total += $item->product->price * $item->qty;
            }

            // 🔥 UPLOAD BUKTI
            $buktiPath = null;

            if ($request->payment_method == 'transfer') {
                if (!$request->hasFile('bukti_pembayaran')) {
                    return back()->with('error', 'Bukti transfer wajib diupload!');
                }

                $file = $request->file('bukti_pembayaran');
                $namaFile = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('bukti'), $namaFile);

                $buktiPath = $namaFile;
            }

            // 💾 SIMPAN ORDER
            $order = Order::create([
                'user_id'        => $user->id,
                'customer_name'  => $user->name,
                'table_number'   => $request->table_number,
                'payment_method' => $request->payment_method,
                'total_price'    => $total,
                'bukti_pembayaran' => $buktiPath,
                'status'         => 'pending'
            ]);

            // 💾 DETAIL ORDER
            foreach ($items as $item) {
                if (!$item->product) continue;

                OrderDetail::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'qty'        => $item->qty,
                    'price'      => $item->product->price,
                    'subtotal'   => $item->product->price * $item->qty
                ]);

                Product::where('id', $item->product_id)
                    ->decrement('stock', $item->qty);
            }

            // 🗑️ HAPUS CART
            Keranjang::where('user_id', $user->id)->delete();

            DB::commit();

            return redirect()->route('order.success');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    // 📜 HISTORY
    public function history()
    {
        $orders = Order::with('details.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('member.history', compact('orders'));
    }

    // 🔥 DOWNLOAD INVOICE PDF
    public function invoice($id)
    {
        $order = Order::with('details.product')->findOrFail($id);

        $pdf = Pdf::loadView('member.invoice', compact('order'));

        return $pdf->download('invoice-'.$order->id.'.pdf');
    }

    // 🔥 ADMIN KONFIRMASI
    public function confirmOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'success';
        $order->save();

        return back()->with('success', 'Pesanan dikonfirmasi!');
    }
}