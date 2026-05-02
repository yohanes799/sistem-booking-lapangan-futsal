@extends('layouts.app')

@section('title', 'Upload Pembayaran - FutsalKu')

@section('content')
<div class="max-w-xl mx-auto px-4 py-10">

    <h1 class="text-2xl font-bold text-gray-900 mb-6">Upload Bukti Pembayaran</h1>

    {{-- Ringkasan Booking --}}
    <div class="bg-green-50 border border-green-200 rounded-2xl p-5 mb-6">
        <h2 class="font-semibold text-gray-900 mb-3">Ringkasan Booking</h2>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-600">Lapangan</span>
                <span class="font-medium">{{ $booking->field->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Tanggal</span>
                <span class="font-medium">{{ $booking->booking_date->format('d F Y') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Waktu</span>
                <span class="font-medium">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</span>
            </div>
            <div class="flex justify-between border-t border-green-200 pt-2 mt-2">
                <span class="font-semibold text-gray-900">Total Pembayaran</span>
                <span class="font-bold text-green-600 text-lg">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Info Rekening --}}
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 mb-6">
        <h3 class="font-semibold text-gray-900 mb-3">📋 Informasi Pembayaran</h3>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-600">Bank BCA</span>
                <span class="font-mono font-semibold">1234-5678-90</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Atas Nama</span>
                <span class="font-medium">FutsalKu Indonesia</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">E-Wallet (GoPay/OVO)</span>
                <span class="font-mono font-semibold">0812-3456-7890</span>
            </div>
        </div>
        <p class="text-xs text-blue-600 mt-3">⚠️ Transfer sesuai nominal tepat untuk mempercepat verifikasi</p>
    </div>

    {{-- Form Upload --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <form method="POST" action="{{ route('payments.store', $booking) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Metode Pembayaran</label>
                <select name="method" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="">-- Pilih Metode --</option>
                    <option value="transfer" {{ old('method') == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                    <option value="ewallet" {{ old('method') == 'ewallet' ? 'selected' : '' }}>E-Wallet (GoPay/OVO)</option>
                    <option value="cash" {{ old('method') == 'cash' ? 'selected' : '' }}>Tunai (Bayar di Tempat)</option>
                </select>
                @error('method')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Bukti Pembayaran</label>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-green-400 transition-colors cursor-pointer"
                     onclick="document.getElementById('proofFile').click()">
                    <div id="previewContainer" class="hidden mb-3">
                        <img id="imagePreview" src="" alt="Preview" class="max-h-40 mx-auto rounded-lg">
                    </div>
                    <div id="uploadPlaceholder">
                        <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm text-gray-500">Klik untuk upload foto bukti transfer</p>
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG - Maks 2MB</p>
                    </div>
                    <input type="file" id="proofFile" name="proof_image" accept="image/*" class="hidden" required>
                </div>
                @error('proof_image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 bg-green-600 text-white font-semibold py-3 rounded-xl hover:bg-green-700 transition-colors">
                    Upload & Konfirmasi
                </button>
                <a href="{{ route('bookings.show', $booking) }}"
                   class="px-5 py-3 bg-gray-100 text-gray-700 font-medium rounded-xl hover:bg-gray-200 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('proofFile').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('previewContainer').classList.remove('hidden');
                document.getElementById('uploadPlaceholder').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
