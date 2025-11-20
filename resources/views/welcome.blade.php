<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yayasan Darma Guna Putra - Kursus Komputer Berkualitas</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/yayasan-darma-guna-putra.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/yayasan-darma-guna-putra.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/yayasan-darma-guna-putra.png') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="antialiased">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center">
                    <img src="{{ asset('images/yayasan-darma-guna-putra.png') }}" alt="Yayasan Darma Guna Putra" class="h-10 w-auto">
                </div>
                
                <!-- Navigation -->
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2 text-black border border-black rounded-md hover:bg-yayasan-orange hover:border-yayasan-orange hover:text-white transition-all duration-300">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2 text-black border border-black rounded-md hover:border-yayasan-orange hover:text-yayasan-orange transition-all duration-300">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2 bg-yayasan-green text-white rounded-md hover:bg-yayasan-orange transition-all duration-300 font-medium">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-yellow-400 py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-4xl mx-auto">
                <h1 class="text-4xl lg:text-5xl font-bold text-black mb-6">
                    Kursus Komputer Berkualitas
                </h1>
                <p class="text-lg lg:text-xl text-black mb-8 leading-relaxed">
                    Program pelatihan mengetik dan Microsoft Office dengan metode pembelajaran terstruktur dan harga terjangkau
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#program-kursus" class="px-8 py-3 bg-yayasan-green text-white rounded-lg hover:bg-yayasan-orange transition-all duration-300 font-semibold text-lg">
                        Mulai Belajar
                    </a>
                    <a href="#lokasi" class="px-8 py-3 border-2 border-yayasan-green text-yayasan-green rounded-lg hover:bg-yayasan-green hover:text-white transition-all duration-300 font-semibold text-lg">
                        Lihat Lokasi
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Kami Section -->
    <section class="bg-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl lg:text-4xl font-bold text-black mb-6">Tentang Kami</h2>
                <div class="text-black text-lg leading-relaxed space-y-4">
                    <p>
                        Yayasan Darma Guna Putra adalah lembaga pelatihan yang fokus memberikan pelatihan teknologi berkualitas dengan harga terjangkau. Kami berkomitmen membantu masyarakat meningkatkan keterampilan digital untuk masa depan yang lebih baik.
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-yayasan-orange mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div class="text-left">
                                <h3 class="font-bold text-yayasan-green mb-1">Metode Terstruktur</h3>
                                <p class="text-sm">Kurikulum yang sistematis dan mudah dipahami</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-yayasan-orange mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div class="text-left">
                                <h3 class="font-bold text-yayasan-green mb-1">Harga Terjangkau</h3>
                                <p class="text-sm">Investasi pendidikan yang ramah di kantong</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-yayasan-orange mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div class="text-left">
                                <h3 class="font-bold text-yayasan-green mb-1">Sertifikat Resmi</h3>
                                <p class="text-sm">Sertifikat untuk meningkatkan karir Anda</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Kursus Section -->
    <section id="program-kursus" class="py-16 lg:py-20 bg-yayasan-beige">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-bold text-black mb-4">Program Kursus</h2>
                <p class="text-lg text-gray-600">Pilih program yang sesuai dengan kebutuhan Anda</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Kursus Mengetik -->
                @livewire('course-card', [
                    'title' => 'Kursus Mengetik',
                    'duration' => 'Kursus 10 sesi dengan kecepatan 10 jam',
                    'features' => [
                        'Materi 10 jari',
                        'Target 40-60 WPM',
                        'Sertifikat resmi'
                    ],
                    'price' => 'Rp 150.000'
                ])
                
                <!-- Microsoft Word -->
                @livewire('course-card', [
                    'title' => 'Microsoft Word',
                    'duration' => 'Buat dokumen profesional dengan mudah',
                    'features' => [
                        'Dasar hingga mahir',
                        'Template & formatting',
                        'Sertifikat resmi'
                    ],
                    'price' => 'Rp 200.000'
                ])
                
                <!-- Microsoft Excel -->
                @livewire('course-card', [
                    'title' => 'Microsoft Excel',
                    'duration' => 'Analisi data dan perhitungan dinamis',
                    'features' => [
                        'Formula & fungsi',
                        'Pivot table & chart',
                        'Sertifikat resmi'
                    ],
                    'price' => 'Rp 250.000'
                ])
                
                <!-- Microsoft PowerPoint -->
                @livewire('course-card', [
                    'title' => 'Microsoft PowerPoint',
                    'duration' => 'Presentasi menarik dan profesional',
                    'features' => [
                        'Design slide',
                        'Animasi & efek',
                        'Sertifikat resmi'
                    ],
                    'price' => 'Rp 200.000'
                ])
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-yayasan-green py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                Siap Meningkatkan Keterampilan?
            </h2>
            <p class="text-lg text-white mb-8 max-w-2xl mx-auto">
                Bergabunglah dengan program pelatihan kami dan raih peluang karir yang lebih baik
            </p>
            <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-white text-yayasan-green border-2 border-white rounded-lg hover:bg-yayasan-orange hover:text-white hover:border-yayasan-orange transition-all duration-300 font-semibold text-lg">
                Daftar Sekarang
            </a>
        </div>
    </section>

    <!-- Lokasi Section -->
    <section id="lokasi" class="py-16 lg:py-20 bg-yayasan-beige">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-bold text-black mb-4">Lokasi Kami</h2>
                <p class="text-lg text-gray-600 mb-2">Kunjungi tempat kursus kami</p>
                <p class="text-base text-gray-600 max-w-3xl mx-auto">
                    DUSUN SIMPAR, RT.064/RW.028, Panjalu, Kec. Panjalu, Kabupaten Ciamis, Jawa Barat 46264
                </p>
            </div>
            
            <div class="max-w-5xl mx-auto">
                <!-- Google Maps Embed -->
                <div class="relative w-full h-96 rounded-lg overflow-hidden shadow-lg">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.123456789!2d108.5!3d-7.3!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMTgnMDAuMCJTIDEwOMKwMzAnMDAuMCJF!5e0!3m2!1sid!2sid!4v1234567890!5m2!1sid!2sid&q=Dusun+Simpar+Panjalu+Ciamis+Jawa+Barat"
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                <!-- Informasi Tambahan -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-yayasan-green mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <h3 class="font-bold text-black mb-2">Alamat Lengkap</h3>
                                <p class="text-gray-700 text-sm">
                                    DUSUN SIMPAR, RT.064/RW.028<br>
                                    Panjalu, Kec. Panjalu<br>
                                    Kabupaten Ciamis, Jawa Barat 46264
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-yayasan-orange mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <h3 class="font-bold text-black mb-2">Jam Operasional</h3>
                                <p class="text-gray-700 text-sm">
                                    Jumat - Minggu<br>
                                    08.00 - 17.00 WIB<br>
                                    <span class="text-red-600">Senin - Kamis Tutup</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- CTA Button -->
                <div class="text-center mt-8">
                    <a href="https://www.google.com/maps/dir//Dusun+Simpar+Panjalu+Ciamis+Jawa+Barat" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="inline-flex items-center px-6 py-3 bg-yayasan-green text-white rounded-lg hover:bg-yayasan-orange transition-all duration-300 font-semibold">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                        </svg>
                        Buka di Google Maps
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak" class="bg-white py-12 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Logo & Description -->
                <div>
                    <img src="{{ asset('images/yayasan-darma-guna-putra.png') }}" alt="Yayasan Darma Guna Putra" class="h-16 w-auto mb-4">
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Lembaga pelatihan teknologi berkualitas dengan harga terjangkau. Kami berkomitmen membantu masyarakat meningkatkan keterampilan digital untuk masa depan yang lebih baik.
                    </p>
                </div>
                
                <!-- Kontak -->
                <div>
                    <h3 class="text-lg font-bold text-black mb-4">Kontak</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-yayasan-green mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                            </svg>
                            <span class="text-gray-600 text-sm">+62 821-2337-6300</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-yayasan-green mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                            <span class="text-gray-600 text-sm">info@darma-gunaputra.ac.id</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-yayasan-green mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-gray-600 text-sm">DUSUN SIMPAR, RT.064/RW.028, Panjalu, Kec. Panjalu, Kabupaten Ciamis, Jawa Barat 46264</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Jam Operasional -->
                <div>
                    <h3 class="text-lg font-bold text-black mb-4">Jam Operasional</h3>
                    <div class="flex items-start mb-3">
                        <svg class="w-5 h-5 text-yayasan-orange mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Jumat - Minggu</p>
                            <p class="text-gray-500 text-sm">08.00 - 17.00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-gray-200 mt-8 pt-8 text-center">
                <p class="text-gray-600 text-sm">
                     2025 Yayasan Darma Guna Putra. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
