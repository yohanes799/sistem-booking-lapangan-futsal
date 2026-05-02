@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <span class="text-xs text-gray-400">Total</span>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Pengguna Terdaftar</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <span class="text-xs text-gray-400">Aktif</span>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_fields'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Lapangan</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <span class="text-xs text-gray-400">Total</span>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_bookings'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Total Booking</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="text-xs text-gray-400">Verified</span>
        </div>
        <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($stats['total_revenue'] / 1000, 0) }}K</p>
        <p class="text-sm text-gray-500 mt-1">Total Pendapatan</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Booking Terbaru --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-semibold text-gray-900">Booking Terbaru</h2>
            <a href="{{ route('admin.bookings.index') }}" class="text-green-600 text-sm hover:text-green-700">Lihat Semua</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($recentBookings as $booking)
            <div class="p-4 flex items-center gap-3">
                <div class="w-9 h-9 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                    <span class="text-green-700 font-semibold text-sm">{{ substr($booking->user->name, 0, 1) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm truncate">{{ $booking->user->name }}</p>
                    <p class="text-gray-500 text-xs">{{ $booking->field->name }} · {{ $booking->booking_date->format('d M') }}</p>
                </div>
                <div class="text-right shrink-0">
                    <p class="text-sm font-semibold text-gray-900">Rp {{ number_format($booking->total_price / 1000, 0) }}K</p>
                    @php $badge = $booking->status_badge; @endphp
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-gray-400 text-sm">Belum ada booking</div>
            @endforelse
        </div>
    </div>

    {{-- Pembayaran Pending --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-semibold text-gray-900">Pembayaran Menunggu Verifikasi</h2>
            <a href="{{ route('admin.payments.index') }}" class="text-green-600 text-sm hover:text-green-700">Lihat Semua</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($pendingPayments as $payment)
            <div class="p-4 flex items-center gap-3">
                <div class="w-9 h-9 bg-yellow-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm truncate">{{ $payment->booking->user->name }}</p>
                    <p class="text-gray-500 text-xs">{{ $payment->booking->field->name }} · {{ $payment->method_label }}</p>
                </div>
                <div class="text-right shrink-0">
                    <p class="text-sm font-semibold text-gray-900">Rp {{ number_format($payment->amount / 1000, 0) }}K</p>
                    <a href="{{ route('admin.payments.index') }}" class="text-xs text-green-600 hover:text-green-700">Verifikasi</a>
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-gray-400 text-sm">Tidak ada pembayaran pending</div>
            @endforelse
        </div>
    </div>
</div>

@endsection
