<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Profile Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                <!-- Profile Header -->
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <div class="flex flex-col md:flex-row gap-8">
                        <!-- Profile Photo -->
                                    @if($psychologist->professionalProfile->profile_photo)
                                        <img 
                                            src="{{ asset('storage/' . $psychologist->professionalProfile->profile_photo) }}" 
                                            alt="{{ $psychologist->name }}"
                                            class="w-16 h-16 rounded-xl object-cover border-2 border-white shadow-sm"
                                        />
                                    @else
                                        <div class="w-16 h-16 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-xl flex items-center justify-center text-white font-semibold text-xl shadow-sm">
                                            {{ substr($psychologist->name, 0, 1) }}
                                        </div>
                                    @endif

                        <!-- Profile Info -->
                        <div class="flex-grow">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-6">
                                <div>
                                    <h1 class="text-2xl font-bold text-gray-900">{{ $psychologist->name }}</h1>
                                    
                                    <!-- Rating -->
                                    <div class="flex items-center gap-3 mb-4">
                                        <div class="flex items-center gap-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-5 h-5 {{ $i <= round($psychologist->reviews_received_avg_rating ?? 0) ? 'text-yellow-400 fill-current' : 'text-gray-300 fill-current' }}" viewBox="0 0 24 24">
                                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                        <span class="font-medium text-gray-700">{{ number_format($psychologist->reviews_received_avg_rating ?? 0, 1) }}</span>
                                        <span class="text-gray-500 text-sm">({{ $psychologist->reviews_received_count }} ulasan)</span>
                                    </div>
                                </div>

                                <!-- Action Button -->
                                <a 
                                    href="{{ route('client.appointments.create', ['professional_id' => $psychologist->id]) }}" 
                                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-200 shadow-sm"
                                >
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Buat Janji
                                </a>
                            </div>

                            <!-- Specializations -->
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach($psychologist->professionalProfile->specializations as $spec)
                                    <span class="px-3 py-1.5 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 text-gray-700 text-sm font-medium rounded-full border border-[#8ab4f8]/20">
                                        {{ $spec->nama_spesialisasi }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Details -->
                <div class="p-8">
                    <!-- Bio Section -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Tentang Saya
                        </h3>
                        <div class="bg-gradient-to-r from-gray-50 to-gray-50/50 rounded-xl p-6 border border-gray-100">
                            <p class="text-gray-700 leading-relaxed">
                                {{ $psychologist->professionalProfile->bio ?? 'Belum ada deskripsi.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Details Grid -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Informasi Profesional
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Left Column -->
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Nomor STR</p>
                                        <p class="font-medium text-gray-800">{{ $psychologist->professionalProfile->no_str }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Nomor SIP</p>
                                        <p class="font-medium text-gray-800">{{ $psychologist->professionalProfile->no_sipp }}</p>
                                    </div>
                                </div>

                                
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Harga per Sesi</p>
                                        <p class="font-medium text-gradient bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] bg-clip-text text-transparent text-lg">
                                            Rp {{ number_format($psychologist->professionalProfile->harga_sesi, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                @if($psychologist->professionalProfile->kota || $psychologist->professionalProfile->tempat_praktek)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Lokasi</p>
                                            <p class="font-medium text-gray-800">
                                                @if($psychologist->professionalProfile->tempat_praktek)
                                                    {{ $psychologist->professionalProfile->tempat_praktek }}
                                                    @if($psychologist->professionalProfile->kota)
                                                        , {{ $psychologist->professionalProfile->kota }}
                                                    @endif
                                                @elseif($psychologist->professionalProfile->kota)
                                                    {{ $psychologist->professionalProfile->kota }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Available Schedules -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Jadwal Tersedia
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">Pilih jadwal yang sesuai untuk konsultasi Anda</p>
                </div>

                <div class="p-8">
                    @if($psychologist->schedules->isEmpty())
                        <!-- Empty State -->
                        <div class="bg-gradient-to-r from-yellow-50 to-amber-50 border border-yellow-200 rounded-xl p-6 text-center">
                            <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h4 class="text-lg font-semibold text-yellow-700 mb-2">Belum Ada Jadwal Ditetapkan</h4>
                            <p class="text-yellow-600 mb-4">Profesional ini belum mengatur jadwal prakteknya.</p>
                            <a 
                                href="{{ route('client.psychologists.index') }}" 
                                class="inline-flex items-center px-5 py-2.5 border border-yellow-300 text-yellow-700 rounded-lg font-medium hover:bg-yellow-50 transition-colors duration-200"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Cari Psikolog Lain
                            </a>
                        </div>
                    @else
                        <!-- Single Button to open AJAX modal -->
                        <div class="text-center">
                            <button 
                                onclick="openBookingModal('{{ $psychologist->id }}', '{{ $psychologist->name }}')"
                                class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-200 shadow-lg"
                            >
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Lihat Jadwal & Buat Janji
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        Ulasan Pasien
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">Pengalaman dari pasien sebelumnya</p>
                </div>

                <div class="p-8">
                    @if($reviews->count() > 0)
                        <div class="space-y-6">
                            @foreach($reviews as $review)
                                <div class="bg-gradient-to-r from-gray-50 to-gray-50/50 rounded-xl border border-gray-100 p-5">
                                    <!-- Review Header -->
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-4">
                                        <div class="flex items-start gap-3">
                                            <div class="w-10 h-10 bg-gradient-to-r from-gray-200 to-gray-300 rounded-full flex items-center justify-center text-gray-600 font-semibold flex-shrink-0">
                                                {{ substr($review->is_anonymous ? 'A' : $review->client->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-800">{{ $review->is_anonymous ? 'Pengguna Anonim' : $review->client->name }}</h4>
                                                <p class="text-gray-500 text-sm">{{ $review->created_at->format('d M Y') }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400 fill-current' : 'text-gray-300 fill-current' }}" viewBox="0 0 24 24">
                                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                    </div>

                                    <!-- Review Comment -->
                                    <div class="bg-white rounded-lg p-4 border border-gray-100 mb-4">
                                        <p class="text-gray-700 italic leading-relaxed">
                                            "{{ $review->comment ?? 'Tidak ada komentar tertulis.' }}"
                                        </p>
                                    </div>

                                    <!-- Admin Reply -->
                                    @if($review->admin_reply)
                                        <div class="pl-4 border-l-2 border-[#8ab4f8]">
                                            <div class="flex items-center gap-2 mb-2">
                                                <svg class="w-4 h-4 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                                </svg>
                                                <span class="text-sm font-semibold text-gray-600">Tanggapan Admin</span>
                                            </div>
                                            <div class="bg-gradient-to-r from-[#8ab4f8]/5 to-[#a7e9af]/5 rounded-lg p-3">
                                                <p class="text-sm text-gray-700">{{ $review->admin_reply }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($reviews->hasPages())
                            <div class="mt-8 pt-6 border-t border-gray-100">
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-gray-600">
                                        Menampilkan {{ $reviews->firstItem() ?? 0 }} - {{ $reviews->lastItem() ?? 0 }} dari {{ $reviews->total() }} ulasan
                                    </div>
                                    <div class="flex space-x-2">
                                        @if($reviews->onFirstPage())
                                            <span class="px-3 py-2 border border-gray-200 rounded-lg text-gray-400 text-sm">Sebelumnya</span>
                                        @else
                                            <a href="{{ $reviews->previousPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Sebelumnya</a>
                                        @endif

                                        @foreach($reviews->getUrlRange(1, $reviews->lastPage()) as $page => $url)
                                            @if($page == $reviews->currentPage())
                                                <span class="px-3 py-2 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white rounded-lg text-sm font-medium">{{ $page }}</span>
                                            @else
                                                <a href="{{ $url }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">{{ $page }}</a>
                                            @endif
                                        @endforeach

                                        @if($reviews->hasMorePages())
                                            <a href="{{ $reviews->nextPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Selanjutnya</a>
                                        @else
                                            <span class="px-3 py-2 border border-gray-200 rounded-lg text-gray-400 text-sm">Selanjutnya</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- Empty Reviews -->
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum ada ulasan</h3>
                            <p class="text-gray-500">Jadilah yang pertama memberikan ulasan untuk profesional ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Modal -->
    <div id="bookingModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal()"></div>

            <div class="relative inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-2xl shadow-xl">
                <!-- Modal Header -->
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800" id="modal-title">Buat Janji</h3>
                        <p class="text-sm text-gray-500" id="modal-professional-name"></p>
                    </div>
                </div>

                <!-- Modal Content -->
                <form id="bookingForm" action="{{ route('client.appointments.create') }}" method="GET" class="space-y-4">
                    <input type="hidden" name="professional_id" value="{{ $psychologist->id }}">
                    <input type="hidden" name="schedule_id" id="real_schedule_id">
                    <input type="hidden" name="date" id="selected_date">

                    <!-- Schedule Selection -->
                    <div>
                        <label for="schedule_select" class="block text-sm font-medium text-gray-700 mb-2">Pilih Jadwal Tersedia</label>
                        <div class="relative">
                            <select
                                id="schedule_select"
                                required
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 appearance-none cursor-pointer"
                                onchange="updateTimeSlots()"
                            >
                                <option value="">Pilih hari dan jam...</option>
                            </select>
                            <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Time Slot Selection -->
                    <div>
                        <label for="time_slot" class="block text-sm font-medium text-gray-700 mb-2">Pilih Jam Konsultasi</label>
                        <div class="relative">
                            <select
                                name="time"
                                id="time_slot"
                                required
                                disabled
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 appearance-none cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                onchange="updateEndTimeDisplay()"
                            >
                                <option value="">Pilih jadwal terlebih dahulu...</option>
                            </select>
                            <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- End Time Display -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Waktu Selesai (Otomatis)</label>
                        <input
                            type="text"
                            id="end_time_display"
                            disabled
                            class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-gray-500"
                            placeholder="Akan terisi otomatis"
                        />
                    </div>

                    <!-- Info Note -->
                    <div class="p-3 bg-gradient-to-r from-[#8ab4f8]/5 to-[#a7e9af]/5 rounded-lg">
                        <p class="text-xs text-gray-600">
                            <span class="font-medium">Info:</span> Sesi konsultasi berdurasi 1 jam
                        </p>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                        <button 
                            type="button" 
                            onclick="closeModal()"
                            class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors duration-200"
                        >
                            Batal
                        </button>
                        <button
                            type="submit" 
                            class="px-5 py-2.5 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-medium rounded-xl hover:opacity-90 transition-opacity duration-200"
                        >
                            Lanjutkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .form-input-focus:focus {
            box-shadow: 0 0 0 3px rgba(138, 180, 248, 0.15);
            border-color: #8ab4f8;
        }
        .text-gradient {
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
        let availableSchedules = [];

        function openBookingModal(id, name) {
            document.getElementById('bookingModal').classList.remove('hidden');
            document.getElementById('modal-professional-name').textContent = 'dengan ' + name;
            document.body.style.overflow = 'hidden';
            
            const select = document.getElementById('schedule_select');
            const timeSelect = document.getElementById('time_slot');
            document.getElementById('real_schedule_id').value = '';
            document.getElementById('selected_date').value = '';
            
            select.innerHTML = '<option value="">Memuat jadwal...</option>';
            select.disabled = true;
            timeSelect.innerHTML = '<option value="">Pilih jadwal terlebih dahulu...</option>';
            timeSelect.disabled = true;
            document.getElementById('end_time_display').value = '';

            // Fetch schedules via AJAX
            const getSchedulesUrl = "{{ route('client.appointments.getSchedules') }}";
            fetch(`${getSchedulesUrl}?professional_id=${id}`)
                .then(response => response.json())
                .then(data => {
                    availableSchedules = data;
                    select.innerHTML = '<option value="">Pilih hari...</option>';
                    
                    if (data.length === 0) {
                        select.innerHTML += '<option value="" disabled>Belum ada jadwal tersedia</option>';
                    } else {
                        data.forEach(s => {
                            const slotCount = s.available_slots ? s.available_slots.length : 0;
                            select.innerHTML += `<option value="${s.id}">${s.formatted_date} (${s.jam_mulai.substring(0,5)} - ${s.jam_selesai.substring(0,5)}) - ${slotCount} slot</option>`;
                        });
                        select.disabled = false;
                    }
                })
                .catch(err => {
                    console.error(err);
                    select.innerHTML = '<option value="">Gagal memuat data</option>';
                });
        }

        function closeModal() {
            document.getElementById('bookingModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        function updateTimeSlots() {
            const scheduleId = document.getElementById('schedule_select').value;
            const schedule = availableSchedules.find(s => s.id == scheduleId);
            const timeSelect = document.getElementById('time_slot');
            
            if(schedule) {
                document.getElementById('real_schedule_id').value = schedule.schedule_id;
                document.getElementById('selected_date').value = schedule.date;
            }
            
            timeSelect.innerHTML = '<option value="">Pilih jam...</option>';
            document.getElementById('end_time_display').value = '';

            if (schedule && schedule.available_slots) {
                schedule.available_slots.forEach(slot => {
                    timeSelect.innerHTML += `<option value="${slot}">${slot}</option>`;
                });
                timeSelect.disabled = false;
            } else {
                timeSelect.disabled = true;
            }
        }

        function updateEndTimeDisplay() {
            const startTime = document.getElementById('time_slot').value;
            if (startTime) {
                let [hours, minutes] = startTime.split(':');
                let endHours = parseInt(hours) + 1;
                let endHoursString = endHours.toString().padStart(2, '0');
                document.getElementById('end_time_display').value = endHoursString + ':' + minutes;
            }
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });

        // Close modal when clicking outside
        document.getElementById('bookingModal')?.addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal();
            }
        });
    </script>
</x-app-layout>