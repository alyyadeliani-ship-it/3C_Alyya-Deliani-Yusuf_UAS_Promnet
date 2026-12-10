@extends('admin.layouts.app')

@section('title', 'Detail Pembayaran')
@section('page-heading', 'Detail Pembayaran')

@section('content')

    <div class="content-box mb-4">
        <h3>Detail Pembayaran</h3>
        <p>Informasi lengkap pembayaran pelanggan Snatch Studio.</p>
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
        <h4 style="margin-bottom: 20px;">Informasi Pembayaran</h4>

        <table class="table">
            <tr>
                <th>Kode Reservasi</th>
                <td>{{ $payment->booking->booking_code ?? '-' }}</td>
            </tr>
            <tr>
                <th>Nama Pelanggan</th>
                <td>{{ $payment->booking->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $payment->booking->user->email ?? '-' }}</td>
            </tr>
            <tr>
                <th>Paket Foto</th>
                <td>{{ $payment->booking->package->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Metode Pembayaran</th>
                <td>
                    @if ($payment->payment_method == 'bank_transfer')
                        Transfer Bank
                    @elseif ($payment->payment_method == 'pay_at_studio')
                        Bayar di Studio
                    @else
                        {{ ucfirst($payment->payment_method) }}
                    @endif
                </td>
            </tr>
            <tr>
                <th>Jumlah Pembayaran</th>
                <td>Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Status Pembayaran</th>
                <td>{{ ucfirst($payment->status) }}</td>
            </tr>
            <tr>
                <th>Waktu Pembayaran</th>
                <td>
                    {{ $payment->paid_at ? $payment->paid_at->format('d-m-Y H:i') : '-' }}
                </td>
            </tr>
            <tr>
                <th>ID Transaksi</th>
                <td>{{ $payment->transaction_id ?? '-' }}</td>
            </tr>
        </table>

        <h4 style="margin-top: 25px; margin-bottom: 15px;">
            Bukti Pembayaran
        </h4>

        @if ($payment->proof_image)
            <img src="{{ asset('storage/' . $payment->proof_image) }}"
                 alt="Bukti Pembayaran"
                 style="max-width: 400px; width: 100%; border-radius: 10px; border: 1px solid #ddd;">

            <div style="margin-top: 10px;">
                <a href="{{ asset('storage/' . $payment->proof_image) }}"
                   target="_blank"
                   style="color: #c94f78;">
                    Lihat gambar ukuran penuh
                </a>
            </div>
        @else
            <p>Belum ada bukti pembayaran yang diunggah.</p>
        @endif
    </div>

    <div class="content-box" style="margin-top: 25px;">
        <h4 style="margin-bottom: 20px;">Verifikasi Pembayaran</h4>

        <form action="{{ route('admin.payments.updateStatus', $payment->id) }}"
              method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="status">Status Pembayaran</label>

                <select name="status" id="status"
                        class="form-control-custom" required>
                    <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>
                    <option value="paid" {{ $payment->status == 'paid' ? 'selected' : '' }}>
                        Paid
                    </option>
                    <option value="failed" {{ $payment->status == 'failed' ? 'selected' : '' }}>
                        Failed
                    </option>
                    <option value="refunded" {{ $payment->status == 'refunded' ? 'selected' : '' }}>
                        Refunded
                    </option>
                </select>
            </div>

            <button type="submit" class="btn-primary-custom">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.payments.index') }}"
               style="display: inline-block; padding: 10px 17px; background: #eee; color: #333; border-radius: 7px; text-decoration: none; margin-left: 8px;">
                Kembali
            </a>
        </form>
    </div>

@endsection
