<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Arango Heritage</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root { --arango: #E2211C; --bg-admin: #F4F1EE; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-admin);
        }

        .font-heritage {
            font-family: 'Fraunces', serif;
        }

        .sidebar-link {
            transition: all 0.3s;
            border-radius: 20px;
        }

        .sidebar-link:hover {
            background: white;
            color: var(--arango);
            transform: translateX(5px);
        }

        .sidebar-active {
            background: white;
            color: var(--arango);
            font-weight: 700;
        }

        .card-glass {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.8);
        }
    </style>
</head>

<body>

<div class="flex min-h-screen">

<!-- SIDEBAR -->
<aside class="w-72 p-6 fixed h-full border-r">
    <h1 class="text-3xl font-heritage font-bold italic mb-10">
        Arango<span class="text-red-500">.</span>
    </h1>

    <nav class="space-y-3">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-active block px-4 py-3">Dashboard</a>
        <a href="{{ route('tampilProduk') }}" class="block px-4 py-3 sidebar-link">Menu</a>
        <a href="{{ route('category.index') }}" class="block px-4 py-3 sidebar-link">Kategori</a>
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="mt-10 px-4">
        @csrf
        <button class="bg-red-500 text-white px-4 py-2 rounded-full w-full text-sm">
            Logout
        </button>
    </form>
</aside>

<!-- CONTENT -->
<main class="ml-72 p-10 w-full">

<!-- HEADER -->
<div class="mb-10">
    <h2 class="text-4xl font-heritage font-bold italic">
        Dashboard Admin
    </h2>
    <p class="text-gray-500">Kelola menu & pesanan</p>
</div>

<!-- STATS -->
<div class="grid grid-cols-3 gap-6 mb-10">

    <div class="card-glass p-6 rounded-2xl">
        <p>Total Pendapatan</p>
        <h3 class="text-2xl font-bold text-red-500">
            Rp {{ number_format($stats['total_revenue'] ?? 0,0,',','.') }}
        </h3>
    </div>

    <div class="card-glass p-6 rounded-2xl">
        <p>Pending Order</p>
        <h3 class="text-2xl font-bold">
            {{ $stats['pending_orders'] ?? 0 }}
        </h3>
    </div>

    <div class="card-glass p-6 rounded-2xl">
        <p>Total Order</p>
        <h3 class="text-2xl font-bold">
            {{ $stats['total_orders'] ?? 0 }}
        </h3>
    </div>

</div>

<!-- PRODUK -->
<div class="bg-white p-8 rounded-2xl mb-10">

<h3 class="text-xl font-bold mb-5">Produk</h3>

<table class="w-full">
    <thead>
        <tr class="border-b text-left">
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $product)
        <tr class="border-b">
            <td>{{ $product->name }}</td>
            <td>Rp {{ number_format($product->price,0,',','.') }}</td>
            <td>{{ $product->stock }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</div>

<!-- ORDER -->
<div class="bg-white p-8 rounded-2xl">

<h3 class="text-xl font-bold mb-5">Pesanan Masuk</h3>

<table class="w-full">
<thead>
<tr class="border-b text-left">
    <th>Pelanggan</th>
    <th>Total</th>
    <th>Metode</th>
    <th>Bukti</th>
    <th>Status</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody id="orderTable">
@foreach($orders as $order)
<tr class="border-b">

    <td>{{ $order->user->name ?? '-' }}</td>

    <td>Rp {{ number_format($order->total_price,0,',','.') }}</td>

    <td>{{ $order->payment_method }}</td>

    <td>
        @if($order->bukti_pembayaran)
            <img 
                src="{{ asset('bukti/'.$order->bukti_pembayaran) }}"
                onclick="previewImage(this.src)"
                class="w-12 h-12 object-cover rounded cursor-pointer"
            >
        @else
            -
        @endif
    </td>

    <td>
        @if($order->status == 'pending')
            <span class="text-yellow-500">Pending</span>
        @else
            <span class="text-green-500">Success</span>
        @endif
    </td>

    <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>

    <td>
        @if($order->status == 'pending')
        <form action="{{ route('admin.orders.confirm', $order->id) }}" method="POST">
            @csrf
            <button class="bg-black text-white px-3 py-1 rounded">
                Confirm
            </button>
        </form>
        @else
            ✓
        @endif
    </td>

</tr>
@endforeach
</tbody>

</table>

</div>

</main>
</div>

<!-- SCRIPT -->
<script>
function previewImage(src) {
    Swal.fire({
        imageUrl: src,
        showConfirmButton: false
    });
}

// 🔥 NOTIF + AUTO REFRESH TANPA UBAH TAMPILAN
let lastCount = {{ count($orders) }};

setInterval(() => {
    fetch(window.location.href)
        .then(res => res.text())
        .then(data => {

            let newCount = (data.match(/Pending/g) || []).length;

            if(newCount > lastCount){

                // 🔊 SOUND
                let audio = new Audio("https://www.soundjay.com/buttons/sounds/button-3.mp3");
                audio.play();

                // 🔥 POPUP
                Swal.fire({
                    icon: 'info',
                    title: 'Pesanan Baru!',
                    timer: 2000,
                    showConfirmButton:false
                });

                setTimeout(() => location.reload(), 1500);
            }
        });
}, 5000);
</script>

</body>
</html>