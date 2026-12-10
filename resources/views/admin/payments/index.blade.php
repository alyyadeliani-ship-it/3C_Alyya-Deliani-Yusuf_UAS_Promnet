@extends('admin.layouts.app')

@section('title', 'Kelola Pembayaran')
@section('page-heading', 'Kelola Pembayaran')

@section('content')

    @if (session('success'))
        <div class="alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-danger mb-3">
            {{ session('error') }}
        </div>
    @endif

    <div class="content-box">
        <div style="margin-bottom: 20px;">
            <h4>Daftar Pembayaran</h4>
            <p>Total pembayaran: {{ $payments->total() }}</p>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Reservasi</th>
                        <th>Pelanggan</th>
                        <th>Metode Pembayaran</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $payments->firstItem() + $loop->index }}</td>

                            <td>
                                {{ $payment->booking->booking_code ?? '-' }}
                            </td>

                            <td>
                                {{ $payment->booking->user->name ?? '-' }}
                            </td>

                            <td>
                                @if ($payment->payment_method == 'bank_transfer')
                                    Transfer Bank
                                @elseif ($payment->payment_method == 'pay_at_studio')
                                    Bayar di Studio
                                @else
                                    {{ ucfirst($payment->payment_method) }}
                                @endif
                            </td>

                            <td>
                                Rp{{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $payment->paid_at ? $payment->paid_at->format('d-m-Y H:i') : '-' }}
                            </td>

                            <td>
                                @if ($payment->status == 'pending')
                                    <span style="background: #fff1d6; color: #a87922; padding: 6px 12px; border-radius: 6px;">
                                        Pending
                                    </span>
                                @elseif ($payment->status == 'paid')
                                    <span style="background: #e7efd7; color: #587a43; padding: 6px 12px; border-radius: 6px;">
                                        Paid
                                    </span>
                                @elseif ($payment->status == 'failed')
                                    <span style="background: #f8e4e8; color: #b94f68; padding: 6px 12px; border-radius: 6px;">
                                        Failed
                                    </span>
                                @elseif ($payment->status == 'refunded')
                                    <span style="background: #dceeff; color: #3473a5; padding: 6px 12px; border-radius: 6px;">
                                        Refunded
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.payments.show', $payment->id) }}"
                                   class="btn-edit"
                                   style="display: inline-block; text-decoration: none;">
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center;">
                                Belum ada pembayaran pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 15px;">
            {{ $payments->links() }}
        </div>
    </div>

@endsection
