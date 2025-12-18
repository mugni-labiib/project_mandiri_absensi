
@extends('layouts.main')

@section('title', 'Admin Dashboard')

@section('header')
    <h2 class="text-xl font-bold text-gray-700">
        Admin Dashboard
    </h2>
@endsection

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="text-sm font-medium text-blue-800">Total Pengguna</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $totalUsers ?? 0 }}</p>
                    </div>

                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="text-sm font-medium text-green-800">Absensi Hari Ini</h3>
                        <p class="text-3xl font-bold text-green-600">{{ $todayAttendances ?? 0 }}</p>
                    </div>

                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="text-sm font-medium text-purple-800">Bulan Ini</h3>
                        <p class="text-3xl font-bold text-purple-600">{{ $thisMonthAttendances ?? 0 }}</p>
                    </div>

                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h3 class="text-sm font-medium text-yellow-800">Terlambat Hari Ini</h3>
                        <p class="text-3xl font-bold text-yellow-600">{{ $lateToday ?? 0 }}</p>
                    </div>
                </div>

                <!-- Status Distribution -->
                @if(isset($monthlyStats))
                <div class="mb-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Distribusi Status Absensi Bulan Ini</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-green-100 p-4 rounded-lg text-center">
                            <div class="text-2xl font-bold text-green-800">{{ $monthlyStats['present'] ?? 0 }}</div>
                            <div class="text-sm text-green-600">Hadir</div>
                        </div>
                        <div class="bg-yellow-100 p-4 rounded-lg text-center">
                            <div class="text-2xl font-bold text-yellow-800">{{ $monthlyStats['late'] ?? 0 }}</div>
                            <div class="text-sm text-yellow-600">Terlambat</div>
                        </div>
                        <div class="bg-red-100 p-4 rounded-lg text-center">
                            <div class="text-2xl font-bold text-red-800">{{ $monthlyStats['absent'] ?? 0 }}</div>
                            <div class="text-sm text-red-600">Tidak Hadir</div>
                        </div>
                        <div class="bg-orange-100 p-4 rounded-lg text-center">
                            <div class="text-2xl font-bold text-orange-800">{{ $monthlyStats['half_day'] ?? 0 }}</div>
                            <div class="text-sm text-orange-600">Setengah Hari</div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Recent Attendances -->
                <div class="mb-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Absensi Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Karyawan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check In</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check Out</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($recentAttendances ?? [] as $attendance)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $attendance->user->name ?? 'Unknown' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $attendance->date->format('M d, Y') ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                @if(($attendance->status ?? '') === 'present') bg-green-100 text-green-800
                                                @elseif(($attendance->status ?? '') === 'absent') bg-red-100 text-red-800
                                                @elseif(($attendance->status ?? '') === 'late') bg-yellow-100 text-yellow-800
                                                @else bg-orange-100 text-orange-800 @endif">
                                                {{ ucfirst(str_replace('_', ' ', $attendance->status ?? 'unknown')) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                            Tidak ada catatan absensi terbaru.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Aksi Cepat</h3>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('admin.attendance.create') }}" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition">
                            <i class="fas fa-plus mr-2"></i>Tambah Absensi
                        </a>
                        <a href="{{ route('admin.attendance.index') }}" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                            <i class="fas fa-list mr-2"></i>Kelola Absensi
                        </a>
                        <a href="{{ route('admin.transactions.index') }}" class="px-4 py-2 bg-purple-500 text-white rounded hover:bg-purple-600 transition">
                            <i class="fas fa-money-bill-wave mr-2"></i>Gaji Karyawan
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

