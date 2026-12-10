@extends('admin.layouts.app')

@section('title', 'Detail Reservasi')
@section('page-heading', 'Detail Reservasi')

@section('content')

    <div class="content-box mb-4">
        <h3>Detail Reservasi</h3>
        <p>Informasi lengkap reservasi pelanggan Snatch Studio.</p>
    </div>

    @if (session('success'))
        <div class="alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-danger mb-3">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="content-box">

        <h4 style="margin-bottom: 20px;">Informasi Reservasi</h4>

        <table class="table">
            <tr>
                <th>Kode Reservasi</th>
                <td>{{ $booking->booking_code }}</td>
            </tr>

            <tr>
                <th>Nama Pelanggan</th>
                <td>{{ $booking->user->name ?? '-' }}</td>
            </tr>

            <tr>
                <th>Email</th>
                <td>{{ $booking->user->email ?? '-' }}</td>
            </tr>

            <tr>
                <th>Nomor Telepon</th>
                <td>{{ $booking->user->phone ?? '-' }}</td>
            </tr>

            <tr>
                <th>Paket Foto</th>
                <td>{{ $booking->package->name ?? '-' }}</td>
            </tr>

            <tr>
                <th>Tanggal Reservasi</th>
                <td>{{ $booking->booking_date->format('d-m-Y') }}</td>
            </tr>

            <tr>
                <th>Jam Mulai</th>
                <td>{{ substr($booking->start_time, 0, 5) }}</td>
            </tr>

            <tr>
                <th>Jam Selesai</th>
                <td>{{ substr($booking->end_time, 0, 5) }}</td>
            </tr>

            <tr>
                <th>Jumlah Orang</th>
                <td>{{ $booking->number_of_people }} orang</td>
            </tr>

            <tr>
                <th>Total Harga</th>
                <td>
                    Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <th>Catatan Pelanggan</th>
                <td>{{ $booking->notes ?: '-' }}</td>
            </tr>

            <tr>
                <th>Status Reservasi</th>
                <td>
                    {{ ucfirst($booking->status) }}
                </td>
            </tr>
        </table>

    </div>

    {{-- Ubah Status Reservasi --}}
    <div class="content-box" style="margin-top: 25px;">

        <h4 style="margin-bottom: 20px;">Ubah Status Reservasi</h4>

        <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}"
              method="POST">

            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="status">Status Reservasi</label>

                <select name="status"
                        id="status"
                        class="form-control-custom"
                        required>

                    <option value="pending"
                        {{ $booking->status == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="confirmed"
                        {{ $booking->status == 'confirmed' ? 'selected' : '' }}>
                        Confirmed
                    </option>

                    <option value="completed"
                        {{ $booking->status == 'completed' ? 'selected' : '' }}>
                        Completed
                    </option>

                    <option value="cancelled"
                        {{ $booking->status == 'cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>

                </select>
            </div>

            <button type="submit" class="btn-primary-custom">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.bookings.index') }}"
               style="display: inline-block; padding: 10px 17px; background: #eee; color: #333; border-radius: 7px; text-decoration: none; margin-left: 8px;">
                Kembali
            </a>

        </form>

    </div>

@endsection
