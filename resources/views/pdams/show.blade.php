<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $pdam->nama }} - Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        iframe { width: 100%; height: 100vh; border: none; }
        .sidebar { height: 100vh; position: fixed; overflow-y: auto; }
        .content { margin-left: 250px; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar bg-dark text-white p-3" style="width: 250px;">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-light w-100 mb-3">← Dashboard</a>
        <h5 class="text-center mb-3">Daftar PDAM</h5>
        <ul class="list-group">
            @foreach($pdams as $item)
                <li class="list-group-item bg-dark text-white border-0">
                    <a href="{{ route('pdams.show', $item->id) }}" class="text-decoration-none text-white">
                        {{ $item->nama }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- Iframe -->
    <div class="content flex-grow-1">
        <iframe src="{{ $pdam->portal }}" title="{{ $pdam->nama }}"></iframe>
    </div>
</div>

</body>
</html>
