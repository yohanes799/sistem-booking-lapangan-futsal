@extends('layouts.app')

@section('title', 'Riwayat Booking - FutsalKu')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Riwayat Booking</h1>
            <p class="text-gray-500 text-sm mt-1">Semua riwayat pemesanan lapangan kamu</p>
        </div>
        <a href="{{ route('fields.index') }}"
           class="bg-green-600 text-white font-medium px-4 py-2 rounded-xl hover:bg-green-700 transition-colors text-sm">
            + Booking Baru
        </a>
    </div>

    @if($bookings->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm p-16 text-center">
            <div class="text-6xl mb-4">📋</div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum ada booking</h3>
            <p class="text-gray-500 mb-6">Yuk, booking lapangan futsal sekarang!</p>
            <a href="{{ route('fields.index') }}"
               class="bg-green-600 text-white font-semibold px-6 py-3 rounded-xl hover:bg-green-700 transition-colors inline-block">
                Lihat Lapangan
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($bookings as $booking)
            @php $badge = $booking->status_badge; @endphp
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-5 flex flex-col sm:flex-row sm:items-center gap-4">
                    {{-- Lapangan Info --}}
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-semibold text-gray-900">{{ $booking->field->name }}</h3>
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $badge['class'] }}">
                                {{ $badge['label'] }}
                            </span>
                        </div>
                        <div class="flex flex-wrap gap-3 text-sm text-gray-500">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $booking->booking_date->format('d M Y') }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}
                            </span>
                            <span>{{ $booking->duration }} jam</span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Kode: {{ $booking->booking_code }}</p>
                    </div>

                    {{-- Harga & Action --}}
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="font-bold text-green-600 text-lg">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                            @if($booking->payment)
                                <p class="text-xs text-gray-400">{{ $booking->payment->method_label }}</p>
                            @endif
                        </div>
                        <a href="{{ route('bookings.show', $booking) }}"
                           class="bg-gray-100 text-gray-700 text-sm font-medium px-4 py-2 rounded-xl hover:bg-gray-200 transition-colors whitespace-nowrap">
                            Detail
                        </a>
                    </div>
                </div>

                {{-- Action Bar --}}
                @if($booking->status === 'pending' && !$booking->payment)
                <div class="px-5 pb-4">
                    <a href="{{ route('payments.create', $booking) }}"
                       class="inline-flex items-center gap-1 text-sm text-green-600 font-medium hover:text-green-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        Upload Bukti Pembayaran
                    </a>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
