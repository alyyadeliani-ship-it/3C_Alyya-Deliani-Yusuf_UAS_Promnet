<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') - Snatch Studio</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f6f7f9;
            color: #333;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: #292929;
            color: white;
            position: fixed;
            padding: 25px 18px;
            overflow-y: auto;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            color: #e77c9e;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: #a5a5a5;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 8px;
            transition: all .25s ease;
        }

        .sidebar a:hover {
            background: #383838;
            color: #fff;
        }

        .sidebar a.active {
            background: #414141;
            color: #fff;
            font-weight: 600;
        }

        .sidebar a.website-link {
            margin-top: 35px;
            border-top: 1px solid #444;
            border-radius: 0;
            padding-top: 22px;
        }

        /* MAIN */
        .main {
            margin-left: 240px;
            padding: 35px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 20px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 23px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            margin-bottom: 8px;
            font-size: 28px;
        }

        /* DASHBOARD */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .card p {
            color: #777;
            margin-bottom: 15px;
        }

        .card h2 {
            font-size: 30px;
            color: #c94f78;
        }

        .info {
            background: #e7efd7;
            padding: 25px;
            border-radius: 12px;
            margin-top: 25px;
        }

        /* CONTENT */
        .content-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            margin-bottom: 25px;
        }

        /* BUTTON */
        .btn-primary-custom {
            display: inline-block;
            background: #c94f78;
            color: white;
            text-decoration: none;
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-primary-custom:hover {
            background: #a83d63;
            color: white;
        }

        /* FORM */
        .form-control-custom {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-top: 7px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            font-weight: bold;
            font-size: 14px;
        }

        /* TABLE */
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .table th {
            background: #f6f7f9;
            color: #555;
        }

        .btn-edit {
            background: #e7efd7;
            color: #587a43;
            border: none;
            padding: 7px 11px;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-delete {
            background: #f8e4e8;
            color: #b94f68;
            border: none;
            padding: 7px 11px;
            border-radius: 6px;
            cursor: pointer;
        }

        /* ALERT */
        .alert-success {
            background: #e7efd7;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background: #f8e4e8;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        /* RESPONSIVE */
        @media(max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">

        <div class="brand">Snatch Studio</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            Kategori
        </a>

        <a href="{{ route('admin.packages.index') }}"
           class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
            Paket Foto
        </a>

        <a href="{{ route('admin.bookings.index') }}"
           class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
            Reservasi
        </a>

        <a href="{{ route('admin.payments.index') }}"
           class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            Pembayaran
        </a>

        <a href="{{ route('admin.galleries.index') }}"
           class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
            Galeri
        </a>

        <a href="{{ route('home') }}" class="website-link">
            Lihat Website
        </a>

    </aside>

    <main class="main">

        <div class="topbar">
            <h2>@yield('page-heading', 'Admin')</h2>
        </div>

        @yield('content')

    </main>

    @stack('scripts')

</body>
</html>
