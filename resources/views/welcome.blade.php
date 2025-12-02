@extends('layouts.main')

@section('title', 'Baherindo Motors - Premium Motorcycle Dealer')

@section('content')

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-blue-900 to-purple-900">
        <div class="absolute inset-0 bg-black/20"></div>
        <img src="/placeholder.svg?height=1080&width=1920&text=Car+Showroom" alt="Car Showroom" class="w-full h-full object-cover opacity-30">
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center animate-fade-in">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                Motor
                <span class="block bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">Premium</span>
                Terbaik
            </h1>

            <p class="text-xl md:text-2xl text-gray-300 mb-8 max-w-2xl mx-auto leading-relaxed">
                Koleksi motor berkualitas tinggi dengan layanan terpercaya di Baherindo Motors
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="#cars" class="group inline-flex items-center px-8 py-4 bg-white text-gray-900 font-semibold rounded-2xl hover:bg-gray-100 transition-all duration-300 transform hover:scale-105">
                    Lihat Koleksi
                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </a>
                <a href="/contact" class="group inline-flex items-center px-8 py-4 border-2 border-white/30 text-white font-semibold rounded-2xl hover:bg-white/10 transition-all duration-300">
                    <i class="fas fa-phone mr-2"></i>
                    Konsultasi
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Motorcycles Section -->
<section id="motorcycles" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Koleksi Motor Premium</h2>
            <p class="text-xl text-gray-600">Pilihan motor berkualitas dengan harga terbaik</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($motor as $m)
            <div class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden card-hover">
                <!-- Image -->
                <div class="relative overflow-hidden">
                    <a href="{{ route('motor.show', $m->id) }}">
                        <img src="{{ asset('storage/' . $m->gambar_motor) }}" alt="{{ $m->nama_motor }}" 
                             class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                    </a>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors">
                        {{ $m->nama_motor }}
                    </h3>

                    <div class="space-y-2 mb-4">
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-bold text-gray-900">Rp {{ number_format($m->harga_motor) }}</span>
                        </div>

                        <div class="flex items-center space-x-4 text-sm text-gray-600">
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-calendar text-gray-400"></i>
                                <span>{{ $m->tahun_motor }}</span>
                            </div>
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-tachometer-alt text-gray-400"></i>
                                <span>{{ number_format($m->km_motor) }} km</span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex space-x-2">
                        <a href="https://wa.me/081385260075?text=Halo,%20saya%20tertarik%20dengan%20{{ urlencode($m->nama_motor) }}" 
                           class="flex-1 inline-flex items-center justify-center px-4 py-3 bg-green-500 text-white font-semibold rounded-xl hover:bg-green-600 transition-colors">
                            <i class="fab fa-whatsapp mr-2"></i>
                            WhatsApp
                        </a>
                        <a href="{{ route('motor.show', $m->id) }}" 
                           class="px-4 py-3 border-2 border-gray-200 text-gray-700 font-semibold rounded-xl hover:border-blue-500 hover:text-blue-600 transition-colors">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        

        {{-- <div class="text-center mt-12">
            <a href="/motor/create" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-2xl hover:from-blue-700 hover:to-purple-700 transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-plus mr-2"></i>
                Tambah Motor Baru
            </a>
        </div> --}}
    </div>
</section>

@endsection
