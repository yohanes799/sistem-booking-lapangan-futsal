@extends('layouts.app')

@section('title', 'FutsalKu - Booking Lapangan Futsal Online')

@section('content')

{{-- Hero Section --}}
<section class="relative bg-gradient-to-br from-green-700 via-green-600 to-emerald-500 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-10 w-64 h-64 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-white rounded-full blur-3xl"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 py-20 sm:py-28">
        <div class="max-w-2xl">
            <span class="inline-block bg-white/20 text-white text-sm font-medium px-3 py-1 rounded-full mb-4">
                ⚽ Platform Booking #1 di Indonesia
            </span>
            <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight mb-6">
                Booking Lapangan Futsal <span class="text-yellow-300">Mudah & Cepat</span>
            </h1>
            <p class="text-lg text-green-100 mb-8 leading-relaxed">
                Pesan lapangan futsal favoritmu kapan saja, di mana saja. Tersedia berbagai pilihan lapangan dengan harga terjangkau.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('fields.index') }}"
                   class="bg-white text-green-700 font-semibold px-6 py-3 rounded-xl hover:bg-green-50 transition-colors shadow-lg">
                    Lihat Lapangan
                </a>
                @guest
                    <a href="{{ route('register') }}"
                       class="bg-transparent border-2 border-white text-white font-semibold px-6 py-3 rounded-xl hover:bg-white/10 transition-colors">
                        Daftar Gratis
                    </a>
                @endguest
            </div>
        </div>
    </div>
</section>

{{-- Stats Section --}}
<section class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="text-3xl font-bold text-green-600">5+</div>
                <div class="text-gray-500 text-sm mt-1">Lapangan Tersedia</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-green-600">500+</div>
                <div class="text-gray-500 text-sm mt-1">Booking Selesai</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-green-600">200+</div>
                <div class="text-gray-500 text-sm mt-1">Pengguna Aktif</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-green-600">4.8⭐</div>
                <div class="text-gray-500 text-sm mt-1">Rating Kepuasan</div>
            </div>
        </div>
    </div>
</section>

{{-- Cara Booking Section --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Cara Booking Lapangan</h2>
            <p class="text-gray-500">Hanya 3 langkah mudah untuk booking lapangan impianmu</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['step' => '01', 'icon' => '🔍', 'title' => 'Pilih Lapangan', 'desc' => 'Cari dan pilih lapangan yang sesuai dengan kebutuhan dan budget kamu.'],
                ['step' => '02', 'icon' => '📅', 'title' => 'Tentukan Jadwal', 'desc' => 'Pilih tanggal dan jam yang kamu inginkan. Cek ketersediaan secara real-time.'],
                ['step' => '03', 'icon' => '💳', 'title' => 'Bayar & Main', 'desc' => 'Lakukan pembayaran dan konfirmasi. Lapangan siap untukmu!'],
            ] as $step)
            <div class="bg-white rounded-2xl p-6 shadow-sm text-center relative">
                <div class="absolute -top-3 left-6 bg-green-600 text-white text-xs font-bold px-2 py-1 rounded-full">
                    {{ $step['step'] }}
                </div>
                <div class="text-4xl mb-4 mt-2">{{ $step['icon'] }}</div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $step['title'] }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Lapangan Unggulan --}}
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-1">Lapangan Unggulan</h2>
                <p class="text-gray-500">Pilihan lapangan terbaik untuk kamu</p>
            </div>
            <a href="{{ route('fields.index') }}" class="text-green-600 font-medium hover:text-green-700 flex items-center gap-1">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($fields as $field)
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition-shadow group">
                {{-- Gambar Lapangan --}}
                <div class="h-48 bg-gradient-to-br from-green-400 to-emerald-600 relative overflow-hidden">
                    @if($field->image)
                        <img src="{{ Storage::url($field->image) }}" alt="{{ $field->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    @endif
                    <div class="absolute top-3 right-3">
                        <span class="bg-green-600 text-white text-xs font-medium px-2 py-1 rounded-full">
                            {{ ucfirst($field->status) }}
                        </span>
                    </div>
                </div>

                <div class="p-5">
                    <h3 class="font-semibold text-gray-900 text-lg mb-1">{{ $field->name }}</h3>
                    <p class="text-gray-500 text-sm mb-3 line-clamp-2">{{ $field->description }}</p>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-green-600 font-bold text-lg">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</span>
                            <span class="text-gray-400 text-sm">/jam</span>
                        </div>
                        <a href="{{ route('fields.show', $field) }}"
                           class="bg-green-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                            Booking
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="bg-green-600 py-16">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Siap Bermain Futsal?</h2>
        <p class="text-green-100 mb-8 text-lg">Daftar sekarang dan dapatkan kemudahan booking lapangan kapan saja.</p>
        @guest
            <a href="{{ route('register') }}"
               class="bg-white text-green-700 font-semibold px-8 py-3 rounded-xl hover:bg-green-50 transition-colors shadow-lg inline-block">
                Daftar Sekarang - Gratis!
            </a>
        @else
            <a href="{{ route('fields.index') }}"
               class="bg-white text-green-700 font-semibold px-8 py-3 rounded-xl hover:bg-green-50 transition-colors shadow-lg inline-block">
                Booking Sekarang
            </a>
        @endguest
    </div>
</section>

@endsection
