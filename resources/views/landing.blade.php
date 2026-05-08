<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arango</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-red: #E2211C; 
            --soft-bg: #F4F1EE;
        }
        .font-heritage { font-family: 'Fraunces', serif; }
        body { font-family: 'Inter', sans-serif; background-color: var(--soft-bg); }
        .red-arango { color: var(--primary-red); }
        .bg-arango { background-color: var(--primary-red); }
        .menu-card img { transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1); }
        .menu-card:hover img { transform: scale(1.1); }
        .star-rating { color: #FFB800; }
    </style>
</head>
<body class="overflow-x-hidden">

    <nav class="fixed w-full z-50 bg-[#F4F1EE]/90 backdrop-blur-md border-b border-gray-200 py-5 px-[8%] flex justify-between items-center">
        <a href="#" class="text-3xl font-heritage font-bold">Arango</a>
        <div class="hidden md:flex gap-8 font-semibold text-sm">
            <a href="#home" class="hover:text-red-600 transition">Home</a>
            <a href="#menu" class="hover:text-red-600 transition">Menu</a>
            <a href="#about" class="hover:text-red-600 transition">About Us</a>
            <a href="#reviews" class="hover:text-red-600 transition">Review</a>
        </div>
        <div>
            {{-- LOGIKA: Redirect berdasarkan status login --}}
            @auth
                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="px-7 py-2.5 border border-black bg-black text-white rounded-full font-bold text-sm hover:bg-red-600 hover:border-red-600 transition shadow-lg">Dashboard Admin</a>
                @else
                    <a href="{{ route('member.home') }}" class="px-7 py-2.5 border border-black bg-black text-white rounded-full font-bold text-sm hover:bg-red-600 hover:border-red-600 transition shadow-lg">Dashboard</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="px-7 py-2.5 border border-black rounded-full font-bold text-sm hover:bg-black hover:text-white transition">Login</a>
            @endauth
        </div>
    </nav>

    <section id="home" class="pt-32 pb-20 px-[8%] flex flex-col md:flex-row items-center min-h-screen">
        <div class="flex-1 text-center md:text-left">
            <h3 class="red-arango tracking-[4px] font-bold text-sm mb-5 uppercase">Est. 2018 — Yogyakarta</h3>
            <h1 class="text-6xl md:text-8xl font-heritage leading-[1.1] mb-8">Tradisi Jogja,<br><span class="red-arango">Balutan Mewah.</span></h1>
            <p class="text-gray-500 text-lg mb-10 max-w-lg leading-relaxed">Nikmati hangatnya angkringan dengan sentuhan modern — tempat sederhana yang selalu punya cerita di setiap malamnya.</p>
            <div class="flex flex-col md:flex-row gap-4 justify-center md:justify-start">
                <a href="#menu" class="bg-arango text-white px-10 py-4 rounded-full font-bold shadow-xl hover:scale-105 transition text-center uppercase text-xs tracking-widest">Lihat Menu</a>
                
                {{-- Hanya muncul jika user belum login (Guest) --}}
                @guest
                    <a href="{{ route('register') }}" class="bg-white text-black border border-gray-200 px-10 py-4 rounded-full font-bold shadow-sm hover:bg-gray-50 transition text-center uppercase text-xs tracking-widest">Daftar Member</a>
                @endguest
            </div>
        </div>
        <div class="flex-1 flex justify-end mt-16 md:mt-0 relative">
            <div class="absolute -z-10 bg-red-100 w-80 h-80 rounded-full blur-3xl opacity-50"></div>
            <img src="{{ asset('images/h2.png') }}" class="w-[450px] h-[450px] object-cover rounded-full border-[15px] border-white shadow-2xl">
        </div>
    </section>

    <section id="menu" class="py-24 px-[8%] bg-white rounded-[60px] shadow-sm">
        <div class="text-center mb-16">
            <h3 class="red-arango tracking-[4px] font-bold text-sm mb-3 uppercase">Pilihan Terbaik</h3>
            <h2 class="text-5xl font-heritage mb-4">Eksplorasi Rasa</h2>
        </div>

        @php
            $categories = [
                'Nasi & Hidangan Utama' => [
                    ['n' => 'Nasi Kucing Ayam Suwir', 'p' => '8.000', 'r' => '4.9', 'd' => 'Nasi hangat dengan ayam suwir gurih, sederhana tapi bikin nagih.', 'i' => 'images/kucing.png'],
                    ['n' => 'Nasi Kucing Sambal Teri', 'p' => '6.000', 'r' => '4.8', 'd' => 'Nasi hangat dengan sambal teri pedas gurih, kecil tapi nagih.', 'i' => 'images/teri.png'],
                    ['n' => 'Nasi Bakar Ayam', 'p' => '12.000', 'r' => '4.7', 'd' => 'Aroma daun pisang yang dibakar berpadu dengan ayam suwir berbumbu, menciptakan kehangatan sederhana di setiap suapan.', 'i' => 'images/bakar ayam.png'],
                    ['n' => 'Nasi Bakar Teri', 'p' => '10.000', 'r' => '4.8', 'd' => 'Nasi berbumbu dengan isian teri pedas gurih, dibungkus daun pisang lalu dibakar hingga harum, menghadirkan perpaduan rasa yang kuat dan khas di setiap gigitan.', 'i' => 'images/bakar teri.png'],
                    ['n' => 'Nasi Uduk', 'p' => '6.000', 'r' => '4.7', 'd' => 'Aroma santan yang harum berpadu dengan lauk sederhana, menciptakan hidangan hangat yang selalu jadi favorit.', 'i' => 'images/uduk.png'],
                    ['n' => 'Nasi Kuning', 'p' => '6.000', 'r' => '4.7', 'd' => 'Warna kuning yang menggoda dengan aroma rempah yang harum, menghadirkan hidangan sederhana yang terasa lebih istimewa.', 'i' => 'images/kuning.png'],
                ],
                'Aneka Sate (Grill)' => [
                    ['n' => 'Sate Kulit Madu', 'p' => '8.000', 'r' => '5.0', 'd' => 'Kulit ayam krispi dengan glaze madu hutan asli.', 'i' => 'images/sate madu.png'],
                    ['n' => 'Sate Usus Mala', 'p' => '7.000', 'r' => '4.6', 'd' => 'Usus ayam rempah dengan sensasi pedas getir Sichuan.', 'i' => 'images/sate usus.png'],
                    ['n' => 'Sate Maranggi', 'p' => '15.000', 'r' => '4.9', 'd' => 'Potongan tenderloin sapi dengan bumbu maranggi premium.', 'i' => 'images/s.png'],
                    ['n' => 'Sate Lilit Tenggiri', 'p' => '12.000', 'r' => '4.8', 'd' => 'Ikan tenggiri segar dengan parutan kelapa muda.', 'i' => 'images/lilit.png'],
                ],
                'Bacem & Gorengan' => [
                    ['n' => 'Puyuh Bacem', 'p' => '7.000', 'r' => '4.7', 'd' => 'Telur puyuh yang dimasak perlahan dengan gula jawa.', 'i' => 'images/puyuh.png'],
                    ['n' => 'Tahu Truffle', 'p' => '10.000', 'r' => '4.9', 'd' => 'Tahu sutra krispi dengan sentuhan minyak truffle aromatik.', 'i' => 'images/tahu.png'],
                    ['n' => 'Tempe Bakar', 'p' => '6.000', 'r' => '4.5', 'd' => 'Tempe kedelai lokal dengan olesan kecap jahe.', 'i' => 'images/tempe.png'],
                    ['n' => 'Bakwan Krispi', 'p' => '8.000', 'r' => '4.6', 'd' => 'Sayuran organik dengan tepung premium yang renyah.', 'i' => 'images/bakwan.png'],
                ],
                'Minuman Signature' => [
                    ['n' => 'Kopi Joss Premium', 'p' => '15.000', 'r' => '5.0', 'd' => 'Kopi Arabika grade 1 dengan arang kayu pilihan.', 'i' => 'images/uwuh.png'],
                    ['n' => 'Wedang Uwuh Royal', 'p' => '18.000', 'r' => '4.9', 'd' => 'Racikan rempah raja-raja dengan gula batu organik.', 'i' => 'images/jahe.png'],
                    ['n' => 'Susu Jahe Merah', 'p' => '16.000', 'r' => '4.8', 'd' => 'Jahe merah segar yang dibakar, dipadu susu segar.', 'i' => 'images/o.png'],
                    ['n' => 'Es Gula Asem', 'p' => '14.000', 'r' => '4.7', 'd' => 'Segarnya asam jawa murni dengan pemanis madu.', 'i' => 'images/asem.png'],
                ]
            ];
        @endphp

        <div class="space-y-24">
            @foreach($categories as $categoryName => $items)
            <div>
                <div class="flex items-center gap-4 mb-12">
                    <h3 class="text-2xl font-heritage font-bold whitespace-nowrap">{{ $categoryName }}</h3>
                    <div class="h-[1px] w-full bg-gray-100"></div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-16">
                    @foreach($items as $m)
                    <div class="group menu-card">
                        <div class="relative mb-6 overflow-hidden rounded-[2.5rem] aspect-[4/5] shadow-lg">
                            <img src="{{ asset($m['i']) }}" class="w-full h-full object-cover">
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1 shadow-sm">
                                <span class="star-rating">★</span> {{ $m['r'] }}
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col justify-end p-6">
                                <p class="text-white text-sm leading-relaxed">{{ $m['d'] }}</p>
                            </div>
                        </div>
                        <div class="px-2">
                            <h4 class="font-bold text-xl mb-1 group-hover:text-red-600 transition">{{ $m['n'] }}</h4>
                            <p class="text-gray-400 text-sm mb-3 leading-relaxed line-clamp-2">{{ $m['d'] }}</p>
                            <p class="red-arango font-extrabold text-2xl uppercase">Rp {{ $m['p'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section id="about" class="py-24 px-[8%] flex flex-col md:flex-row gap-20 items-center">
        <div class="flex-1 relative">
            <img src="{{ asset('images/j.png') }}" class="w-[90%] h-[500px] object-cover rounded-[40px] shadow-2xl">
            <img src="{{ asset('images/j.png') }}" class="absolute -bottom-10 -right-0 w-64 h-64 object-cover rounded-[40px] border-[12px] border-[#F4F1EE] shadow-2xl hidden md:block">
        </div>
        <div class="flex-1">
            <h3 class="red-arango font-bold text-sm tracking-widest mb-4 uppercase">Filosofi Kami</h3>
            <h2 class="text-5xl font-heritage mb-8 leading-tight">Menjaga Warisan,<br>Meningkatkan Kualitas.</h2>
            <p class="text-gray-500 leading-relaxed mb-6 italic">"Arango lahir untuk mendefinisikan ulang cara dunia melihat angkringan. Kami memadukan bumbu rempah nusantara yang jujur dengan teknik penyajian modern."</p>
            <p class="text-gray-500 leading-relaxed">Setiap suapan adalah cerita tentang sejarah Yogyakarta yang tetap relevan di era masa kini.</p>
        </div>
    </section>

    <section id="reviews" class="py-24 px-[8%] bg-stone-100">
        <h2 class="text-center text-4xl font-heritage mb-16">Ulasan Pelanggan</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-10 rounded-[40px] shadow-sm italic text-gray-600">
                "Nasi Wagyu Mercon-nya gila! Lembut banget dagingnya, pedasnya pas. Vibes tempatnya juga mewah."
                <div class="mt-6 font-bold text-black not-italic">- Raditya Dika</div>
            </div>
            <div class="bg-white p-10 rounded-[40px] shadow-sm italic text-gray-600">
                "Angkringan paling berkelas yang pernah saya datangi. Kopi Joss-nya beneran premium."
                <div class="mt-6 font-bold text-black not-italic">- Raisa Adriana</div>
            </div>
            <div class="bg-white p-10 rounded-[40px] shadow-sm italic text-gray-600">
                "Cocok banget buat ajak keluarga atau tamu kantor. Makanannya enak, tempatnya estetik."
                <div class="mt-6 font-bold text-black not-italic">- Nicholas Saputra</div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-24 px-[8%] grid md:grid-cols-2 gap-16">
        <div>
            <h2 class="text-5xl font-heritage mb-10">Kunjungi Kami</h2>
            <div class="space-y-8">
                <div class="flex gap-6 items-start">
                    <span class="bg-white p-4 rounded-full shadow-sm text-2xl">📍</span>
                    <div><h5 class="font-bold text-lg">Lokasi</h5><p class="text-gray-500">Jl. Malioboro No. 88, Yogyakarta</p></div>
                </div>
                <div class="flex gap-6 items-start">
                    <span class="bg-white p-4 rounded-full shadow-sm text-2xl">📞</span>
                    <div><h5 class="font-bold text-lg">Reservasi</h5><p class="text-gray-500">+62 812-3456-7890</p></div>
                </div>
                <div class="flex gap-6 items-start">
                    <span class="bg-white p-4 rounded-full shadow-sm text-2xl">⏰</span>
                    <div><h5 class="font-bold text-lg">Jam Operasional</h5><p class="text-gray-500">Setiap Hari: 17.00 - 02.00 WIB</p></div>
                </div>
            </div>
        </div>
        <div class="h-[450px] rounded-[50px] overflow-hidden border-[15px] border-white shadow-2xl">
             <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.9733475143094!2d110.3638403758832!3d-7.792640192227129!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a5742a17e13e7%3A0x7d80005d54972e3a!2sJl.%20Malioboro%2C%20Yogyakarta!5e0!3m2!1sid!2sid!4v1700000000000" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>

    <footer class="bg-[#0F0F0F] text-white pt-24 pb-12 px-[8%]">
        <div class="grid md:grid-cols-4 gap-16 mb-20">
            <div class="col-span-1 md:col-span-2">
                <h2 class="text-4xl font-heritage mb-8">Arango</h2>
                <p class="text-gray-400 max-w-sm leading-relaxed mb-8">Angkringan Premium terbaik yang menggabungkan cita rasa heritage dengan kemewahan modern di jantung Yogyakarta.</p>
                <div class="flex gap-4">
                    <a href="#" class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-red-600 transition">IG</a>
                    <a href="#" class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-red-600 transition">FB</a>
                    <a href="#" class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-red-600 transition">TK</a>
                </div>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-8 uppercase tracking-widest">Navigasi</h4>
                <ul class="space-y-4 text-gray-400">
                    <li><a href="#home" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="#menu" class="hover:text-white transition">Daftar Menu</a></li>
                    <li><a href="#about" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition">Member Login</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-lg mb-8 uppercase tracking-widest">Legal</h4>
                <ul class="space-y-4 text-gray-400">
                    <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-white transition">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white transition">Pusat Bantuan</a></li>
                </ul>
            </div>
        </div>
        <div class="pt-12 border-t border-white/10 text-center text-gray-500 text-sm">
            <p>© 2026 Arango Heritage Group. Yogyakarta, Indonesia.</p>
        </div>
    </footer>

</body>
</html>