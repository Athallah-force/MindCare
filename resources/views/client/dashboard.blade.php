<x-app-layout>
    <!-- Modal Peringatan (Tetap dipertahankan) -->
    @if(isset($warnings) && $warnings->count() > 0)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden">
                <!-- Header Modal -->
                <div class="bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] px-6 py-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mr-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-white">Peringatan Penting</h3>
                            <p class="text-white/90 text-sm mt-1">Perhatian diperlukan untuk kelanjutan layanan</p>
                        </div>
                    </div>
                </div>
                
                <!-- Body Modal -->
                <div class="p-6 max-h-[60vh] overflow-y-auto">
                    <p class="text-gray-600 mb-6">Akun Anda memiliki peringatan berikut yang memerlukan perhatian:</p>
                    
                    <div class="space-y-4">
                        @foreach($warnings as $warning)
                            <div class="bg-gray-50 rounded-xl p-5 border-l-4 border-[#8ab4f8]">
                                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-800 text-lg">{{ $warning->data['title'] ?? 'Peringatan Admin' }}</h4>
                                        <p class="text-gray-600 mt-2 leading-relaxed">{{ $warning->data['message'] }}</p>
                                        <div class="flex items-center text-gray-500 text-sm mt-3">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            {{ $warning->created_at->diffForHumans() }}
                                        </div>
                                    </div>
                                    <a href="{{ route('notifications.read', $warning->id) }}" class="bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-medium px-5 py-2.5 rounded-lg hover:opacity-90 transition-opacity duration-200 whitespace-nowrap">
                                        Saya Mengerti
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Footer Modal -->
                <div class="border-t border-gray-100 px-6 py-4 bg-gray-50/50">
                    <p class="text-gray-500 text-sm text-center">Mohon tanggapi semua peringatan untuk melanjutkan akses dashboard</p>
                </div>
            </div>
        </div>
    @endif

    <div class="min-h-screen bg-gray-50 flex flex-col">
        
        <!-- 1. HEADER DASHBOARD -->
        <div class="bg-white border-b border-gray-200 sticky top-0 z-30 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $greeting ?? 'Halo' }}, {{ Auth::user()->name }}! 👋</h1>
                        <p class="text-gray-500 mt-1">Selamat datang kembali di MindCare.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <!-- Wallet Widget -->
                        <div class="hidden sm:flex items-center bg-white border border-gray-200 rounded-full px-4 py-1.5 shadow-sm">
                            <div class="flex items-center gap-2 mr-3 border-r border-gray-200 pr-3">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <span class="text-sm font-semibold text-gray-700">Rp {{ number_format($walletBalance ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('client.topup.index') }}" class="text-xs font-bold text-[#8ab4f8] hover:text-[#6a9af5] uppercase tracking-wide">Top Up</a>
                        </div>
                        <span class="text-sm font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-grow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">

                <!-- 2. HERO SECTION -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Hero Banner -->
                    <div class="lg:col-span-2 bg-cover bg-center bg-no-repeat rounded-3xl p-8 text-white shadow-lg relative overflow-hidden flex flex-col justify-center min-h-[240px]" style="background-image: url('{{ asset('images/banner1.jpg') }}');">
                        <div class="relative z-10">
                            <h2 class="text-3xl font-bold mb-4">MindCare: Sahabat Kesehatan Mental Anda</h2>
                            <p class="text-white/90 mb-8 max-w-lg text-lg leading-relaxed">
                                Kami menyediakan ruang aman bagi Anda untuk berkonsultasi dengan psikolog profesional. 
                                Prioritaskan kesehatan mental Anda hari ini.
                            </p>
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('client.psychologists.index') }}" class="bg-white text-[#8ab4f8] font-bold px-6 py-3 rounded-xl shadow-sm hover:bg-gray-50 transition-all duration-300 ease-in-out transform hover:scale-105 inline-flex items-center">
                                    Mulai Konsultasi
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </a>
                            </div>
                        </div>
                        <!-- Decorative Elements -->
                        <div class="absolute top-0 right-0 -mt-8 -mr-8 w-48 h-48 bg-white/20 rounded-full blur-3xl"></div>
                        <div class="absolute bottom-0 left-0 -mb-8 -ml-8 w-32 h-32 bg-white/20 rounded-full blur-2xl"></div>
                    </div>

                    <!-- Quote of the Day (Secondary Hero) -->
                    @if(isset($quote))
                    <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 flex flex-col justify-center relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center mb-6 text-indigo-500">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.896 14.325 15.923 14.941 15.081C15.557 14.239 16.366 13.562 17.366 13.051V12.951C16.681 13.051 16.03 12.945 15.414 12.634C14.798 12.322 14.26 11.83 13.801 11.157C13.342 10.484 13.112 9.697 13.112 8.797C13.112 7.729 13.465 6.816 14.171 6.058C14.877 5.299 15.799 4.92 16.936 4.92C18.19 4.92 19.196 5.379 19.954 6.297C20.712 7.215 21.091 8.383 21.091 9.801C21.091 11.659 20.563 13.398 19.507 15.019C18.451 16.64 16.621 18.634 14.017 21ZM5 21L5 18C5 16.896 5.308 15.923 5.924 15.081C6.54 14.239 7.349 13.562 8.349 13.051V12.951C7.664 13.051 7.013 12.945 6.397 12.634C5.781 12.322 5.243 11.83 4.784 11.157C4.325 10.484 4.095 9.697 4.095 8.797C4.095 7.729 4.448 6.816 5.154 6.058C5.86 5.299 6.782 4.92 7.919 4.92C9.173 4.92 10.179 5.379 10.937 6.297C11.695 7.215 12.074 8.383 12.074 9.801C12.074 11.659 11.546 13.398 10.49 15.019C9.434 16.64 7.604 18.634 5 21Z"/></svg>
                            </div>
                            <blockquote class="text-gray-800 font-medium text-lg italic mb-4 leading-relaxed">
                                "{{ $quote['text'] }}"
                            </blockquote>
                            <cite class="text-gray-500 not-italic font-medium block">— {{ $quote['author'] }}</cite>
                        </div>
                        <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-bl-full opacity-50"></div>
                    </div>
                    @endif
                </div>

                <!-- Section Topik Kesehatan Mental -->
<div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-8 md:p-12" id="mental-health-topics" style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
    
    <!-- Header Section -->
    <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
            <span class="bg-clip-text text-transparent" style="background-image: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">Jelajahi Topik</span> Konseling Umum
        </h2>
        <p class="mt-4 max-w-2xl text-lg text-gray-600 mx-auto leading-relaxed">
            Temukan informasi dan dukungan untuk berbagai kondisi kesehatan mental. 
            Memahami adalah langkah awal menuju pemulihan.
        </p>
    </div>

    <!-- Grid Kategori -->
    <div class="grid grid-cols-1 gap-6 md:gap-8 sm:grid-cols-2 lg:grid-cols-3 mb-16">
        
        <!-- Card 1: Stres -->
        <div class="group relative bg-white rounded-2xl p-6 hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-transparent hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-50 to-green-50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300" style="color: #8ab4f8;">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Stres</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Tekanan emosional dan fisik akibat tuntutan hidup. Pelajari cara mengelola stres agar tidak menjadi kronis.
                </p>
                <div class="mt-4 flex items-center text-sm font-medium" style="color: #8ab4f8;">
                    <span>Pelajari lebih lanjut</span>
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 2: Depresi -->
        <div class="group relative bg-white rounded-2xl p-6 hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-transparent hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-50 to-green-50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300" style="color: #8ab4f8;">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Depresi</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Perasaan sedih mendalam yang menetap dan hilangnya minat beraktivitas. Ini lebih dari sekadar suasana hati buruk.
                </p>
                <div class="mt-4 flex items-center text-sm font-medium" style="color: #8ab4f8;">
                    <span>Pelajari lebih lanjut</span>
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 3: Gangguan Kecemasan -->
        <div class="group relative bg-white rounded-2xl p-6 hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-transparent hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-50 to-green-50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300" style="color: #8ab4f8;">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Gangguan Kecemasan</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Rasa cemas atau takut berlebihan yang sulit dikendalikan dan mengganggu aktivitas sehari-hari.
                </p>
                <div class="mt-4 flex items-center text-sm font-medium" style="color: #8ab4f8;">
                    <span>Pelajari lebih lanjut</span>
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 4: Trauma -->
        <div class="group relative bg-white rounded-2xl p-6 hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-transparent hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-50 to-green-50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300" style="color: #8ab4f8;">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Trauma</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Dampak emosional berkepanjangan dari peristiwa yang sangat menekan atau mengerikan.
                </p>
                <div class="mt-4 flex items-center text-sm font-medium" style="color: #8ab4f8;">
                    <span>Pelajari lebih lanjut</span>
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 5: Gangguan Mood (Featured) -->
        <div class="group relative bg-gradient-to-br from-blue-50 to-green-50 rounded-2xl p-6 shadow-lg border-2 border-blue-200 transform hover:scale-105 transition-all duration-300">
            <div class="absolute -top-3 -right-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-blue-600 to-green-600 text-white shadow-lg">
                    Topik Unggulan
                </span>
            </div>
            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-600 to-green-600 flex items-center justify-center mb-4 text-white shadow-md">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Gangguan Mood</h3>
            <p class="text-gray-700 text-sm leading-relaxed mb-4">
                Perubahan suasana hati yang ekstrem dan tidak wajar, seperti pada Bipolar Disorder. 
                Butuh penanganan khusus dari profesional.
            </p>
            <a href="#" class="inline-flex items-center text-sm font-bold" style="color: #8ab4f8;">
                Konsultasi Sekarang
                <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <!-- Card 6: Lainnya -->
        <div class="group relative bg-white rounded-2xl p-6 hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-transparent hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-50 to-green-50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300" style="color: #8ab4f8;">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">Lainnya</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Masalah tidur, gangguan makan, masalah hubungan, dan isu kesehatan mental lainnya.
                </p>
                <div class="mt-4 flex items-center text-sm font-medium" style="color: #8ab4f8;">
                    <span>Pelajari lebih lanjut</span>
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Section: Gangguan Mood -->
    <div class="relative bg-gradient-to-br from-white to-gray-50 rounded-3xl overflow-hidden shadow-xl border border-gray-200 lg:flex group hover:shadow-2xl transition-all duration-500">
        <!-- Badge -->
        <div class="absolute top-6 left-6 z-10">
            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-white shadow-lg" style="color: #8ab4f8;">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Topik Pilihan Editor
            </span>
        </div>
        
        <!-- Content -->
        <div class="lg:w-1/2 p-8 lg:p-12 flex flex-col justify-center bg-gradient-to-br from-white to-gray-50">
            <div class="uppercase tracking-wide text-sm font-bold mb-2" style="color: #8ab4f8;">
                Memahami Lebih Dalam
            </div>
            <h3 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
                Memahami 
                <span class="bg-clip-text text-transparent" style="background-image: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                    Gangguan Mood
                </span>
            </h3>
            <p class="text-gray-600 mb-6 leading-relaxed text-lg">
                Gangguan mood adalah kategori masalah kesehatan mental yang ditandai oleh gangguan serius pada suasana hati seseorang. 
                Dua jenis yang paling umum adalah <strong class="font-bold" style="color: #8ab4f8;">Depresi Mayor</strong> dan 
                <strong class="font-bold" style="color: #a7e9af;">Gangguan Bipolar</strong>.
            </p>
            <p class="text-gray-600 mb-8 leading-relaxed">
                Gejala dapat bervariasi dari kesedihan yang ekstrem dan keputusasaan hingga periode kegembiraan atau iritabilitas yang berlebihan (mania).
                Kondisi ini dapat dikelola dengan efektif melalui kombinasi terapi, pengobatan, dan dukungan gaya hidup sehat.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href='{{ route('client.psychologists.index') }}'
                   class="inline-flex items-center justify-center px-6 py-3 rounded-xl text-white font-semibold shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-300"
                   style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    Konsultasi dengan Ahli
                </a>
                <a href="#" 
                   class="inline-flex items-center justify-center px-6 py-3 rounded-xl border-2 font-semibold transition-all duration-300 hover:shadow-md"
                   style="border-color: #8ab4f8; color: #8ab4f8;">
                    Baca Artikel
                </a>
            </div>
        </div>

        <!-- Image -->
        <div class="lg:w-1/2 relative min-h-[300px] lg:min-h-[400px] overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-t from-blue-600/20 to-green-600/20 mix-blend-multiply"></div>
            <img class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" 
                 src="https://images.unsplash.com/photo-1527137342181-19aab11a8ee8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                 alt="Ilustrasi Kesehatan Mental">
            
            <!-- Floating Elements -->
            <div class="absolute bottom-6 left-6 right-6 bg-white/90 backdrop-blur-sm rounded-xl p-4 shadow-lg border border-white">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-600 to-green-600 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Langkah Awal Pemulihan</p>
                        <p class="text-sm font-bold text-gray-900">Konsultasi rutin membantu 85% pasien</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

                <!-- 3. KONTEN UTAMA -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Left Column (Services & Mood) -->
                    <div class="lg:col-span-2 space-y-8">
                        
                        <!-- Services Grid -->
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-bold text-gray-900">Layanan Kami</h3>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Service 1: Konsultasi -->
                                <a href="{{ route('client.psychologists.index') }}" class="group p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-[#8ab4f8] transition-all duration-300 ease-in-out transform hover:-translate-y-1 flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#8ab4f8] flex items-center justify-center group-hover:bg-[#8ab4f8] group-hover:text-white transition-colors duration-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 group-hover:text-[#8ab4f8] transition-colors">Konsultasi</h4>
                                        <p class="text-sm text-gray-500">Temu janji dengan psikolog</p>
                                    </div>
                                </a>

                                <!-- Service 2: Tes Mental -->
                                <a href="{{ route('client.self_assessments.index') }}" class="group p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-[#8ab4f8] transition-all duration-300 ease-in-out transform hover:-translate-y-1 flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#8ab4f8] flex items-center justify-center group-hover:bg-[#8ab4f8] group-hover:text-white transition-colors duration-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 group-hover:text-[#8ab4f8] transition-colors">Tes Mental</h4>
                                        <p class="text-sm text-gray-500">Cek kondisi kesehatan mental</p>
                                    </div>
                                </a>

                                <!-- Service 3: Jurnal Mood -->
                                <a href="{{ route('moods.index') }}" class="group p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-[#8ab4f8] transition-all duration-300 ease-in-out transform hover:-translate-y-1 flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#8ab4f8] flex items-center justify-center group-hover:bg-[#8ab4f8] group-hover:text-white transition-colors duration-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 group-hover:text-[#8ab4f8] transition-colors">Jurnal Mood</h4>
                                        <p class="text-sm text-gray-500">Catat perasaan harianmu</p>
                                    </div>
                                </a>

                                <!-- Service 4: Riwayat -->
                                <a href="{{ route('client.appointments.index') }}" class="group p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-[#8ab4f8] transition-all duration-300 ease-in-out transform hover:-translate-y-1 flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#8ab4f8] flex items-center justify-center group-hover:bg-[#8ab4f8] group-hover:text-white transition-colors duration-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900 group-hover:text-[#8ab4f8] transition-colors">Riwayat</h4>
                                        <p class="text-sm text-gray-500">Lihat riwayat konsultasi</p>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Suggested Professionals -->
                        @if(isset($suggestedProfessionals) && $suggestedProfessionals->count() > 0)
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-bold text-gray-900">Rekomendasi Psikolog</h3>
                                <a href="{{ route('client.psychologists.index') }}" class="text-sm text-[#8ab4f8] font-medium hover:underline">Lihat Semua</a>
                            </div>
                            <div class="flex overflow-x-auto pb-4 gap-4 snap-x hide-scrollbar">
                                @foreach($suggestedProfessionals as $prof)
                                    <div class="min-w-[200px] bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 ease-in-out transform hover:scale-105 snap-center flex flex-col items-center text-center">
                                        @if($prof->professionalProfile && $prof->professionalProfile->profile_photo)
                                            <img src="{{ asset('storage/' . $prof->professionalProfile->profile_photo) }}" alt="{{ $prof->name }}" class="w-16 h-16 rounded-full object-cover mb-3 border-2 border-gray-50">
                                        @else
                                            <div class="w-16 h-16 rounded-full bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] flex items-center justify-center text-white font-semibold text-xl mb-3 border-2 border-gray-50">
                                                {{ substr($prof->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <h4 class="font-bold text-gray-900 text-sm line-clamp-1">{{ $prof->name }}</h4>
                                        <p class="text-xs text-gray-500 mb-2">{{ $prof->professionalProfile && $prof->professionalProfile->specializations->isNotEmpty() ? $prof->professionalProfile->specializations->first()->name : 'Psikolog' }}</p>
                                        
                                        <div class="flex items-center justify-center gap-1 mb-3">
                                            <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            <span class="text-xs font-bold text-gray-700">{{ number_format($prof->reviews_received_avg_rating ?? 0, 1) }}</span>
                                        </div>
                                        
                                        <a href="{{ route('client.psychologists.show', $prof->id) }}" class="w-full py-2 bg-gray-50 text-[#8ab4f8] text-xs font-bold rounded-xl hover:bg-[#8ab4f8] hover:text-white transition-colors">
                                            Lihat Profil
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Mood Chart -->
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center gap-3">
                                    <h3 class="text-xl font-bold text-gray-900">Statistik Mood</h3>
                                    @if(isset($streak) && $streak > 0)
                                        <span class="bg-orange-100 text-orange-600 text-xs font-bold px-2.5 py-1 rounded-full flex items-center gap-1">
                                            🔥 {{ $streak }} Hari Streak
                                        </span>
                                    @endif
                                </div>
                                <div class="flex bg-gray-100 rounded-lg p-1 gap-1">
                                    <button onclick="updateMoodChart(7)" id="btn-7" class="px-3 py-1 text-xs font-medium rounded-md bg-white shadow-sm text-gray-800 transition-all">7 Hari</button>
                                    <button onclick="updateMoodChart(30)" id="btn-30" class="px-3 py-1 text-xs font-medium rounded-md text-gray-500 hover:text-gray-800 transition-all">30 Hari</button>
                                    <button onclick="updateMoodChart(90)" id="btn-90" class="px-3 py-1 text-xs font-medium rounded-md text-gray-500 hover:text-gray-800 transition-all">90 Hari</button>
                                </div>
                            </div>
                            <div class="h-72">
                                <canvas id="moodChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column (Appointments & Info) -->
                    <div class="space-y-8">
                        
                        <!-- Upcoming Appointments -->
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Jadwal Terdekat</h3>
                                <a href="{{ route('client.appointments.index') }}" class="text-sm text-[#8ab4f8] font-medium hover:underline">Semua</a>
                            </div>

                            @if(isset($upcomingAppointments) && $upcomingAppointments->count() > 0)
                                <div class="space-y-4">
                                    @foreach($upcomingAppointments as $appointment)
                                        <div class="p-4 rounded-2xl bg-gray-50 border border-gray-100 hover:border-[#8ab4f8] hover:bg-white transition-all duration-300 ease-in-out shadow-sm hover:shadow-md">
                                            <div class="flex items-start gap-3">
                                                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-[#8ab4f8]">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="font-semibold text-gray-900 truncate">{{ $appointment->professional->name }}</h4>
                                                    <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($appointment->date)->format('d M Y') }} • {{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }}</p>
                                                </div>
                                            </div>
                                            @if($appointment->is_chat_active)
                                                <a href="{{ route('chat.show', $appointment) }}" class="mt-3 block w-full py-2 bg-[#8ab4f8] text-white text-center text-sm font-medium rounded-xl hover:bg-[#7aa0e0] transition-colors">
                                                    Mulai Chat
                                                </a>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <p class="text-gray-500 text-sm">Belum ada jadwal konsultasi.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Info Card -->
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-3xl p-6 border border-blue-100 relative overflow-hidden">
                            <div class="relative z-10">
                                <div class="flex items-center mb-4">
                                    <div class="p-2 bg-white rounded-lg shadow-sm mr-3 text-[#8ab4f8]">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <h3 class="font-bold text-gray-800">Info Kesehatan</h3>
                                </div>
                                <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                    Kesehatan mental adalah kondisi kesejahteraan di mana individu menyadari kemampuannya sendiri dan dapat mengatasi tekanan hidup.
                                </p>
                                <a href="#" class="text-sm font-bold text-[#8ab4f8] hover:text-[#6a9af5]">Pelajari Selengkapnya →</a>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- 4. CTA SECTION --> 
                <div class="bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-3xl p-10 text-center relative overflow-hidden shadow-lg flex flex-col items-center justify-center" style="background-image: url('{{ asset('images/banner4.jpg') }}'); background-size: cover; background-blend-mode: overlay;">
                    <div class="relative z-10 max-w-3xl mx-auto">
                        <h2 class="text-3xl font-bold text-white mb-4 shadow-sm-black">Butuh Teman Bercerita?</h2>
                        <p class="text-white/90 text-300 mb-8 text-lg">
                            Jangan ragu untuk mencari bantuan. Psikolog kami siap mendengarkan dan membantu Anda menemukan solusi terbaik.
                        </p>
                        <div class="flex flex-col sm:flex-row justify-center gap-4">
                            <a href="{{ route('client.psychologists.index') }}" class="px-8 py-3.5 bg-[#8ab4f8] hover:bg-[#7aa0e0] text-white font-bold rounded-xl transition-all duration-300 ease-in-out shadow-lg hover:shadow-blue-500/25 transform hover:scale-105">
                                Temukan Psikolog
                            </a>
                            <a href="mailto:help@mindcare.id" class="px-8 py-3.5 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl backdrop-blur-sm transition-all duration-300 ease-in-out border border-white/10 transform hover:scale-105">
                                Hubungi Support
                            </a>
                        </div>
                    </div>
                    <!-- Background Effects -->
                    <div class="absolute top-0 left-0 w-64 h-64 bg-[#8ab4f8] rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob"></div>
                    <div class="absolute bottom-0 right-0 w-64 h-64 bg-[#a7e9af] rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob animation-delay-2000"></div>
                </div>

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

    </div>

    <!-- Chart.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let moodChart = null;
        let rawHistory = [];

        document.addEventListener('DOMContentLoaded', function() {
            rawHistory = @json($moodHistory ?? []);
            updateMoodChart(7);
        });

        function updateMoodChart(days) {
            // Update Button Styles
            ['7', '30', '90'].forEach(d => {
                const btn = document.getElementById(`btn-${d}`);
                if (btn) {
                    if (d == days) {
                        btn.classList.add('bg-white', 'shadow-sm', 'text-gray-800');
                        btn.classList.remove('text-gray-500');
                    } else {
                        btn.classList.remove('bg-white', 'shadow-sm', 'text-gray-800');
                        btn.classList.add('text-gray-500');
                    }
                }
            });

            const labels = [];
            const dataPoints = [];
            const dateMap = {};

            // Map existing data
            rawHistory.forEach(item => {
                let dateKey;
                if (item.tanggal) {
                    dateKey = typeof item.tanggal === 'string' ? item.tanggal.substring(0, 10) : new Date(item.tanggal).toISOString().split('T')[0];
                }
                if (dateKey && item.mood_score !== undefined) {
                    dateMap[dateKey] = item.mood_score;
                }
            });

            // Generate last 'days' days
            for (let i = days - 1; i >= 0; i--) {
                const d = new Date();
                d.setDate(d.getDate() - i);
                const dateString = d.toISOString().split('T')[0];
                const label = d.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric' });
                labels.push(label);
                dataPoints.push(dateMap[dateString] || null);
            }

            // Chart Configuration
            const ctx = document.getElementById('moodChart');
            if (!ctx) return;

            if (moodChart) {
                moodChart.destroy();
            }

            // Define colors for each mood score
            const moodPointColors = {
                1: '#ef4444', // Sangat Buruk (Merah)
                2: '#f97316', // Buruk (Oranye)
                3: '#facc15', // Netral (Kuning)
                4: '#3b82f6', // Baik (Biru)
                5: '#22c55e', // Sangat Baik (Hijau)
                'default': '#e2e8f0' // Abu-abu untuk data kosong
            };

            // Create color arrays based on data points
            const pointBackgroundColors = dataPoints.map(score => moodPointColors[score] || moodPointColors.default);
            
            moodChart = new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Tingkat Mood',
                        data: dataPoints,
                        // Use a neutral color for the line to make points stand out
                        borderColor: '#cbd5e1', // slate-300
                        backgroundColor: 'rgba(203, 213, 225, 0.1)', // Light gray fill
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        // --- Dynamic Point Colors ---
                        pointBackgroundColor: pointBackgroundColors,
                        pointBorderColor: '#ffffff', // White border for better contrast
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointHoverBackgroundColor: pointBackgroundColors,
                        pointHoverBorderColor: '#ffffff'
                        // --- End of Dynamic Point Colors ---
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            min: 0,
                            max: 5,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                stepSize: 1,
                                callback: function(value) {
                                    const moodLabels = ['', 'Sangat Buruk', 'Buruk', 'Netral', 'Baik', 'Sangat Baik'];
                                    return moodLabels[value] || '';
                                },
                                font: {
                                    size: 11
                                },
                                color: '#6b7280'
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                font: {
                                    size: 11
                                },
                                color: '#6b7280'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#374151',
                            bodyColor: '#4b5563',
                            borderColor: '#e5e7eb',
                            borderWidth: 1,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const moodLabels = ['', 'Sangat Buruk', 'Buruk', 'Netral', 'Baik', 'Sangat Baik'];
                                    return 'Mood: ' + (moodLabels[value] || value);
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>
