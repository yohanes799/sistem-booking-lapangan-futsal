<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Tampilkan form booking
    public function create(Field $field)
    {
        return view('bookings.create', compact('field'));
    }

    // Proses simpan booking
    public function store(Request $request, Field $field)
    {
        $validated = $request->validate([
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time'   => 'required',
            'duration'     => 'required|integer|min:1|max:5',
            'notes'        => 'nullable|string|max:500',
        ]);

        // Hitung jam selesai
        $startTime = $validated['start_time'];
        $endTime   = date('H:i', strtotime($startTime) + ($validated['duration'] * 3600));

        // Cek ketersediaan lapangan
        $conflict = Booking::where('field_id', $field->id)
            ->where('booking_date', $validated['booking_date'])
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($startTime, $endTime) {
                $q->where(function ($inner) use ($startTime, $endTime) {
                    $inner->where('start_time', '<', $endTime)
                          ->where('end_time', '>', $startTime);
                });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['start_time' => 'Lapangan sudah dipesan pada waktu tersebut.'])->withInput();
        }

        // Hitung total harga
        $totalPrice = $field->price_per_hour * $validated['duration'];

        $booking = Booking::create([
            'user_id'      => Auth::id(),
            'field_id'     => $field->id,
            'booking_code' => Booking::generateCode(),
            'booking_date' => $validated['booking_date'],
            'start_time'   => $startTime,
            'end_time'     => $endTime,
            'duration'     => $validated['duration'],
            'total_price'  => $totalPrice,
            'status'       => 'pending',
            'notes'        => $validated['notes'],
        ]);

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Booking berhasil! Silakan lakukan pembayaran.');
    }

    // Tampilkan detail booking
    public function show(Booking $booking)
    {
        // Pastikan hanya pemilik booking yang bisa lihat
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        // Load relasi yang dibutuhkan termasuk payment untuk cek status penolakan
        $booking->load(['field', 'payment', 'review']);

        return view('bookings.show', compact('booking'));
    }

    // Riwayat booking user
    public function history()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['field', 'payment'])
            ->latest()
            ->paginate(10);

        return view('bookings.history', compact('bookings'));
    }

    // Batalkan booking
    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Booking tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    // Cek ketersediaan slot (AJAX)
    public function checkAvailability(Request $request, Field $field)
    {
        $date = $request->get('date');

        $bookings = Booking::where('field_id', $field->id)
            ->where('booking_date', $date)
            ->where('status', '!=', 'cancelled')
            ->get(['start_time', 'end_time']);

        return response()->json($bookings);
    }
}
