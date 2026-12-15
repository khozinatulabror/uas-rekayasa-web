<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Alat Musik | MUSIKA</title>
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

        .content-card {
            background: white;
            border: 0;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 5px 22px #211e350a;
        }

        .foto-alat {
            width: 100%;
            max-width: 420px;
            height: 320px;
            object-fit: cover;
            border-radius: 14px;
            background: #f5f5fa;
            border: 1px solid #eee;
            transition: transform 0.2s ease;
        }

        .foto-alat:hover {
            transform: scale(1.02);
        }

        .foto-link {
            display: inline-block;
            text-decoration: none;
        }

        .detail-label {
            color: #777386;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 22px;
        }

        .deskripsi-box {
            background: #f8f7fc;
            border: 1px solid #eeeaf8;
            border-radius: 12px;
            padding: 18px;
            line-height: 1.7;
            color: #514d63;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        .kode {
            color: #6c3ce9;
            background: #f1edff;
            padding: 7px 12px;
            border-radius: 8px;
            font-weight: 700;
            display: inline-block;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .content-card {
                padding: 18px;
            }

            .foto-alat {
                height: 260px;
            }
        }
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">

        <aside class="col-md-3 col-lg-2 sidebar p-4">
            <div class="brand mb-1">MUSIKA</div>
            <small class="text-white-50">Manajemen Inventaris Studio Musik</small>

            <hr class="border-secondary my-4">

            <small class="text-white-50">MENU UTAMA</small>

            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                Dashboard
            </a>

            <a href="{{ route('admin.alat-musik.index') }}" class="nav-link active">
                Data Alat Musik
            </a>

            <hr class="border-secondary my-4">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    Keluar
                </button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 p-4 p-lg-5">

            <div class="mb-4">
                <h3 class="fw-bold mb-1">Detail Alat Musik</h3>
                <p class="text-secondary">
                    Informasi lengkap inventaris alat musik studio.
                </p>
            </div>

            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h5 class="fw-bold mb-1">{{ $alatMusik->nama_alat }}</h5>
                        <span class="kode">{{ $alatMusik->kode_alat }}</span>
                    </div>

                    <a href="{{ route('admin.alat-musik.index') }}"
                       class="btn btn-light border">
                        Kembali
                    </a>
                </div>

                <hr>

                <div class="row g-4 mt-2">

                    <div class="col-lg-5 text-center">
                        @if($alatMusik->gambar)
                            <a
                                href="{{ route('gambar.alat', $alatMusik->id) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="foto-link"
                                title="Klik untuk melihat gambar penuh"
                            >
                                <img
                                    src="{{ route('gambar.alat', $alatMusik->id) }}"
                                    alt="{{ $alatMusik->nama_alat }}"
                                    class="foto-alat"
                                >
                            </a>

                            <p class="text-secondary small mt-2">
                                Klik gambar untuk melihat ukuran penuh.
                            </p>
                        @else
                            <div class="d-flex align-items-center justify-content-center rounded-3"
                                 style="height:320px; background:#f5f5fa;">
                                <span class="text-secondary">
                                    Belum ada gambar alat musik.
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-7">
                        <h6 class="fw-bold mb-4">Informasi Inventaris</h6>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="detail-label">ID Alat</div>
                                <div class="detail-value">{{ $alatMusik->kode_alat }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="detail-label">Nama Alat</div>
                                <div class="detail-value">{{ $alatMusik->nama_alat }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="detail-label">Jenis</div>
                                <div class="detail-value">{{ $alatMusik->jenis }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="detail-label">Merk</div>
                                <div class="detail-value">{{ $alatMusik->merk }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="detail-label">Kondisi</div>
                                <div class="detail-value">
                                    <span class="badge bg-success">
                                        {{ $alatMusik->kondisi }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="detail-label">Status</div>
                                <div class="detail-value">
                                    <span class="badge bg-primary">
                                        {{ $alatMusik->status }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h6 class="fw-bold mb-3">Deskripsi Alat Musik</h6>

                        <div class="deskripsi-box mb-4">
                            {{ $alatMusik->deskripsi ?: 'Belum ada deskripsi untuk alat musik ini.' }}
                        </div>

                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('admin.alat-musik.edit', $alatMusik->id) }}"
                               class="btn btn-warning px-4">
                                Edit Data
                            </a>

                            <form action="{{ route('admin.alat-musik.destroy', $alatMusik->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data alat musik ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger px-4">
                                    Hapus Data
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </main>
    </div>
</div>
</body>
</html>
