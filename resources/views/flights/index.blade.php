<!-- resources/views/flights/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold mb-4">Cari Penerbangan</h1>
    
    <form action="{{ route('flights.search') }}" method="GET" class="bg-white p-6 rounded-lg shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Kota Asal</label>
                <input type="text" name="origin" value="{{ request('origin') }}"
                       class="mt-1 block w-full border border-gray-300 rounded-md p-2"
                       placeholder="Contoh: Jakarta">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Kota Tujuan</label>
                <input type="text" name="destination" value="{{ request('destination') }}"
                       class="mt-1 block w-full border border-gray-300 rounded-md p-2"
                       placeholder="Contoh: Bali">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Berangkat</label>
                <input type="date" name="departure_date" value="{{ request('departure_date') }}"
                       class="mt-1 block w-full border border-gray-300 rounded-md p-2"
                       min="{{ date('Y-m-d') }}">
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 w-full">
                    Cari Penerbangan
                </button>
            </div>
        </div>
    </form>
</div>

<h2 class="text-2xl font-bold mb-4">
    @if(request()->has('origin') || request()->has('destination') || request()->has('departure_date'))
        Hasil Pencarian
    @else
        Daftar Penerbangan Tersedia
    @endif
</h2>

@if($flights->count() > 0)
    <div class="space-y-4">
        @foreach($flights as $flight)
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-semibold">{{ $flight->airline }}</h3>
                        <p class="text-gray-600">{{ $flight->origin }} → {{ $flight->destination }}</p>
                        <p class="text-sm text-gray-500">
                            {{ $flight->departure_time->format('d M Y H:i') }} - 
                            {{ $flight->arrival_time->format('d M Y H:i') }}
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Durasi: {{ $flight->duration->h }} jam {{ $flight->duration->i }} menit
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($flight->price, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500">{{ $flight->available_seats }} kursi tersedia</p>
                        <a href="{{ route('flights.show', $flight) }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 mt-2 inline-block">
                            Pilih Penerbangan
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-white rounded-lg shadow-md p-6 text-center">
        <p class="text-gray-500 text-lg mb-4">Tidak ada penerbangan yang ditemukan.</p>
        
        @if(request()->has('origin') || request()->has('destination') || request()->has('departure_date'))
            <p class="text-gray-600 mb-4">Coba ubah kriteria pencarian Anda:</p>
            <ul class="text-sm text-gray-600 mb-4 text-left max-w-md mx-auto">
                @if(request()->has('origin'))
                    <li>• Kota asal: <strong>{{ request('origin') }}</strong></li>
                @endif
                @if(request()->has('destination'))
                    <li>• Kota tujuan: <strong>{{ request('destination') }}</strong></li>
                @endif
                @if(request()->has('departure_date'))
                    <li>• Tanggal: <strong>{{ \Carbon\Carbon::parse(request('departure_date'))->format('d M Y') }}</strong></li>
                @endif
            </ul>
        @endif
        
        <a href="{{ route('flights.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 inline-block">
            Lihat Semua Penerbangan
        </a>
    </div>
@endif
@endsection