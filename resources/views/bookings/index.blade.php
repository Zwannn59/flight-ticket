<!-- resources/views/bookings/index.blade.php -->
@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Pesanan Saya</h1>

@foreach($bookings as $booking)
    <div class="bg-white rounded-lg shadow-md p-6 mb-4">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="text-xl font-semibold">{{ $booking->flight->airline }}</h3>
                <p class="text-gray-600">{{ $booking->flight->origin }} → {{ $booking->flight->destination }}</p>
                <p class="text-sm text-gray-500">
                    {{ $booking->flight->departure_time->format('d M Y H:i') }}
                </p>
                <div class="mt-2">
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold 
                        {{ $booking->status == 'paid' ? 'bg-green-100 text-green-800' : 
                           ($booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>
            </div>
            <div class="text-right">
                <p class="text-2xl font-bold text-blue-600">
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </p>
                <p class="text-sm text-gray-500">
                    {{ $booking->created_at->format('d M Y H:i') }}
                </p>
                <div class="mt-2 space-x-2">
                    <a href="{{ route('bookings.show', $booking) }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm">
                        Detail
                    </a>
                    @if($booking->status == 'pending')
                        <a href="{{ route('payments.create', $booking) }}" 
                           class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm">
                            Bayar
                        </a>
                        <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm"
                                    onclick="return confirm('Yakin ingin membatalkan pesanan?')">
                                Batalkan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endforeach

@if($bookings->isEmpty())
    <div class="bg-white rounded-lg shadow-md p-6 text-center">
        <p class="text-gray-500">Belum ada pesanan.</p>
        <a href="{{ route('flights.index') }}" class="text-blue-600 hover:underline mt-2 inline-block">
            Cari Penerbangan
        </a>
    </div>
@endif
@endsection