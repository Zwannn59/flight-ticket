<!-- resources/views/bookings/show.blade.php -->
@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Detail Pesanan #{{ $booking->id }}</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <h2 class="text-xl font-semibold mb-4">Informasi Penerbangan</h2>
            <div class="space-y-3">
                <div>
                    <span class="font-medium">Maskapai:</span>
                    <span>{{ $booking->flight->airline }}</span>
                </div>
                <div>
                    <span class="font-medium">Rute:</span>
                    <span>{{ $booking->flight->origin }} → {{ $booking->flight->destination }}</span>
                </div>
                <div>
                    <span class="font-medium">Berangkat:</span>
                    <span>{{ $booking->flight->departure_time->format('d M Y H:i') }}</span>
                </div>
                <div>
                    <span class="font-medium">Tiba:</span>
                    <span>{{ $booking->flight->arrival_time->format('d M Y H:i') }}</span>
                </div>
                <div>
                    <span class="font-medium">Durasi:</span>
                    <span>{{ $booking->flight->duration->h }} jam {{ $booking->flight->duration->i }} menit</span>
                </div>
            </div>
        </div>
        
        <div>
            <h2 class="text-xl font-semibold mb-4">Informasi Pesanan</h2>
            <div class="space-y-3">
                <div>
                    <span class="font-medium">Status:</span>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold 
                        {{ $booking->status == 'paid' ? 'bg-green-100 text-green-800' : 
                           ($booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>
                <div>
                    <span class="font-medium">Total Harga:</span>
                    <span class="text-lg font-bold text-blue-600">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </span>
                </div>
                <div>
                    <span class="font-medium">Tanggal Pesan:</span>
                    <span>{{ $booking->created_at->format('d M Y H:i') }}</span>
                </div>
                @if($booking->payment)
                <div>
                    <span class="font-medium">Status Pembayaran:</span>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold 
                        {{ $booking->payment->status == 'success' ? 'bg-green-100 text-green-800' : 
                           ($booking->payment->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($booking->payment->status) }}
                    </span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="flex justify-between items-center">
        <a href="{{ route('bookings.index') }}" 
           class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
            Kembali ke Daftar Pesanan
        </a>

        @if($booking->status == 'pending' && !$booking->payment)
            <a href="{{ route('payments.create', $booking) }}" 
               class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 font-semibold">
                Lanjutkan Pembayaran
            </a>
        @endif
    </div>
</div>
@endsection