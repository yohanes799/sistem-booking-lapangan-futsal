<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Tampilkan form upload bukti pembayaran
    public function create(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->payment) {
            return redirect()->route('bookings.show', $booking)
                ->with('info', 'Pembayaran sudah diupload sebelumnya.');
        }

        return view('payments.create', compact('booking'));
    }

    // Proses upload bukti pembayaran
    public function store(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'method'      => 'required|in:transfer,cash,ewallet',
            'proof_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Simpan gambar bukti pembayaran
        $path = $request->file('proof_image')->store('payments', 'public');

        Payment::create([
            'booking_id'  => $booking->id,
            'amount'      => $booking->total_price,
            'method'      => $validated['method'],
            'status'      => 'pending',
            'proof_image' => $path,
        ]);

        // Update status booking menjadi confirmed (menunggu verifikasi admin)
        $booking->update(['status' => 'confirmed']);

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }
}
