@extends('layouts.main')

@section('title', 'Gaji Saya')

@section('content')
<div class="space-y-6">
    <!-- Header dengan Info Total Gaji -->
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Ringkasan Gaji</h3>
            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div class="bg-green-50 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-money-bill-wave text-green-600 text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Gaji Diterima</dt>
                                    <dd class="text-lg font-medium text-gray-900">
                                        Rp {{ number_format($totalSalary, 0, ',', '.') }}
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-calendar-check text-blue-600 text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Jumlah Pembayaran</dt>
                                    <dd class="text-lg font-medium text-gray-900">
                                        {{ $paymentCount }} Kali
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-purple-50 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-chart-line text-purple-600 text-2xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Rata-rata Gaji</dt>
                                    <dd class="text-lg font-medium text-gray-900">
                                        Rp {{ number_format($averageSalary, 0, ',', '.') }}
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Gaji -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Riwayat Gaji</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                Daftar semua gaji yang telah Anda terima
            </p>
        </div>
        <ul class="divide-y divide-gray-200">
            @forelse($transactions as $transaction)
            <li>
                <a href="{{ route('user.transactions.show', $transaction) }}" class="block hover:bg-gray-50">
                    <div class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                                        <i class="fas fa-money-bill-wave text-green-600"></i>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $transaction->description ?: 'Pembayaran Gaji' }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col items-end">
                                <div class="text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($transaction->payment_date)->format('d M Y') }}
                                </div>
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Diterima
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </li>
            @empty
            <li class="px-4 py-12 text-center">
                <div class="text-gray-500">
                    <i class="fas fa-money-bill-wave text-4xl mb-4"></i>
                    <p class="text-lg font-medium">Belum ada gaji yang diterima</p>
                    <p class="text-sm">Gaji yang sudah dibayar akan muncul di sini</p>
                </div>
            </li>
            @endforelse
        </ul>
    </div>

    <!-- Pagination -->
    @if($transactions instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
        <div class="flex-1 flex justify-between sm:hidden">
            @if($transactions->previousPageUrl())
            <a href="{{ $transactions->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Previous
            </a>
            @endif
            @if($transactions->nextPageUrl())
            <a href="{{ $transactions->nextPageUrl() }}" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Next
            </a>
            @endif
        </div>
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-700">
                    Showing
                    <span class="font-medium">{{ $transactions->firstItem() }}</span>
                    to
                    <span class="font-medium">{{ $transactions->lastItem() }}</span>
                    of
                    <span class="font-medium">{{ $transactions->total() }}</span>
                    results
                </p>
            </div>
            <div>
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
