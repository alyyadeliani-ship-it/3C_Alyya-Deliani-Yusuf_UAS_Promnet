<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Paket - Snatch Studio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --pink: #C94F78;
            --pink-dark: #A83D63;
            --pistachio: #DDE8C5;
            --cream: #FFFDF8;
            --dark: #292929;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--cream);
            color: var(--dark);
            font-family: 'DM Sans', sans-serif;
            margin: 0;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', serif;
        }

        /* NAVBAR */
        .navbar-custom {
            background: var(--cream);
            padding: 18px 0;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }

        .brand {
            color: var(--pink);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .brand:hover {
            color: var(--pink-dark);
        }

        /* TOMBOL KEMBALI */
        .btn-back {
            display: inline-block;
            background: var(--pink);
            color: white;
            padding: 11px 22px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-back:hover {
            background: var(--pink-dark);
            color: white;
            transform: translateY(-2px);
        }

        /* HEADER */
        .page-header {
            background: var(--pistachio);
            padding: 55px 20px;
            text-align: center;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-weight: bold;
            margin-bottom: 10px;
        }

        /* FORM CARD */
        .booking-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }

        .package-card {
            background: var(--cream);
            border: 1px solid #eee;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 25px;
        }

        .package-price {
            color: var(--pink);
            font-size: 25px;
            font-weight: bold;
        }

        /* FORM */
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            padding: 12px;
            border-radius: 9px;
            border: 1px solid #ddd;
            font-family: 'DM Sans', sans-serif;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 0.2rem rgba(201,79,120,0.12);
        }

        /* TOMBOL KONFIRMASI */
        .btn-booking {
            background: var(--pink);
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 30px;
            font-weight: bold;
            width: 100%;
            transition: .3s;
        }

        .btn-booking:hover {
            background: var(--pink-dark);
            color: white;
        }

        /* FOOTER */
        footer {
            background: var(--pistachio);
            padding: 20px;
            text-align: center;
            margin-top: 60px;
        }

        @media (max-width: 576px) {
            .navbar-custom {
                padding: 15px 0;
            }

            .brand {
                font-size: 21px;
            }

            .btn-back {
                padding: 9px 14px;
                font-size: 13px;
            }

            .booking-card {
                padding: 20px;
            }

            .page-header {
                padding: 40px 15px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">

            <a href="{{ route('home') }}" class="brand">
                Snatch Studio
            </a>

            <a href="{{ route('packages.index') }}" class="btn-back">
                Kembali ke Paket
            </a>

        </div>
    </nav>

    <!-- HEADER -->
    <section class="page-header">
        <h1>Formulir Reservasi</h1>
        <p class="mb-0">
            Lengkapi informasi berikut untuk memesan sesi foto kamu.
        </p>
    </section>

    <!-- FORM RESERVASI -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="booking-card">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Reservasi belum berhasil.</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- INFORMASI PAKET -->
                    <h4 class="fw-bold mb-3">Paket yang Dipilih</h4>

                    <div class="package-card">

                        <h5 class="fw-bold">{{ $package->name }}</h5>

                        <p class="text-muted mb-2">
                            {{ $package->description }}
                        </p>

                        <div class="package-price mb-3">
                            Rp {{ number_format($package->price, 0, ',', '.') }}
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Durasi Foto</small>
                                <div class="fw-semibold">
                                    {{ $package->duration_minutes }} menit
                                </div>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Maksimal Orang</small>
                                <div class="fw-semibold">
                                    {{ $package->max_people }} orang
                                </div>
                            </div>

                        </div>

                        @if ($package->facilities)
                            <hr>

                            <small class="text-muted">Fasilitas Paket</small>

                            <ul class="mb-0 mt-2">
                                @foreach ($package->facilities as $facility)
                                    <li>{{ $facility }}</li>
                                @endforeach
                            </ul>
                        @endif

                    </div>

                    <!-- FORM INPUT -->
                    <h4 class="fw-bold mb-3">Informasi Reservasi</h4>

                    <form action="{{ route('bookings.store', $package->id) }}" method="POST">
                        @csrf

                        <!-- TANGGAL -->
                        <div class="mb-3">
                            <label class="form-label">Tanggal Reservasi</label>

                            <input
                                type="date"
                                name="booking_date"
                                class="form-control"
                                min="{{ date('Y-m-d') }}"
                                value="{{ old('booking_date') }}"
                                required
                            >

                            <small class="text-muted">
                                Weekday: 09.00–20.00 | Weekend: 10.00–19.00
                            </small>
                        </div>

                        <!-- JAM -->
                        <div class="mb-3">
                            <label class="form-label">Jam Mulai Sesi Foto</label>

                            <input
                                type="time"
                                name="start_time"
                                class="form-control"
                                value="{{ old('start_time') }}"
                                required
                            >

                            <small class="text-muted">
                                Durasi sesi akan menyesuaikan paket yang dipilih.
                            </small>
                        </div>

                        <!-- JUMLAH ORANG -->
                        <div class="mb-3">
                            <label class="form-label">Jumlah Orang</label>

                            <input
                                type="number"
                                name="number_of_people"
                                class="form-control"
                                min="1"
                                max="{{ $package->max_people }}"
                                value="{{ old('number_of_people', 1) }}"
                                required
                            >

                            <small class="text-muted">
                                Maksimal {{ $package->max_people }} orang.
                            </small>
                        </div>

                        <!-- METODE PEMBAYARAN -->
                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>

                            <select name="payment_method" class="form-select" required>
                                <option value="">-- Pilih Metode Pembayaran --</option>

                                <option value="bank_transfer"
                                    {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                                    Transfer Bank
                                </option>

                                <option value="pay_at_studio"
                                    {{ old('payment_method') == 'pay_at_studio' ? 'selected' : '' }}>
                                    Bayar di Studio
                                </option>
                            </select>
                        </div>

                        <!-- CATATAN -->
                        <div class="mb-4">
                            <label class="form-label">
                                Catatan Tambahan (Opsional)
                            </label>

                            <textarea
                                name="notes"
                                class="form-control"
                                rows="3"
                                placeholder="Tuliskan permintaan khusus jika ada..."
                            >{{ old('notes') }}</textarea>
                        </div>

                        <!-- TOTAL -->
                        <div class="package-card mb-4">

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Total Pembayaran</span>

                                <span class="package-price">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <small class="text-muted">
                                Total harga mengikuti paket yang dipilih.
                            </small>

                        </div>

                        <!-- TOMBOL KONFIRMASI -->
                        <button type="submit" class="btn-booking">
                            Konfirmasi Reservasi
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <p class="mb-0">
            © {{ date('Y') }} Snatch Studio. All Rights Reserved.
        </p>
    </footer>

</body>
</html>
