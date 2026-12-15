<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alat Musik | MUSIKA</title>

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

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control,
        .form-select {
            padding: 12px;
            border-radius: 9px;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .foto-preview {
            width: 190px;
            height: 150px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #eee;
            display: block;
            margin-bottom: 12px;
        }

        .required {
            color: #dc3545;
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
                <h3 class="fw-bold mb-1">Edit Alat Musik</h3>
                <p class="text-secondary">
                    Perbarui informasi inventaris alat musik studio.
                </p>
            </div>

            <div class="content-card">

                <div class="mb-4">
                    <h5 class="fw-bold">Formulir Edit Inventaris</h5>
                    <small class="text-secondary">
                        Ubah informasi sesuai kondisi terbaru alat musik.
                    </small>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.alat-musik.update', $alatMusik->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label">
                                ID Alat <span class="required">*</span>
                            </label>
                            <input
                                type="text"
                                name="kode_alat"
                                class="form-control"
                                value="{{ old('kode_alat', $alatMusik->kode_alat) }}"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Nama Alat <span class="required">*</span>
                            </label>
                            <input
                                type="text"
                                name="nama_alat"
                                class="form-control"
                                value="{{ old('nama_alat', $alatMusik->nama_alat) }}"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Jenis <span class="required">*</span>
                            </label>
                            <select name="jenis" class="form-select" required>
                                <option value="">Pilih jenis alat</option>
                                @foreach(['Gitar','Bass','Keyboard','Drum','Perkusi','Alat Tiup','Alat Gesek','Audio','Lainnya'] as $jenis)
                                    <option value="{{ $jenis }}"
                                        @selected(old('jenis', $alatMusik->jenis) == $jenis)>
                                        {{ $jenis }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Merk <span class="required">*</span>
                            </label>
                            <input
                                type="text"
                                name="merk"
                                class="form-control"
                                value="{{ old('merk', $alatMusik->merk) }}"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Kondisi <span class="required">*</span>
                            </label>
                            <select name="kondisi" class="form-select" required>
                                <option value="">Pilih kondisi</option>
                                @foreach(['Baik','Rusak Ringan','Rusak Berat'] as $kondisi)
                                    <option value="{{ $kondisi }}"
                                        @selected(old('kondisi', $alatMusik->kondisi) == $kondisi)>
                                        {{ $kondisi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Status <span class="required">*</span>
                            </label>
                            <select name="status" class="form-select" required>
                                <option value="">Pilih status</option>
                                @foreach(['Tersedia','Dipinjam','Dalam Perbaikan'] as $status)
                                    <option value="{{ $status }}"
                                        @selected(old('status', $alatMusik->status) == $status)>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">
                                Deskripsi Alat Musik <span class="required">*</span>
                            </label>
                            <textarea
                                name="deskripsi"
                                class="form-control"
                                maxlength="2000"
                                placeholder="Jelaskan spesifikasi atau keterangan alat musik..."
                                required>{{ old('deskripsi', $alatMusik->deskripsi) }}</textarea>
                            <small class="text-secondary">
                                Maksimal 2.000 karakter. Deskripsi lama akan ditampilkan otomatis.
                            </small>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Gambar Saat Ini</label>

                            <img
                                src="{{ asset('storage/' . $alatMusik->gambar) }}"
                                alt="{{ $alatMusik->nama_alat }}"
                                class="foto-preview"
                            >

                            <label class="form-label mt-2">
                                Ganti Gambar (Opsional)
                            </label>

                            <input
                                type="file"
                                name="gambar"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp"
                            >

                            <small class="text-secondary">
                                Kosongkan jika tidak ingin mengganti gambar.
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                            </small>
                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                        <a href="{{ route('admin.alat-musik.index') }}"
                           class="btn btn-light border px-4">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>

        </main>
    </div>
</div>
</body>
</html>
