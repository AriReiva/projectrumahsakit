<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokter Management</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Navbar Styling */
        .navbar {
            background: linear-gradient(90deg, #0d6efd, #007bff); /* gradasi */
        }

        /* Link dasar */
        .navbar .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 8px 14px;
            margin: 0 4px;
            border-radius: 8px;
            transition: all 0.25s ease;
            font-weight: 500;
        }

        /* Hover effect */
        .navbar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.15);
        }

        /* Active effect */
        .navbar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,0.25);
            font-weight: 600;
        }

        /* Icon + text */
        .navbar .nav-link i {
            margin-right: 6px;
            font-size: 1.1rem;
            vertical-align: middle;
        }

        /* Profile dropdown */
        .navbar .dropdown-toggle img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border: 2px solid #fff;
            margin-right: 6px;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm py-3 mb-4">
    <div class="container">

        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
            <i class="bi bi-hospital me-2"></i> Klinik Sehat
        </a>

        <!-- Toggle Button Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                @if(Auth::user()->role == 'operator')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('dokter*') ? 'active' : '' }}" href="{{ route('dokter.index') }}">
                            <i class="bi bi-person-vcard me-1"></i> Data Dokter
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('ruangan*') ? 'active' : '' }}" href="{{ route('ruangan.index') }}">
                            <i class="bi bi-door-open me-1"></i> Data Ruangan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pasiens*') ? 'active' : '' }}" href="{{ route('pasiens.index') }}">
                            <i class="bi bi-people me-1"></i> Data Pasien
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('akun*') ? 'active' : '' }}" href="{{ route('akun.index') }}">
                            <i class="bi bi-person-lines-fill me-1"></i> Data Akun
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('kunjungan*') ? 'active' : '' }}" href="{{ route('kunjungan.index') }}">
                        <i class="bi bi-clipboard2-pulse me-1"></i> Data Kunjungan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('profile') ? 'active' : '' }}" href="{{ route('profile') }}">
                        <i class="bi bi-person-circle me-1"></i> Profile
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>

                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        @if(Auth::user()->foto)
                            <img src="{{ asset('profil/' . Auth::user()->foto) }}" alt="Foto Profil" class="rounded-circle profile-img me-2">
                        @else
                            <i class="bi bi-person-circle me-2 fs-4"></i>
                        @endif
                        <span>{{ Auth::user()->name }}</span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end p-3" style="min-width: 250px;">
                        <li class="mb-2 text-center">
                            @if(Auth::user()->foto)
                                <img src="{{ asset('profil/' . Auth::user()->foto) }}" alt="Foto Profil" class="rounded-circle mb-2" width="60" height="60">
                            @else
                                <i class="bi bi-person-circle fs-1 text-secondary mb-2"></i>
                            @endif
                            <div><strong>{{ Auth::user()->name }}</strong></div>
                            <small class="text-muted">Level: {{ Auth::user()->role }}</small>
                        </li>

                        <!-- Form Upload Foto -->
                        <li class="mb-2">
                            <form action="{{ route('upload.foto') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="file" name="foto" class="form-control form-control-sm mb-2" accept="image/*" required>
                                <button type="submit" class="btn btn-sm btn-primary w-100">
                                    <i class="bi bi-upload me-1"></i> Upload Foto
                                </button>
                            </form>
                        </li>

                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger d-flex align-items-center" href="{{ route('actionlogout') }}">
                                <i class="bi bi-box-arrow-right me-2"></i> Log Out
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>

    </div>
</nav>

<main class="container">
    @yield('content')
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
