<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snatch Studio - Reservasi Foto Studio</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('aperture/css/vendor/bootstrap.min.css') }}">

    <!-- Aperture CSS -->
    <link rel="stylesheet" href="{{ asset('aperture/css/style.css') }}">

    <!-- Custom Snatch Studio CSS -->
    <style>
        :root {
            --raspberry: #C94F78;
            --raspberry-dark: #A83D63;
            --pistachio: #DDE8C5;
            --pistachio-dark: #A8BC83;
            --cream: #FFFDF8;
            --dark: #292929;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--dark);
            background: var(--cream);
        }

        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */
        .navbar {
            background: var(--cream);
            padding: 18px 0;
        }

        .navbar-brand {
            color: var(--raspberry) !important;
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
        }

        .navbar .nav-link {
            color: var(--dark);
            font-weight: 500;
            margin-left: 18px;
            transition: .3s;
        }

        .navbar .nav-link:hover {
            color: var(--raspberry);
        }

        /* LOGIN */
        .nav-auth {
            display: inline-block;
            color: var(--raspberry) !important;
            font-weight: 600;
            text-decoration: none;
            margin-left: 18px;
            transition: .3s;
        }

        .nav-auth:hover {
            color: var(--raspberry-dark) !important;
        }

        /* DAFTAR DAN LOGOUT */
        .nav-register {
            display: inline-block;
            background: #F8E5EC;
            color: var(--raspberry-dark) !important;
            border: none;
            border-radius: 30px;
            padding: 11px 20px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .3s;
            margin-left: 12px;
        }

        .nav-register:hover {
            background: #F1D1DD;
            color: var(--raspberry-dark) !important;
        }

        /* TOMBOL RESERVASI */
        .btn-reservasi {
            display: inline-block;
            background: var(--raspberry) !important;
            color: white !important;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none !important;
            border: none;
            transition: all .3s ease;
            margin-left: 12px;
        }

        .btn-reservasi:hover {
            background: var(--raspberry-dark) !important;
            color: white !important;
        }

        .btn-snap {
            background: var(--raspberry);
            color: white;
            padding: 12px 25px;
            border-radius: 30px;
            border: none;
            display: inline-block;
            transition: .3s;
        }

        .btn-snap:hover {
            background: var(--raspberry-dark);
            color: white;
        }

        /* HERO */
        .hero {
            min-height: 650px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(0,0,0,.55), rgba(0,0,0,.12)),
                url('{{ asset('aperture/img/hero.jpg') }}') center/cover no-repeat;
            color: white;
        }

        .hero h1 {
            font-size: clamp(42px, 6vw, 76px);
            max-width: 750px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            max-width: 550px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .section-padding {
            padding: 90px 0;
        }

        .section-label {
            color: var(--raspberry);
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 13px;
        }

        .section-title {
            font-size: clamp(32px, 4vw, 48px);
            margin: 12px 0 20px;
        }

        .intro-section {
            background: var(--pistachio);
        }

        /* PACKAGE */
        .package-card {
            height: 100%;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,.06);
            transition: .3s;
        }

        .package-card:hover {
            transform: translateY(-7px);
        }

        .package-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }

        .package-content {
            padding: 24px;
        }

        .package-price {
            color: var(--raspberry);
            font-size: 23px;
            font-weight: 700;
        }

        /* GALLERY */
        .gallery-item {
            width: 100%;
            height: 270px;
            object-fit: cover;
            border-radius: 14px;
            transition: .3s;
        }

        .gallery-item:hover {
            transform: scale(1.02);
        }

        /* ABOUT */
        .about-section {
            background: #F8F4EC;
        }

        .about-image {
            width: 100%;
            height: 450px;
            object-fit: cover;
            border-radius: 20px;
        }

        /* CONTACT */
        .contact-section {
            background: var(--pistachio);
        }

        /* FOOTER */
        .footer {
            background: #292929;
            color: white;
            padding: 50px 0 25px;
        }

        .footer h3 {
            color: var(--pistachio);
        }

        .footer a {
            color: white;
            transition: .3s;
        }

        .footer a:hover {
            color: var(--pistachio);
        }

        .empty-data {
            background: white;
            padding: 35px;
            border-radius: 15px;
            text-align: center;
        }

        @media (max-width: 991px) {
            .navbar .nav-link {
                margin-left: 0;
                padding: 10px 0;
            }

            .nav-auth {
                margin: 10px 0;
            }

            .nav-register {
                margin: 8px 0;
            }

            .btn-reservasi {
                margin: 10px 0;
            }
        }

        @media (max-width: 768px) {
            .hero {
                min-height: 550px;
            }

            .section-padding {
                padding: 60px 0;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            Snatch Studio
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNavbar"
            aria-controls="mainNavbar" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="#home">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">Tentang</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#packages">Paket Foto</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#gallery">Galeri</a>
                </li>

                <!-- KONTAK LANGSUNG KE WHATSAPP -->
                <li class="nav-item">
                    <a class="nav-link"
                       href="https://wa.me/6282129695473?text={{ urlencode('Halo Snatch Studio, saya ingin bertanya mengenai layanan foto studio.') }}"
                       target="_blank"
                       rel="noopener noreferrer">
                        Kontak
                    </a>
                </li>

                <!-- JIKA BELUM LOGIN -->
                @guest

                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-auth">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="nav-register">
                            Daftar
                        </a>
                    </li>

                @else

                    <!-- JIKA LOGIN SEBAGAI ADMIN -->
                    @if (auth()->user()->role === 'admin')

                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-auth">
                                Dashboard Admin
                            </a>
                        </li>

                    <!-- JIKA LOGIN SEBAGAI CUSTOMER -->
                    @else

                        <li class="nav-item">
                            <a href="{{ route('bookings.index') }}" class="nav-auth">
                                Reservasi Saya
                            </a>
                        </li>

                    @endif

                    <!-- LOGOUT -->
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-register">
                                Logout
                            </button>
                        </form>
                    </li>

                @endguest

                <!-- TOMBOL RESERVASI SEKARANG -->
                <li class="nav-item">
                    <a href="{{ route('packages.index') }}" class="btn-reservasi">
                        Reservasi Sekarang
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero" id="home">
    <div class="container">
        <div class="col-lg-8">

            <span class="section-label text-white">
                Capture Your Beautiful Moments
            </span>

            <h1>Setiap Momen Punya Ceritanya Sendiri.</h1>

            <p>
                Abadikan momen berharga bersama Snatch Studio.
                Ciptakan kenangan indah melalui pengalaman fotografi
                yang nyaman, kreatif, dan berkesan.
            </p>

            <a href="#packages" class="btn-snap">
                Jelajahi Paket Foto
            </a>

        </div>
    </div>
</section>

<!-- INTRO -->
<section class="section-padding intro-section">
    <div class="container text-center">

        <span class="section-label">Welcome to Snatch Studio</span>

        <h2 class="section-title">Lebih dari Sekadar Foto</h2>

        <p class="mx-auto" style="max-width: 750px; line-height: 1.9;">
            Kami percaya setiap foto menyimpan cerita dan kenangan.
            Snatch Studio hadir untuk membantu kamu mengabadikan
            momen spesial melalui hasil foto yang penuh makna.
        </p>

    </div>
</section>

<!-- ABOUT -->
<section class="section-padding about-section" id="about">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <img src="{{ asset('aperture/img/about.jpg') }}"
                    alt="Tentang Snatch Studio" class="about-image">
            </div>

            <div class="col-lg-6">

                <span class="section-label">About Us</span>

                <h2 class="section-title">
                    Ciptakan Kenangan yang Tidak Terlupakan
                </h2>

                <p style="line-height: 1.9;">
                    Snatch Studio merupakan layanan foto studio yang
                    menyediakan berbagai pilihan paket fotografi
                    untuk kebutuhan personal maupun bersama orang tersayang.
                </p>

                <p style="line-height: 1.9;">
                    Dengan suasana studio yang nyaman dan konsep foto
                    yang menarik, kami ingin menjadikan setiap sesi
                    fotografi sebagai pengalaman yang menyenangkan.
                </p>

                <a href="#packages" class="btn-snap mt-3">
                    Lihat Paket Kami
                </a>

            </div>
        </div>
    </div>
</section>

<!-- PACKAGES -->
<section class="section-padding" id="packages">
    <div class="container">

        <div class="text-center mb-5">

            <span class="section-label">Our Packages</span>

            <h2 class="section-title">Pilih Paket Foto Favoritmu</h2>

            <p>
                Temukan paket fotografi yang sesuai dengan kebutuhanmu.
            </p>

        </div>

        <div class="row g-4">

            @forelse ($packages as $package)

                <div class="col-md-6 col-lg-4">
                    <div class="package-card">

                        @if ($package->image)
                            <img src="{{ asset('storage/' . $package->image) }}"
                                alt="{{ $package->name }}">
                        @else
                            <img src="{{ asset('aperture/img/featured.jpg') }}"
                                alt="{{ $package->name }}">
                        @endif

                        <div class="package-content">

                            <span class="section-label">
                                {{ $package->category->name ?? 'Paket Foto' }}
                            </span>

                            <h3 class="mt-2">{{ $package->name }}</h3>

                            <p>
                                {{ $package->description ?? 'Paket fotografi untuk mengabadikan momen spesialmu.' }}
                            </p>

                            <p class="package-price">
                                Rp {{ number_format($package->price, 0, ',', '.') }}
                            </p>

                            <p class="text-muted">
                                Durasi: {{ $package->duration_minutes }} menit
                            </p>

                            <p class="text-muted">
                                Maksimal {{ $package->max_people }} orang
                            </p>

                            <a href="{{ route('packages.show', $package->id) }}" class="btn-snap">
                                Lihat Detail
                            </a>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="empty-data">
                        <h4>Belum Ada Paket Foto</h4>
                        <p class="mb-0">
                            Paket foto akan segera tersedia.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>
    </div>
</section>

<!-- GALLERY -->
<section class="section-padding intro-section" id="gallery">
    <div class="container">

        <div class="text-center mb-5">

            <span class="section-label">Our Gallery</span>

            <h2 class="section-title">Cerita dalam Setiap Bingkai</h2>

            <p>Beberapa momen yang berhasil kami abadikan.</p>

        </div>

        <div class="row g-4">

            @forelse ($galleries as $gallery)

                <div class="col-6 col-lg-3">
                    <img
                        src="{{ asset('storage/' . $gallery->image_path) }}"
                        alt="{{ $gallery->title }}"
                        class="gallery-item"
                        loading="lazy">
                </div>

            @empty

                <div class="col-12">
                    <div class="empty-data">
                        <h4>Galeri Belum Tersedia</h4>
                        <p class="mb-0">
                            Foto-foto pilihan akan segera ditampilkan di sini.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>
    </div>
</section>

<!-- FEATURED -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <span class="section-label">Make Your Moment Special</span>

                <h2 class="section-title">
                    Simpan Kenangan, Ceritakan Kembali.
                </h2>

                <p style="line-height: 1.9;">
                    Bukan hanya tentang mengambil gambar,
                    tetapi juga tentang mengabadikan cerita,
                    ekspresi, dan kebahagiaan dalam satu bingkai.
                </p>

                <a href="{{ route('packages.index') }}" class="btn-snap">
                    Mulai Reservasi
                </a>

            </div>

            <div class="col-lg-6">
                <img src="{{ asset('aperture/img/featured.jpg') }}"
                    alt="Featured Snatch Studio"
                    class="about-image">
            </div>

        </div>
    </div>
</section>

<!-- CONTACT -->
<section class="section-padding contact-section" id="contact">
    <div class="container text-center">

        <span class="section-label">Get In Touch</span>

        <h2 class="section-title">Siap Mengabadikan Momenmu?</h2>

        <p class="mx-auto mb-4" style="max-width: 650px;">
            Tertarik dengan paket foto kami?
            Hubungi Snatch Studio melalui WhatsApp untuk mendapatkan
            informasi lebih lanjut mengenai paket dan reservasi.
        </p>

        <!-- TOMBOL WHATSAPP -->
        <a
            href="https://wa.me/6282129695473?text={{ urlencode('Halo Snatch Studio, saya tertarik dengan paket foto yang tersedia. Boleh minta informasi lebih lanjut?') }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn-snap">
            Tanya Paket via WhatsApp
        </a>

    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">

        <div class="row g-4">

            <div class="col-md-6">

                <h3>Snatch Studio.</h3>

                <p class="mt-3">
                    Abadikan momen, simpan kenangan.
                    Setiap foto memiliki cerita.
                </p>

                <!-- NOMOR WHATSAPP -->
                <p class="mt-3">
                    WhatsApp:
                    <a
                        href="https://wa.me/6282129695473"
                        target="_blank"
                        rel="noopener noreferrer">
                        0821-2969-5473
                    </a>
                </p>

            </div>

            <div class="col-md-6">

                <h5>Jelajahi</h5>

                <ul class="list-unstyled mt-3">

                    <li class="mb-2">
                        <a href="#home">Beranda</a>
                    </li>

                    <li class="mb-2">
                        <a href="#about">Tentang Kami</a>
                    </li>

                    <li class="mb-2">
                        <a href="#packages">Paket Foto</a>
                    </li>

                    <li class="mb-2">
                        <a href="#gallery">Galeri</a>
                    </li>

                    @auth
                        @if (auth()->user()->role === 'customer')
                            <li class="mb-2">
                                <a href="{{ route('bookings.index') }}">
                                    Reservasi Saya
                                </a>
                            </li>
                        @endif
                    @endauth

                </ul>
            </div>

        </div>

        <hr class="border-light">

        <div class="text-center">
            <p class="mb-0">
                &copy; {{ date('Y') }} Snatch Studio. All Rights Reserved.
            </p>
        </div>

    </div>
</footer>

<!-- Bootstrap JS -->
<script src="{{ asset('aperture/js/vendor/bootstrap.bundle.min.js') }}"></script>

<!-- Aperture JS -->
<script src="{{ asset('aperture/js/main.js') }}"></script>

</body>
</html>
