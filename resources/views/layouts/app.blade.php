<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Proc Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        display: flex;
        min-height: 100vh;
        font-family: 'Nunito', sans-serif;
        background-color: #f5f6fa;
    }

    .sidebar {
        width: 230px;
        background-color: #1e40af; /* Biru tua */
        color: #fff;
        padding: 20px 0;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
    }

    .sidebar h4 {
        color: #fff;
        font-weight: 700;
    }

    .sidebar a {
        color: #cbd5e1;
        text-decoration: none;
        display: block;
        padding: 10px 20px;
        transition: all 0.2s ease;
    }

    .sidebar a.active,
    .sidebar a:hover {
        background-color: #2563eb; /* Biru terang */
        color: #fff;
    }

    .content {
        flex-grow: 1;
        padding: 30px;
        background-color: #f8fafc;
    }
</style>

</head>
<body>
    <div class="sidebar">
        <h4 class="text-center mb-4">E-Proc Dashboard</h4>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('database') }}" class="{{ request()->routeIs('database') ? 'active' : '' }}">Database</a>
    </div>

    <div class="content">
        @yield('content')
    </div>
</body>
</html>
