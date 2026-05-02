@extends('layouts.admin')

@section('title', 'Detail Pengguna')
@section('page-title', 'Detail Pengguna: ' . $user->name)

@section('content')

<div class="max-w-3xl space-y-6">

    {{-- Info User --}}
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                <span class="text-green-700 font-bold text-2xl">{{ substr($user->name, 0, 1) }}</span>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h2>
                <p class="text-gray-500 text-sm">{{ $user->email }}</p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><p class="text-gray-500">No. HP</p><p class="font-medium">{{ $user->phone ?? '-' }}</p></div>
            <div><p class="text-gray-500">Bergabung</p><p class="font-medium">{{ $user->created_at->format('d F Y') }}</p></div>
            <div><p class="text-gray-500">Total Booking</p><p class="font-medium">{{ $user->bookings->count() }}</p></div>
        </div>
    </div>

    {{-- Riwayat Booking --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h2 class="font-semibold text-gray-900">Riwayat Booking</h2>
        </div>
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Kode</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Lapangan</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Total</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($bookings as $booking)
                @php $badge = $booking->status_badge; @endphp
                <tr>
                    <td class="px-5 py-3 text-xs font-mono text-gray-600">{{ $booking->booking_code }}</td>
                    <td class="px-5 py-3 text-sm text-gray-700">{{ $booking->field->name }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600">{{ $booking->booking_date->format('d M Y') }}</td>
                    <td class="px-5 py-3 text-sm font-semibold text-green-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400 text-sm">Belum ada booking</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($bookings->hasPages())
        <div class="px-5 py-4 border-t">{{ $bookings->links() }}</div>
        @endif
    </div>

    <div class="flex items-center gap-4">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 text-green-600 hover:text-green-700 text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Pengguna
        </a>
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
              onsubmit="return confirm('Hapus pengguna {{ addslashes($user->name) }} secara permanen?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="inline-flex items-center gap-1 text-red-500 hover:text-red-600 text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Hapus Pengguna
            </button>
        </form>
    </div>
</div>

@endsection
