<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang Kami - {{ config('app.name', 'MindCare') }}</title>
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
            background-color: #ffffff;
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
<body class="font-sans antialiased text-gray-900 bg-white">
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
                            <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="h-16 w-auto" style="max-height: 75px; width: auto;">
                        </a>
                    </div>
                </div>
                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    <a href="{{ route('guest.dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors px-3 py-2">Beranda</a>
                    <a href="{{ route('guest.about') }}" class="text-sm font-medium text-[#8ab4f8] border-b-2 border-[#8ab4f8] px-3 py-2">Tentang Kami</a>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white text-sm font-semibold rounded-xl hover:opacity-90 transition-opacity shadow-sm">Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <div class="bg-gray-50">
            <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl md:text-6xl">
                    <span class="block">Mengenal</span>
                    <span class="block text-transparent bg-clip-text bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af]">MindCare Lebih Dekat</span>
                </h1>
                <p class="mt-6 max-w-2xl mx-auto text-xl text-gray-500">
                    Kami adalah jembatan Anda menuju kesejahteraan mental. Pelajari lebih lanjut tentang misi, visi, dan nilai-nilai yang kami pegang teguh.
                </p>
            </div>
        </div>

        <!-- Mission and Vision Section -->
        <div class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                    <div>
                        <h2 class="text-3xl font-extrabold text-gray-900">Misi Kami</h2>
                        <p class="mt-4 text-lg text-gray-500">
                            Menyediakan akses yang mudah, aman, dan terjangkau ke layanan kesehatan mental berkualitas bagi setiap individu di Indonesia. Kami berupaya untuk mendobrak stigma dan membangun masyarakat yang lebih sadar akan pentingnya kesehatan jiwa.
                        </p>
                        <div class="mt-6">
                            <h3 class="text-2xl font-extrabold text-gray-900">Visi Kami</h3>
                            <p class="mt-3 text-lg text-gray-500">
                                Menjadi platform kesehatan mental terdepan dan terpercaya yang memberdayakan setiap orang untuk mencapai versi terbaik dari diri mereka, baik secara mental maupun emosional.
                            </p>
                        </div>
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-xl">
                        <img class="w-full h-auto object-cover" src="{{ asset('images/ilu2.png') }}" alt="Ilustrasi tentang Misi MindCare">
                    </div>
                </div>
            </div>
        </div>

        <!-- Values Section -->
        <div class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:text-center">
                    <h2 class="text-base text-[#8ab4f8] font-semibold tracking-wide uppercase">Nilai-Nilai Kami</h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                        Fondasi dari Setiap Layanan Kami
                    </p>
                </div>
                <div class="mt-12">
                    <dl class="space-y-10 md:space-y-0 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-x-8 md:gap-y-10">
                        <div class="relative">
                            <dt>
                                <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white">
                                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.653-.124-1.28-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.124-1.28.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                </div>
                                <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Empati</p>
                            </dt>
                            <dd class="mt-2 ml-16 text-base text-gray-500">
                                Kami mendengarkan dengan hati dan berusaha memahami setiap cerita unik Anda tanpa menghakimi.
                            </dd>
                        </div>

                        <div class="relative">
                            <dt>
                                <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white">
                                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                </div>
                                <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Kerahasiaan</p>
                            </dt>
                            <dd class="mt-2 ml-16 text-base text-gray-500">
                                Privasi Anda adalah prioritas utama. Semua data dan percakapan Anda aman bersama kami.
                            </dd>
                        </div>

                        <div class="relative">
                            <dt>
                                <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white">
                                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Profesionalisme</p>
                            </dt>
                            <dd class="mt-2 ml-16 text-base text-gray-500">
                                Kami hanya bekerja sama dengan para ahli yang terverifikasi dan berlisensi untuk memberikan layanan terbaik.
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-white">
            <div class="max-w-4xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                    <span class="block">Siap Memulai Perjalanan Anda?</span>
                </h2>
                <p class="mt-4 text-lg leading-6 text-gray-500">Bergabunglah dengan ribuan orang lainnya yang telah memprioritaskan kesehatan mental mereka bersama MindCare.</p>
                <a href="{{ route('register') }}" class="mt-8 w-full inline-flex items-center justify-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-base font-medium text-white bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] hover:opacity-90 sm:w-auto">
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </main>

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