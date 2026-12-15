<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | MUSIKA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #f5f5fa;
            color: #211e35;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            background: #17152b;
            min-height: 100vh;
            color: white;
        }

        .brand {
            color: #e9b95d;
            font-size: 25px;
            font-weight: 800;
        }

        .nav-link {
            color: #d4d0e3;
            padding: 13px 16px;
            border-radius: 10px;
            display: block;
            text-decoration: none;
            margin: 7px 0;
        }

        .nav-link.active,
        .nav-link:hover {
            background: #6c3ce9;
            color: white;
        }

        .stat-card {
            background: white;
            border: 0;
            border-radius: 16px;
            padding: 23px;
            box-shadow: 0 5px 22px #211e350a;
            height: 100%;
        }

        .stat-number {
            font-size: 30px;
            font-weight: 800;
            margin-top: 12px;
        }

        .content-card {
            background: white;
            border: 0;
            border-radius: 16px;
            padding: 24px;
        }

        .gold {
            color: #c18c2c;
        }

        .stat-icon {
            font-size: 25px;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-md-3 col-lg-2 sidebar p-4">

            <div class="brand mb-1">MUSIKA</div>

            <small class="text-white-50">
                Manajemen Inventaris Studio Musik
            </small>

            <hr class="border-secondary my-4">

            <small class="text-white-50">MENU UTAMA</small>

            <a href="{{ route('admin.dashboard') }}"
               class="nav-link active">
                Dashboard
            </a>

            <a href="{{ route('admin.alat-musik.index') }}"
               class="nav-link">
                Data Alat Musik
            </a>

            <hr class="border-secondary my-4">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button class="btn btn-outline-light w-100" type="submit">
                    Keluar
                </button>
            </form>

        </aside>


        <!-- KONTEN DASHBOARD -->
        <main class="col-md-9 col-lg-10 p-4 p-lg-5">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h3 class="fw-bold mb-1">Dashboard</h3>

                    <p class="text-secondary mb-0">
                        Selamat datang di panel administrasi MUSIKA.
                    </p>
                </div>

                <div class="text-end">
                    <span class="badge text-bg-light p-2">
                        Administrator
                    </span>
                </div>

            </div>


            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif


            <!-- STATISTIK INVENTARIS -->
            <div class="row g-3 mb-4">

                <!-- TOTAL ALAT -->
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">

                        <div class="stat-icon">🎸</div>

                        <div class="text-secondary">
                            Total Alat Musik
                        </div>

                        <div class="stat-number">
                            {{ $totalAlat }}
                        </div>

                        <small class="text-secondary">
                            Seluruh data inventaris
                        </small>

                    </div>
                </div>


                <!-- KONDISI BAIK -->
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">

                        <div class="stat-icon">✅</div>

                        <div class="text-secondary">
                            Kondisi Baik
                        </div>

                        <div class="stat-number gold">
                            {{ $kondisiBaik }}
                        </div>

                        <small class="text-secondary">
                            Alat dalam kondisi baik
                        </small>

                    </div>
                </div>


                <!-- KONDISI RUSAK -->
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">

                        <div class="stat-icon">🔧</div>

                        <div class="text-secondary">
                            Kondisi Rusak
                        </div>

                        <div class="stat-number">
                            {{ $kondisiRusak }}
                        </div>

                        <small class="text-secondary">
                            Perlu pemeriksaan
                        </small>

                    </div>
                </div>


                <!-- TERSEDIA -->
                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">

                        <div class="stat-icon">📦</div>

                        <div class="text-secondary">
                            Tersedia
                        </div>

                        <div class="stat-number">
                            {{ $totalTersedia }}
                        </div>

                        <small class="text-secondary">
                            Siap digunakan
                        </small>

                    </div>
                </div>

            </div>


            <!-- INFORMASI DASHBOARD -->
            <div class="content-card">

                <h5 class="fw-bold mb-2">
                    Selamat datang, Administrator!
                </h5>

                <p class="text-secondary mb-4">
                    Kelola data inventaris alat musik studio melalui menu
                    Data Alat Musik. Pastikan setiap data inventaris
                    tercatat dengan lengkap dan benar.
                </p>

                <a href="{{ route('admin.alat-musik.index') }}"
                   class="btn btn-primary">
                    Kelola Data Alat Musik
                </a>

            </div>

        </main>

    </div>
</div>
</body>
</html>
