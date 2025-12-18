@extends('layouts.main')

@section('title', 'Kelola Absensi')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Statistics -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-blue-50 p-4 rounded-lg text-center">
                            <h3 class="font-semibold text-blue-800">Total Catatan</h3>
                            <p class="text-2xl font-bold text-blue-600">{{ $stats['total_records'] ?? 0 }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg text-center">
                            <h3 class="font-semibold text-green-800">Hadir</h3>
                            <p class="text-2xl font-bold text-green-600">{{ $stats['present_count'] ?? 0 }}</p>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg text-center">
                            <h3 class="font-semibold text-red-800">Tidak Hadir</h3>
                            <p class="text-2xl font-bold text-red-600">{{ $stats['absent_count'] ?? 0 }}</p>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg text-center">
                            <h3 class="font-semibold text-yellow-800">Terlambat</h3>
                            <p class="text-2xl font-bold text-yellow-600">{{ $stats['late_count'] ?? 0 }}</p>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="mb-6 flex flex-wrap gap-4">
                        <form method="GET" class="flex gap-4">
                            <select name="user_id" class="border border-gray-300 rounded px-3 py-2">
                                <option value="">Nama Pengguna</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="date" name="date" value="{{ request('date') }}" class="border border-gray-300 rounded px-3 py-2" placeholder="Pilih tanggal">
                            <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                        </form>

                        <!-- Tab untuk Aktif/Dihapus -->
                        <div class="flex space-x-4">
                            <a href="{{ route('admin.attendance.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded {{ !request('trashed') ? 'bg-gray-300' : '' }}">Aktif</a>
                            <a href="{{ route('admin.attendance.index', ['trashed' => 'true']) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded {{ request('trashed') ? 'bg-gray-300' : '' }}">Dihapus</a>
                        </div>




                        <!-- Export Form -->
                        <form method="GET" action="{{ route('admin.attendance.export') }}" class="flex gap-4">
                            <input type="hidden" name="date" value="{{ request('date') }}">
                            <input type="hidden" name="user_id" value="{{ request('user_id') }}">
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Export ke Excel
                            </button>
                        </form>
                    </div>

                    <!-- Attendance Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Karyawan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Check In</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Check Out</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Jam Kerja</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($attendances as $attendance)
                                    <tr class="hover:bg-gray-50 {{ $attendance->trashed() ? 'bg-red-50' : '' }}">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <div class="flex items-center">
                                                @if($attendance->user->profile_photo)
                                                    <img src="{{ asset('storage/' . $attendance->user->profile_photo) }}" alt="Profile" class="h-8 w-8 rounded-full mr-3">
                                                @else
                                                    <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                                                        <span class="text-xs font-medium text-gray-700">{{ substr($attendance->user->name, 0, 1) }}</span>
                                                    </div>
                                                @endif
                                                <div>
                                                    <a href="{{ route('admin.attendance.show', $attendance->user) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                                        {{ $attendance->user->name }}
                                                    </a>
                                                    <div class="text-gray-500 text-xs">{{ $attendance->user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <div>
                                                <div class="font-medium">{{ $attendance->date->format('M d, Y') }}</div>
                                                <div class="text-xs text-gray-400">{{ $attendance->date->format('l') }}</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            @if($attendance->check_in)
                                                <span class="text-green-600 font-medium">{{ $attendance->check_in }}</span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            @if($attendance->check_out)
                                                <span class="text-green-600 font-medium">{{ $attendance->check_out }}</span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                            @if($attendance->working_hours)
                                                <span class="font-semibold text-blue-600">{{ number_format($attendance->working_hours, 2) }} jam</span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                @if($attendance->status === 'present') bg-green-100 text-green-800
                                                @elseif($attendance->status === 'absent') bg-red-100 text-red-800
                                                @elseif($attendance->status === 'late') bg-yellow-100 text-yellow-800
                                                @else bg-orange-100 text-orange-800 @endif">
                                                @if($attendance->status === 'present')
                                                    <i class="fas fa-check-circle mr-1"></i>Hadir
                                                @elseif($attendance->status === 'absent')
                                                    <i class="fas fa-times-circle mr-1"></i>Tidak Hadir
                                                @elseif($attendance->status === 'late')
                                                    <i class="fas fa-clock mr-1"></i>Terlambat
                                                @else
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>{{ ucfirst(str_replace('_', ' ', $attendance->status)) }}
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            @if($attendance->trashed())
                                                <div class="flex space-x-2">
                                                    <form method="POST" action="{{ route('admin.attendance.restore', $attendance->id) }}" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-green-600 hover:text-green-900" title="Pulihkan">
                                                            <i class="fas fa-undo"></i>
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.attendance.force-delete', $attendance->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus permanen catatan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus Permanen">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('admin.attendance.edit', $attendance) }}" class="text-indigo-600 hover:text-indigo-900" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form method="POST" action="{{ route('admin.attendance.destroy', $attendance) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-gray-500 py-8">
                                            <i class="fas fa-calendar-times text-4xl text-gray-300 mb-4"></i>
                                            <p>Tidak ada catatan absensi ditemukan.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($attendances->hasPages())
                        <div class="mt-6">
                            {{ $attendances->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
