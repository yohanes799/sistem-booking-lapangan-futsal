<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use App\Models\Payment;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $stats = [
            'total_users'    => User::where('role', 'user')->count(),
            'total_fields'   => Field::count(),
            'total_bookings' => Booking::count(),
            'total_revenue'  => Payment::where('status', 'verified')->sum('amount'),
        ];

        // Booking terbaru
        $recentBookings = Booking::with(['user', 'field'])
            ->latest()
            ->take(5)
            ->get();

        // Pembayaran menunggu verifikasi
        $pendingPayments = Payment::with(['booking.user', 'booking.field'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // Data chart: booking per bulan (6 bulan terakhir)
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $chartData[] = [
                'month' => $month->format('M Y'),
                'count' => Booking::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
        }

        return view('admin.dashboard', compact('stats', 'recentBookings', 'pendingPayments', 'chartData'));
    }
}
