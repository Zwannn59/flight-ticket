<!-- resources/views/admin/bookings/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Manajemen Pemesanan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Manajemen Pemesanan</h1>
    <p class="text-gray-600">Kelola semua pemesanan tiket</p>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        @if($bookings->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penerbangan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($bookings as $booking)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">#{{ $booking->id }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $booking->user->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $booking->flight->airline }}<br>
                                <small class="text-gray-500">{{ $booking->flight->origin }} → {{ $booking->flight->destination }}</small>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    {{ $booking->status == 'paid' ? 'bg-green-100 text-green-800' : 
                                       ($booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $booking->created_at->format('d M Y H:i') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">Belum ada pemesanan.</p>
        @endif
    </div>
</div>
@endsection