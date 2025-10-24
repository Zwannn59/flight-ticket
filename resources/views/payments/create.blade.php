<!-- resources/views/payments/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Pembayaran</h1>
    
    <div class="border-b pb-4 mb-4">
        <h2 class="text-xl font-semibold mb-2">Detail Pesanan</h2>
        <div class="space-y-2">
            <p><strong>Kode Booking:</strong> #{{ $booking->id }}</p>
            <p><strong>Maskapai:</strong> {{ $booking->flight->airline }}</p>
            <p><strong>Rute:</strong> {{ $booking->flight->origin }} → {{ $booking->flight->destination }}</p>
            <p><strong>Tanggal:</strong> {{ $booking->flight->departure_time->format('d M Y H:i') }}</p>
            <p><strong>Total Bayar:</strong> <span class="text-xl font-bold text-blue-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span></p>
        </div>
    </div>

    <form action="{{ route('payments.store', $booking) }}" method="POST">
        @csrf
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
            <select name="payment_method" class="block w-full border border-gray-300 rounded-md p-2" required>
                <option value="">Pilih Metode Pembayaran</option>
                <option value="bank_transfer">Transfer Bank</option>
                <option value="credit_card">Kartu Kredit</option>
                <option value="e_wallet">E-Wallet (OVO/Gopay/Dana)</option>
            </select>
        </div>

        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <p class="text-green-800">
                <strong>Simulasi Pembayaran:</strong> 
                Untuk demo, pembayaran akan langsung berhasil tanpa proses sebenarnya.
                Dalam aplikasi nyata, ini akan mengintegrasikan dengan payment gateway.
            </p>
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('bookings.show', $booking) }}" 
               class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
                Kembali
            </a>
            <button type="submit" 
                    class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 font-semibold">
                Konfirmasi Pembayaran
            </button>
        </div>
    </form>
</div>
@endsection