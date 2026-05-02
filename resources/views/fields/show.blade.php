@extends('layouts.app')

@section('title', $field->name . ' - FutsalKu')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-green-600">Beranda</a>
        <span>/</span>
        <a href="{{ route('fields.index') }}" class="hover:text-green-600">Lapangan</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">{{ $field->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Kiri: Detail Lapangan --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Gambar --}}
            <div class="h-72 bg-gradient-to-br from-green-400 to-emerald-600 rounded-2xl overflow-hidden">
                @if($field->image)
                    <img src="{{ Storage::url($field->image) }}" alt="{{ $field->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-white/60">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                @endif
            </div>

            {{-- Info Lapangan --}}
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $field->name }}</h1>
                        <div class="flex items-center gap-3 mt-2">
                            <span class="bg-green-100 text-green-700 text-sm font-medium px-3 py-1 rounded-full">
                                {{ ucfirst($field->type) }}
                            </span>
                            <span class="flex items-center gap-1 text-yellow-500 text-sm font-medium">
                                ⭐ {{ number_format($avgRating, 1) }}
                                <span class="text-gray-400">({{ $field->reviews->count() }} ulasan)</span>
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-green-600">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</div>
                        <div class="text-gray-400 text-sm">per jam</div>
                    </div>
                </div>

                <p class="text-gray-600 leading-relaxed mb-6">{{ $field->description }}</p>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="text-center p-3 bg-gray-50 rounded-xl">
                        <div class="text-2xl mb-1">⏰</div>
                        <div class="text-xs text-gray-500">Jam Buka</div>
                        <div class="text-sm font-semibold text-gray-800">{{ substr($field->open_time, 0, 5) }}</div>
                    </div>
                    <div class="text-center p-3 bg-gray-50 rounded-xl">
                        <div class="text-2xl mb-1">🔒</div>
                        <div class="text-xs text-gray-500">Jam Tutup</div>
                        <div class="text-sm font-semibold text-gray-800">{{ substr($field->close_time, 0, 5) }}</div>
                    </div>
                    <div class="text-center p-3 bg-gray-50 rounded-xl">
                        <div class="text-2xl mb-1">👥</div>
                        <div class="text-xs text-gray-500">Kapasitas</div>
                        <div class="text-sm font-semibold text-gray-800">{{ $field->capacity }} orang</div>
                    </div>
                    <div class="text-center p-3 bg-gray-50 rounded-xl">
                        <div class="text-2xl mb-1">✅</div>
                        <div class="text-xs text-gray-500">Status</div>
                        <div class="text-sm font-semibold text-green-600">{{ ucfirst($field->status) }}</div>
                    </div>
                </div>
            </div>

            {{-- Ulasan --}}
            @if($reviews->count() > 0)
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Ulasan Pengguna</h2>
                <div class="space-y-4">
                    @foreach($reviews as $review)
                    <div class="flex gap-3 pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                        <div class="w-9 h-9 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                            <span class="text-green-700 font-semibold text-sm">{{ substr($review->user->name, 0, 1) }}</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <span class="font-medium text-gray-900 text-sm">{{ $review->user->name }}</span>
                                <span class="text-yellow-500 text-sm">{{ str_repeat('⭐', $review->rating) }}</span>
                            </div>
                            @if($review->comment)
                                <p class="text-gray-600 text-sm mt-1">{{ $review->comment }}</p>
                            @endif
                            <p class="text-gray-400 text-xs mt-1">{{ $review->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Kanan: Form Booking --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-20">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Booking Lapangan</h2>

                @if($field->status === 'available')
                    @auth
                        <a href="{{ route('bookings.create', $field) }}"
                           class="block w-full bg-green-600 text-white text-center font-semibold py-3 rounded-xl hover:bg-green-700 transition-colors">
                            Booking Sekarang
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="block w-full bg-green-600 text-white text-center font-semibold py-3 rounded-xl hover:bg-green-700 transition-colors">
                            Masuk untuk Booking
                        </a>
                        <p class="text-center text-gray-500 text-sm mt-3">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="text-green-600 font-medium">Daftar</a>
                        </p>
                    @endauth
                @else
                    <div class="bg-red-50 text-red-700 text-center py-3 rounded-xl text-sm font-medium">
                        Lapangan sedang tidak tersedia
                    </div>
                @endif

                <div class="mt-5 space-y-3 text-sm text-gray-600">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Konfirmasi instan
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Pembatalan mudah
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Pembayaran aman
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
