<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MUSIKA | Manajemen Inventaris Studio Musik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy: #17152B;
            --navy-light: #24203F;
            --purple: #6C3CE9;
            --purple-dark: #5426B5;
            --purple-soft: #F0EBFC;
            --gold: #E9B95D;
            --background: #F7F6FB;
            --text: #29263D;
            --muted: #89859A;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: 'DM Sans', Arial, sans-serif;
        }

        .navbar-musika {
            background: rgba(23, 21, 43, .98);
            padding: 15px 0;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--navy);
            background: var(--gold);
            font-size: 23px;
            font-weight: 800;
        }

        .brand-name {
            color: white;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .nav-link-musika {
            color: #D6D2E5;
            font-weight: 500;
            margin: 0 8px;
        }

        .nav-link-musika:hover {
            color: var(--gold);
        }

        .btn-gold {
            background: var(--gold);
            color: var(--navy);
            border: none;
            border-radius: 10px;
            padding: 11px 21px;
            font-weight: 700;
        }

        .btn-gold:hover {
            background: #F5CC7B;
            color: var(--navy);
        }

        .hero {
            background:
                radial-gradient(circle at 80% 20%, rgba(121,82,217,.30), transparent 30%),
                linear-gradient(120deg, #17152B, #302653);
            color: white;
            padding: 90px 0 100px;
            overflow: hidden;
        }

        .hero-label {
            display: inline-block;
            background: rgba(233,185,93,.13);
            color: var(--gold);
            border: 1px solid rgba(233,185,93,.3);
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 22px;
        }

        .hero h1 {
            color: white;
            font-size: clamp(38px, 5vw, 60px);
            line-height: 1.12;
            font-weight: 800;
        }

        .hero h1 span {
            color: var(--gold);
        }

        .hero-description {
            color: #C7C2D8;
            line-height: 1.9;
            max-width: 540px;
            margin: 22px 0 30px;
        }

        .hero-visual img {
            width: 100%;
            height: 340px;
            object-fit: cover;
            border-radius: 23px;
            border: 1px solid rgba(255,255,255,.18);
            box-shadow: 0 25px 60px rgba(0,0,0,.28);
        }

        .section-label {
            color: var(--purple);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .section-title {
            font-size: 32px;
            font-weight: 800;
            margin-top: 9px;
        }

        .section-description {
            color: var(--muted);
            line-height: 1.8;
            max-width: 620px;
        }

        .feature-section,
        .inventory-section {
            padding: 80px 0;
        }

        .feature-card {
            background: white;
            border: 1px solid #ECEAF2;
            border-radius: 18px;
            padding: 27px;
            height: 100%;
            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(35,25,70,.08);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: var(--purple-soft);
            color: var(--purple);
            font-size: 25px;
            margin-bottom: 20px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        .category-section {
            padding: 75px 0;
            background: white;
        }

        .category-card {
            border: 1px solid #ECEAF2;
            border-radius: 17px;
            padding: 24px;
            text-align: center;
            height: 100%;
            transition: .25s;
        }

        .category-card:hover {
            border-color: var(--purple);
            box-shadow: 0 12px 30px rgba(35,25,70,.07);
            transform: translateY(-4px);
        }

        .category-symbol {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .category-card h5 {
            font-size: 16px;
            margin-bottom: 7px;
        }

        .category-card p {
            font-size: 12px;
            color: var(--muted);
            margin: 0;
        }

        .inventory-section {
            background: var(--background);
        }

        .summary-card {
            background: white;
            padding: 23px;
            border-radius: 16px;
            border: 1px solid #ECEAF2;
            height: 100%;
        }

        .summary-icon {
            font-size: 25px;
        }

        .summary-card h3 {
            font-size: 30px;
            font-weight: 800;
            color: var(--purple);
            margin: 10px 0 4px;
        }

        .summary-card p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        /* KARTU KATALOG INVENTARIS */

        .inventory-card {
            background: white;
            border: 1px solid #E8E2F2;
            border-radius: 17px;
            overflow: hidden;
            height: 100%;
            transition: .25s;
            box-shadow: 0 4px 15px rgba(35,25,70,.035);
        }

        .inventory-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(35,25,70,.10);
        }

        .inventory-photo-wrap {
            position: relative;
            overflow: hidden;
            background: #EEEAF5;
        }

        .inventory-photo-wrap a {
            display: block;
            cursor: zoom-in;
        }

        .inventory-image {
            display: block;
            width: 100%;
            height: 235px;
            object-fit: cover;
            transition: transform .35s;
        }

        .inventory-card:hover .inventory-image {
            transform: scale(1.04);
        }

        .inventory-code {
            position: absolute;
            top: 13px;
            left: 13px;
            background: var(--purple);
            color: white;
            padding: 7px 13px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 3px 10px rgba(0,0,0,.15);
        }

        .inventory-name {
            background: linear-gradient(90deg, var(--purple-dark), var(--purple));
            color: white;
            text-align: center;
            font-size: 17px;
            font-weight: 800;
            padding: 11px 8px;
            min-height: 47px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .inventory-content {
            padding: 10px;
        }

        .inventory-info {
            display: grid;
            grid-template-columns: 95px 12px minmax(0, 1fr);
            gap: 5px;
            align-items: start;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 12px;
            line-height: 1.5;
            margin-bottom: 3px;
            overflow-wrap: anywhere;
        }

        .inventory-info:nth-child(odd) {
            background: #F0EBFC;
        }

        .inventory-info:nth-child(even) {
            background: #FAF9FD;
        }

        .inventory-info .info-label {
            font-weight: 800;
            color: var(--navy);
        }

        .inventory-info .info-value {
            color: #39354B;
        }

        .inventory-status {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
        }

        .status-tersedia {
            background: #E4F7EC;
            color: #198754;
        }

        .status-lainnya {
            background: #FFF1D6;
            color: #946200;
        }

        .status-rusak {
            background: #FDE8E8;
            color: #B42318;
        }

        .inventory-description {
            margin-top: 7px;
            background: #F7F4FD;
            border-radius: 8px;
            padding: 10px;
            font-size: 12px;
            line-height: 1.65;
            color: #514B68;
            min-height: 90px;
        }

        .inventory-description strong {
            display: block;
            color: var(--navy);
            margin-bottom: 4px;
        }

        .empty-inventory {
            background: white;
            border: 1px dashed #D9D4E5;
            border-radius: 18px;
            padding: 50px 20px;
            text-align: center;
            color: var(--muted);
        }

        .cta-section {
            padding: 70px 0;
        }

        .cta-box {
            background: linear-gradient(120deg, #211D3C, #40306B);
            border-radius: 24px;
            padding: 48px;
            color: white;
        }

        .cta-box h2 {
            color: white;
            font-weight: 800;
        }

        .footer-musika {
            background: var(--navy);
            color: #C7C2D8;
            padding: 45px 0 25px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.1);
            margin-top: 30px;
            padding-top: 20px;
            font-size: 12px;
            color: #9691AB;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 65px 0;
            }

            .hero-visual {
                margin-top: 35px;
            }

            .hero-visual img {
                height: 250px;
            }

            .section-title {
                font-size: 27px;
            }

            .feature-section,
            .category-section,
            .inventory-section {
                padding: 55px 0;
            }

            .inventory-image {
                height: 220px;
            }

            .cta-box {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-musika">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center gap-2">
                <div class="brand-logo">♫</div>
                <span class="brand-name">MUSIKA</span>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarMusika">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMusika">
                <div class="navbar-nav ms-auto align-items-lg-center">
                    <a class="nav-link nav-link-musika" href="#beranda">Beranda</a>
                    <a class="nav-link nav-link-musika" href="#fitur">Fitur</a>
                    <a class="nav-link nav-link-musika" href="#kategori">Kategori Alat</a>
                    <a class="nav-link nav-link-musika" href="#inventaris">Inventaris</a>
                    <a href="{{ route('login') }}" class="btn btn-gold ms-lg-3 mt-3 mt-lg-0">
                        Akses Sistem
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero" id="beranda">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-label">♫ SISTEM INFORMASI INVENTARIS MUSIK</div>

                    <h1>
                        Kelola Peralatan Musik
                        <span>Lebih Mudah.</span>
                    </h1>

                    <p class="hero-description">
                        MUSIKA merupakan sistem informasi manajemen inventaris
                        studio musik untuk membantu pencatatan, pemantauan kondisi,
                        dan pengelolaan status peralatan musik secara terstruktur.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="#inventaris" class="btn btn-gold">
                            Lihat Inventaris
                        </a>
                        <a href="#fitur" class="btn btn-outline-light rounded-3 px-4 py-2">
                            Pelajari Fitur
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-visual">
                        <img
                            src="https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?auto=format&fit=crop&w=1100&q=85"
                            alt="Peralatan studio musik">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FITUR -->
    <section class="feature-section" id="fitur">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Keunggulan MUSIKA</div>
                <h2 class="section-title">Pengelolaan Inventaris Terpadu</h2>
                <p class="section-description mx-auto mt-3">
                    Mendukung pengelolaan peralatan studio musik melalui
                    pencatatan data yang lebih teratur dan mudah dipantau.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">🎸</div>
                        <h5>Data Inventaris</h5>
                        <p>
                            Pencatatan identitas alat musik meliputi nama,
                            jenis, merk, gambar, dan informasi inventaris.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">🛠️</div>
                        <h5>Pemantauan Kondisi</h5>
                        <p>
                            Memudahkan pemantauan kondisi setiap alat sehingga
                            informasi kelayakan peralatan lebih mudah diketahui.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h5>Laporan Inventaris</h5>
                        <p>
                            Mendukung penyajian informasi inventaris dan
                            laporan data peralatan secara terstruktur.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KATEGORI -->
    <section class="category-section" id="kategori">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Kategori Peralatan</div>
                <h2 class="section-title">Kenali Jenis Peralatan Musik</h2>
                <p class="section-description mx-auto mt-3">
                    Kategori berikut diambil dari data alat musik yang
                    telah terdaftar dalam sistem MUSIKA.
                </p>
            </div>

            <div class="row g-4">
                @forelse($kategoriAlat as $kategori)
                    <div class="col-6 col-md-3">
                        <div class="category-card">
                            <div class="category-symbol">
                                @switch($kategori->jenis)
                                    @case('Gitar')
                                    @case('Bass')
                                        🎸
                                        @break
                                    @case('Keyboard')
                                        🎹
                                        @break
                                    @case('Drum')
                                    @case('Perkusi')
                                        🥁
                                        @break
                                    @case('Audio')
                                    @case('Peralatan Audio')
                                        🎤
                                        @break
                                    @case('Alat Gesek')
                                        🎻
                                        @break
                                    @default
                                        🎵
                                @endswitch
                            </div>

                            <h5>{{ $kategori->jenis }}</h5>
                            <p>{{ $kategori->jumlah }} alat terdaftar</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-secondary">
                        Belum ada kategori alat musik yang terdaftar.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- INVENTARIS -->
    <section class="inventory-section" id="inventaris">
        <div class="container">

            <div class="text-center mb-5">
                <div class="section-label">Data Inventaris</div>
                <h2 class="section-title">Daftar Peralatan Musik</h2>
                <p class="section-description mx-auto mt-3">
                    Lihat informasi inventaris peralatan musik yang telah
                    tercatat dalam sistem MUSIKA.
                </p>
            </div>

            <!-- RINGKASAN -->
            <div class="row g-3 mb-5">
                <div class="col-md-4">
                    <div class="summary-card">
                        <div class="summary-icon">🎸</div>
                        <h3>{{ $totalAlat }}</h3>
                        <p>Total seluruh alat musik</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="summary-card">
                        <div class="summary-icon">✅</div>
                        <h3>{{ $kondisiBaik }}</h3>
                        <p>Alat dalam kondisi baik</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="summary-card">
                        <div class="summary-icon">📦</div>
                        <h3>{{ $totalTersedia }}</h3>
                        <p>Alat siap digunakan</p>
                    </div>
                </div>
            </div>

            <!-- KARTU INVENTARIS -->
            <div class="row g-4">
                @forelse($alatMusiks as $alat)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <div class="inventory-card">

                            <div class="inventory-photo-wrap">
                                <a
                                    href="{{ route('gambar.alat', $alat->id) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="Buka gambar {{ $alat->nama_alat }}">
                                    <img
                                        src="{{ route('gambar.alat', $alat->id) }}"
                                        alt="{{ $alat->nama_alat }}"
                                        class="inventory-image"
                                        loading="lazy">
                                </a>

                                <span class="inventory-code">
                                    {{ $alat->kode_alat }}
                                </span>
                            </div>

                            <div class="inventory-name">
                                {{ $alat->nama_alat }}
                            </div>

                            <div class="inventory-content">

                                <div class="inventory-info">
                                    <span class="info-label">Jenis</span>
                                    <span>:</span>
                                    <span class="info-value">{{ $alat->jenis }}</span>
                                </div>

                                <div class="inventory-info">
                                    <span class="info-label">Merk</span>
                                    <span>:</span>
                                    <span class="info-value">{{ $alat->merk }}</span>
                                </div>

                                <div class="inventory-info">
                                    <span class="info-label">Kondisi</span>
                                    <span>:</span>
                                    <span class="info-value">{{ $alat->kondisi }}</span>
                                </div>

                                <div class="inventory-info">
                                    <span class="info-label">Status</span>
                                    <span>:</span>
                                    <span class="info-value">
                                        @php
                                            $statusClass = $alat->status === 'Tersedia'
                                                ? 'status-tersedia'
                                                : ($alat->status === 'Rusak'
                                                    ? 'status-rusak'
                                                    : 'status-lainnya');
                                        @endphp

                                        <span class="inventory-status {{ $statusClass }}">
                                            {{ $alat->status }}
                                        </span>
                                    </span>
                                </div>

                                <div class="inventory-description">
                                    <strong>Deskripsi</strong>
                                    {{ $alat->deskripsi ?: 'Informasi deskripsi alat belum tersedia.' }}
                                </div>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-inventory">
                            <div style="font-size:45px;">🎸</div>
                            <h5 class="fw-bold mt-3">Belum Ada Data Inventaris</h5>
                            <p class="mb-0">
                                Data peralatan musik belum tersedia dalam sistem MUSIKA.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section" id="akses">
        <div class="container">
            <div class="cta-box text-center">
                <div class="section-label" style="color:var(--gold)">
                    SISTEM MANAJEMEN INVENTARIS
                </div>

                <h2 class="mt-3 mb-3">
                    Pengelolaan Inventaris Musik dalam Satu Sistem
                </h2>

                <p class="mx-auto mb-4"
                   style="color:#D0CADF;max-width:620px;line-height:1.8">
                    Kelola data peralatan, pantau kondisi, dan susun laporan
                    inventaris melalui sistem MUSIKA.
                </p>

                <a href="{{ route('login') }}" class="btn btn-gold">
                    Masuk ke Halaman Admin
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-musika">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-md-7">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="brand-logo">♫</div>
                        <span class="brand-name">MUSIKA</span>
                    </div>

                    <p class="mb-0" style="max-width:480px;line-height:1.8">
                        Sistem Informasi Manajemen Inventaris Studio Musik.
                        Solusi pengelolaan data peralatan musik yang
                        terstruktur dan informatif.
                    </p>
                </div>

                <div class="col-md-5 text-md-end">
                    <p class="mb-2">Manajemen Inventaris Studio Musik</p>
                    <span style="color:#9691AB;font-size:13px">
                        Dibangun menggunakan Laravel dan Bootstrap.
                    </span>
                </div>
            </div>

            <div class="footer-bottom text-center">
                © {{ date('Y') }} MUSIKA.
                Sistem Informasi Inventaris Studio Musik.
            </div>
        </div>
    </footer>

</body>
</html>
