<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alat Musik | MUSIKA</title>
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

        .nav-link.active, .nav-link:hover {
            background: #6c3ce9;
            color: white;
        }

        .content-card {
            background: white;
            border: 0;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 5px 22px #211e350a;
        }

        .table thead th {
            background: #f5f3fa;
            color: #514b68;
            white-space: nowrap;
            font-size: 13px;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
        }

        .foto-alat {
            width: 58px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
            transition: transform 0.2s ease;
        }

        .foto-alat:hover {
            transform: scale(1.08);
        }

        .foto-link {
            display: inline-block;
            text-decoration: none;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .content-card {
                padding: 16px;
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
                <h3 class="fw-bold mb-1">Data Alat Musik</h3>
                <p class="text-secondary mb-0">
                    Kelola seluruh inventaris alat musik studio.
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

            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h5 class="fw-bold mb-1">Daftar Inventaris</h5>
                        <small class="text-secondary">
                            Seluruh data alat musik yang terdaftar.
                        </small>
                    </div>

                    <div class="d-flex flex-wrap gap-2">

                        <a href="{{ route('admin.alat-musik.export-pdf') }}"
                           class="btn btn-outline-danger">
                            <i class="bi bi-file-earmark-pdf"></i>
                            Download Laporan PDF
                        </a>

                        <a href="{{ route('admin.alat-musik.create') }}"
                           class="btn btn-primary">
                            + Tambah Alat Musik
                        </a>

                    </div>
                </div>

                <div class="table-responsive">
                    <table id="alatMusikTable" class="table table-hover align-middle w-100">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>ID Alat</th>
                                <th>Gambar</th>
                                <th>Nama Alat</th>
                                <th>Jenis</th>
                                <th>Kondisi</th>
                                <th>Status</th>
                                <th>Merk</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($alatMusiks as $alat)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="fw-semibold">
                                        {{ $alat->kode_alat }}
                                    </td>

                                    <td>
                                        @if($alat->gambar)
                                            <a
                                                href="{{ route('gambar.alat', $alat->id) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="foto-link"
                                                title="Klik untuk melihat gambar penuh"
                                            >
                                                <img
                                                    src="{{ route('gambar.alat', $alat->id) }}"
                                                    alt="{{ $alat->nama_alat }}"
                                                    class="foto-alat"
                                                    loading="lazy"
                                                >
                                            </a>
                                        @else
                                            <span class="text-secondary small">
                                                Tidak ada gambar
                                            </span>
                                        @endif
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $alat->nama_alat }}
                                    </td>

                                    <td>{{ $alat->jenis }}</td>
                                    <td>{{ $alat->kondisi }}</td>
                                    <td>{{ $alat->status }}</td>
                                    <td>{{ $alat->merk }}</td>

                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('admin.alat-musik.show', $alat->id) }}"
                                               class="btn btn-sm btn-info text-white">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.alat-musik.edit', $alat->id) }}"
                                               class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.alat-musik.destroy', $alat->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($alatMusiks->isEmpty())
                    <div class="text-center py-4 text-secondary">
                        Belum ada data alat musik. Silakan tambahkan data pertama.
                    </div>
                @endif

            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.DataTable && document.querySelector('#alatMusikTable')) {
        new DataTable('#alatMusikTable', {
            responsive: true,
            pageLength: 10,
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Belum ada data',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data inventaris',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });
    }
});
</script>

</body>
</html>
