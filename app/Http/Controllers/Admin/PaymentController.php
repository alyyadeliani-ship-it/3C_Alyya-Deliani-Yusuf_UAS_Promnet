<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Menampilkan daftar pembayaran
    public function index()
    {
        $payments = Payment::with(['booking.user', 'booking.package'])
            ->latest()
            ->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    // Menampilkan detail pembayaran
    public function show(Payment $payment)
    {
        $payment->load(['booking.user', 'booking.package']);

        return view('admin.payments.show', compact('payment'));
    }

    
public function updateStatus(Request $request, Payment $payment)
{
    $request->validate([
        'status' => 'required|in:pending,paid,failed,refunded',
    ]);

    $payment->update([
        'status' => $request->status,
        'paid_at' => $request->status === 'paid'
            ? ($payment->paid_at ?? now())
            : null,
    ]);

    // Jika pembayaran berhasil, reservasi dikonfirmasi
    if ($request->status === 'paid') {
        $payment->booking()->update([
            'status' => 'confirmed',
        ]);
    }

    return redirect()
        ->route('admin.payments.show', $payment->id)
        ->with('success', 'Status pembayaran berhasil diperbarui!');
}
}
