<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori</title>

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

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kelola Kategori</h2>
        <a href="{{ route('kategori.create') }}" class="btn btn-dark">
            + Tambah Kategori
        </a>
    </div>

    <!-- ALERT SUCCESS -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- CARD TABLE -->
    <div class="card shadow mb-4">
        <div class="card-header bg-dark text-white">
            Daftar Kategori
        </div>

        <div class="card-body">

            @if($kategori->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategori as $index => $k)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $k->nama_kategori }}</td>
                                <td>{{ $k->deskripsi ?? '-' }}</td>
                                <td class="text-center">

                                    <a href="{{ route('kategori.edit', $k->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('kategori.destroy', $k->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-secondary text-center">
                    Belum ada kategori tersedia.
                </div>
            @endif

        </div>
    </div>

    <!-- BACK BUTTON -->
    <div class="text-end">
        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-primary">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>