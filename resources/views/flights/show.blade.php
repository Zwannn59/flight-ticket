<!-- resources/views/flights/show.blade.php -->
@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Detail Penerbangan</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <h2 class="text-xl font-semibold mb-4">Informasi Penerbangan</h2>
            <div class="space-y-3">
                <div>
                    <span class="font-medium">Maskapai:</span>
                    <span>{{ $flight->airline }}</span>
                </div>
                <div>
                    <span class="font-medium">Rute:</span>
                    <span>{{ $flight->origin }} → {{ $flight->destination }}</span>
                </div>
                <div>
                    <span class="font-medium">Berangkat:</span>
                    <span>{{ $flight->departure_time->format('d M Y H:i') }}</span>
                </div>
                <div>
                    <span class="font-medium">Tiba:</span>
                    <span>{{ $flight->arrival_time->format('d M Y H:i') }}</span>
                </div>
                <div>
                    <span class="font-medium">Durasi:</span>
                    <span>{{ $flight->duration->h }} jam {{ $flight->duration->i }} menit</span>
                </div>
                <div>
                    <span class="font-medium">Kursi Tersedia:</span>
                    <span>{{ $flight->available_seats }}</span>
                </div>
            </div>
        </div>
        
        <div class="bg-blue-50 p-4 rounded-lg">
            <h2 class="text-xl font-semibold mb-4">Harga Tiket</h2>
            <div class="text-center">
                <p class="text-3xl font-bold text-blue-600 mb-2">
                    Rp {{ number_format($flight->price, 0, ',', '.') }}
                </p>
                
                @auth
                    @if($flight->available_seats > 0)
                        <a href="{{ route('bookings.create', $flight) }}" 
                           class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold inline-block w-full">
                            Pesan Sekarang
                        </a>
                    @else
                        <button disabled
                                class="bg-gray-400 text-white px-6 py-3 rounded-lg font-semibold inline-block w-full cursor-not-allowed">
                            Kursi Habis
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" 
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold inline-block w-full">
                        Login untuk Memesan
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <div class="flex justify-between">
        <a href="{{ route('flights.index') }}" 
           class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
            Kembali ke Daftar Penerbangan
        </a>
    </div>
</div>
@endsection