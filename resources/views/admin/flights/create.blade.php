<!-- resources/views/admin/flights/create.blade.php -->
@extends('layouts.admin')

@section('title', 'Tambah Penerbangan')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah Penerbangan Baru</h1>

    <form action="{{ route('admin.flights.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Maskapai</label>
                <input type="text" name="airline" required 
                       class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Contoh: Garuda Indonesia">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kota Asal</label>
                <input type="text" name="origin" required 
                       class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Contoh: Jakarta">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kota Tujuan</label>
                <input type="text" name="destination" required 
                       class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Contoh: Bali">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Berangkat</label>
                <input type="datetime-local" name="departure_time" required 
                       class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Tiba</label>
                <input type="datetime-local" name="arrival_time" required 
                       class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Tiket</label>
                <input type="number" name="price" min="0" step="1000" required 
                       class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Contoh: 1500000">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kursi Tersedia</label>
                <input type="number" name="available_seats" min="1" required 
                       class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Contoh: 100">
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.flights') }}" 
               class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                Batal
            </a>
            <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Simpan Penerbangan
            </button>
        </div>
    </form>
</div>
@endsection