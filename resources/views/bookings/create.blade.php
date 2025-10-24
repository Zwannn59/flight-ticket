<!-- resources/views/bookings/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Konfirmasi Pemesanan</h1>
    
    <div class="border-b pb-4 mb-4">
        <h2 class="text-xl font-semibold mb-2">Detail Penerbangan</h2>
        <div class="space-y-2">
            <p><strong>Maskapai:</strong> {{ $flight->airline }}</p>
            <p><strong>Rute:</strong> {{ $flight->origin }} → {{ $flight->destination }}</p>
            <p><strong>Tanggal Berangkat:</strong> {{ $flight->departure_time->format('d M Y H:i') }}</p>
            <p><strong>Tanggal Tiba:</strong> {{ $flight->arrival_time->format('d M Y H:i') }}</p>
            <p><strong>Durasi:</strong> {{ $flight->duration->h }} jam {{ $flight->duration->i }} menit</p>
            <p><strong>Harga:</strong> Rp {{ number_format($flight->price, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="border-b pb-4 mb-4">
        <h2 class="text-xl font-semibold mb-2">Informasi Penumpang</h2>
        <div class="space-y-2">
            <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
        </div>
    </div>

    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <p class="text-yellow-800">
            <strong>Perhatian:</strong> Pastikan data yang dimasukkan sudah benar. 
            Pemesanan harus dibayar dalam waktu 24 jam atau akan otomatis dibatalkan.
        </p>
    </div>

    <form action="{{ route('bookings.store', $flight) }}" method="POST">
        @csrf
        <div class="flex justify-between items-center">
            <a href="{{ route('flights.show', $flight) }}" 
               class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
                Kembali
            </a>
            <button type="submit" 
                    class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 font-semibold">
                Konfirmasi Pemesanan
            </button>
        </div>
    </form>
</div>
@endsection