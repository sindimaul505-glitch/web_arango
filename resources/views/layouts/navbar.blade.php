
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<nav>
    <a href="{{ url('/') }}">Home</a>
    <a href="{{ url('/about') }}">About</a>
    <a href="{{ url('/contact') }}">Contact</a>
    <a href="{{ route('tampilProduk') }}">Product</a>
    <a class="nav-link" href="{{ route('tampilKategori') }}">Category</a>

</nav>
