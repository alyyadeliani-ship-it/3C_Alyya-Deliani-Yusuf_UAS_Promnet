<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Reservasi - Snatch Studio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --pink: #C94F78;
            --pink-dark: #A83D63;
            --pistachio: #DDE8C5;
            --cream: #FFFDF8;
        }

        body {
            background: var(--cream);
            font-family: Arial, sans-serif;
            color: #333;
        }

        .navbar {
            background: white;
            padding: 18px 0;
        }

        .brand {
            color: var(--pink);
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .header {
            background: var(--pistachio);
            padding: 35px 15px;
            text-align: center;
        }

        .container-detail {
            max-width: 750px;
            margin: 40px auto;
        }

        .card-detail {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
        }

        .booking-code {
            color: var(--pink);
            font-size: 22px;
            font-weight: bold;
        }

        .section-title {
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .info-label {
            color: #777;
        }

        .price {
            color: var(--pink);
            font-size: 22px;
            font-weight: bold;
        }

        .btn-pink {
            background: var(--pink);
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-pink:hover {
            background: var(--pink-dark);
            color: white;
        }

        .btn-danger-custom {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 8px;
        }

        .btn-danger-custom:hover {
            background: #bb2d3b;
            color: white;
        }

        .status {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 20px;
            background: #fff0d6;
            color: #946200;
            font-size: 13px;
            font-weight: bold;
        }

        .footer {
            background: var(--pistachio);
            padding: 18px;
            text-align: center;
            margin-top: 60px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('home') }}" class="brand">Snatch Studio</a>
        <a href="{{ route('home') }}" class="text-muted text-decoration-none">
            ← Kembali ke Beranda
        </a>
    </div>
</nav>

<section class="header">
    <h2>Detail Reservasi</h2>
    <p class="mb-0">Terima kasih telah melakukan reservasi di Snatch Studio.</p>
</section>

<div class="container container-detail">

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

    <div class="card-detail">

        <div class="text-center mb-4">
            <p class="text-muted mb-1">Kode Reservasi</p>
            <div class="booking-code">
                {{ $booking->booking_code }}
            </div>

            <span class="status mt-2">
                {{ ucfirst($booking->status) }}
            </span>
        </div>

        <hr>

        <h5 class="section-title">Informasi Paket</h5>

        <div class="info-row">
            <span class="info-label">Nama Paket</span>
            <strong>{{ $booking->package->name }}</strong>
        </div>

        <div class="info-row">
            <span class="info-label">Durasi</span>
            <strong>{{ $booking->package->duration_minutes }} menit</strong>
        </div>

        <div class="info-row">
            <span class="info-label">Jumlah Orang</span>
            <strong>{{ $booking->number_of_people }} orang</strong>
        </div>

        <h5 class="section-title">Informasi Reservasi</h5>

        <div class="info-row">
            <span class="info-label">Tanggal</span>
            <strong>{{ $booking->booking_date->format('d F Y') }}</strong>
        </div>

        <div class="info-row">
            <span class="info-label">Jam Mulai</span>
            <strong>{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}</strong>
        </div>

        <div class="info-row">
            <span class="info-label">Jam Selesai</span>
            <strong>{{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</strong>
        </div>

        <div class="info-row">
            <span class="info-label">Catatan</span>
            <strong>{{ $booking->notes ?: '-' }}</strong>
        </div>

        <h5 class="section-title">Informasi Pembayaran</h5>

        @if ($booking->payment)

            <div class="info-row">
                <span class="info-label">Metode Pembayaran</span>
                <strong>
                    {{ $booking->payment->payment_method === 'bank_transfer'
                        ? 'Transfer Bank'
                        : 'Bayar di Studio' }}
                </strong>
            </div>

            <div class="info-row">
                <span class="info-label">Status Pembayaran</span>
                <strong>{{ ucfirst($booking->payment->status) }}</strong>
            </div>

            <div class="info-row">
                <span class="info-label">Total Pembayaran</span>
                <span class="price">
                    Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}
                </span>
            </div>

            @if ($booking->payment->payment_method === 'bank_transfer')

                <h5 class="section-title">Bukti Pembayaran</h5>

                @if ($booking->payment->proof_image)

                    <div class="alert alert-success">
                        Bukti pembayaran sudah diunggah.
                    </div>

                    <img
                        src="{{ asset('storage/' . $booking->payment->proof_image) }}"
                        alt="Bukti Pembayaran"
                        class="img-fluid rounded mb-3"
                        style="max-height: 300px;">

                @elseif ($booking->payment->status !== 'paid')

                    <p class="text-muted">
                        Silakan unggah bukti transfer setelah melakukan pembayaran.
                    </p>

                    <form
                        action="{{ route('payments.uploadProof', $booking->payment->id) }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Pilih Bukti Transfer</label>

                            <input
                                type="file"
                                name="proof_image"
                                class="form-control"
                                accept="image/*"
                                required>
                        </div>

                        @error('proof_image')
                            <div class="text-danger mb-3">
                                {{ $message }}
                            </div>
                        @enderror

                        <button type="submit" class="btn-pink">
                            Unggah Bukti Pembayaran
                        </button>
                    </form>

                @endif

            @endif

        @else

            <p class="text-muted">Data pembayaran belum tersedia.</p>

        @endif

        <hr class="my-4">

        <div class="text-center">

            <a href="{{ route('home') }}" class="btn-pink">
                Kembali ke Beranda
            </a>

            @if (
                $booking->status === 'pending' &&
                (!$booking->payment || $booking->payment->status !== 'paid')
            )
                <form
                    action="{{ route('bookings.cancel', $booking->id) }}"
                    method="POST"
                    class="mt-3"
                    onsubmit="return confirm('Apakah kamu yakin ingin membatalkan reservasi ini?');">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn-danger-custom">
                        Batalkan Reservasi
                    </button>
                </form>
            @endif

        </div>

    </div>
</div>

<footer class="footer">
    &copy; {{ date('Y') }} Snatch Studio. All Rights Reserved.
</footer>

</body>
</html>
