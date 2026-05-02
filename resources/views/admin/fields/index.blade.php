@extends('layouts.admin')

@section('title', 'Manajemen Lapangan')
@section('page-title', 'Manajemen Lapangan')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500 text-sm">Total {{ $fields->total() }} lapangan</p>
    <a href="{{ route('admin.fields.create') }}"
       class="bg-green-600 text-white font-medium px-4 py-2 rounded-xl hover:bg-green-700 transition-colors text-sm flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Lapangan
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Lapangan</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Harga/Jam</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jam Operasional</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Booking</th>
                <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($fields as $field)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-4">
                    <div class="font-medium text-gray-900">{{ $field->name }}</div>
                    <div class="text-xs text-gray-500">{{ ucfirst($field->type) }} · {{ $field->capacity }} pemain</div>
                </td>
                <td class="px-5 py-4 text-sm font-semibold text-green-600">
                    Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}
                </td>
                <td class="px-5 py-4 text-sm text-gray-600">
                    {{ substr($field->open_time, 0, 5) }} - {{ substr($field->close_time, 0, 5) }}
                </td>
                <td class="px-5 py-4">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $field->status === 'available' ? 'bg-green-100 text-green-700' : ($field->status === 'maintenance' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                        {{ ucfirst($field->status) }}
                    </span>
                </td>
                <td class="px-5 py-4 text-sm text-gray-600">{{ $field->bookings_count }}</td>
                <td class="px-5 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.fields.edit', $field) }}"
                           class="text-blue-600 hover:text-blue-700 text-sm font-medium">Edit</a>
                        <form method="POST" action="{{ route('admin.fields.destroy', $field) }}"
                              onsubmit="return confirm('Hapus lapangan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-600 text-sm font-medium">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-gray-400">Belum ada lapangan</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($fields->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $fields->links() }}
    </div>
    @endif
</div>

@endsection
