<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Alat Musik | MUSIKA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { background:#f5f5fa; color:#211e35; font-family:Arial,sans-serif; }
        .sidebar { background:#17152b; min-height:100vh; color:white; }
        .brand { color:#e9b95d; font-size:25px; font-weight:800; }
        .nav-link { color:#d4d0e3; padding:13px 16px; border-radius:10px; display:block; text-decoration:none; margin:7px 0; }
        .nav-link.active,.nav-link:hover { background:#6c3ce9; color:white; }
        .content-card { background:white; border:0; border-radius:16px; padding:28px; box-shadow:0 5px 22px #211e350a; }
        .form-label { font-weight:600; font-size:14px; }
        .form-control,.form-select { padding:12px; border-radius:9px; }
        textarea.form-control { min-height:120px; resize:vertical; }
        .required { color:#dc3545; }
        .invalid-feedback { display:block; font-size:13px; }
        .alert { border-radius:10px; }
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
            <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('admin.alat-musik.index') }}" class="nav-link active">Data Alat Musik</a>

            <hr class="border-secondary my-4">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">Keluar</button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 p-4 p-lg-5">

            <div class="mb-4">
                <h3 class="fw-bold mb-1">Tambah Alat Musik</h3>
                <p class="text-secondary">Masukkan informasi inventaris alat musik studio.</p>
            </div>

            <div class="content-card">

                <div class="mb-4">
                    <h5 class="fw-bold">Formulir Inventaris</h5>
                    <small class="text-secondary">Lengkapi seluruh informasi yang diperlukan.</small>
                </div>

                {{-- NOTIFIKASI SUKSES --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Berhasil!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- NOTIFIKASI ERROR --}}
                @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <h6 class="fw-bold mb-2">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            Data belum berhasil disimpan!
                        </h6>
                        <p class="mb-2">Silakan periksa kembali bagian berikut:</p>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.alat-musik.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label">ID Alat <span class="required">*</span></label>
                            <input type="text" name="kode_alat"
                                   class="form-control @error('kode_alat') is-invalid @enderror"
                                   value="{{ old('kode_alat') }}"
                                   placeholder="Contoh: MUS-013" required>
                            @error('kode_alat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Alat <span class="required">*</span></label>
                            <input type="text" name="nama_alat"
                                   class="form-control @error('nama_alat') is-invalid @enderror"
                                   value="{{ old('nama_alat') }}"
                                   placeholder="Contoh: Gitar Akustik" required>
                            @error('nama_alat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jenis <span class="required">*</span></label>
                            <select name="jenis"
                                    class="form-select @error('jenis') is-invalid @enderror" required>
                                <option value="">Pilih jenis alat</option>
                                @foreach(['Gitar','Bass','Keyboard','Drum','Perkusi','Alat Tiup','Alat Gesek','Audio','Lainnya'] as $jenis)
                                    <option value="{{ $jenis }}" @selected(old('jenis') == $jenis)>
                                        {{ $jenis }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Merk <span class="required">*</span></label>
                            <input type="text" name="merk"
                                   class="form-control @error('merk') is-invalid @enderror"
                                   value="{{ old('merk') }}"
                                   placeholder="Contoh: Yamaha" required>
                            @error('merk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kondisi <span class="required">*</span></label>
                            <select name="kondisi"
                                    class="form-select @error('kondisi') is-invalid @enderror" required>
                                <option value="">Pilih kondisi</option>
                                @foreach(['Baik','Rusak Ringan','Rusak Berat'] as $kondisi)
                                    <option value="{{ $kondisi }}" @selected(old('kondisi') == $kondisi)>
                                        {{ $kondisi }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kondisi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status <span class="required">*</span></label>
                            <select name="status"
                                    class="form-select @error('status') is-invalid @enderror" required>
                                <option value="">Pilih status</option>
                                @foreach(['Tersedia','Dipinjam','Dalam Perbaikan'] as $status)
                                    <option value="{{ $status }}" @selected(old('status') == $status)>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi Alat Musik <span class="required">*</span></label>
                            <textarea name="deskripsi"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      placeholder="Jelaskan spesifikasi atau keterangan alat musik..."
                                      maxlength="2000" required>{{ old('deskripsi') }}</textarea>
                            <small class="text-secondary">
                                Maksimal 2.000 karakter.
                            </small>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Gambar Alat Musik <span class="required">*</span></label>
                            <input type="file" name="gambar"
                                   class="form-control @error('gambar') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png,.webp" required>
                            <small class="text-secondary">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                            </small>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                        <a href="{{ route('admin.alat-musik.index') }}"
                           class="btn btn-light border px-4">Batal</a>

                        <button type="submit" class="btn btn-primary px-4">
                            Simpan Data Alat Musik
                        </button>
                    </div>
                </form>

            </div>
        </main>
    </div>
</div>
</body>
</html>
