<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin DessertKu')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #fffaf5;
            font-family: Arial, sans-serif;
            color: #4a332b;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #6f3d2e;
            padding: 25px 18px;
        }

        .brand {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 40px;
        }

        .menu-title {
            color: #d9b8a9;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #9b5d45;
            color: white;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .content-area {
            padding: 30px;
        }

        .topbar {
            background-color: white;
            padding: 18px 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .admin-info {
            color: #6f3d2e;
            font-weight: bold;
        }

        .logout-btn {
            border-radius: 10px;
            padding: 12px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .content-area {
                padding: 15px;
            }
        }
    </style>
    <link rel="stylesheet"
    href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.min.css">
    
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 col-lg-2 sidebar">

            <div class="brand">
                🍰 DessertKu
            </div>

            <p class="menu-title">MENU ADMIN</p>

            <a href="{{ route('admin.desserts.index') }}"
                class="{{ request()->routeIs('admin.desserts.*') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                Data Dessert
            </a>

            <a href="{{ route('admin.laporan.pdf') }}">
                <i class="bi bi-file-earmark-pdf-fill"></i>
                Laporan PDF
            </a>

            <a href="{{ route('home') }}">
                <i class="bi bi-house-fill"></i>
                Halaman Pengunjung
            </a>

            <hr class="border-light my-4">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="btn btn-outline-light w-100 logout-btn">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </div>

    
        <div class="col-md-9 col-lg-10 content-area">

            <div class="topbar d-flex justify-content-between align-items-center">

                <div>
                    <h4 class="fw-bold mb-1">
                        @yield('heading', 'Dashboard Admin')
                    </h4>

                    <small class="text-muted">
                        Selamat datang di halaman admin DessertKu.
                    </small>
                </div>

                <div class="admin-info">
                    <i class="bi bi-person-circle me-2"></i>
                    {{ Auth::user()->name }}
                </div>

            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#tabelDessert').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                }
            }
        });
    });
</script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#tabelDessert').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                }
            }
        });
    });
</script>
</body>
</html>
