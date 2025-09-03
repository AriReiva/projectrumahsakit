<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Sehat - Landing Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
   <style>
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
        }
        .hero .container {
            position: relative;
            z-index: 2;
        }
        /* Card Hover Effect */
        .service-card {
            transition: all 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
        }
        .service-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .service-card .card-body {
            padding: 2rem;
        }
        .service-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            transition: transform 0.3s ease;
        }
        .service-card:hover .service-icon {
            transform: rotate(360deg);
        }
        .testimonial-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        .testimonial-card:hover {
            transform: translateY(-5px);
        }
        .bg-gradient {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        }
        .btn-custom {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border: none;
            border-radius: 30px;
            padding: 15px 35px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(30, 60, 114, 0.4);
        }
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        /* Profile image navbar */
        .profile-img {
            width: 40px;
            height: 40px;
            object-fit: cover;
        }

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
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm py-3">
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


<!-- Hero Section -->
<section class="hero text-center">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-4 floating-animation">Kesehatan Adalah <span style="color: #64b5f6;">Prioritas Utama</span></h1>
                <p class="lead mb-4 fs-4">Memberikan pelayanan kesehatan terdepan dengan teknologi modern dan tenaga medis profesional untuk keluarga Indonesia.</p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a href="{{ route('dokter.index') }}" class="btn btn-custom btn-lg">
                        <i class="bi bi-calendar-plus me-2"></i> Buat Janji Temu
                    </a>
                    <a href="#layanan" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-info-circle me-2"></i> Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="floating-animation">
                    <i class="bi bi-hospital display-1" style="font-size: 15rem; opacity: 0.8;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Layanan Section -->
<section class="py-5 bg-gradient" id="layanan">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Layanan Unggulan Kami</h2>
            <p class="lead text-muted">Komitmen kami adalah memberikan perawatan kesehatan berkualitas tinggi dengan pendekatan yang holistik</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card service-card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="service-icon">
                            <i class="bi bi-heart-pulse fs-1 text-white"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-3">Konsultasi Umum</h5>
                        <p class="card-text text-muted">Pemeriksaan kesehatan menyeluruh dengan dokter umum berpengalaman. Deteksi dini untuk pencegahan penyakit.</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Pemeriksaan fisik lengkap</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Konsultasi gizi dan lifestyle</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i>Rujukan spesialis jika diperlukan</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card service-card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="service-icon">
                            <i class="bi bi-tooth fs-1 text-white"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-3">Perawatan Gigi & Mulut</h5>
                        <p class="card-text text-muted">Layanan dental komprehensif dengan teknologi modern untuk kesehatan gigi dan mulut optimal.</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Pembersihan karang gigi</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Perawatan gigi berlubang</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i>Orthodonti dan estetika</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card service-card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="service-icon">
                            <i class="bi bi-eye fs-1 text-white"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-3">Kesehatan Mata</h5>
                        <p class="card-text text-muted">Pemeriksaan mata komprehensif dan penanganan berbagai gangguan penglihatan dengan peralatan canggih.</p>
                        <ul class="list-unstyled text-start mt-3">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Tes ketajaman penglihatan</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Deteksi glaukoma & katarak</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i>Terapi mata kering</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="display-6 fw-bold mb-4">Mengapa Memilih <span class="text-info">Klinik Sehat?</span></h2>
                <div class="row g-4">
                    <div class="col-12">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-award"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="fw-bold">Tenaga Medis Bersertifikat</h5>
                                <p class="text-muted mb-0">Dokter dan perawat berpengalaman dengan sertifikasi nasional dan internasional</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-clock"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="fw-bold">Layanan 24/7</h5>
                                <p class="text-muted mb-0">Siap melayani kebutuhan kesehatan Anda kapan saja, termasuk layanan darurat</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-gear"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="fw-bold">Teknologi Terdepan</h5>
                                <p class="text-muted mb-0">Peralatan medis modern untuk diagnosis akurat dan perawatan efektif</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <i class="bi bi-hospital-fill display-1 floating-animation" style="color: #1e3c72;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimoni -->
