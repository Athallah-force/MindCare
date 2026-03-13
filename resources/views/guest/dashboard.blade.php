<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'MindCare') }}</title>
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo.png') }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <!-- Preloader CSS -->
    <style>
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #f9fafb; /* Match bg-gray-50 */
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 0.75s ease, visibility 0.75s ease;
        }
        .preloader.hidden {
            opacity: 0;
            visibility: hidden;
        }
        .preloader-logo {
            width: 90px;
            height: auto;
            animation: pulse 1.5s infinite ease-in-out;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
    </style>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50">
    <div id="preloader" class="preloader">
        <img src="{{ asset('images/logo.png') }}" alt="Loading..." class="preloader-logo">
    </div>
    <!-- Navbar Khusus Guest -->
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('guest.dashboard') }}" class="flex items-center gap-2">
                            <!-- Ganti src dengan path logo Anda jika ada -->
                            <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="h-16 w-auto" style="max-height: 75px; width: auto;">
                        </a>
                    </div>
                </div>
                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    <a href="{{ route('guest.dashboard') }}" class="text-sm font-medium text-[#8ab4f8] border-b-2 border-[#8ab4f8] px-3 py-2">Beranda</a>
                    <a href="{{ route('guest.about') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors px-3 py-2">Tentang Kami</a>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white text-sm font-semibold rounded-xl hover:opacity-90 transition-opacity shadow-sm">Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">Kesehatan Mental</span>
                            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af]">Adalah Prioritas Utama</span>
                        </h1>
                        <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            MindCare hadir untuk menemani perjalanan kesehatan mental Anda. Temukan profesional terbaik, pantau suasana hati, dan akses fitur pendukung lainnya dengan mudah dan aman.
                        </p>
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start gap-3">
                            <div class="rounded-md shadow">
                                <a href="{{ route('register') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] hover:opacity-90 md:py-4 md:text-lg md:px-10 transition-all">
                                    Mulai Sekarang
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0">
                                <a href="{{ route('login') }}" class="w-full flex items-center justify-center px-8 py-3 border border-gray-200 text-base font-medium rounded-xl text-[#8ab4f8] bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10 transition-all">
                                    Masuk Akun
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
            <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="{{ asset('images/ilu1.png') }}" alt="Ilustrasi Konsultasi Kesehatan Mental">
        </div>
    </div>

    <!-- Features Grid -->
    <div class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-base text-[#8ab4f8] font-semibold tracking-wide uppercase">Fitur Unggulan</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Solusi Lengkap Kesehatan Mental
                </p>
            </div>

            <div class="mt-12">
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Feature 1 -->
                    <div class="pt-6">
                        <div class="flow-root bg-white rounded-2xl px-6 pb-8 shadow-lg border border-gray-100 h-full hover:-translate-y-1 transition-transform duration-300">
                            <div class="-mt-6">
                                <div>
                                    <span class="inline-flex items-center justify-center p-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-xl shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                        </svg>
                                    </span>
                                </div>
                                <h3 class="mt-8 text-lg font-medium text-gray-900 tracking-tight">Konsultasi Online</h3>
                                <p class="mt-5 text-base text-gray-500">
                                    Terhubung dengan psikolog profesional melalui chat atau video call. Privasi terjamin dan jadwal fleksibel.
                                </p>
                                <div class="mt-6">
                                    <a href="{{ route('login') }}" class="text-[#8ab4f8] font-semibold hover:text-[#6a9af5] flex items-center">
                                        Konsultasi Sekarang <span aria-hidden="true" class="ml-1">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Feature 2 -->
                    <div class="pt-6">
                        <div class="flow-root bg-white rounded-2xl px-6 pb-8 shadow-lg border border-gray-100 h-full hover:-translate-y-1 transition-transform duration-300">
                            <div class="-mt-6">
                                <div>
                                    <span class="inline-flex items-center justify-center p-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-xl shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                    </span>
                                </div>
                                <h3 class="mt-8 text-lg font-medium text-gray-900 tracking-tight">Tes Kesehatan Mental</h3>
                                <p class="mt-5 text-base text-gray-500">
                                    Ketahui kondisi kesehatan mental Anda melalui tes mandiri yang valid dan reliabel (Depresi, Kecemasan, dll).
                                </p>
                                <div class="mt-6">
                                    <a href="{{ route('login') }}" class="text-[#8ab4f8] font-semibold hover:text-[#6a9af5] flex items-center">
                                        Mulai Tes <span aria-hidden="true" class="ml-1">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Feature 3 -->
                    <div class="pt-6">
                        <div class="flow-root bg-white rounded-2xl px-6 pb-8 shadow-lg border border-gray-100 h-full hover:-translate-y-1 transition-transform duration-300">
                            <div class="-mt-6">
                                <div>
                                    <span class="inline-flex items-center justify-center p-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-xl shadow-lg">
                                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </span>
                                </div>
                                <h3 class="mt-8 text-lg font-medium text-gray-900 tracking-tight">Mood Tracker</h3>
                                <p class="mt-5 text-base text-gray-500">
                                    Pantau perubahan suasana hati Anda setiap hari untuk memahami pola emosi dan pemicunya.
                                </p>
                                <div class="mt-6">
                                    <a href="{{ route('login') }}" class="text-[#8ab4f8] font-semibold hover:text-[#6a9af5] flex items-center">
                                        Catat Mood <span aria-hidden="true" class="ml-1">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Why MindCare Section -->
    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:text-center">
                <h2 class="text-base text-[#8ab4f8] font-semibold tracking-wide uppercase">Kenapa Memilih MindCare?</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Platform Terpercaya untuk Kesejahteraan Mental Anda
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                    Kami berkomitmen untuk menyediakan lingkungan yang aman, suportif, dan profesional untuk setiap langkah perjalanan kesehatan mental Anda.
                </p>
            </div>

            <div class="mt-12">
                <dl class="space-y-10 md:space-y-0 md:grid md:grid-cols-2 md:gap-x-8 md:gap-y-10">
                    <div class="relative">
                        <dt>
                            <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Profesional Terverifikasi</p>
                        </dt>
                        <dd class="mt-2 ml-16 text-base text-gray-500">
                            Semua psikolog dan konselor kami telah melalui proses verifikasi yang ketat, memiliki lisensi resmi, dan berpengalaman di bidangnya.
                        </dd>
                    </div>

                    <div class="relative">
                        <dt>
                            <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Aman & Rahasia</p>
                        </dt>
                        <dd class="mt-2 ml-16 text-base text-gray-500">
                            Kami menggunakan teknologi enkripsi terkini untuk menjamin kerahasiaan sesi konsultasi dan keamanan data pribadi Anda.
                        </dd>
                    </div>

                    <div class="relative">
                        <dt>
                            <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9V3m0 18a9 9 0 009-9m-9 9a9 9 0 00-9-9" />
                                </svg>
                            </div>
                            <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Pendekatan Holistik</p>
                        </dt>
                        <dd class="mt-2 ml-16 text-base text-gray-500">
                            Selain konsultasi, kami menyediakan fitur seperti tes mandiri dan pelacak suasana hati untuk mendukung kesehatan mental Anda secara menyeluruh.
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:text-center">
                <h2 class="text-base text-[#8ab4f8] font-semibold tracking-wide uppercase">Testimoni Pengguna</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Apa Kata Mereka Tentang MindCare
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                    Kisah nyata dari mereka yang telah merasakan manfaat platform kami.
                </p>
            </div>
            <div class="mt-12 grid gap-8 lg:grid-cols-3">
                @foreach($testimonials as $testimonial)
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <blockquote class="flex h-full flex-col justify-between">
                        <div class="flex-grow">
                            <p class="text-gray-600">"{{ $testimonial['text'] }}"</p>
                        </div>
                        <footer class="mt-6">
                            <div class="flex items-center">
                                <img class="h-12 w-12 rounded-full object-cover" src="{{ $testimonial['avatar'] }}" alt="{{ $testimonial['name'] }}">
                                <div class="ml-4">
                                    <div class="text-base font-medium text-gray-900">{{ $testimonial['name'] }}</div>
                                    <div class="text-base text-gray-500">{{ $testimonial['role'] }}</div>
                                </div>
                            </div>
                        </footer>
                    </blockquote>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Professionals Preview -->
    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900">Profesional Kami</h2>
                    <p class="mt-2 text-gray-500">Psikolog berpengalaman siap membantu Anda</p>
                </div>
                <a href="{{ route('register') }}" class="hidden sm:block text-[#8ab4f8] font-semibold hover:text-[#6a9af5]">Lihat Semua &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($topProfessionals as $prof)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                        <div class="flex items-center gap-4 mb-4">
                            @if($prof->professionalProfile && $prof->professionalProfile->profile_photo)
                                <img src="{{ asset('storage/' . $prof->professionalProfile->profile_photo) }}" alt="{{ $prof->name }}" class="w-14 h-14 rounded-full object-cover border border-gray-100">
                            @else
                                <div class="w-14 h-14 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-full flex items-center justify-center text-white font-bold text-xl">
                                    {{ substr($prof->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <h3 class="font-bold text-gray-900 line-clamp-1">{{ $prof->name }}</h3>
                                <div class="flex items-center text-sm text-yellow-500">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                    <span class="text-gray-700 font-medium ml-1">{{ number_format($prof->reviews_received_avg_rating, 1) }}</span>
                                </div>
                            </div>
                        </div>
                        @if($prof->professionalProfile && $prof->professionalProfile->specializations->isNotEmpty())
                            <div class="flex flex-wrap gap-1 mb-4">
                                @foreach($prof->professionalProfile->specializations->take(2) as $spec)
                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">{{ $spec->nama_spesialisasi }}</span>
                                @endforeach
                                @if($prof->professionalProfile->specializations->count() > 2)
                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">+{{ $prof->professionalProfile->specializations->count() - 2 }}</span>
                                @endif
                            </div>
                        @endif
                        <a href="{{ route('login') }}" class="block w-full py-2 text-center border border-[#8ab4f8] text-[#8ab4f8] font-semibold rounded-xl hover:bg-[#8ab4f8] hover:text-white transition-colors">
                            Buat Janji
                        </a>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-8 text-center sm:hidden">
                <a href="{{ route('register') }}" class="text-[#8ab4f8] font-semibold hover:text-[#6a9af5]">Lihat Semua &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Quote Section -->
    <div class="bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <svg class="mx-auto h-12 w-12 text-white opacity-50 mb-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H16.017C18.2261 5 20.017 6.79086 20.017 9V15C20.017 17.2091 18.2261 19 16.017 19H14.017V21ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H7.0166C9.22574 5 11.0166 6.79086 11.0166 9V15C11.0166 17.2091 9.22574 19 7.0166 19H5.0166V21Z" />
            </svg>
            <p class="text-2xl font-medium text-white italic">
                "{{ $quote['text'] }}"
            </p>
            <p class="mt-4 text-white font-bold opacity-90">— {{ $quote['author'] }}</p>
        </div>
    </div>

    <!-- 5. FOOTER -->
        <footer class="bg-white border-t border-gray-200 mt-auto pt-12 pb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                    <!-- Brand & Description -->
                    <div class="col-span-1 lg:col-span-1">
                        <div class="flex items-center gap-2 mb-4">
                            <img src="{{ asset('images/logo.png') }}" alt="MindCare Logo" class="h-10 w-auto">
                            <span class="text-xl font-bold text-gray-900">MindCare</span>
                        </div>
                        <p class="text-gray-500 text-sm leading-relaxed mb-4">
                            Platform kesehatan mental terpercaya yang menghubungkan Anda dengan psikolog profesional untuk hidup yang lebih bahagia.
                        </p>
                    </div>

                    <!-- Tentang Kami -->
                    <div>
                        <h4 class="font-bold text-gray-900 mb-4">Tentang Kami</h4>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li><a href="#" class="hover:text-[#8ab4f8] transition-colors">Profil Perusahaan</a></li>
                            <li><a href="#" class="hover:text-[#8ab4f8] transition-colors">Tim Kami</a></li>
                            <li><a href="#" class="hover:text-[#8ab4f8] transition-colors">Karir</a></li>
                            <li><a href="#" class="hover:text-[#8ab4f8] transition-colors">Blog</a></li>
                        </ul>
                    </div>

                    <!-- Legal -->
                    <div>
                        <h4 class="font-bold text-gray-900 mb-4">Legal</h4>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li><a href="#" class="hover:text-[#8ab4f8] transition-colors">Kebijakan Privasi</a></li>
                            <li><a href="#" class="hover:text-[#8ab4f8] transition-colors">Syarat & Ketentuan</a></li>
                            <li><a href="#" class="hover:text-[#8ab4f8] transition-colors">Pedoman Komunitas</a></li>
                        </ul>
                    </div>

                    <!-- Bantuan -->
                    <div>
                        <h4 class="font-bold text-gray-900 mb-4">Bantuan</h4>
                        <ul class="space-y-2 text-sm text-gray-500">
                            <li><a href="#" class="hover:text-[#8ab4f8] transition-colors">Pusat Bantuan</a></li>
                            <li><a href="#" class="hover:text-[#8ab4f8] transition-colors">Hubungi Kami</a></li>
                            <li><a href="{{ route('client.faq') }}" class="hover:text-[#8ab4f8] transition-colors">FAQ</a></li>
                            <li class="flex items-center gap-2 mt-4 text-gray-500">
                                <svg class="w-4 h-4 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>support@mindcare.id</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-sm text-gray-400">© {{ date('Y') }} MindCare. Sahabat Kesehatan Mental Anda.</p>
                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-400 hover:text-[#8ab4f8] transition-colors duration-300">
                            <span class="sr-only">Instagram</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.468 2.37c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" /></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-[#8ab4f8] transition-colors duration-300">
                            <span class="sr-only">Twitter</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" /></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-[#8ab4f8] transition-colors duration-300">
                            <span class="sr-only">LinkedIn</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" clip-rule="evenodd" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        </footer>

    <!-- Preloader JS -->
    <script>
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            if (preloader) { preloader.classList.add('hidden'); }
        });
    </script>
</body>
</html>