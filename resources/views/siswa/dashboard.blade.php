<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>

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
            <h2>Dashboard Siswa</h2>
            <p class="text-muted mb-0">
                Selamat datang, <strong>{{ Auth::user()->name }}</strong>
            </p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-danger btn-sm">Logout</button>
        </form>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tombol Tambah -->
    <div class="mb-3">
        <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary">
            + Tambah Aspirasi Baru
        </a>
    </div>

    <!-- Card Table -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            Daftar Aspirasi Anda
        </div>

        <div class="card-body">

            @if($aspirasi->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($aspirasi as $index => $a)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $a->judul }}</td>
                                <td>
                                    {{ optional($a->kategori)->nama_kategori ?? 'Kategori tidak ditemukan' }}
                                </td>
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
                                    <a href="{{ route('siswa.aspirasi.detail', $a->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-secondary text-center">
                    Anda belum mengirim aspirasi.
                </div>
            @endif

        </div>
    </div>

</div>

</body>
</html>