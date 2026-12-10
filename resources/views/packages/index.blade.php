<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilihan Paket Foto - Snatch Studio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --raspberry: #C94F78;
            --raspberry-dark: #A83D63;
            --pistachio: #DDE8C5;
            --pistachio-dark: #A8BC83;
            --cream: #FFFDF8;
            --dark: #292929;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--dark);
            font-family: 'DM Sans', sans-serif;
        }

        .navbar-custom {
            background: var(--cream);
            padding: 18px 0;
            border-bottom: 1px solid #eee;
        }

        .navbar-brand {
            color: var(--raspberry) !important;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: bold;
        }

        /* TOMBOL KEMBALI */
        .back-home {
            display: inline-block;
            background: var(--raspberry);
            color: white !important;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            border: none;
            transition: all .3s ease;
        }

        .back-home:hover {
            background: var(--raspberry-dark);
            color: white !important;
        }

        .package-page {
            padding: 65px 0 80px;
            min-height: 80vh;
        }

        .package-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .package-heading span {
            display: inline-block;
            background: var(--pistachio);
            color: #52613d;
            padding: 7px 18px;
            border-radius: 30px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .package-heading h1 {
            color: var(--dark);
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .package-heading p {
            color: #777;
        }

        .package-card img {
        width: 100%;
        height: 260px;
        object-fit: contain;
        background: #f5f5f5;
        }

        .package-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,.10);
        }

        /* FOTO PAKET DIPERBESAR */
        .package-card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
        }

        .package-content {
            padding: 23px;
        }

        /* BADGE KATEGORI DIPERKECIL */
        .package-category {
            display: inline-block;
            background: var(--pistachio);
            color: #52613d;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 10px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .package-content h4 {
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .package-description {
            color: #777;
            font-size: 14px;
            min-height: 42px;
        }

        .package-price {
            color: var(--raspberry);
            font-size: 21px;
            font-weight: 700;
            margin: 17px 0;
        }

        .package-info {
            color: #777;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .btn-detail {
            display: inline-block;
            width: 100%;
            text-align: center;
            background: var(--raspberry);
            color: white;
            padding: 11px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-detail:hover {
            background: var(--raspberry-dark);
            color: white;
        }

        .empty-package {
            text-align: center;
            padding: 55px 20px;
            background: white;
            border-radius: 15px;
        }

        .empty-package h4 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 12px;
        }

        .footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 22px 15px;
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .package-heading h1 {
                font-size: 30px;
            }

            .package-page {
                padding-top: 45px;
            }

            .package-card img {
                height: 230px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">

            <a href="{{ route('home') }}" class="navbar-brand">
                Snatch Studio
            </a>

            <a href="{{ route('home') }}" class="back-home">
                Kembali
            </a>

        </div>
    </nav>

    <!-- Daftar Paket -->
    <section class="package-page">
        <div class="container">

            <div class="package-heading">
                <span>SNATCH STUDIO</span>
                <h1>Pilihan Paket Foto</h1>
                <p>
                    Temukan paket foto yang paling sesuai untuk
                    mengabadikan momen spesialmu.
                </p>
            </div>

            <div class="row g-4">

                @forelse ($packages as $package)

                    <div class="col-lg-4 col-md-6">
                        <div class="package-card">

                            <img
                                src="{{ $package->image ? asset('storage/'.$package->image) : asset('aperture/img/featured.jpg') }}"
                                alt="{{ $package->name }}"
                            >

                            <div class="package-content">

                                @if ($package->category)
                                    <span class="package-category">
                                        {{ $package->category->name }}
                                    </span>
                                @endif

                                <h4>{{ $package->name }}</h4>

                                <p class="package-description">
                                    {{ \Illuminate\Support\Str::limit($package->description, 100) }}
                                </p>

                                <div class="package-price">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </div>

                                <div class="package-info">
                                    <div>
                                        Durasi:
                                        {{ $package->duration_minutes }} menit
                                    </div>

                                    <div>
                                        Maksimal:
                                        {{ $package->max_people }} orang
                                    </div>
                                </div>

                                <a
                                    href="{{ route('packages.show', $package->id) }}"
                                    class="btn-detail"
                                >
                                    Lihat Detail
                                </a>

                            </div>
                        </div>
                    </div>

                @empty

                    <div class="col-12">
                        <div class="empty-package">
                            <h4>Belum Ada Paket Foto</h4>

                            <p class="text-muted mb-0">
                                Saat ini belum ada paket foto yang tersedia.
                                Silakan kembali lagi nanti.
                            </p>
                        </div>
                    </div>

                @endforelse

            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        © {{ date('Y') }} Snatch Studio. All Rights Reserved.
    </footer>

</body>
</html>
