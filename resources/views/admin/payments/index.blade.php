@extends('layouts.admin')

@section('title', 'Manajemen Pembayaran')
@section('page-title', 'Manajemen Pembayaran')

@section('content')

{{-- Filter --}}
<div class="bg-white rounded-2xl shadow-sm p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
            <select name="status" class="px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-green-700 transition-colors">Filter</button>
        @if(request('status'))
            <a href="{{ route('admin.payments.index') }}" class="text-gray-500 text-sm py-2">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Pengguna</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Lapangan</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Metode</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Jumlah</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($payments as $payment)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-4">
                    <p class="text-sm font-medium text-gray-900">{{ $payment->booking->user->name }}</p>
                    <p class="text-xs text-gray-400 font-mono">{{ $payment->booking->booking_code }}</p>
                </td>
                <td class="px-5 py-4 text-sm text-gray-700">{{ $payment->booking->field->name }}</td>
                <td class="px-5 py-4 text-sm text-gray-600">{{ $payment->method_label }}</td>
                <td class="px-5 py-4 text-sm font-semibold text-green-600">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </td>
                <td class="px-5 py-4">
                    <span class="text-xs px-2.5 py-1 rounded-full font-medium
                        {{ $payment->status === 'verified' ? 'bg-green-100 text-green-700' : ($payment->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>
                <td class="px-5 py-4 text-sm text-gray-500">{{ $payment->created_at->format('d M Y') }}</td>
                <td class="px-5 py-4 text-right">
                    <div class="inline-flex items-center gap-2">
                        @if($payment->status === 'pending')
                        {{-- Form Verifikasi --}}
                        <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="verified">
                            <button type="submit"
                                    onclick="return confirm('Verifikasi pembayaran ini?')"
                                    class="bg-green-100 text-green-700 hover:bg-green-200 text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                ✓ Verifikasi
                            </button>
                        </form>
                        {{-- Form Tolak --}}
                        <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit"
                                    onclick="return confirm('Tolak pembayaran ini?')"
                                    class="bg-red-100 text-red-600 hover:bg-red-200 text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                ✗ Tolak
                            </button>
                        </form>
                        @endif
                        {{-- Tombol Hapus (selalu tampil) --}}
                        <form method="POST" action="{{ route('admin.payments.destroy', $payment) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Hapus data pembayaran ini secara permanen?')"
                                    class="bg-gray-100 text-gray-500 hover:bg-red-100 hover:text-red-600 text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                🗑 Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-5 py-12 text-center text-gray-400">Tidak ada data pembayaran</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($payments->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $payments->links() }}
    </div>
    @endif
</div>

@endsection
