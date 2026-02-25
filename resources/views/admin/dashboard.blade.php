<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .card-header {
            font-weight: bold;
        }
        .table th {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Admin Dashboard</h2>
            <p class="text-muted mb-0">
                Selamat datang, <strong>{{ Auth::user()->name }}</strong>
            </p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-danger btn-sm">Logout</button>
        </form>
    </div>

    <!-- FILTER CARD -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            Filter Aspirasi
        </div>
        <div class="card-body">

            <form method="GET" action="{{ route('admin.dashboard') }}">
                <div class="row g-3">

                    <!-- Filter Tanggal -->
                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date"
                               name="tanggal"
                               class="form-control"
                               value="{{ request('tanggal') }}">
                    </div>

                    <!-- Filter Kategori -->
                    <div class="col-md-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-select">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}"
                                    {{ request('kategori_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Search Nama -->
                    <div class="col-md-3">
                        <label class="form-label">Nama Siswa</label>
                        <input type="text"
                               name="nama_siswa"
                               class="form-control"
                               value="{{ request('nama_siswa') }}"
                               placeholder="Cari nama siswa...">
                    </div>

                    <!-- Tombol -->
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            Filter
                        </button>
                        <a href="{{ route('admin.dashboard') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="card shadow mb-4">
        <div class="card-header bg-success text-white">
            Daftar Aspirasi
        </div>
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Judul</th>
                            <th>Pengirim</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aspirasi as $index => $a)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $a->judul }}</td>
                            <td>{{ $a->user->name ?? '-' }}</td>
                            <td>{{ $a->kategori->nama_kategori ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge
                                    @if($a->status == 'pending') bg-warning
                                    @elseif($a->status == 'diproses') bg-info
                                    @elseif($a->status == 'selesai') bg-success
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst($a->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                {{ $a->created_at->format('d-m-Y') }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.aspirasi.detail', $a->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Detail / Edit
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Tidak ada data ditemukan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- MENU ADMIN -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            Menu Admin
        </div>
        <div class="card-body">
            <a href="{{ route('kategori.index') }}"
               class="btn btn-outline-dark">
                Kelola Kategori
            </a>
        </div>
    </div>

</div>

</body>
</html>