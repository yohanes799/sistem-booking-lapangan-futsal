@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')

<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Pengguna</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Email</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">No. HP</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Total Booking</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Bergabung</th>
                <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                            <span class="text-green-700 font-semibold text-sm">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                        <span class="font-medium text-gray-900 text-sm">{{ $user->name }}</span>
                    </div>
                </td>
                <td class="px-5 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                <td class="px-5 py-4 text-sm text-gray-600">{{ $user->phone ?? '-' }}</td>
                <td class="px-5 py-4 text-sm text-gray-600">{{ $user->bookings_count }}</td>
                <td class="px-5 py-4 text-sm text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.users.show', $user) }}"
                           class="text-green-600 hover:text-green-700 text-sm font-medium">Detail</a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Hapus pengguna {{ addslashes($user->name) }}? Semua booking miliknya juga akan terhapus.')">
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
                <td colspan="6" class="px-5 py-12 text-center text-gray-400">Belum ada pengguna</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($users->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $users->links() }}
    </div>
    @endif
</div>

@endsection
