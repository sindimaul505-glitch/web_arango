<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cipta Kategori | Arango Heritage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,600;1,600&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --arango: #E2211C; --bg-admin: #F4F1EE; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-admin); }
        .font-heritage { font-family: 'Fraunces', serif; }
    </style>
</head>
<body class="p-6 md:p-12 antialiased">
    <div class="max-w-2xl mx-auto">
        <div class="mb-10 text-center">
            <a href="{{ route('category.index') }}" class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-400 hover:text-arango transition mb-4 block">← Batal & Kembali</a>
            <h1 class="text-4xl font-heritage font-bold italic">Cipta <span class="text-arango">Kategori Baru.</span></h1>
        </div>

        <div class="bg-white rounded-[50px] p-10 shadow-xl border border-white">
            <form action="{{ route('category.store') }}" method="POST" class="space-y-8">
                @csrf
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 mb-3 block ml-2">Nama Kategori</label>
                    <input type="text" name="category_name" class="w-full px-6 py-5 bg-stone-50 border border-stone-200 rounded-[25px] outline-none focus:ring-2 focus:ring-red-500 transition text-lg font-heritage" placeholder="Contoh: Coffee, Pastry, Signature..." required>
                    @error('category_name')
                        <p class="text-arango text-[10px] mt-2 ml-2 font-bold uppercase">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-black text-white py-5 rounded-full font-black text-[11px] uppercase tracking-[0.3em] hover:bg-arango hover:scale-[1.02] transition-all shadow-xl">
                    Simpan Kategori
                </button>
            </form>
        </div>
    </div>
</body>
</html>