<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Racik Menu Baru | Arango Heritage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,600;1,600&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --arango: #E2211C; --bg-admin: #F4F1EE; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-admin); }
        .font-heritage { font-family: 'Fraunces', serif; }
    </style>
</head>
<body class="p-6 md:p-12 antialiased">
    <div class="max-w-3xl mx-auto">
        <div class="mb-10 text-center">
            <a href="{{ route('tampilProduk') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-400 hover:text-arango transition mb-4 block">← Batal & Kembali</a>
            <h1 class="text-4xl font-heritage font-bold italic">Racik <span class="text-arango">Menu Baru.</span></h1>
        </div>

        <div class="bg-white rounded-[50px] p-8 md:p-12 shadow-xl border border-white">
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Nama Menu</label>
                        <input type="text" name="name" class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-[20px] outline-none focus:ring-2 focus:ring-red-500 transition" placeholder="Kopi Arango..." required>
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Harga (Rp)</label>
                        <input type="number" name="price" class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-[20px] outline-none focus:ring-2 focus:ring-red-500 transition" required>
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Stok</label>
                        <input type="number" name="stock" class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-[20px] outline-none focus:ring-2 focus:ring-red-500 transition" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Kategori</label>
                        <select name="category_id" class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-[20px] outline-none focus:ring-2 focus:ring-red-500 transition appearance-none" required>
                            <option value="">Pilih Kategori...</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Visual (Foto)</label>
                        <input type="file" name="image" class="w-full px-5 py-4 bg-stone-50 border-2 border-dashed border-stone-200 rounded-[20px] text-xs text-stone-400">
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Deskripsi Rasa</label>
                        <textarea name="description" rows="4" class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-[20px] outline-none focus:ring-2 focus:ring-red-500 transition"></textarea>
                    </div>
                </div>

                <button type="submit" class="w-full bg-black text-white py-5 rounded-full font-black text-[11px] uppercase tracking-[0.3em] hover:bg-arango hover:scale-[1.02] transition-all shadow-xl">
                    Sajikan Menu Ke Daftar
                </button>
            </form>
        </div>
    </div>

    @if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Racikan Gagal',
            html: '<div class="text-left">@foreach($errors->all() as $error)• {{ $error }}<br>@endforeach</div>',
            confirmButtonColor: '#E2211C',
            customClass: { popup: 'rounded-[40px]' }
        });
    </script>
    @endif
</body>
</html>