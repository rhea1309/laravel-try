<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            background-color: #0d1b2a;
            color: white;
        }

        .sidebar a {
            color: #ccc;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #1b263b;
            color: white;
        }

        .content-area {
            margin-left: 240px;
            padding: 20px;
        }

        .topbar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .card-stats {
            border: none;
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center py-3">Absensi Sekolah</h4>
    <a href="/dashboard">Dashboard</a>
    <a href="#">Rekap Absensi</a>
    <a href="#">Laporan</a>
</div>

<div class="content-area">
    <div class="topbar shadow-sm">
        <strong>Rekapan Absensi</strong>
    </div>

    @yield('content')
</div>

</body>
</html>
