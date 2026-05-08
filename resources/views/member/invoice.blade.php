<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; }
    </style>
</head>
<body>

<h2>Struk Pembelian</h2>

<p>Nama: {{ $order->customer_name }}</p>
<p>Meja: {{ $order->table_number }}</p>

<hr>

<table width="100%">
<tr>
    <th>Menu</th>
    <th>Qty</th>
    <th>Harga</th>
</tr>

@foreach($order->details as $d)
<tr>
    <td>{{ $d->product->name }}</td>
    <td>{{ $d->qty }}</td>
    <td>{{ $d->subtotal }}</td>
</tr>
@endforeach

</table>

<hr>

<h3>Total: Rp {{ number_format($order->total_price,0,',','.') }}</h3>

</body>
</html>