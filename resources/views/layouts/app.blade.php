<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'DessertKu')</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #fffaf5;
            font-family: Arial, sans-serif;
            color: #4a332b;
        }

        .navbar {
            background-color: #6f3d2e;
            padding: 15px 0;
        }

        .navbar-brand {
            color: white !important;
            letter-spacing: 0.5px;
        }

        .nav-link {
            color: white !important;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #f3dfd0 !important;
        }

        .btn-login-admin {
            display: inline-block;
            background-color: #f3dfd0;
            color: #6f3d2e;
            padding: 10px 22px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-login-admin:hover {
            background-color: white;
            color: #6f3d2e;
            transform: translateY(-2px);
        }

  
        .btn-dessert {
            background-color: #9b5d45;
            color: white;
            border-radius: 25px;
            padding: 10px 25px;
        }

        .btn-dessert:hover {
            background-color: #75402f;
            color: white;
        }

       
        .card {
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .footer {
            background-color: #6f3d2e;
            color: white;
            padding: 25px 15px;
            margin-top: 60px;
            text-align: center;
        }

     
        @media (max-width: 991px) {
            .navbar-nav {
                padding-top: 15px;
                gap: 10px !important;
                align-items: flex-start !important;
            }

            .btn-login-admin {
                margin-top: 5px;
            }
        }
    </style>
</head>

<body>


    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">

            
            <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
                🍰 DessertKu
            </a>

           
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            
            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-4">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}"
        href="{{ route('katalog') }}">
        Katalog
    </a>
</li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">
                            Contact
                        </a>
                    </li>

                   
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn-login-admin">
                            <i class="bi bi-person-lock me-2"></i>
                            Login Admin
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>


    <main class="container py-4">
        @yield('content')
    </main>

    
    <footer class="footer">
        <div class="container">
            <h5 class="fw-bold">🍰 DessertKu</h5>
            <p class="mb-2">
                Temukan berbagai pilihan dessert lezat untuk menemani harimu.
            </p>
            <hr class="border-light">
            <p class="mb-0">
                © {{ date('Y') }} DessertKu. Semua Hak Dilindungi.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

