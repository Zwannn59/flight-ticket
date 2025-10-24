<!-- resources/views/admin/flights/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Manajemen Penerbangan')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Manajemen Penerbangan</h1>
    <a href="{{ route('admin.flights.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        <i class="fas fa-plus mr-2"></i>Tambah Penerbangan
    </a>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        @if($flights->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Maskapai</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rute</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jadwal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kursi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($flights as $flight)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">#{{ $flight->id }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $flight->airline }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $flight->origin }} → {{ $flight->destination }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $flight->departure_time->format('d M Y H:i') }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                Rp {{ number_format($flight->price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $flight->available_seats }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.flights.edit', $flight) }}" 
                                       class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.flights.destroy', $flight) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm"
                                                onclick="return confirm('Hapus penerbangan ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">Belum ada data penerbangan.</p>
        @endif
    </div>
</div>
@endsection