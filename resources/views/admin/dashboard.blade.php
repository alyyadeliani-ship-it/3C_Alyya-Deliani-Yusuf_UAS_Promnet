@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('page-heading', 'Dashboard Admin')

@push('styles')
<style>
    .welcome {
        margin-bottom: 25px;
    }

    .welcome h1 {
        margin-bottom: 8px;
        font-size: 28px;
    }

    .dashboard-card {
        display: block;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
        text-decoration: none;
        color: inherit;
        transition: .25s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 22px rgba(0,0,0,.09);
    }

    .dashboard-card p {
        color: #777;
        margin-bottom: 15px;
    }

    .dashboard-card h2 {
        font-size: 30px;
        color: #c94f78;
    }

    .card-link-text {
        display: inline-block;
        margin-top: 12px;
        color: #888;
        font-size: 12px;
    }

    .info a {
        display: inline-block;
        margin-top: 12px;
        color: #587a43;
        font-weight: bold;
        text-decoration: none;
    }

    .info a:hover {
        text-decoration: underline;
    }
</style>
@endpush

@section('content')

    <div class="welcome">
        <h1>Selamat Datang di Snatch Studio!</h1>
        <p>Berikut ringkasan aktivitas website kamu.</p>
    </div>

    <div class="cards">

        <a href="{{ route('admin.bookings.index') }}"
           class="dashboard-card">
            <p>Total Reservasi</p>
            <h2>{{ $totalBookings }}</h2>
            <span class="card-link-text">Lihat semua reservasi</span>
        </a>

        <a href="{{ route('admin.bookings.index') }}"
           class="dashboard-card">
            <p>Reservasi Menunggu</p>
            <h2>{{ $pendingBookings }}</h2>
            <span class="card-link-text">Kelola reservasi</span>
        </a>

        <a href="{{ route('admin.packages.index') }}"
           class="dashboard-card">
            <p>Total Paket Foto</p>
            <h2>{{ $totalPackages }}</h2>
            <span class="card-link-text">Kelola paket foto</span>
        </a>

        <a href="{{ route('admin.galleries.index') }}"
           class="dashboard-card">
            <p>Total Galeri</p>
            <h2>{{ $totalGalleries }}</h2>
            <span class="card-link-text">Kelola galeri</span>
        </a>
    </div>

    <div class="info">

        <h3>Informasi Snatch Studio</h3>

        <p style="margin-top: 10px;">
            Dashboard admin berhasil terhubung dengan database.
        </p>

        <p style="margin-top: 8px;">
            Total data pembayaran:
            <strong>{{ $totalPayments }}</strong>
        </p>

        <a href="{{ route('admin.payments.index') }}">
            Lihat data pembayaran
        </a>
    </div>
@endsection
