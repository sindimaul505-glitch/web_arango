<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu | Arango Heritage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,600;1,600&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --arango: #E2211C; --bg-admin: #F4F1EE; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-admin); color: #2D2D2D; }
        .font-heritage { font-family: 'Fraunces', serif; }
    </style>
</head>
<body class="antialiased p-8 md:p-12">

    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-6">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-400 hover:text-arango transition mb-2 block">
                    ← Dashboard
                </a>
                <h1 class="text-4xl font-heritage font-bold italic tracking-tighter">
                    Kelola <span class="text-arango">Menu.</span>
                </h1>
            </div>

            <a href="{{ route('product.create') }}" 
               class="bg-black text-white px-8 py-4 rounded-full text-[10px] font-black uppercase tracking-widest hover:bg-arango transition-all shadow-xl">
                + Racik Menu Baru
            </a>
        </div>

        <div class="bg-white rounded-[50px] overflow-hidden shadow-xl shadow-stone-200/50 border border-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400 border-b border-stone-50">
                            <th class="px-10 py-8">Karya Menu</th>
                            <th class="px-6 py-8 text-center">Kategori</th>
                            <th class="px-6 py-8 text-center">Harga</th>
                            <th class="px-6 py-8 text-center">Stok</th>
                            <th class="px-10 py-8 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-50">
                        @forelse ($products as $product)
                            <tr class="group hover:bg-stone-50/50 transition duration-300">
                                <td class="px-10 py-7">
                                    <div class="flex items-center gap-6">
                                        <div class="w-16 h-16 shrink-0 shadow-md rounded-[20px] overflow-hidden bg-stone-100">
                                            @if($product->image)
                                               <img 
    src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/300x200?text=No+Image' }}" 
    class="w-full h-full object-cover"
>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-heritage font-bold text-xl text-stone-800 tracking-tight">{{ $product->name }}</p>
                                            <p class="text-[10px] text-stone-300 uppercase font-black">ID: #{{ $product->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-7 text-center">
                                    <span class="bg-stone-100 px-4 py-2 rounded-full text-[9px] font-black uppercase text-stone-500 italic">
                                        {{ $product->category->category_name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-7 text-center font-heritage font-bold text-lg">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-7 text-center text-sm font-bold text-stone-400">
                                    {{ $product->stock }} <span class="text-[9px] uppercase">Porsi</span>
                                </td>
                                <td class="px-10 py-7">
                                    <div class="flex justify-end items-center gap-3">
                                        <a href="{{ route('product.edit', $product->id) }}" class="w-10 h-10 rounded-full bg-stone-50 flex items-center justify-center hover:bg-black hover:text-white transition shadow-sm">✏️</a>
                                        <form action="{{ route('product.destroy', $product->id) }}" method="POST" class="inline delete-form">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDelete(this)" class="w-10 h-10 rounded-full bg-stone-50 flex items-center justify-center hover:bg-arango hover:text-white transition shadow-sm">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-24 text-center italic text-stone-400 font-heritage">Belum ada menu yang diracik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Sajian Siap!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2500,
            customClass: { popup: 'rounded-[40px]', title: 'font-heritage' }
        });
    </script>
    @endif

    <script>
        function confirmDelete(btn) {
            Swal.fire({
                title: 'Hapus Menu?',
                text: "Menu ini akan hilang dari daftar warisan Arango.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#000',
                cancelButtonColor: '#E2211C',
                confirmButtonText: 'Hapus',
                customClass: { popup: 'rounded-[40px]' }
            }).then((result) => { if (result.isConfirmed) btn.closest('form').submit(); });
        }
    </script>
</body>
</html>