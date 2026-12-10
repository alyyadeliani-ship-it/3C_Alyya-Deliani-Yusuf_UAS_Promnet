@extends('admin.layouts.app')

@section('title', 'Kelola Reservasi')
@section('page-heading', 'Kelola Reservasi')

@section('content')

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if (session('error'))
        <div class="alert-danger mb-3">
            {{ session('error') }}
        </div>
    @endif

    <div class="content-box">

        <div style="margin-bottom: 20px;">
            <h4>Daftar Reservasi</h4>
            <p>Total reservasi: {{ $bookings->total() }}</p>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Reservasi</th>
                        <th>Pelanggan</th>
                        <th>Paket Foto</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                {{ $bookings->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $booking->booking_code }}
                            </td>

                            <td>
                                {{ $booking->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $booking->package->name ?? '-' }}
                            </td>

                            <td>
                                {{ $booking->booking_date->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ substr($booking->start_time, 0, 5) }}
                            </td>

                            <td>
                                Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>

                            <td>
                                @if ($booking->status == 'pending')
                                    <span style="background: #fff1d6; color: #a87922; padding: 6px 12px; border-radius: 6px;">
                                        Pending
                                    </span>
                                @elseif ($booking->status == 'confirmed')
                                    <span style="background: #e7efd7; color: #587a43; padding: 6px 12px; border-radius: 6px;">
                                        Confirmed
                                    </span>
                                @elseif ($booking->status == 'completed')
                                    <span style="background: #dceeff; color: #3473a5; padding: 6px 12px; border-radius: 6px;">
                                        Completed
                                    </span>
                                @elseif ($booking->status == 'cancelled')
                                    <span style="background: #f8e4e8; color: #b94f68; padding: 6px 12px; border-radius: 6px;">
                                        Cancelled
                                    </span>
                                @else
                                    {{ ucfirst($booking->status) }}
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                   class="btn-edit"
                                   style="display: inline-block; text-decoration: none; margin-right: 8px;">
                                    Detail
                                </a>

                                <form action="{{ route('admin.bookings.destroy', $booking->id) }}"
                                      method="POST"
                                      style="display: inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus reservasi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center;">
                                Belum ada reservasi pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 15px;">
            {{ $bookings->links() }}
        </div>

    </div>

@endsection