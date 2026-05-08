<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warisan Kategori | Arango Heritage</title>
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

    <div class="max-w-4xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-6">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-400 hover:text-arango transition mb-2 block">
                    ← Dashboard
                </a>
                <h1 class="text-4xl font-heritage font-bold italic tracking-tighter">
                    Warisan <span class="text-arango">Kategori.</span>
                </h1>
                <p class="text-stone-400 text-xs mt-1 font-medium italic">Klasifikasi sajian autentik Arango Heritage.</p>
            </div>

            <a href="{{ route('category.create') }}" 
               class="bg-black text-white px-8 py-4 rounded-full text-[10px] font-black uppercase tracking-widest hover:bg-arango transition-all shadow-xl">
                + Tambah Kategori
            </a>
        </div>

        <div class="bg-white rounded-[50px] overflow-hidden shadow-xl shadow-stone-200/50 border border-white">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400 border-b border-stone-50">
                        <th class="px-10 py-8">Nama Kategori</th>
                        <th class="px-6 py-8 text-center">Jumlah Produk</th>
                        <th class="px-10 py-8 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @forelse ($categories as $cat)
                        <tr class="group hover:bg-stone-50/50 transition duration-300">
                            <td class="px-10 py-7">
                                <p class="font-heritage font-bold text-xl text-stone-800 group-hover:text-arango transition leading-none mb-1">
                                    {{ $cat->category_name }}
                                </p>
                                <p class="text-[10px] text-stone-300 uppercase tracking-widest font-black">Ref: #CAT-{{ $cat->id }}</p>
                            </td>
                            <td class="px-6 py-7 text-center">
                                <span class="bg-stone-100 px-4 py-2 rounded-full text-[9px] font-black uppercase text-stone-500 italic">
                                    {{ $cat->products_count ?? $cat->products->count() }} Produk
                                </span>
                            </td>
                            <td class="px-10 py-7">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="{{ route('category.edit', $cat->id) }}" class="w-10 h-10 rounded-full bg-stone-50 flex items-center justify-center hover:bg-black hover:text-white transition shadow-sm">✏️</a>
                                    <form action="{{ route('category.destroy', $cat->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="button" onclick="confirmDelete(this)" class="w-10 h-10 rounded-full bg-stone-50 flex items-center justify-center hover:bg-arango hover:text-white transition shadow-sm">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-20 text-center italic text-stone-400 font-heritage">Belum ada kategori yang diciptakan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000,
            customClass: { popup: 'rounded-[40px]', title: 'font-heritage' }
        });
    </script>
    @endif

    <script>
        function confirmDelete(btn) {
            Swal.fire({
                title: 'Hapus Kategori?',
                text: "Semua produk dalam kategori ini mungkin akan terpengaruh.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#000',
                cancelButtonColor: '#E2211C',
                confirmButtonText: 'Ya, Hapus',
                customClass: { popup: 'rounded-[40px]' }
            }).then((result) => { if (result.isConfirmed) btn.closest('form').submit(); });
        }
    </script>
</body>
</html>