@extends('layouts.admin')

@section('title', 'Manajemen Booking')
@section('page-title', 'Manajemen Booking')

@section('content')

{{-- Filter --}}
<div class="bg-white rounded-2xl shadow-sm p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
            <select name="status" class="px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal</label>
            <input type="date" name="date" value="{{ request('date') }}"
                   class="px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-green-700 transition-colors">
            Filter
        </button>
        @if(request()->hasAny(['status', 'date']))
            <a href="{{ route('admin.bookings.index') }}" class="text-gray-500 text-sm py-2">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Kode</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Pengguna</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Lapangan</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal & Waktu</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Total</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($bookings as $booking)
            @php $badge = $booking->status_badge; @endphp
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-4 text-sm font-mono text-gray-600">{{ $booking->booking_code }}</td>
                <td class="px-5 py-4">
                    <p class="text-sm font-medium text-gray-900">{{ $booking->user->name }}</p>
                    <p class="text-xs text-gray-400">{{ $booking->user->phone }}</p>
                </td>
                <td class="px-5 py-4 text-sm text-gray-700">{{ $booking->field->name }}</td>
                <td class="px-5 py-4">
                    <p class="text-sm text-gray-900">{{ $booking->booking_date->format('d M Y') }}</p>
                    <p class="text-xs text-gray-400">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</p>
                </td>
                <td class="px-5 py-4 text-sm font-semibold text-green-600">
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </td>
                <td class="px-5 py-4">
                    <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                </td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.bookings.show', $booking) }}"
                           class="text-green-600 hover:text-green-700 text-sm font-medium">Detail</a>
                        <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}"
                              onsubmit="return confirm('Hapus booking {{ $booking->booking_code }}? Data pembayaran terkait juga akan terhapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-red-500 hover:text-red-600 text-sm font-medium">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-5 py-12 text-center text-gray-400">Tidak ada booking</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($bookings->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $bookings->links() }}
    </div>
    @endif
</div>

@endsection
