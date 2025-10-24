<!-- resources/views/admin/payments/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Manajemen Pembayaran')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Manajemen Pembayaran</h1>
    <p class="text-gray-600">Kelola semua transaksi pembayaran</p>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        @if($payments->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metode</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($payments as $payment)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">#{{ $payment->id }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">#{{ $payment->booking_id }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $payment->booking->user->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ ucfirst($payment->method) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    {{ $payment->status == 'success' ? 'bg-green-100 text-green-800' : 
                                       ($payment->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $payment->created_at->format('d M Y H:i') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">Belum ada data pembayaran.</p>
        @endif
    </div>
</div>
@endsection