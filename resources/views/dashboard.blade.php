@extends('layouts.main')

@section('title', 'Home')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Home
                </h2>
                <p class="mt-2 text-sm text-gray-600"></p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- GRID BOX (Stats) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                        <!-- Status Hari Ini -->
                        <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-calendar-day text-blue-600 mr-2"></i>
                                <h3 class="text-lg font-semibold text-blue-800">Status Hari Ini</h3>
                            </div>
                            @if($todayAttendance)
                                <p class="text-2xl font-bold text-blue-600">
                                    {{ $todayAttendance->check_in ? 'Sudah Check In' : 'Belum Check In' }}
                                </p>
                                @if($todayAttendance->check_in)
                                    <p class="text-sm text-blue-600">
                                        Check-in: {{ $todayAttendance->check_in ?: 'Belum check in' }}
                                    </p>
                                @endif
                            @else
                                <p class="text-2xl font-bold text-gray-600">Belum Check In</p>
                            @endif
                        </div>

                        <!-- Bulan Ini -->
                        <div class="bg-green-50 p-6 rounded-lg border border-green-200">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-calendar-alt text-green-600 mr-2"></i>
                                <h3 class="text-lg font-semibold text-green-800">Bulan Ini</h3>
                            </div>
                            <p class="text-2xl font-bold text-green-600">{{ $stats['present_days'] }} Hari</p>
                            <p class="text-sm text-green-600">Hadir</p>
                        </div>

                        <!-- Total Jam -->
                        <div class="bg-purple-50 p-6 rounded-lg border border-purple-200">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-clock text-purple-600 mr-2"></i>
                                <h3 class="text-lg font-semibold text-purple-800">Total Jam</h3>
                            </div>
                            <p class="text-2xl font-bold text-purple-600">
                                {{ number_format($stats['total_hours'], 1) }}j
                            </p>
                            <p class="text-sm text-purple-600">Bulan Ini</p>
                        </div>

                        <!-- Terlambat -->
                        <div class="bg-yellow-50 p-6 rounded-lg border border-yellow-200">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                                <h3 class="text-lg font-semibold text-yellow-800">Hari Terlambat</h3>
                            </div>
                            <p class="text-2xl font-bold text-yellow-600">{{ $stats['late_days'] }}</p>
                            <p class="text-sm text-yellow-600">Bulan Ini</p>
                        </div>

                    </div>

                    <!-- Aksi Cepat -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <i class="fas fa-bolt text-gray-600 mr-2"></i>
                            kelola absensi
                        </h3>
                        <div class="flex flex-wrap gap-4">

                            @if(!$todayAttendance || !$todayAttendance->check_in)
                                <form method="POST" action="{{ route('attendance.check-in') }}">
                                    @csrf
                                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-200 flex items-center">
                                        <i class="fas fa-sign-in-alt mr-2"></i>
                                        Masuk
                                    </button>
                                </form>
                            @else
                                <span class="bg-gray-300 text-gray-600 font-bold py-3 px-6 rounded-lg cursor-not-allowed flex items-center">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Sudah Check In
                                </span>
                            @endif

                            @if($todayAttendance && $todayAttendance->check_in && !$todayAttendance->check_out)
                                <form method="POST" action="{{ route('attendance.check-out') }}">
                                    @csrf
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-200 flex items-center">
                                        <i class="fas fa-sign-out-alt mr-2"></i>
                                        Check Out
                                    </button>
                                </form>
                            @else
                                <span class="bg-gray-300 text-gray-600 font-bold py-3 px-6 rounded-lg cursor-not-allowed flex items-center">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Check Out
                                </span>
                            @endif

                            <a href="{{ route('attendance.index') }}"
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-200 flex items-center">
                                <i class="fas fa-eye mr-2"></i>
                                Lihat Detail
                            </a>
                        </div>
                    </div>

                    <!-- Absensi Terbaru -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <i class="fas fa-history text-gray-600 mr-2"></i>
                            Absensi Terbaru
                        </h3>

                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Check In</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Check Out</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Jam</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Status</th>
                                    </tr>
                                </thead>

                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($monthlyAttendance as $attendance)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                <div>
                                                    <div class="font-medium">{{ $attendance->date->format('M d, Y') }}</div>
                                                    <div class="text-xs text-gray-400">{{ $attendance->date->format('l') }}</div>
                                                </div>
                                            </td>

                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                @if($attendance->check_in)
                                                    <span class="text-green-600 font-medium">{{ $attendance->check_in->format('H:i') }}</span>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>

                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                @if($attendance->check_out)
                                                    <span class="text-green-600 font-medium">{{ $attendance->check_out->format('H:i') }}</span>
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
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-gray-500 py-8">
                                                <i class="fas fa-calendar-times text-4xl text-gray-300 mb-4"></i>
                                                <p>Tidak ada catatan absensi ditemukan.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
