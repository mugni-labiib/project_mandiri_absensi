@extends('layouts.main')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4">
            <h1 class="text-2xl font-bold text-white">Detail Transaksi</h1>
            <p class="text-blue-100">Informasi lengkap transaksi</p>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Transaction Info -->
                <div class="space-y-4">
                    <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Informasi Transaksi</h2>

                    <div class="flex justify-between items-center py-2 border-b">
                        <span class="font-medium text-gray-600">ID Transaksi:</span>
                        <span class="text-gray-800 font-mono">#{{ $transaction->id }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b">
                        <span class="font-medium text-gray-600">Barcode:</span>
                        <span class="text-gray-800 font-mono">{{ $transaction->barcode }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b">
                        <span class="font-medium text-gray-600">Jumlah:</span>
                        <span class="text-green-600 font-bold text-lg">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b">
                        <span class="font-medium text-gray-600">Status:</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($transaction->status === 'completed') bg-green-100 text-green-800
                            @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b">
                        <span class="font-medium text-gray-600">Tanggal Pembayaran:</span>
                        <span class="text-gray-800">{{ \Carbon\Carbon::parse($transaction->payment_date)->format('d/m/Y') }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b">
                        <span class="font-medium text-gray-600">Dibuat:</span>
                        <span class="text-gray-800">{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2">
                        <span class="font-medium text-gray-600">Diperbarui:</span>
                        <span class="text-gray-800">{{ $transaction->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                <!-- User Info -->
                <div class="space-y-4">
                    <h2 class="text-lg font-semibold text-gray-800 border-b pb-2">Informasi User</h2>

                    <div class="flex justify-between items-center py-2 border-b">
                        <span class="font-medium text-gray-600">Nama User:</span>
                        <span class="text-gray-800">{{ $transaction->user->name }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b">
                        <span class="font-medium text-gray-600">Email:</span>
                        <span class="text-gray-800">{{ $transaction->user->email }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b">
                        <span class="font-medium text-gray-600">Role:</span>
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            @if($transaction->user->is_admin) bg-purple-100 text-purple-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $transaction->user->is_admin ? 'Admin' : 'User' }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-2">
                        <span class="font-medium text-gray-600">User ID:</span>
                        <span class="text-gray-800 font-mono">#{{ $transaction->user->id }}</span>
                    </div>
                </div>
            </div>

            <!-- Description -->
            @if($transaction->description)
            <div class="mt-6">
                <h2 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-3">Deskripsi</h2>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-700">{{ $transaction->description }}</p>
                </div>
            </div>
            @endif

            <!-- Barcode Display -->
            <div class="mt-6">
                <h2 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-3">Barcode</h2>
                <div class="bg-gray-50 p-4 rounded-lg flex justify-center">
                    @php
                        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                        $barcode = $generator->getBarcode($transaction->barcode, $generator::TYPE_CODE_128);
                        $barcodeBase64 = base64_encode($barcode);
                    @endphp
                    <img src="data:image/png;base64,{{ $barcodeBase64 }}" alt="Barcode" class="border rounded">
                </div>
                <p class="text-center text-sm text-gray-600 mt-2">{{ $transaction->barcode }}</p>
            </div>
        </div>

        <!-- Actions -->
        <div class="bg-gray-50 px-6 py-4 border-t">
            <div class="flex flex-wrap gap-3 justify-between items-center">
                <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
                </a>

                <div class="flex gap-3">
                    <a href="{{ route('admin.transactions.barcode', $transaction) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-print mr-2"></i>Cetak Barcode
                    </a>

                    <a href="{{ route('admin.transactions.edit', $transaction) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <i class="fas fa-edit mr-2"></i>Edit Transaksi
                    </a>

                    <form method="POST" action="{{ route('admin.transactions.destroy', $transaction) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                            <i class="fas fa-trash mr-2"></i>Hapus Transaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
