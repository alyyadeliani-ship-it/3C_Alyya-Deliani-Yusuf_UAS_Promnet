<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use App\Models\StudioSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Menampilkan daftar reservasi pelanggan
    public function index()
    {
        $bookings = Booking::with(['package', 'payment'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    // Menampilkan formulir reservasi
    public function create(Package $package)
    {
        abort_unless($package->is_active, 404);

        return view('bookings.create', compact('package'));
    }

    // Menyimpan reservasi pelanggan
    public function store(Request $request, Package $package)
    {
        abort_unless($package->is_active, 404);

        $validated = $request->validate([
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'number_of_people' => 'required|integer|min:1|max:' . $package->max_people,
            'payment_method' => 'required|in:bank_transfer,pay_at_studio',
            'notes' => 'nullable|string|max:1000',
        ]);

        $date = Carbon::parse($validated['booking_date']);

        // Cek jadwal operasional studio
        $schedule = StudioSchedule::where(
            'day_of_week',
            $date->dayOfWeek
        )->first();

        if (!$schedule || !$schedule->is_open) {
            return back()
                ->withErrors(['booking_date' => 'Studio tutup pada tanggal tersebut.'])
                ->withInput();
        }

        // Hitung waktu selesai berdasarkan durasi paket
        $startTime = Carbon::parse(
            $validated['booking_date'] . ' ' . $validated['start_time']
        );

        $endTime = $startTime->copy()->addMinutes(
            $package->duration_minutes
        );

        // Cek apakah jam reservasi berada dalam jam operasional
        if (
            $startTime->format('H:i:s') < $schedule->open_time ||
            $endTime->format('H:i:s') > $schedule->close_time
        ) {
            return back()
                ->withErrors(['start_time' => 'Jam reservasi berada di luar jam operasional studio.'])
                ->withInput();
        }

        // Cek agar pelanggan tidak memilih waktu yang sudah lewat
        if ($startTime->isPast()) {
            return back()
                ->withErrors(['start_time' => 'Jam reservasi sudah terlewat.'])
                ->withInput();
        }

        // Cek bentrok dengan reservasi lain
        $isBooked = Booking::whereDate(
            'booking_date',
            $validated['booking_date']
        )
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('start_time', '<', $endTime->format('H:i:s'))
            ->where('end_time', '>', $startTime->format('H:i:s'))
            ->exists();

        if ($isBooked) {
            return back()
                ->withErrors(['start_time' => 'Jadwal tersebut sudah dipesan. Silakan pilih jam lain.'])
                ->withInput();
        }

        // Simpan reservasi dan pembayaran
        $booking = DB::transaction(function () use (
            $validated,
            $package,
            $startTime,
            $endTime
        ) {
            do {
                $bookingCode = 'SS-' . Str::upper(Str::random(8));
            } while (Booking::where('booking_code', $bookingCode)->exists());

            $booking = Booking::create([
                'user_id' => auth()->id(),
                'package_id' => $package->id,
                'booking_code' => $bookingCode,
                'booking_date' => $validated['booking_date'],
                'start_time' => $startTime->format('H:i:s'),
                'end_time' => $endTime->format('H:i:s'),
                'number_of_people' => $validated['number_of_people'],
                'total_price' => $package->price,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            $booking->payment()->create([
                'payment_method' => $validated['payment_method'],
                'amount' => $package->price,
                'status' => 'pending',
            ]);

            return $booking;
        });

        return redirect()
            ->route('bookings.show', $booking->id)
            ->with('success', 'Reservasi berhasil dibuat!');
    }

    // Menampilkan detail reservasi pelanggan
    public function show(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        $booking->load(['package', 'payment']);

        return view('bookings.show', compact('booking'));
    }

    // Membatalkan reservasi pelanggan
    public function cancel(Booking $booking)
    {
        // Pastikan reservasi milik pelanggan yang sedang login
        abort_unless($booking->user_id === auth()->id(), 403);

        // Hanya reservasi pending yang bisa dibatalkan
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Reservasi tidak dapat dibatalkan.');
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('bookings.show', $booking->id)
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }
}