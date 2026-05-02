@extends('layouts.admin')

@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking: ' . $booking->booking_code)

@section('content')

<div class="max-w-2xl space-y-6">

    {{-- Info Booking --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-semibold text-gray-900 mb-4">Informasi Booking</h2>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><p class="text-gray-500">Kode Booking</p><p class="font-mono font-semibold">{{ $booking->booking_code }}</p></div>
            <div><p class="text-gray-500">Status</p>
                @php $badge = $booking->status_badge; @endphp
                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium {{ $badge['class'] }}">{{ $badge['label'] }}</span>
            </div>
            <div><p class="text-gray-500">Pengguna</p><p class="font-medium">{{ $booking->user->name }}</p></div>
            <div><p class="text-gray-500">No. HP</p><p class="font-medium">{{ $booking->user->phone }}</p></div>
            <div><p class="text-gray-500">Lapangan</p><p class="font-medium">{{ $booking->field->name }}</p></div>
            <div><p class="text-gray-500">Tanggal</p><p class="font-medium">{{ $booking->booking_date->format('d F Y') }}</p></div>
            <div><p class="text-gray-500">Waktu</p><p class="font-medium">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</p></div>
            <div><p class="text-gray-500">Durasi</p><p class="font-medium">{{ $booking->duration }} Jam</p></div>
            <div class="col-span-2"><p class="text-gray-500">Total Harga</p><p class="font-bold text-green-600 text-lg">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p></div>
            @if($booking->notes)
            <div class="col-span-2"><p class="text-gray-500">Catatan</p><p>{{ $booking->notes }}</p></div>
            @endif
        </div>
    </div>

    {{-- Update Status --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-semibold text-gray-900 mb-4">Update Status Booking</h2>
        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="flex gap-3">
            @csrf
            @method('PATCH')
            <select name="status" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="bg-green-600 text-white font-medium px-5 py-2.5 rounded-xl hover:bg-green-700 transition-colors text-sm">
                Update
            </button>
        </form>
    </div>

    {{-- Pembayaran --}}
    @if($booking->payment)
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-semibold text-gray-900 mb-4">Informasi Pembayaran</h2>
        <div class="grid grid-cols-2 gap-4 text-sm mb-4">
            <div><p class="text-gray-500">Metode</p><p class="font-medium">{{ $booking->payment->method_label }}</p></div>
            <div><p class="text-gray-500">Status</p>
                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium
                    {{ $booking->payment->status === 'verified' ? 'bg-green-100 text-green-700' : ($booking->payment->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                    {{ ucfirst($booking->payment->status) }}
                </span>
            </div>
        </div>
        @if($booking->payment->proof_image)
        <div class="mb-4">
            <p class="text-gray-500 text-sm mb-2">Bukti Pembayaran</p>
            <img src="{{ Storage::url($booking->payment->proof_image) }}" alt="Bukti" class="max-w-xs rounded-xl border">
        </div>
        @endif
        @if($booking->payment->status === 'pending')
        <div class="space-y-3">
            <textarea name="notes_placeholder" id="verifyNotes" rows="2"
                      placeholder="Catatan (opsional)"
                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 text-sm resize-none"></textarea>
            <div class="flex gap-3">
                {{-- Form Verifikasi --}}
                <form method="POST" action="{{ route('admin.payments.verify', $booking->payment) }}" class="flex-1" id="verifyForm">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="verified">
                    <input type="hidden" name="notes" id="verifyNotesInput">
                    <button type="submit"
                            onclick="document.getElementById('verifyNotesInput').value = document.getElementById('verifyNotes').value; return confirm('Verifikasi pembayaran ini?')"
                            class="w-full bg-green-600 text-white font-medium px-5 py-2.5 rounded-xl hover:bg-green-700 transition-colors text-sm">
                        ✓ Verifikasi
                    </button>
                </form>
                {{-- Form Tolak --}}
                <form method="POST" action="{{ route('admin.payments.verify', $booking->payment) }}" class="flex-1" id="rejectForm">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="rejected">
                    <input type="hidden" name="notes" id="rejectNotesInput">
                    <button type="submit"
                            onclick="document.getElementById('rejectNotesInput').value = document.getElementById('verifyNotes').value; return confirm('Tolak pembayaran ini?')"
                            class="w-full bg-red-50 text-red-600 font-medium px-5 py-2.5 rounded-xl hover:bg-red-100 transition-colors text-sm border border-red-200">
                        ✗ Tolak
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
    @endif

    <div class="flex items-center gap-4">
        <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center gap-1 text-green-600 hover:text-green-700 text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Booking
        </a>
        <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}"
              onsubmit="return confirm('Hapus booking {{ $booking->booking_code }} secara permanen?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="inline-flex items-center gap-1 text-red-500 hover:text-red-600 text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Hapus Booking
            </button>
        </form>
    </div>
</div>

@endsection
