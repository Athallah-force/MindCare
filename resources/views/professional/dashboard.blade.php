<x-app-layout>

    <!-- Modal Peringatan -->
    @if(isset($warnings) && $warnings->count() > 0)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" style="background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(4px);">
            <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden transform transition-all">
                <!-- Header -->
                <div class="p-6" style="background: linear-gradient(135deg, #f87171 0%, #dc2626 100%);">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 rounded-xl bg-white/20 backdrop-blur-sm">
                            <svg class="w-8 h-8 text-white animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">Peringatan Pelanggaran</h3>
                            <p class="text-white/90 text-sm mt-1">Harap perhatikan kode etik profesional</p>
                        </div>
                    </div>
                </div>
                
                <!-- Body -->
                <div class="p-6 max-h-[60vh] overflow-y-auto bg-gray-50">
                    <p class="text-gray-700 font-medium mb-6">Akun Profesional Anda menerima teguran berikut:</p>
                    
                    @foreach($warnings as $warning)
                        <div class="bg-white rounded-xl border border-red-200 p-5 mb-4 shadow-sm">
                            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex items-start space-x-3">
                                        <div class="mt-1">
                                            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-lg">{{ $warning->data['title'] ?? 'Peringatan Admin' }}</h4>
                                            <p class="text-gray-700 mt-3 leading-relaxed">{{ $warning->data['message'] }}</p>
                                            <div class="flex items-center text-sm text-gray-500 mt-4">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                {{ $warning->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('notifications.read', $warning->id) }}" 
                                   class="px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold rounded-xl shadow-md transition-all duration-300 hover:shadow-lg whitespace-nowrap">
                                    Saya Mengerti
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Footer -->
                <div class="bg-gray-100 px-6 py-4 text-center border-t border-gray-200">
                    <p class="text-sm text-gray-600">Harap perhatikan Kode Etik Profesional MindCare untuk menjaga kualitas layanan</p>
                </div>
            </div>
        </div>
    @endif

    <div class="min-h-screen py-8 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-7xl mx-auto">
            <!-- Welcome Section -->
            <div class="mb-8">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <div class="flex flex-col md:flex-row md:items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang, {{ Auth::user()->name }} 👋</h1>
                            <p class="text-gray-600 text-lg">Kelola jadwal konsultasi dan pasien Anda dengan optimal</p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <div class="inline-flex items-center px-4 py-2 rounded-xl bg-gradient-to-r from-blue-50 to-green-50 border border-blue-100">
                                @if(Auth::user()->professionalProfile && Auth::user()->professionalProfile->is_verified)
                                    <div class="w-2 h-2 rounded-full bg-green-500 mr-2 animate-pulse"></div>
                                    <span class="font-semibold text-green-700">Akun Terverifikasi</span>
                                @else
                                    <div class="w-2 h-2 rounded-full bg-yellow-500 mr-2 animate-pulse"></div>
                                    <span class="font-semibold text-yellow-700">Menunggu Verifikasi</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @php 
                $upcomingAppointments = $upcomingAppointments ?? 0;
                $pendingRequests = $pendingRequests ?? 0;
                $currentMonthIncome = $currentMonthIncome ?? 0;

                $profile = Auth::user()->professionalProfile;
                $isProfileVerified = $profile && $profile->is_verified;
                $hasSchedules = Auth::user()->schedules()->exists();
            @endphp

            <!-- Onboarding Steps -->
            @if (!$isProfileVerified || !$hasSchedules)
            <div class="mb-8 bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Langkah Penyiapan Akun</h2>
                <p class="text-gray-600 mb-6">Selesaikan langkah-langkah berikut untuk mulai menerima janji temu dari klien.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Step 1: Profile -->
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 flex flex-col">
                        <div class="flex-grow">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-semibold text-gray-800">1. Lengkapi Profil Anda</h3>
                                @if ($isProfileVerified)
                                    <span class="flex items-center text-xs font-medium text-green-700 bg-green-100 px-2 py-1 rounded-full">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Selesai
                                    </span>
                                @else
                                    <span class="flex items-center text-xs font-medium text-yellow-800 bg-yellow-100 px-2 py-1 rounded-full">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"></path></svg>
                                        Perlu Tindakan
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-600 mb-4">
                                @if ($isProfileVerified)
                                    Profil Anda telah lengkap dan diverifikasi oleh admin.
                                @else
                                    Lengkapi informasi profesional Anda termasuk STR, SIPP, dan data lainnya agar admin dapat memverifikasi akun Anda.
                                @endif
                            </p>
                        </div>
                        @if (!$isProfileVerified)
                            <a href="{{ route('professional.profile.edit') }}" class="mt-auto inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold rounded-xl shadow-sm transition-all duration-300 text-sm">
                                Lengkapi Profil
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        @endif
                    </div>

                    <!-- Step 2: Schedule -->
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 flex flex-col">
                        <div class="flex-grow">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-semibold text-gray-800">2. Atur Jadwal Konsultasi</h3>
                                @if ($hasSchedules)
                                    <span class="flex items-center text-xs font-medium text-green-700 bg-green-100 px-2 py-1 rounded-full">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Selesai
                                    </span>
                                @else
                                    <span class="flex items-center text-xs font-medium text-yellow-800 bg-yellow-100 px-2 py-1 rounded-full">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"></path></svg>
                                        Perlu Tindakan
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-600 mb-4">
                                @if ($hasSchedules)
                                    Anda sudah memiliki jadwal praktik. Klien dapat melihat dan memesan sesi sesuai jadwal ini.
                                @else
                                    Tambahkan jadwal praktik Anda agar klien dapat melihat ketersediaan dan membuat janji temu.
                                @endif
                            </p>
                        </div>
                        @if (!$hasSchedules)
                            <a href="{{ route('professional.schedules.index') }}" class="mt-auto inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold rounded-xl shadow-sm transition-all duration-300 text-sm">
                                Atur Jadwal
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Upcoming Appointments -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-xl" style="background: linear-gradient(135deg, #a7e9af 0%, #8ab4f8 100%);">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-900">{{ $upcomingAppointments }}</span>
                    </div>
                    <h3 class="text-gray-700 font-medium mb-1">Janji Temu Akan Datang</h3>
                    <p class="text-sm text-gray-500">Sesi konsultasi yang telah dijadwalkan</p>
                </div>

                <!-- Pending Requests -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-xl bg-gradient-to-br from-yellow-100 to-yellow-200">
                            <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-900">{{ $pendingRequests }}</span>
                    </div>
                    <h3 class="text-gray-700 font-medium mb-1">Permintaan Pending</h3>
                    <p class="text-sm text-gray-500">Menunggu konfirmasi dari Anda</p>
                </div>

                <!-- Monthly Income -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 rounded-xl bg-gradient-to-br from-green-100 to-green-200">
                            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-900">Rp {{ number_format($currentMonthIncome, 0, ',', '.') }}</span>
                    </div>
                    <h3 class="text-gray-700 font-medium mb-1">Pendapatan Bulan Ini</h3>
                    <p class="text-sm text-gray-500">Total pendapatan dari sesi konsultasi</p>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column - Patient Statistics -->
                <div class="lg:col-span-2">
                    <!-- Patient Chart -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Statistik Pasien</h3>
                                <p class="text-gray-600 text-sm mt-1">Tahun {{ date('Y') }}</p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full mr-2" style="background-color: rgba(79, 70, 229, 0.8);"></div>
                                    <span class="text-sm text-gray-600">Jumlah Pasien</span>
                                </div>
                            </div>
                        </div>
                        <div class="h-72">
                            <canvas id="patientsChart"></canvas>
                        </div>
                    </div>

                    <!-- Quick Access Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Profile Card -->
                        <a href="{{ route('professional.profile.edit') }}" 
                           class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:scale-[1.02] group">
                            <div class="flex items-center space-x-4">
                                <div class="p-3 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 group-hover:from-blue-100 group-hover:to-blue-200 transition-all duration-300">
                                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Profil Saya</h4>
                                    <p class="text-sm text-gray-500 mt-1">Edit profil profesional</p>
                                </div>
                            </div>
                        </a>

                        <!-- Schedule Card -->
                        <a href="{{ route('professional.schedules.index') }}" 
                           class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:scale-[1.02] group">
                            <div class="flex items-center space-x-4">
                                <div class="p-3 rounded-xl bg-gradient-to-br from-green-50 to-green-100 group-hover:from-green-100 group-hover:to-green-200 transition-all duration-300">
                                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 group-hover:text-green-600 transition-colors">Jadwal Praktik</h4>
                                    <p class="text-sm text-gray-500 mt-1">Kelola ketersediaan</p>
                                </div>
                            </div>
                        </a>

                        <!-- Patients Card -->
                        <a href="{{ route('professional.appointments.index') }}" 
                           class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:scale-[1.02] group">
                            <div class="flex items-center space-x-4">
                                <div class="p-3 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 group-hover:from-purple-100 group-hover:to-purple-200 transition-all duration-300">
                                    <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 group-hover:text-purple-600 transition-colors">Pasien Terdaftar</h4>
                                    <p class="text-sm text-gray-500 mt-1">Lihat semua pasien</p>
                                </div>
                            </div>
                        </a>

                        <!-- Finance Card -->
                        <a href="{{ route('professional.finance.index') }}" 
                           class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:scale-[1.02] group">
                            <div class="flex items-center space-x-4">
                                <div class="p-3 rounded-xl bg-gradient-to-br from-amber-50 to-amber-100 group-hover:from-amber-100 group-hover:to-amber-200 transition-all duration-300">
                                    <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 group-hover:text-amber-600 transition-colors">Keuangan</h4>
                                    <p class="text-sm text-gray-500 mt-1">Pendapatan & penarikan</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Right Column - Additional Actions -->
                <div class="space-y-6">
                    <!-- Reviews Card -->
                    <a href="{{ route('professional.reviews.index') }}" 
                       class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:scale-[1.02] block group">
                        <div class="flex items-center space-x-4">
                            <div class="p-3 rounded-xl bg-gradient-to-br from-pink-50 to-pink-100 group-hover:from-pink-100 group-hover:to-pink-200 transition-all duration-300">
                                <svg class="w-7 h-7 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 group-hover:text-pink-600 transition-colors">Ulasan</h4>
                                <p class="text-sm text-gray-500 mt-1">Lihat ulasan pasien</p>
                            </div>
                        </div>
                    </a>

                    <!-- Referrals Card -->
                    <a href="{{ route('professional.referrals.index') }}" 
                       class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover:shadow-xl transition-all duration-300 hover:scale-[1.02] block group">
                        <div class="flex items-center space-x-4">
                            <div class="p-3 rounded-xl bg-gradient-to-br from-indigo-50 to-indigo-100 group-hover:from-indigo-100 group-hover:to-indigo-200 transition-all duration-300">
                                <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">Rujukan Keluar</h4>
                                <p class="text-sm text-gray-500 mt-1">Kelola rujukan pasien</p>
                            </div>
                        </div>
                    </a>

                    <!-- Tips Card -->
                    <div class="bg-gradient-to-br from-blue-50 to-green-50 rounded-2xl border border-blue-100 p-6">
                        <div class="flex items-start space-x-3">
                            <div class="p-2 rounded-lg bg-white">
                                <svg class="w-6 h-6" style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2">Tips Hari Ini</h4>
                                <p class="text-sm text-gray-600">Pastikan jadwal Anda selalu diperbarui untuk pengalaman konsultasi yang optimal.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('patientsChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Jumlah Pasien',
                    data: @json($chartData),
                    borderColor: '#8ab4f8',
                    backgroundColor: 'rgba(138, 180, 248, 0.1)',
                    borderWidth: 3,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#a7e9af',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false,
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            stepSize: 1,
                            font: {
                                family: 'Inter, sans-serif'
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: 'Inter, sans-serif'
                            }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>