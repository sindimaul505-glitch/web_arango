<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sukses | Arango Heritage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@1,600;1,700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#F4F1EE] min-h-screen flex items-center justify-center p-6 text-stone-800">
    <div class="max-w-md w-full bg-white rounded-[60px] p-12 text-center shadow-2xl">
        <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-10">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
        </div>
        <h1 style="font-family: 'Fraunces', serif;" class="text-4xl italic font-bold mb-4 text-red-600">Terima Kasih!</h1>
        <p class="text-stone-400 text-sm leading-relaxed mb-10">Pesananmu sudah masuk ke sistem kami. Barista sedang menyiapkan menu spesial untukmu.</p>
        <a href="{{ route('menu') }}" class="inline-block w-full bg-stone-900 text-white font-bold uppercase tracking-widest py-6 rounded-full hover:bg-red-600 transition text-[10px]">Pesan Lagi jirr!</a>
    </div>
</body>
</html>