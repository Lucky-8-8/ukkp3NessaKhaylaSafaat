<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Aspirasi</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .card-header {
            font-weight: bold;
            font-size: 18px;
        }
        .badge-status {
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <!-- Card Detail Aspirasi -->
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            Detail Aspirasi
        </div>

        <div class="card-body">
            <h4 class="mb-3">{{ $aspirasi->judul }}</h4>

            <p>
                <strong>Kategori:</strong>
                <span class="badge bg-secondary">
                    {{ optional($aspirasi->kategori)->nama_kategori ?? 'Kategori tidak ditemukan' }}
                </span>
            </p>

            <p>
                <strong>Status:</strong>
                <span class="badge 
                    @if($aspirasi->status == 'pending') bg-warning
                    @elseif($aspirasi->status == 'diproses') bg-info
                    @elseif($aspirasi->status == 'selesai') bg-success
                    @else bg-secondary
                    @endif badge-status">
                    {{ ucfirst($aspirasi->status) }}
                </span>
            </p>

            <p><strong>Dikirim pada:</strong> {{ $aspirasi->created_at->format('d M Y H:i') }}</p>

            <hr>

            <h5>Isi Aspirasi</h5>
            <div class="p-3 bg-light rounded">
                {{ $aspirasi->isi }}
            </div>
        </div>
    </div>

    <!-- Feedback -->
    <div class="card shadow mb-4">
        <div class="card-header bg-success text-white">
            Feedback dari Admin
        </div>
        <div class="card-body">

            @if($aspirasi->feedback->count() > 0)
                <ul class="list-group">
                    @foreach($aspirasi->feedback as $fb)
                        <li class="list-group-item">
                            <small class="text-muted">
                                {{ $fb->created_at->format('d M Y H:i') }}
                            </small>
                            <br>
                            {{ $fb->isi_feedback }}
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="alert alert-secondary">
                    Belum ada feedback dari admin.
                </div>
            @endif

        </div>
    </div>

    <!-- Progress -->
    <div class="card shadow mb-4">
        <div class="card-header bg-info text-white">
            Progress Update
        </div>
        <div class="card-body">

            @if($aspirasi->progress->count() > 0)
                <ul class="list-group">
                    @foreach($aspirasi->progress as $p)
                        <li class="list-group-item">
                            <small class="text-muted">
                                {{ $p->created_at->format('d M Y H:i') }}
                            </small>
                            <br>
                            {{ $p->keterangan }}
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="alert alert-secondary">
                    Belum ada update progres.
                </div>
            @endif

        </div>
    </div>

    <div class="text-end">
        <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-primary">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>