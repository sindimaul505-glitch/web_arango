<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu | Arango Heritage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,600;1,600&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --arango: #E2211C; --bg-admin: #F4F1EE; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-admin); color: #2D2D2D; }
        .font-heritage { font-family: 'Fraunces', serif; }
    </style>
</head>
<body class="antialiased p-6 md:p-12">
    <div class="max-w-3xl mx-auto">
        <div class="mb-12 text-center">
            <a href="{{ route('tampilProduk') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-400 hover:text-arango transition mb-4 block">← Batal & Kembali</a>
            <h1 class="text-4xl font-heritage font-bold italic tracking-tighter">Ubah <span class="text-arango">Resep Menu.</span></h1>
            <p class="text-stone-400 text-[10px] uppercase tracking-widest mt-2 font-bold italic">Editing: {{ $product->name }}</p>
        </div>

        <div class="bg-white rounded-[50px] p-8 md:p-12 shadow-xl shadow-stone-200/50 border border-white">
            <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Nama Menu</label>
                        <input type="text" name="name" value="{{ $product->name }}" class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-[20px] outline-none focus:ring-2 focus:ring-red-500 transition" required>
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ $product->price }}" class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-[20px] outline-none focus:ring-2 focus:ring-red-500 transition" required>
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Stok</label>
                        <input type="number" name="stock" value="{{ $product->stock }}" class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-[20px] outline-none focus:ring-2 focus:ring-red-500 transition" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Kategori Menu</label>
                        <select name="category_id" class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-[20px] outline-none focus:ring-2 focus:ring-red-500 transition appearance-none" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Foto Saat Ini</label>
                        <div class="flex items-center gap-6 p-4 bg-stone-50 rounded-[25px] border border-stone-100">
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-24 h-24 object-cover rounded-[20px] shadow-md">
                            <div class="flex-1">
                                <p class="text-[10px] text-stone-400 font-bold uppercase tracking-tight mb-2">Ganti Gambar Baru?</p>
                                <input type="file" name="image" class="text-xs text-stone-500">
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Deskripsi</label>
                        <textarea name="description" rows="4" class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-[20px] outline-none focus:ring-2 focus:ring-red-500 transition">{{ $product->description }}</textarea>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-black text-white py-5 rounded-full font-black text-[11px] uppercase tracking-[0.3em] hover:bg-arango hover:scale-[1.02] active:scale-95 transition-all shadow-xl shadow-red-900/10">
                        Simpan Perubahan Menu
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>