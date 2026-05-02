@extends('layouts.app')

@section('title', 'Booking ' . $field->name . ' - FutsalKu')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('fields.index') }}" class="hover:text-green-600">Lapangan</a>
        <span>/</span>
        <a href="{{ route('fields.show', $field) }}" class="hover:text-green-600">{{ $field->name }}</a>
        <span>/</span>
        <span class="text-gray-900">Booking</span>
    </nav>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-600 to-emerald-500 p-6 text-white">
            <h1 class="text-xl font-bold">Form Booking Lapangan</h1>
            <p class="text-green-100 text-sm mt-1">{{ $field->name }}</p>
        </div>

        <div class="p-6">
            {{-- Info Lapangan --}}
            <div class="bg-green-50 rounded-xl p-4 mb-6 flex items-center justify-between">
                <div>
                    <p class="font-semibold text-gray-900">{{ $field->name }}</p>
                    <p class="text-sm text-gray-500">Jam buka: {{ substr($field->open_time, 0, 5) }} - {{ substr($field->close_time, 0, 5) }}</p>
                </div>
                <div class="text-right">
                    <p class="text-green-600 font-bold text-lg">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</p>
                    <p class="text-gray-400 text-xs">per jam</p>
                </div>
            </div>

            <form method="POST" action="{{ route('bookings.store', $field) }}" id="bookingForm" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Booking</label>
                    <input type="date" name="booking_date" id="bookingDate"
                           value="{{ old('booking_date') }}"
                           min="{{ date('Y-m-d') }}"
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent @error('booking_date') border-red-400 @enderror">
                    @error('booking_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Jam Mulai</label>
                    <select name="start_time" id="startTime" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent @error('start_time') border-red-400 @enderror">
                        <option value="">-- Pilih Jam --</option>
                        @php
                            $open  = (int) substr($field->open_time, 0, 2);
                            $close = (int) substr($field->close_time, 0, 2);
                        @endphp
                        @for($h = $open; $h < $close; $h++)
                            <option value="{{ sprintf('%02d:00', $h) }}" {{ old('start_time') == sprintf('%02d:00', $h) ? 'selected' : '' }}>
                                {{ sprintf('%02d:00', $h) }}
                            </option>
                        @endfor
                    </select>
                    @error('start_time')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Durasi</label>
                    <select name="duration" id="duration" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        @for($d = 1; $d <= 5; $d++)
                            <option value="{{ $d }}" {{ old('duration') == $d ? 'selected' : '' }}>{{ $d }} Jam</option>
                        @endfor
                    </select>
                </div>

                {{-- Ringkasan Harga --}}
                <div class="bg-gray-50 rounded-xl p-4" id="priceSummary">
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span>Harga per jam</span>
                        <span>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span>Durasi</span>
                        <span id="durationDisplay">1 jam</span>
                    </div>
                    <div class="border-t border-gray-200 pt-2 mt-2 flex justify-between font-semibold text-gray-900">
                        <span>Total</span>
                        <span id="totalPrice" class="text-green-600">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Catatan (opsional)</label>
                    <textarea name="notes" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent resize-none"
                              placeholder="Contoh: Butuh bola, dll.">{{ old('notes') }}</textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="flex-1 bg-green-600 text-white font-semibold py-3 rounded-xl hover:bg-green-700 transition-colors">
                        Konfirmasi Booking
                    </button>
                    <a href="{{ route('fields.show', $field) }}"
                       class="px-5 py-3 bg-gray-100 text-gray-700 font-medium rounded-xl hover:bg-gray-200 transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const pricePerHour = {{ $field->price_per_hour }};

    function updatePrice() {
        const duration = parseInt(document.getElementById('duration').value) || 1;
        const total = pricePerHour * duration;
        document.getElementById('durationDisplay').textContent = duration + ' jam';
        document.getElementById('totalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.getElementById('duration').addEventListener('change', updatePrice);
    updatePrice();
</script>
@endpush