<section class="py-5 bg-gradient">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold mb-3">Apa Kata Pasien Kami</h2>
            <p class="lead text-muted">Kepuasan dan kesembuhan pasien adalah prioritas utama kami</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <div class="text-center mb-3">
                        <div class="text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: linear-gradient(135deg, #1e3c72, #2a5298);">
                            <i class="bi bi-person fs-4"></i>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                    </div>
                    <blockquote class="blockquote text-center">
                        <p class="mb-3">"Pelayanan yang luar biasa! Dokternya sangat profesional dan ramah. Fasilitas klinik juga sangat bersih dan modern. Sangat merekomendasikan!"</p>
                        <footer class="blockquote-footer">
                            <strong>Dr. Andi Pratama</strong> <cite title="Source Title">Jakarta Selatan</cite>
                        </footer>
                    </blockquote>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <div class="text-center mb-3">
                        <div class="text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: linear-gradient(135deg, #1e3c72, #2a5298);">
                            <i class="bi bi-person fs-4"></i>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                    </div>
                    <blockquote class="blockquote text-center">
                        <p class="mb-3">"Sistem appointment yang mudah, waktu tunggu minimal, dan hasil pemeriksaan yang akurat. Klinik Sehat memang terdepan dalam pelayanan kesehatan."</p>
                        <footer class="blockquote-footer">
                            <strong>Sinta Maharani</strong> <cite title="Source Title">Bekasi</cite>
                        </footer>
                    </blockquote>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <div class="text-center mb-3">
                        <div class="text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: linear-gradient(135deg, #1e3c72, #2a5298);">
                            <i class="bi bi-person fs-4"></i>
                        </div>
                    </div>
                    <div class="text-center mb-3">
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                    </div>
                    <blockquote class="blockquote text-center">
                        <p class="mb-3">"Sudah 3 tahun menjadi pasien tetap di sini. Layanan konsisten berkualitas tinggi, harga terjangkau, dan lokasi strategis. Terima kasih Klinik Sehat!"</p>
                        <footer class="blockquote-footer">
                            <strong>Budi Santoso</strong> <cite title="Source Title">Depok</cite>
                        </footer>
                    </blockquote>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #1e3c72, #2a5298);" class="text-white">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-white">
                <h2 class="display-6 fw-bold mb-4">Siap Memulai Perjalanan Kesehatan Anda?</h2>
                <p class="lead mb-4">Jangan tunda lagi, kesehatan Anda adalah investasi terbaik untuk masa depan yang lebih baik</p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <a href="{{ route('dokter.index') }}" class="btn btn-light btn-lg fw-semibold" style="color: #1e3c72;">
                        <i class="bi bi-telephone me-2"></i> Hubungi Kami Sekarang
                    </a>
                    <a href="{{ route('ruangan.index') }}" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-geo-alt me-2"></i> Lihat Lokasi Klinik
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-hospital me-2"></i>Klinik Sehat</h5>
                <p class="text-light">Memberikan pelayanan kesehatan terbaik dengan teknologi modern dan tenaga medis profesional untuk kesejahteraan masyarakat Indonesia.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#" class="text-white"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#" class="text-white"><i class="bi bi-twitter fs-5"></i></a>
                    <a href="#" class="text-white"><i class="bi bi-linkedin fs-5"></i></a>
                </div>
            </div>
            <div class="col-lg-2">
                <h6 class="fw-bold mb-3 text-white">Layanan</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">Poli Umum</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">Poli Gigi</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">Poli Mata</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none">Laboratorium</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="fw-bold mb-3 text-white">Kontak Info</h6>
                <ul class="list-unstyled text-light">
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Jl. Kesehatan No. 123, Jakarta</li>
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i>+62 21 1234 5678</li>
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i>info@kliniksehat.com</li>
                    <li><i class="bi bi-clock me-2"></i>24 Jam / 7 Hari</li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="fw-bold mb-3 text-white">Jam Operasional</h6>
                <ul class="list-unstyled text-light">
                    <li class="mb-2">Senin - Jumat: 08:00 - 20:00</li>
                    <li class="mb-2">Sabtu: 08:00 - 18:00</li>
                    <li class="mb-2">Minggu: 10:00 - 16:00</li>
                    <li class="text-warning fw-bold">IGD: 24 Jam</li>
                </ul>
            </div>
        </div>
        <hr class="my-4">
        <div class="text-center">
            <p class="mb-0 text-light">&copy; {{ date('Y') }} Klinik Sehat. All rights reserved. | <a href="#" class="text-light text-decoration-none">Privacy Policy</a> | <a href="#" class="text-light text-decoration-none">Terms of Service</a></p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>