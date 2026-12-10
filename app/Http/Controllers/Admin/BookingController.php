<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Menampilkan daftar reservasi
    public function index()
    {
        $bookings = Booking::with([
            'user',
            'package',
            'payment'
        ])
            ->latest()
            ->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    // Menampilkan detail reservasi
    public function show(Booking $booking)
    {
        $booking->load([
            'user',
            'package',
            'payment',
            'review'
        ]);

        return view('admin.bookings.show', compact('booking'));
    }

    // Mengubah status reservasi
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $booking->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking->id)
            ->with('success', 'Status reservasi berhasil diperbarui!');
    }

    // Menghapus reservasi
    public function destroy(Booking $booking)
    {
        // Cegah penghapusan jika sudah memiliki pembayaran atau ulasan
        if ($booking->payment()->exists() || $booking->review()->exists()) {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Reservasi tidak bisa dihapus karena sudah memiliki data pembayaran atau ulasan.');
        }

        $booking->delete();

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Reservasi berhasil dihapus!');
    }
}
