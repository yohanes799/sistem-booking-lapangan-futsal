@extends('layouts.app')

@section('title', 'Detail Booking ' . $booking->booking_code . ' - FutsalKu')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Detail Booking</h1>
        <a href="{{ route('bookings.history') }}" class="text-green-600 hover:text-green-700 text-sm font-medium flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Riwayat Booking
        </a>
    </div>

    {{-- Status Banner --}}
    @php $badge = $booking->status_badge; @endphp
    <div class="rounded-2xl p-4 mb-6 {{ $badge['class'] }} border">
        <div class="flex items-center gap-2">
            <span class="font-semibold">Status: {{ $badge['label'] }}</span>
        </div>
        <p class="text-sm mt-1 opacity-80">Kode Booking: <strong>{{ $booking->booking_code }}</strong></p>
    </div>

    {{-- Detail Card --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-green-600 to-emerald-500 p-5 text-white">
            <h2 class="font-bold text-lg">{{ $booking->field->name }}</h2>
            <p class="text-green-100 text-sm">{{ ucfirst($booking->field->type) }}</p>
        </div>

        <div class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Tanggal</p>
                    <p class="font-semibold text-gray-900">{{ $booking->booking_date->format('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Waktu</p>
                    <p class="font-semibold text-gray-900">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Durasi</p>
                    <p class="font-semibold text-gray-900">{{ $booking->duration }} Jam</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Total Harga</p>
                    <p class="font-bold text-green-600 text-lg">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                </div>
            </div>

            @if($booking->notes)
            <div class="pt-3 border-t border-gray-100">
                <p class="text-xs text-gray-500 mb-1">Catatan</p>
                <p class="text-gray-700 text-sm">{{ $booking->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Pembayaran --}}
    @if($booking->payment)
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
        <h3 class="font-semibold text-gray-900 mb-4">Informasi Pembayaran</h3>

        {{-- Notifikasi jika ditolak --}}
        @if($booking->payment->status === 'rejected')
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4 flex gap-3">
            <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-red-700 font-semibold text-sm">Pembayaran Ditolak oleh Admin</p>
                @if($booking->payment->notes)
                    <p class="text-red-600 text-sm mt-1">Alasan: {{ $booking->payment->notes }}</p>
                @else
                    <p class="text-red-600 text-sm mt-1">Silakan hubungi admin untuk informasi lebih lanjut.</p>
                @endif
            </div>
        </div>
        @endif

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500">Metode</p>
                <p class="font-medium">{{ $booking->payment->method_label }}</p>
            </div>
            <div>
                <p class="text-gray-500">Status Pembayaran</p>
                @php
                    $paymentStatusMap = [
                        'pending'  => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-yellow-100 text-yellow-700'],
                        'verified' => ['label' => 'Terverifikasi',       'class' => 'bg-green-100 text-green-700'],
                        'rejected' => ['label' => 'Ditolak',             'class' => 'bg-red-100 text-red-700'],
                    ];
                    $ps = $paymentStatusMap[$booking->payment->status] ?? ['label' => ucfirst($booking->payment->status), 'class' => 'bg-gray-100 text-gray-700'];
                @endphp
                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium {{ $ps['class'] }}">
                    {{ $ps['label'] }}
                </span>
            </div>
        </div>
        @if($booking->payment->proof_image)
        <div class="mt-4">
            <p class="text-gray-500 text-sm mb-2">Bukti Pembayaran</p>
            <img src="{{ Storage::url($booking->payment->proof_image) }}" alt="Bukti Pembayaran"
                 class="w-full max-w-xs rounded-xl border border-gray-200">
        </div>
        @endif
    </div>
    @endif

    {{-- Actions --}}
    <div class="flex flex-wrap gap-3">
        {{-- Upload Pembayaran --}}
        @if($booking->status === 'pending' && !$booking->payment)
        <a href="{{ route('payments.create', $booking) }}"
           class="bg-green-600 text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-green-700 transition-colors">
            Upload Bukti Pembayaran
        </a>
        @endif

        {{-- Batalkan --}}
        @if(in_array($booking->status, ['pending', 'confirmed']))
        <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
              onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
            @csrf
            @method('PATCH')
            <button type="submit" class="bg-red-50 text-red-600 font-medium px-5 py-2.5 rounded-xl hover:bg-red-100 transition-colors border border-red-200">
                Batalkan Booking
            </button>
        </form>
        @endif

        {{-- Review --}}
        @if($booking->status === 'completed' && !$booking->review)
        <div class="w-full bg-white rounded-2xl shadow-sm p-6 mt-2">
            <h3 class="font-semibold text-gray-900 mb-4">Berikan Ulasan</h3>
            <form method="POST" action="{{ route('reviews.store', $booking) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                    <div class="flex gap-2">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer">
                            <input type="radio" name="rating" value="{{ $i }}" class="sr-only" required>
                            <span class="text-3xl hover:scale-110 transition-transform block" data-star="{{ $i }}">⭐</span>
                        </label>
                        @endfor
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Komentar (opsional)</label>
                    <textarea name="comment" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 resize-none text-sm"
                              placeholder="Bagaimana pengalaman bermain di lapangan ini?"></textarea>
                </div>
                <button type="submit" class="bg-green-600 text-white font-medium px-5 py-2.5 rounded-xl hover:bg-green-700 transition-colors">
                    Kirim Ulasan
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
