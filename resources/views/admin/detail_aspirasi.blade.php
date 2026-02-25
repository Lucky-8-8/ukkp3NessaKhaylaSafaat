<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Aspirasi</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .card-header {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <!-- CARD DETAIL -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            Detail Aspirasi
        </div>
        <div class="card-body">

            <h4 class="mb-3">{{ $aspirasi->judul }}</h4>

            <p><strong>Pengirim:</strong> {{ optional($aspirasi->user)->name ?? 'User tidak ditemukan' }}</p>
            <p><strong>Kategori:</strong> {{ optional($aspirasi->kategori)->nama_kategori ?? 'Kategori tidak ditemukan' }}</p>

            <p>
                <strong>Status:</strong>
                <span class="badge
                    @if($aspirasi->status == 'dikirim') bg-secondary
                    @elseif($aspirasi->status == 'diproses') bg-warning
                    @elseif($aspirasi->status == 'selesai') bg-success
                    @else bg-dark
                    @endif">
                    {{ ucfirst($aspirasi->status) }}
                </span>
            </p>

            <p><strong>Dikirim pada:</strong> {{ $aspirasi->created_at->format('d M Y H:i') }}</p>

            <hr>

            <h6>Isi Aspirasi</h6>
            <div class="p-3 bg-light rounded">
                {{ $aspirasi->isi }}
            </div>

        </div>
    </div>

    <!-- CARD FEEDBACK -->
    <div class="card shadow mb-4">
        <div class="card-header bg-success text-white">
            Feedback Admin
        </div>
        <div class="card-body">

            @if(session('success_feedback'))
                <div class="alert alert-success">
                    {{ session('success_feedback') }}
                </div>
            @endif

            <ul class="list-group mb-3">
                @forelse($aspirasi->feedback as $fb)
                    <li class="list-group-item">
                        <small class="text-muted">
                            {{ $fb->created_at->format('d M Y H:i') }}
                        </small>
                        <br>
                        {{ $fb->isi_feedback }}
                    </li>
                @empty
                    <li class="list-group-item text-muted">
                        Belum ada feedback
                    </li>
                @endforelse
            </ul>

            <form action="{{ route('admin.aspirasi.feedback', $aspirasi->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <textarea name="isi_feedback"
                              class="form-control"
                              rows="3"
                              placeholder="Tulis feedback..."
                              required></textarea>
                </div>
                <button type="submit" class="btn btn-success">
                    Tambah Feedback
                </button>
            </form>

        </div>
    </div>

    <!-- CARD UPDATE STATUS -->
    <div class="card shadow mb-4">
        <div class="card-header bg-warning text-dark">
            Update Status Aspirasi
        </div>
        <div class="card-body">

            @if(session('success_progress'))
                <div class="alert alert-success">
                    {{ session('success_progress') }}
                </div>
            @endif

            <form action="{{ route('admin.aspirasi.progress', $aspirasi->id) }}" method="POST">
                @csrf

                <div class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label">Pilih Status</label>
                        <select name="status" class="form-select" required>
                            <option value="dikirim" {{ $aspirasi->status === 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                            <option value="diproses" {{ $aspirasi->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ $aspirasi->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <button type="submit" class="btn btn-warning">
                            Update Status
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>

    <!-- BACK BUTTON -->
    <div class="text-end">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>