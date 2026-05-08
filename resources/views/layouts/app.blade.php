<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- FONT PREMIUM -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600&family=Sora:wght@500;600&display=swap" rel="stylesheet">

<style>

/* ROOT */
:root{
    --bg:#0b0d11;
    --sidebar:#111318;
    --card:#151821;
    --border:#222530;
    --text:#d1d5db;
    --accent:#ff7a18;
}

/* BODY */
body{
    font-family:'Plus Jakarta Sans', sans-serif;
    background:var(--bg);
    color:var(--text);
}

/* HEADING */
h1,h2,h3,h4{
    font-family:'Sora', sans-serif;
    font-weight:600;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:var(--sidebar);
    position:fixed;
    padding:30px 20px;
    border-right:1px solid var(--border);
    transition:.3s;
}

.sidebar.collapsed{
    width:75px;
}

/* LOGO */
.logo{
    font-family:'Sora';
    font-size:18px;
    color:white;
    margin-bottom:45px;
}

.logo span{
    color:var(--accent);
}

/* MENU */
.sidebar a{
    display:flex;
    align-items:center;
    gap:14px;
    padding:12px;
    border-radius:10px;
    color:#9ca3af;
    text-decoration:none;
    font-size:14px;
    margin-bottom:8px;
    transition:.25s;
}

.sidebar a:hover{
    background:#1a1d27;
    color:white;
}

.sidebar a.active{
    color:white;
    background:#1a1d27;
    border-left:2px solid var(--accent);
}

.sidebar.collapsed span{
    display:none;
}

/* MAIN */
.main{
    margin-left:240px;
    padding:35px;
    transition:.3s;
}

.main.expanded{
    margin-left:75px;
}

/* TOPBAR */
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:35px;
}

/* BUTTON */
.btn-toggle{
    background:transparent;
    border:1px solid var(--border);
    color:white;
    border-radius:8px;
    padding:8px 14px;
    transition:.3s;
}

.btn-toggle:hover{
    border-color:var(--accent);
}

/* PROFILE */
.profile{
    width:38px;
    height:38px;
    border-radius:50%;
    background:var(--accent);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    cursor:pointer;
    font-size:14px;
}

/* CARD */
.stat-card{
    background:var(--card);
    border-radius:14px;
    padding:22px;
    border:1px solid var(--border);
    transition:.3s;
}

.stat-card:hover{
    border-color:var(--accent);
}

/* TABLE */
.table-custom{
    background:var(--card);
    border-radius:14px;
    padding:25px;
    border:1px solid var(--border);
}

/* RESPONSIVE */
@media(max-width:768px){

.sidebar{
    left:-240px;
}

.sidebar.show{
    left:0;
}

.main{
    margin-left:0;
}

}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

<div class="logo">
🍢 Angkringan <span>Admin</span>
</div>

<a href="{{ route('home') }}" class="active">
<i class="fa-solid fa-chart-line"></i>
<span>Dashboard</span>
</a>

<a href="{{ route('tampilProduk') }}">
<i class="fa-solid fa-bowl-food"></i>
<span>Menu</span>
</a>

<a href="{{ route('category.index') }}">
<i class="fa-solid fa-tags"></i>
<span>Kategori</span>
</a>

<a href="#">
<i class="fa-solid fa-cash-register"></i>
<span>Transaksi</span>
</a>

<a href="{{ route('logout') }}"
onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
<i class="fa-solid fa-right-from-bracket"></i>
<span>Logout</span>
</a>

<form id="logout-form" method="POST" action="{{ route('logout') }}">
@csrf
</form>

</div>


<!-- MAIN -->
<div class="main" id="main">

<!-- TOPBAR -->
<div class="topbar">

<button class="btn-toggle" onclick="toggleSidebar()">
<i class="fa-solid fa-bars"></i>
</button>

<div class="dropdown">
<div class="profile" data-bs-toggle="dropdown">
<i class="fa-solid fa-user"></i>
</div>

<ul class="dropdown-menu dropdown-menu-end">
<li><a class="dropdown-item" href="#">Profile</a></li>
<li><hr></li>
<li>
<a class="dropdown-item text-danger"
href="{{ route('logout') }}"
onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
Logout
</a>
</li>
</ul>
</div>

</div>

<!-- CONTENT -->
@yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleSidebar(){
let sidebar = document.getElementById("sidebar");
let main = document.getElementById("main");

sidebar.classList.toggle("collapsed");
main.classList.toggle("expanded");
}
</script>

</body>
</html>
