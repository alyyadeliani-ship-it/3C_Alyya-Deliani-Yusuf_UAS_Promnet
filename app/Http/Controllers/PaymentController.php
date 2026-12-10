<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Upload bukti transfer pelanggan
    public function uploadProof(Request $request, Payment $payment)
    {
        // Pastikan pelanggan sudah login dan memiliki pembayaran ini
        abort_unless(
            auth()->check() &&
            $payment->booking->user_id == auth()->id(),
            403
        );

        // Bukti transfer hanya untuk metode transfer bank
        abort_unless(
            $payment->payment_method === 'bank_transfer',
            403
        );

        // Validasi gambar
        $request->validate([
            'proof_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Simpan bukti transfer baru
        $imagePath = $request->file('proof_image')
            ->store('payments', 'public');

        // Hapus bukti lama setelah file baru berhasil disimpan
        if ($payment->proof_image) {
            Storage::disk('public')->delete($payment->proof_image);
        }

        // Simpan lokasi gambar ke database
        $payment->update([
            'proof_image' => $imagePath,
        ]);

        return back()->with(
            'success',
            'Bukti transfer berhasil diunggah dan menunggu verifikasi admin!'
        );
    }
}
