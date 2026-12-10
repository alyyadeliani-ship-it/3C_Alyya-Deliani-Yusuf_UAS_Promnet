<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $package->name }} - Snatch Studio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --raspberry: #C94F78;
            --raspberry-dark: #A83D63;
            --pistachio: #DDE8C5;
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

        /* TOMBOL KEMBALI KE PAKET */
        .back-link {
            display: inline-block;
            background: var(--raspberry);
            color: white !important;
            padding: 12px 25px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all .3s ease;
        }

        .back-link:hover {
            background: var(--raspberry-dark);
            color: white !important;
            transform: translateY(-2px);
        }

        .detail-section {
            padding: 65px 0 80px;
        }

        .detail-image {
            width: 100%;
            height: 430px;
            object-fit: cover;
            border-radius: 16px;
        }

        .package-category {
            display: inline-block;
            background: var(--pistachio);
            color: #52613d;
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 17px;
        }

        .detail-title {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .detail-description {
            color: #777;
            line-height: 1.9;
            margin-bottom: 25px;
        }

        .price-box {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .price-label {
            color: #777;
            font-size: 14px;
        }

        .package-price {
            color: var(--raspberry);
            font-size: 28px;
            font-weight: bold;
            margin: 5px 0 0;
        }

        .info-box {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .info-box h5 {
            font-weight: bold;
            margin-bottom: 18px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-item span:first-child {
            color: #777;
        }

        .info-item span:last-child {
            font-weight: 600;
            text-align: right;
        }

        .facility-list {
            padding-left: 20px;
            color: #666;
            line-height: 2;
        }

        .btn-booking {
            display: block;
            width: 100%;
            text-align: center;
            background: var(--raspberry);
            color: white;
            padding: 14px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: .3s;
        }

        .btn-booking:hover {
            background: var(--raspberry-dark);
            color: white;
        }

        .footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 22px 15px;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .detail-image {
                height: 280px;
                margin-bottom: 30px;
            }

            .detail-title {
                font-size: 29px;
            }

            .navbar-brand {
                font-size: 21px;
            }

            .back-link {
                padding: 10px 17px;
                font-size: 12px;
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

            <a href="{{ route('packages.index') }}" class="back-link">
                Kembali ke Paket
            </a>

        </div>
    </nav>

    <!-- Detail Paket -->
    <section class="detail-section">
        <div class="container">
            <div class="row g-5 align-items-start">

                <!-- Gambar Paket -->
                <div class="col-lg-6">
                    <img
                        src="{{ $package->image ? asset('storage/'.$package->image) : asset('aperture/img/featured.jpg') }}"
                        alt="{{ $package->name }}"
                        class="detail-image"
                    >
                </div>

                <!-- Informasi Paket -->
                <div class="col-lg-6">

                    @if ($package->category)
                        <span class="package-category">
                            {{ $package->category->name }}
                        </span>
                    @endif

                    <h1 class="detail-title">
                        {{ $package->name }}
                    </h1>

                    <p class="detail-description">
                        {{ $package->description ?: 'Nikmati pengalaman foto terbaik bersama Snatch Studio.' }}
                    </p>

                    <!-- Harga -->
                    <div class="price-box">
                        <div class="price-label">Harga Paket</div>

                        <div class="package-price">
                            Rp {{ number_format($package->price, 0, ',', '.') }}
                        </div>
                    </div>

                    <!-- Informasi -->
                    <div class="info-box">
                        <h5>Informasi Paket</h5>

                        <div class="info-item">
                            <span>Durasi Foto</span>
                            <span>{{ $package->duration_minutes }} menit</span>
                        </div>

                        <div class="info-item">
                            <span>Maksimal Orang</span>
                            <span>{{ $package->max_people }} orang</span>
                        </div>
                    </div>

                    <!-- Fasilitas -->
                    @if (is_array($package->facilities) && count($package->facilities) > 0)
                        <div class="info-box">
                            <h5>Fasilitas Paket</h5>

                            <ul class="facility-list mb-0">
                                @foreach ($package->facilities as $facility)
                                    <li>{{ $facility }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Tombol Reservasi -->
                    <a
                        href="{{ route('bookings.create', $package->id) }}"
                        class="btn-booking"
                    >
                        Reservasi Paket Ini
                    </a>

                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        © {{ date('Y') }} Snatch Studio. All Rights Reserved.
    </footer>

</body>
</html>
