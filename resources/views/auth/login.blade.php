<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Arango Modern Angkringan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #d62828;
            --primary-dark: #b91d1d;
            --bg: #F8F9FA;
            --text: #2d3436;
        }

        body {
            background-color: var(--bg);
            /* Tambahkan background pattern halus atau gambar angkringan blur jika ingin lebih estetik */
            background-image: radial-gradient(#d6282810 1px, transparent 1px);
            background-size: 20px 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }

        .login-container {
            max-width: 450px;
            width: 100%;
            padding: 25px;
        }

        .login-card {
            background: #ffffff;
            border: none;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi lingkaran seperti tema landing page */
        .login-card::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 120px;
            height: 120px;
            background: var(--primary);
            opacity: 0.05;
            border-radius: 50%;
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 900;
            color: var(--text);
            text-decoration: none;
            margin-bottom: 5px;
            display: block;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: var(--text);
            margin-left: 5px;
        }

        .form-control {
            padding: 12px 20px;
            background-color: #f1f3f5;
            border: 2px solid transparent;
            border-radius: 15px;
            transition: 0.3s;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: var(--primary);
            box-shadow: none;
        }

        .btn-arango {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 15px;
            padding: 14px;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 8px 15px rgba(214, 40, 40, 0.2);
        }

        .btn-arango:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 12px 20px rgba(214, 40, 40, 0.3);
            color: white;
        }

        .login-footer {
            margin-top: 25px;
            font-size: 14px;
        }

        .login-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        .alert-danger {
            border-radius: 15px;
            font-size: 14px;
            background-color: #fff5f5;
            border: 1px solid #feb2b2;
            color: #c53030;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="text-center mb-4">
        <a href="/" class="logo-text">Arango<span style="color:var(--primary)">.</span></a>
        <p style="color: #636e72; font-size: 14px;">Selamat datang kembali, silahkan masuk.</p>
    </div>

    <div class="card login-card">
        {{-- Pesan Error --}}
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-arango">
                    Masuk Sekarang
                </button>
            </div>
        </form>
    </div>

    <div class="text-center login-footer">
        <p class="text-muted">Belum punya akun? <a href="{{ route('register') }}">Daftar Member</a></p>
        <a href="/" style="font-size: 12px; color: #b2bec3;">&larr; Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>