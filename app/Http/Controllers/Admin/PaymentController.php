<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['booking.user', 'booking.field']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->latest()->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    public function verify(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'status' => 'required|in:verified,rejected',
            'notes'  => 'nullable|string|max:500',
        ]);

        $payment->update([
            'status'      => $validated['status'],
            'notes'       => $validated['notes'] ?? null,
            'verified_at' => now(),
        ]);

        // Reload relasi booking agar tidak stale
        $payment->load('booking');

        // Update status booking sesuai hasil verifikasi
        if ($validated['status'] === 'verified') {
            $payment->booking->update(['status' => 'confirmed']);
        } elseif ($validated['status'] === 'rejected') {
            // Booking dikembalikan ke cancelled agar user tahu pembayarannya ditolak
            $payment->booking->update(['status' => 'cancelled']);
        }

        return redirect()->route('admin.payments.index')
            ->with('success', 'Pembayaran berhasil ' . ($validated['status'] === 'verified' ? 'diverifikasi.' : 'ditolak.'));
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
