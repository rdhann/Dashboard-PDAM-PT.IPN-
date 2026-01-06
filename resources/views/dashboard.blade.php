<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Eproc PDAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
        }
        .pdam-link.active {
            background-color: #0d6efd !important; /* Warna biru Bootstrap */
            color: #fff !important;
            border-radius: 4px;
        }
        .pdam-link:hover {
            background-color: #1a1a1a;
        }
        iframe {
            border: none;
            width: 100%;
            height: 80vh;
        }
    </style>
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row vh-100">

        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 bg-dark text-white p-3 sidebar">
            <h4 class="text-center mb-4">PT. INTAN PERTIWI NUSANTARA</h4>

            <a href="{{ route('database') }}" class="btn btn-outline-light w-100 mb-3">📊 Kelola Database</a>

            <h5 class="mb-3">Daftar PDAM</h5>
            <ul class="list-group list-group-flush">
                @forelse($pdams as $pdam)
                    <li class="list-group-item bg-dark text-white border-0 px-2 py-1">
                        <a href="#"
                           class="text-decoration-none text-white d-block pdam-link"
                           data-nama="{{ $pdam->nama }}"
                           data-portal="{{ $pdam->portal }}">
                            {{ $pdam->nama }}
                        </a>
                    </li>
                @empty
                    <li class="list-group-item bg-secondary text-white border-0 px-2 py-1">Belum ada data</li>
                @endforelse
            </ul>
        </div>

        <!-- KONTEN -->
        <div class="col-md-9 col-lg-10 p-4">
            <!-- Judul dinamis -->
            <h3 id="judulPdam" class="fw-bold text-primary mb-3">
                Selamat datang di Dashboard Eproc PDAM
            </h3>

            <!-- Iframe portal PDAM -->
            <iframe id="framePdam" src=""></iframe>

            <!-- Pesan awal -->
            <p id="pesanAwal" class="text-muted text-center mt-5">
                Gunakan menu di sebelah kiri untuk membuka portal PDAM atau mengelola database.
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('.pdam-link');
    const frame = document.getElementById('framePdam');
    const judul = document.getElementById('judulPdam');
    const pesan = document.getElementById('pesanAwal');

    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();

            const nama = this.dataset.nama;
            const portal = this.dataset.portal;

            // Ubah judul dan tampilkan iframe
            judul.textContent = nama;
            frame.src = portal;
            pesan.style.display = 'none';

            // Reset warna aktif
            links.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });
});
</script>

</body>
</html>
