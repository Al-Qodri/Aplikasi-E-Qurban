<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Kupon Kurban')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f8fa;
            font-family: "Poppins", sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, #0d6efd 0%, #198754 100%);
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .container-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-top: 25px;
        }

        footer {
            margin-top: 40px;
            padding: 15px 0;
            color: #777;
            text-align: center;
            font-size: 0.9rem;
        }

        .table thead {
            background: #198754;
            color: white;
        }

        .table-hover tbody tr:hover {
            background-color: #f0f8ff;
        }

        .btn-primary {
            background-color: #0d6efd;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('penerima.index') }}">
                <i class="bi bi-qr-code-scan"></i> E-Kupon Kurban
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="{{ route('penerima.index') }}" class="nav-link">
                            <i class="bi bi-list-ul"></i> Daftar Penerima
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('penerima.create') }}" class="nav-link">
                            <i class="bi bi-person-plus"></i> Tambah Data
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <div class="container">
        <div class="container-box">
            @yield('content')
        </div>
    </div>

    <footer>
        <small>&copy; {{ date('Y') }} E-Kupon Kurban — Sistem Pembagian Kupon Kurban Digital</small>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
