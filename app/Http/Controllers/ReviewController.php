<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Simpan review
    public function store(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'completed') {
            return back()->with('error', 'Hanya booking yang selesai yang bisa direview.');
        }

        if ($booking->review) {
            return back()->with('error', 'Anda sudah memberikan review untuk booking ini.');
        }

        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Review::create([
            'user_id'    => Auth::id(),
            'field_id'   => $booking->field_id,
            'booking_id' => $booking->id,
            'rating'     => $validated['rating'],
            'comment'    => $validated['comment'],
        ]);

        return back()->with('success', 'Review berhasil dikirim. Terima kasih!');
    }
}
