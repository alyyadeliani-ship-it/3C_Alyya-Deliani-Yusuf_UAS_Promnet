<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Saya - Snatch Studio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --pink: #C94F78;
            --pink-dark: #A83D63;
            --pistachio: #DDE8C5;
            --cream: #FFFDF8;
            --dark: #292929;
        }

        body {
            background: var(--cream);
            color: var(--dark);
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: var(--cream);
            padding: 18px 0;
        }

        .brand {
            color: var(--pink);
            font-family: Georgia, serif;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .header {
            background: var(--pistachio);
            padding: 45px 15px;
            text-align: center;
        }

        .header h2 {
            font-family: Georgia, serif;
            font-weight: bold;
        }

        .main-container {
            max-width: 1050px;
            margin: 45px auto;
            min-height: 400px;
        }

        .booking-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .booking-code {
            color: var(--pink);
            font-weight: bold;
        }

        .package-name {
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0;
        }

        .info-label {
            color: #888;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: 600;
        }

        .price {
            color: var(--pink);
            font-size: 20px;
            font-weight: bold;
        }

        .btn-pink {
            background: var(--pink);
            color: white;
            padding: 10px 22px;
            border-radius: 25px;
            text-decoration: none;
            display: inline-block;
            border: none;
            transition: .3s;
        }

        .btn-pink:hover {
            background: var(--pink-dark);
            color: white;
        }

        .status {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-pending {
            background: #fff0d6;
            color: #946200;
        }

        .status-confirmed {
            background: #d9f3e3;
            color: #197443;
        }

        .status-completed {
            background: #dce9ff;
            color: #285a9c;
        }

        .status-cancelled {
            background: #ffe0e0;
            color: #b02a37;
        }

        .status-paid {
            background: #d9f3e3;
            color: #197443;
        }

        .status-failed,
        .status-refunded {
            background: #ffe0e0;
            color: #b02a37;
        }

        .empty-data {
            background: white;
            padding: 55px 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
        }

        .footer {
            background: var(--pistachio);
            padding: 20px;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .booking-card {
                padding: 18px;
            }

            .booking-action {
                margin-top: 20px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('home') }}" class="brand">Snatch Studio</a>

        <a href="{{ route('home') }}" class="text-muted text-decoration-none">
            ← Kembali ke Beranda
        </a>
    </div>
</nav>

<!-- HEADER -->
<section class="header">
    <h2>Reservasi Saya</h2>
    <p class="mb-0">Lihat dan pantau semua reservasi foto kamu di sini.</p>
</section>

<!-- DAFTAR RESERVASI -->
<div class="container main-container">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @forelse ($bookings as $booking)

        <div class="booking-card">

            <div class="row align-items-center">

                <!-- INFORMASI PAKET -->
                <div class="col-lg-4 col-md-6">

                    <div class="booking-code">
                        {{ $booking->booking_code }}
                    </div>

                    <div class="package-name">
                        {{ $booking->package->name ?? 'Paket tidak tersedia' }}
                    </div>

                    <div class="text-muted small">
                        Dipesan pada
                        {{ $booking->created_at->format('d/m/Y') }}
                    </div>

                </div>

                <!-- INFORMASI TANGGAL -->
                <div class="col-lg-2 col-md-6 mt-3 mt-md-0">

                    <div class="info-label">Tanggal Reservasi</div>

                    <div class="info-value">
                        {{ $booking->booking_date->format('d M Y') }}
                    </div>

                    <div class="text-muted small mt-1">
                        {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                        -
                        {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                    </div>

                </div>

                <!-- STATUS RESERVASI -->
                <div class="col-lg-2 col-md-6 mt-3 mt-lg-0">

                    <div class="info-label">Status Reservasi</div>

                    @if ($booking->status === 'pending')
                        <span class="status status-pending">Pending</span>
                    @elseif ($booking->status === 'confirmed')
                        <span class="status status-confirmed">Confirmed</span>
                    @elseif ($booking->status === 'completed')
                        <span class="status status-completed">Completed</span>
                    @elseif ($booking->status === 'cancelled')
                        <span class="status status-cancelled">Cancelled</span>
                    @else
                        <span class="status status-pending">
                            {{ ucfirst($booking->status) }}
                        </span>
                    @endif

                </div>

                <!-- INFORMASI PEMBAYARAN -->
                <div class="col-lg-2 col-md-6 mt-3 mt-lg-0">

                    <div class="info-label">Pembayaran</div>

                    @if ($booking->payment)

                        @if ($booking->payment->status === 'paid')
                            <span class="status status-paid">Paid</span>
                        @elseif ($booking->payment->status === 'refunded')
                            <span class="status status-refunded">Refunded</span>
                        @elseif ($booking->payment->status === 'failed')
                            <span class="status status-failed">Failed</span>
                        @else
                            <span class="status status-pending">
                                Pending
                            </span>
                        @endif

                        <div class="text-muted small mt-1">
                            {{ $booking->payment->payment_method === 'bank_transfer'
                                ? 'Transfer Bank'
                                : 'Bayar di Studio' }}
                        </div>

                    @else

                        <span class="text-muted small">
                            Belum tersedia
                        </span>

                    @endif

                </div>

                <!-- TOTAL DAN TOMBOL -->
                <div class="col-lg-2 col-md-12 booking-action text-lg-end">

                    <div class="info-label">Total Pembayaran</div>

                    <div class="price mb-3">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </div>

                    <a href="{{ route('bookings.show', $booking->id) }}"
                        class="btn-pink">
                        Lihat Detail
                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="empty-data">

            <h4>Belum Ada Reservasi</h4>

            <p class="text-muted mt-2">
                Kamu belum memiliki reservasi foto di Snatch Studio.
            </p>

            <a href="{{ route('home') }}#packages" class="btn-pink mt-3">
                Pilih Paket Foto
            </a>

        </div>

    @endforelse

    <!-- PAGINATION -->
    <div class="d-flex justify-content-center mt-4">
        {{ $bookings->links('pagination::bootstrap-5') }}
    </div>

</div>

<!-- FOOTER -->
<footer class="footer">
    &copy; {{ date('Y') }} Snatch Studio. All Rights Reserved.
</footer>

</body>
</html>