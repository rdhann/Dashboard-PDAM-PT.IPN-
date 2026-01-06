<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Database PDAM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 10px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .btn-warning {
            color: #000;
            font-weight: 500;
        }
        .btn-danger {
            font-weight: 500;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container-fluid">
            <a href="{{ route('dashboard') }}" class="navbar-brand fw-bold">← Kembali ke Dashboard</a>
            <span class="navbar-text text-white">Kelola Database PDAM</span>
        </div>
    </nav>

    <div class="container">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- FORM TAMBAH PDAM -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">Tambah PDAM Baru</div>
            <div class="card-body">
                <form action="{{ route('pdams.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Nama PDAM</label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: PDAM Kota Bandung" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Portal e-Proc</label>
                            <input type="url" name="portal" class="form-control" placeholder="https://example.com" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success w-100">Tambah</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABEL DATA PDAM -->
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Daftar PDAM</div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover table-bordered align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width:50px;">#</th>
                            <th>Nama PDAM</th>
                            <th>Portal</th>
                            <th style="width:150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pdams as $pdam)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $pdam->nama }}</td>
                                <td><a href="{{ $pdam->portal }}" target="_blank">{{ $pdam->portal }}</a></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('pdams.edit', $pdam->id) }}" class="btn btn-warning btn-sm w-50">Edit</a>
                                        <form action="{{ route('pdams.destroy', $pdam->id) }}" method="POST" class="w-50" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm w-100">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Belum ada data PDAM</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
