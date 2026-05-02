@extends('layouts.app')

@section('title', 'Daftar Lapangan - FutsalKu')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Daftar Lapangan</h1>
        <p class="text-gray-500">Temukan lapangan futsal yang sesuai dengan kebutuhanmu</p>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-2xl shadow-sm p-5 mb-8">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Maksimal</label>
                <select name="max_price" class="px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                    <option value="">Semua Harga</option>
                    <option value="80000" {{ request('max_price') == '80000' ? 'selected' : '' }}>≤ Rp 80.000</option>
                    <option value="120000" {{ request('max_price') == '120000' ? 'selected' : '' }}>≤ Rp 120.000</option>
                    <option value="200000" {{ request('max_price') == '200000' ? 'selected' : '' }}>≤ Rp 200.000</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Urutkan</label>
                <select name="sort" class="px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama</option>
                    <option value="price_per_hour" {{ request('sort') == 'price_per_hour' ? 'selected' : '' }}>Harga Terendah</option>
                </select>
            </div>
            <button type="submit" class="bg-green-600 text-white px-5 py-2.5 rounded-xl hover:bg-green-700 transition-colors text-sm font-medium">
                Filter
            </button>
            @if(request()->hasAny(['max_price', 'sort']))
                <a href="{{ route('fields.index') }}" class="text-gray-500 hover:text-gray-700 text-sm py-2.5">Reset</a>
            @endif
        </form>
    </div>

    {{-- Grid Lapangan --}}
    @if($fields->isEmpty())
        <div class="text-center py-16">
            <div class="text-6xl mb-4">🏟️</div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak ada lapangan tersedia</h3>
            <p class="text-gray-500">Coba ubah filter pencarian kamu</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($fields as $field)
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition-shadow group">
                {{-- Gambar --}}
                <div class="h-52 bg-gradient-to-br from-green-400 to-emerald-600 relative overflow-hidden">
                    @if($field->image)
                        <img src="{{ Storage::url($field->image) }}" alt="{{ $field->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-white/70">
                            <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span class="text-sm font-medium">{{ $field->name }}</span>
                        </div>
                    @endif
                    <div class="absolute top-3 left-3">
                        <span class="bg-white/90 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                            {{ ucfirst($field->type) }}
                        </span>
                    </div>
                </div>

                <div class="p-5">
                    <div class="flex items-start justify-between mb-2">
                        <h3 class="font-semibold text-gray-900 text-lg leading-tight">{{ $field->name }}</h3>
                    </div>

                    <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ $field->description }}</p>

                    {{-- Info --}}
                    <div class="grid grid-cols-2 gap-2 mb-4 text-xs text-gray-500">
                        <div class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ substr($field->open_time, 0, 5) }} - {{ substr($field->close_time, 0, 5) }}
                        </div>
                        <div class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $field->capacity }} pemain
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <div>
                            <span class="text-green-600 font-bold text-xl">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</span>
                            <span class="text-gray-400 text-sm">/jam</span>
                        </div>
                        <a href="{{ route('fields.show', $field) }}"
                           class="bg-green-600 text-white text-sm font-medium px-5 py-2 rounded-xl hover:bg-green-700 transition-colors">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
