<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | MUSIKA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 15% 15%, rgba(121,82,217,.28), transparent 30%),
                linear-gradient(135deg, #17152B, #292344 65%, #3A2B5C);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 590px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0,0,0,.3);
        }

        .login-brand {
            background:
                linear-gradient(rgba(23,21,43,.88), rgba(23,21,43,.93)),
                url('https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1000&q=85') center/cover;
            padding: 55px 45px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-symbol {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #E9B95D;
            color: #17152B;
            border-radius: 15px;
            font-size: 28px;
            font-weight: 800;
        }

        .brand-title {
            color: white;
            font-size: 43px;
            font-weight: 800;
        }

        .brand-title span {
            color: #E9B95D;
        }

        .brand-description {
            color: #D0CADF;
            line-height: 1.9;
        }

        .login-form-section {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-heading {
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: #89859A;
            line-height: 1.7;
            margin-bottom: 32px;
        }

        .form-label {
            font-weight: 600;
            color: #29263D;
            margin-bottom: 9px;
        }

        .form-control {
            padding: 13px 15px;
            border-radius: 10px;
        }

        .btn-login {
            background: #6C3CE9;
            color: white;
            border: none;
            padding: 13px;
            border-radius: 10px;
            font-weight: 700;
            width: 100%;
            transition: .2s;
        }

        .btn-login:hover {
            background: #5125BE;
            color: white;
            transform: translateY(-2px);
        }

        .login-footer {
            color: #9691A5;
            font-size: 12px;
            text-align: center;
            margin-top: 30px;
        }

        @media(max-width: 768px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .login-brand {
                min-height: 230px;
                padding: 30px;
            }

            .brand-title {
                font-size: 30px;
                margin-top: 25px;
            }

            .login-form-section {
                padding: 40px 28px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-brand">
        <div>
            <div class="brand-symbol">♫</div>
            <div class="mt-4 fw-bold fs-4">MUSIKA</div>
        </div>

        <div>
            <div class="text-uppercase fw-bold mb-3"
                 style="color:#E9B95D;letter-spacing:2px;font-size:12px">
                Management System
            </div>

            <h1 class="brand-title">
                Kelola Inventaris
                <span>Lebih Terarah.</span>
            </h1>

            <p class="brand-description mt-3">
                Sistem informasi manajemen inventaris studio musik
                untuk membantu pengelolaan data peralatan secara
                terstruktur, efektif, dan informatif.
            </p>
        </div>

        <div class="small" style="color:#9691AB">
            © {{ date('Y') }} MUSIKA
        </div>
    </div>

    <div class="login-form-section">

        <div class="mb-4">
            <div class="text-uppercase fw-bold mb-2"
                 style="color:#7952D9;font-size:12px;letter-spacing:1.5px">
                Admin Access
            </div>

            <h2 class="login-heading">Selamat Datang!</h2>

            <p class="login-subtitle">
                Silakan masuk menggunakan akun administrator
                untuk mengelola inventaris studio musik.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="form-check mb-4">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="form-check-input"
                    id="remember"
                >

                <label class="form-check-label" for="remember">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn btn-login">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="login-footer">
            Halaman khusus administrator MUSIKA.
            <br>
            <a href="{{ route('home') }}"
               class="text-decoration-none mt-2 d-inline-block"
               style="color:#7952D9">
                ← Kembali ke halaman utama
            </a>
        </div>

    </div>

</div>

</body>
</html>
