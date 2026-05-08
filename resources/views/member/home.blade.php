<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arango Heritage | Menu</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@1,600;1,700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root { --arango: #E2211C; --bg: #F4F1EE; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: #292524;
        }

        .font-heritage {
            font-family: 'Fraunces', serif;
        }

        .card {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-8px);
            background: white;
            box-shadow: 0 20px 30px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="py-6 px-10 flex justify-between items-center bg-white/30 backdrop-blur-md sticky top-0 z-50">
    <h1 class="text-2xl font-heritage font-bold italic">
        Arango<span class="text-red-500">.</span>
    </h1>

    <div class="flex gap-6 items-center text-xs uppercase font-bold tracking-widest">
        <a href="{{ route('member.home') }}">Menu</a>
        <a href="{{ route('member.history') }}">Riwayat</a>
        <a href="{{ route('cart') }}">Keranjang</a>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="bg-red-500 text-white px-5 py-2 rounded-full text-xs">
            Logout
        </button>
    </form>
</nav>

<!-- HERO -->
<section class="px-10 py-12">
    <h2 class="text-5xl font-heritage italic font-bold mb-3">
        Menu Pilihan<span class="text-red-500">.</span>
    </h2>

    <p class="text-gray-500 italic">
        Selamat datang, {{ Auth::user()->name }} — pilih menu terbaik hari ini.
    </p>
</section>

<!-- NOTIF -->
<div class="px-10">
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-5 text-center">
            {{ session('success') }}
        </div>
    @endif
</div>

<!-- PRODUK -->
<div class="px-10 pb-16 grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">

    @forelse($products as $product)
    <div class="card p-4">

        <!-- IMAGE FIX -->
        <img 
    src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/300x200?text=No+Image' }}"
    class="w-full h-44 object-cover rounded-xl mb-3"
>

        <h3 class="font-bold text-lg">{{ $product->name }}</h3>

        <p class="text-sm text-gray-500 line-clamp-2">
            {{ $product->description }}
        </p>

        <p class="text-red-500 font-bold mt-2">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </p>

        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-4">
            @csrf
            <button class="bg-black text-white px-4 py-2 rounded w-full hover:bg-red-500 transition">
                Tambah ke Keranjang
            </button>
        </form>

    </div>
    @empty
        <p class="text-gray-500">Produk belum tersedia</p>
    @endforelse

</div>

</body>
</html>