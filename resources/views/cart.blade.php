<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang | Arango Heritage</title>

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

        .glass {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(10px);
            border-radius: 30px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="py-6 px-10 flex justify-between items-center bg-white/30 backdrop-blur-md sticky top-0">
    <h1 class="text-2xl font-heritage font-bold italic">
        Arango<span class="text-red-500">.</span>
    </h1>

    <div class="flex gap-6 text-xs uppercase font-bold">
        <a href="{{ route('member.home') }}">Menu</a>
        <a href="{{ route('member.history') }}">Riwayat</a>
        <a href="{{ route('cart') }}">Keranjang</a>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="bg-red-500 text-white px-4 py-2 rounded-full text-xs">
            Logout
        </button>
    </form>
</nav>

<!-- TITLE -->
<div class="px-10 py-10">
    <h2 class="text-4xl font-heritage italic font-bold">
        Keranjang<span class="text-red-500">.</span>
    </h2>
</div>

<div class="px-10 pb-16">

@if($keranjangs->count() > 0)

<div class="grid lg:grid-cols-3 gap-10">

    <!-- LIST PRODUK -->
    <div class="lg:col-span-2 space-y-6">

        @php $grandTotal = 0; @endphp

        @foreach($keranjangs as $item)
        @php
            $total = $item->product->price * $item->qty;
            $grandTotal += $total;
        @endphp

        <div class="glass p-5 flex justify-between items-center">

            <div>
                <h3 class="font-bold">{{ $item->product->name }}</h3>
                <p class="text-sm text-gray-500">
                    Rp {{ number_format($item->product->price,0,',','.') }}
                </p>
            </div>

            <!-- QTY -->
            <div class="flex items-center gap-3">
                <button onclick="updateQty({{ $item->id }}, -1)" class="px-3 py-1 bg-gray-200 rounded">-</button>
                <span id="qty-{{ $item->id }}">{{ $item->qty }}</span>
                <button onclick="updateQty({{ $item->id }}, 1)" class="px-3 py-1 bg-gray-200 rounded">+</button>
            </div>

            <div class="text-right">
                <p id="total-{{ $item->id }}" class="text-red-500 font-bold">
                    Rp {{ number_format($total,0,',','.') }}
                </p>

                <a href="{{ route('cart.remove', $item->id) }}"
                   class="text-xs text-red-400">
                    Hapus
                </a>
            </div>

        </div>
        @endforeach

    </div>

    <!-- CHECKOUT -->
    <div class="glass p-6 h-fit">

        <h2 class="text-xl font-heritage italic mb-4">
            Ringkasan<span class="text-red-500">.</span>
        </h2>

        <div class="flex justify-between mb-2 text-sm">
            <span>Total</span>
            <span id="grandTotal" class="font-bold text-red-500">
                Rp {{ number_format($grandTotal,0,',','.') }}
            </span>
        </div>

        <form action="{{ route('order.process') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf

            <input type="text" name="table_number" placeholder="Nomor Meja"
                class="w-full p-3 rounded-xl bg-stone-50 border" required>

            <select id="payment_method" name="payment_method"
                class="w-full p-3 rounded-xl bg-stone-50 border">
                <option value="cod">COD (Bayar di tempat)</option>
                <option value="transfer">Transfer Bank</option>
            </select>

            <!-- REKENING -->
            <div id="rekeningBox" class="hidden p-4 bg-red-50 rounded-xl text-sm">
                <p class="font-bold mb-1">Transfer ke:</p>
                <p>BCA - 1234567890</p>
                <p>a.n Arango Heritage</p>
            </div>

            <!-- BUKTI -->
            <div id="buktiField" class="hidden">
                <input type="file" name="bukti_pembayaran"
                    class="w-full p-3 border rounded-xl text-sm">
            </div>

            <button class="w-full bg-black text-white py-3 rounded-full hover:bg-red-500 transition">
                Checkout Sekarang
            </button>
        </form>

    </div>

</div>

@else
<div class="glass p-10 text-center">
    <p class="text-gray-400">Keranjang kosong</p>
</div>
@endif

</div>

<!-- SCRIPT -->
<script>
function formatRupiah(angka) {
    return 'Rp ' + angka.toLocaleString('id-ID');
}

function updateQty(id, change) {

    let qtyEl = document.getElementById('qty-' + id);
    let current = parseInt(qtyEl.innerText);
    let newQty = current + change;

    if (newQty < 1) return;

    fetch(`/cart/update/${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ qty: newQty })
    })
    .then(res => res.json())
    .then(data => {
        qtyEl.innerText = data.qty;
        document.getElementById('total-' + id).innerText = formatRupiah(data.total);
        document.getElementById('grandTotal').innerText = formatRupiah(data.grandTotal);
    });
}

// toggle transfer
const metode = document.getElementById('payment_method');
const bukti = document.getElementById('buktiField');
const rekening = document.getElementById('rekeningBox');

metode.addEventListener('change', function() {
    if (this.value === 'transfer') {
        bukti.classList.remove('hidden');
        rekening.classList.remove('hidden');
    } else {
        bukti.classList.add('hidden');
        rekening.classList.add('hidden');
    }
});
</script>

</body>
</html>