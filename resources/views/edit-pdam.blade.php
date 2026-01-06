<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit PDAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a href="{{ route('database') }}" class="navbar-brand">← Kembali ke Database</a>
            <span class="navbar-text text-white">Edit Data PDAM</span>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Edit Data PDAM</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('pdams.update', $pdam->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama PDAM</label>
                        <input type="text" name="nama" value="{{ old('nama', $pdam->nama) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Portal e-Proc</label>
                        <input type="url" name="portal" value="{{ old('portal', $pdam->portal) }}" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('database') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
