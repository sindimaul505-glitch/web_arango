<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { background:#F4F1EE; font-family:sans-serif; }
        .card { background:white; padding:20px; border-radius:20px; }
    </style>
</head>

<body>

<div class="max-w-4xl mx-auto p-10">

<h2 class="text-3xl mb-8">Riwayat Pesanan</h2>

@forelse($orders as $order)

<div class="card mb-5">

<p><b>ID:</b> {{ $order->id }}</p>
<p><b>Meja:</b> {{ $order->table_number }}</p>
<p><b>Nama:</b> {{ $order->customer_name }}</p>

<p><b>Status:</b>
@if($order->status == 'pending')
<span class="text-yellow-500">Pending</span>
@else
<span class="text-green-500">Success</span>
@endif
</p>

<p><b>Total:</b> Rp {{ number_format($order->total_price,0,',','.') }}</p>

<div class="mt-4 flex gap-3">

<!-- 🔥 DOWNLOAD -->
<a href="{{ route('order.invoice', $order->id) }}"
   class="bg-black text-white px-3 py-2 rounded text-sm">
   Download Struk
</a>

</div>

</div>

@empty
<p>Tidak ada pesanan</p>
@endforelse

</div>

</body>
</html>