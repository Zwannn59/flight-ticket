<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-blue-600 text-white py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-6">Jelajahi Dunia dengan Mudah</h1>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
            Temukan penerbangan terbaik dengan harga terjangkau. Pesan tiket pesawat Anda dalam hitungan menit!
        </p>
        <a href="{{ route('flights.index') }}" 
           class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-blue-50 transition duration-300">
            Cari Penerbangan
        </a>
    </div>
</section>

<!-- Search Section -->
<section class="bg-white py-12 shadow-lg -mt-10 relative z-10 mx-4 rounded-lg">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Cari Penerbangan</h2>
        
        <form action="{{ route('flights.search') }}" method="GET" class="max-w-4xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kota Asal</label>
                    <input type="text" name="origin" 
                           class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Jakarta">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kota Tujuan</label>
                    <input type="text" name="destination" 
                           class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Bali">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Berangkat</label>
                    <input type="date" name="departure_date" 
                           class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           min="{{ date('Y-m-d') }}">
                </div>
                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 font-semibold transition duration-300">
                        Cari Penerbangan
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Mengapa Memilih Kami?</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Aman & Terpercaya</h3>
                <p class="text-gray-600">Transaksi aman dengan sistem pembayaran yang terjamin keamanannya.</p>
            </div>
            
            <div class="text-center">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tag text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">Harga Terbaik</h3>
                <p class="text-gray-600">Dapatkan harga terbaik dengan berbagai promo dan diskon menarik.</p>
            </div>
            
            <div class="text-center">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2">24/7 Support</h3>
                <p class="text-gray-600">Tim customer service siap membantu Anda 24 jam sehari, 7 hari seminggu.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Flights Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800">Penerbangan Populer</h2>
            <a href="{{ route('flights.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                Lihat Semua →
            </a>
        </div>
        
        @if($featuredFlights->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredFlights as $flight)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $flight->airline }}</h3>
                                    <p class="text-gray-600">{{ $flight->origin }} → {{ $flight->destination }}</p>
                                </div>
                                <span class="bg-blue-100 text-blue-600 text-sm px-2 py-1 rounded-full">
                                    {{ $flight->available_seats }} kursi
                                </span>
                            </div>
                            
                            <div class="space-y-2 mb-4">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Berangkat</span>
                                    <span class="font-semibold">{{ $flight->departure_time->format('d M Y - H:i') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Tiba</span>
                                    <span class="font-semibold">{{ $flight->arrival_time->format('d M Y - H:i') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Durasi</span>
                                    <span class="font-semibold">{{ $flight->duration->h }}j {{ $flight->duration->i }}m</span>
                                </div>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-blue-600">
                                    Rp {{ number_format($flight->price, 0, ',', '.') }}
                                </span>
                                <a href="{{ route('flights.show', $flight) }}" 
                                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-semibold">
                                    Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-500 text-lg">Belum ada penerbangan tersedia.</p>
            </div>
        @endif
    </div>
</section>

<!-- Popular Destinations -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Destinasi Populer</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($popularDestinations as $destination)
                <div class="text-center group cursor-pointer">
                    <div class="bg-white rounded-lg p-6 shadow-md group-hover:shadow-lg transition duration-300">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-200 transition duration-300">
                            <i class="fas fa-map-marker-alt text-blue-600 text-xl"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800 group-hover:text-blue-600 transition duration-300">
                            {{ $destination->destination }}
                        </h3>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-16 bg-blue-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="text-4xl font-bold mb-2">50K+</div>
                <div class="text-blue-200">Penumpang Puas</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">100+</div>
                <div class="text-blue-200">Destinasi</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">24/7</div>
                <div class="text-blue-200">Layanan</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">5★</div>
                <div class="text-blue-200">Rating</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Siap untuk Petualangan Berikutnya?</h2>
        <p class="text-gray-600 mb-8 max-w-2xl mx-auto">
            Bergabung dengan ribuan traveler yang telah mempercayakan perjalanan mereka kepada kami.
        </p>
        <div class="space-x-4">
            <a href="{{ route('flights.index') }}" 
               class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                Cari Penerbangan
            </a>
            @guest
            <a href="{{ route('register') }}" 
               class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300">
                Daftar Sekarang
            </a>
            @endguest
        </div>
    </div>
</section>
@endsection