<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Berhasil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 flex items-center justify-center h-screen">

<div class="bg-white p-10 rounded-xl shadow text-center">

    <h1 class="text-3xl font-bold text-green-600 mb-4">
        !Pesanan Berhasil
    </h1>

    <p class="text-gray-600 mb-6">
        Pesanan kamu sedang diproses oleh admin
    </p>

    <a href="{{ route('member.home') }}"
       class="bg-black text-white px-6 py-3 rounded-full">
        Kembali ke Menu
    </a>

</div>

</body>
</html>