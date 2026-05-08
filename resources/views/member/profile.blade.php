<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Arango Heritage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@1,600;1,700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root { --arango: #E2211C; --bg-heritage: #F4F1EE; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-heritage); color: #292524; }
        .font-heritage { font-family: 'Fraunces', serif; }
        .glass-card { 
            background: rgba(255, 255, 255, 0.8); 
            backdrop-filter: blur(10px); 
            border: 1px solid white;
            border-radius: 40px;
        }
    </style>
</head>
<body class="antialiased">

    <nav class="py-6 px-10 flex justify-between items-center bg-white/30 backdrop-blur-md sticky top-0 z-50">
        <a href="{{ route('menu') }}" class="text-2xl font-heritage font-bold italic">Arango<span class="text-arango">.</span></a>
        <div class="flex gap-6 items-center">
            <a href="{{ route('menu') }}" class="text-[10px] font-bold uppercase tracking-widest text-stone-500 hover:text-black transition">Menu</a>
            <a href="{{ route('member.history') }}" class="text-[10px] font-bold uppercase tracking-widest text-stone-500 hover:text-black transition">Riwayat</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-[10px] font-bold uppercase tracking-widest text-arango hover:text-black transition">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-10 max-w-4xl">
        <div class="mb-12 text-center">
            <h2 class="text-5xl font-heritage font-bold italic mb-2">Profil <span class="text-arango">Member.</span></h2>
            <p class="text-stone-500 italic text-sm">Informasi akun Anda di Arango Heritage Room.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="md:col-span-1">
                <div class="glass-card p-8 flex flex-col items-center shadow-sm">
                    <div class="w-32 h-32 bg-stone-200 rounded-full mb-6 flex items-center justify-center overflow-hidden border-4 border-white shadow-inner">
                        <span class="text-4xl font-heritage font-bold text-stone-400">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </span>
                    </div>
                    <h3 class="font-heritage font-bold text-xl text-center">{{ Auth::user()->name }}</h3>
                    <p class="text-stone-400 text-[10px] font-bold uppercase tracking-[0.2em] mt-2">Member Arango</p>
                </div>
            </div>

            <div class="md:col-span-2 space-y-6">
                <div class="glass-card p-10 shadow-sm">
                    <div class="space-y-8">
                        <div>
                            <label class="text-[10px] font-bold uppercase text-stone-400 block mb-2 tracking-[0.2em]">Nama Lengkap</label>
                            <p class="font-heritage font-bold text-2xl text-stone-800">{{ Auth::user()->name }}</p>
                        </div>

                        <div>
                            <label class="text-[10px] font-bold uppercase text-stone-400 block mb-2 tracking-[0.2em]">Alamat Email</label>
                            <p class="font-bold text-stone-700">{{ Auth::user()->email }}</p>
                        </div>

                        <div class="pt-6 border-t border-stone-100 flex gap-4">
                            <a href="{{ route('member.history') }}" class="flex-1 bg-white border border-stone-200 text-center py-4 rounded-full text-[10px] font-bold uppercase tracking-widest hover:bg-stone-50 transition">
                                Lihat Riwayat
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-stone-900 text-white py-4 rounded-full text-[10px] font-bold uppercase tracking-widest hover:bg-arango transition shadow-xl shadow-red-100">
                                    Logout Akun
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="p-6 text-center italic text-stone-400 text-xs">
                    "Signature of Cirebon Heritage Room"
                </div>
            </div>
        </div>
    </div>

    <footer class="py-12 text-center text-stone-400">
        <p class="text-[9px] font-bold uppercase tracking-[0.4em]">&copy; 2026 Arango Heritage</p>
    </footer>

</body>
</html>