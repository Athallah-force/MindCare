<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Appointment Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Card Header -->
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Janji Temu #{{ $appointment->id }}</h1>
                            <p class="text-gray-600 text-sm mt-1">Detail konsultasi kesehatan mental Anda</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-4 py-2 rounded-full text-sm font-semibold
                                @if($appointment->status === 'pending') bg-yellow-100 text-yellow-700
                                @elseif($appointment->status === 'awaiting_payment') bg-orange-100 text-orange-700
                                @elseif($appointment->status === 'confirmed') bg-emerald-100 text-emerald-700
                                @elseif($appointment->status === 'completed') bg-blue-100 text-blue-700
                                @else bg-red-100 text-red-700 @endif">
                                {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card Content -->
                <div class="p-8">
                    <!-- Main Info Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        <!-- Professional Information -->
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                @if($appointment->professional && $appointment->professional->professionalProfile && $appointment->professional->professionalProfile->profile_photo)
                                    <img src="{{ asset('storage/' . $appointment->professional->professionalProfile->profile_photo) }}" alt="{{ $appointment->professional->name }}" class="w-12 h-12 rounded-full object-cover border border-gray-200 flex-shrink-0">
                                @else
                                    <div class="w-12 h-12 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-full flex items-center justify-center text-white font-semibold text-lg flex-shrink-0">
                                        {{ substr($appointment->professional->name ?? 'U', 0, 1) }}
                                    </div>
                                @endif
                                <h3 class="text-lg font-semibold text-gray-800">Profesional</h3>
                            </div>
                            
                            <div class="bg-gradient-to-r from-[#8ab4f8]/5 to-[#a7e9af]/5 rounded-xl p-5">
                                <h4 class="font-semibold text-gray-800 mb-2">{{ $appointment->professional->name }}</h4>
                                <div class="space-y-3 mt-4">
                                   
                                    
                                    <!-- Report Button -->
                                    <button 
                                        onclick="openReportModal()" 
                                        class="flex items-center gap-2 text-sm text-red-500 hover:text-red-600 font-medium transition-colors duration-200 mt-4"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        Laporkan Profesional
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule Information -->
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Jadwal Konsultasi</h3>
                            </div>
                            
                            <div class="bg-gradient-to-r from-[#8ab4f8]/5 to-[#a7e9af]/5 rounded-xl p-5">
                                <div class="space-y-4">
                                    <div>
                                        <h4 class="font-medium text-gray-800">{{ $appointment->schedule->hari }}</h4>
                                        <p class="text-gray-600 text-sm mt-1">
                                            @if(!empty($appointment->time))
                                                {{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }} - 
                                                {{ \Carbon\Carbon::parse($appointment->time)->addHour()->format('H:i') }}
                                            @else
                                                {{ \Carbon\Carbon::parse($appointment->schedule->jam_mulai)->format('H:i') }} - 
                                                {{ \Carbon\Carbon::parse($appointment->schedule->jam_selesai)->format('H:i') }}
                                            @endif
                                        </p>
                                    </div>
                                    
                                    <div class="flex items-center gap-2">
                                        <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-full">
                                            {{ ucfirst($appointment->consultation_type) }}
                                        </span>
                                    </div>

                                    @if($appointment->consultation_type == 'offline')
                                        @if($appointment->professional->professionalProfile->tempat_praktek || $appointment->professional->professionalProfile->kota)
                                            <div class="pt-3 border-t border-gray-200">
                                                <div class="flex items-center gap-2 text-gray-600">
                                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    </svg>
                                                    <div>
                                                        @if($appointment->professional->professionalProfile->tempat_praktek)
                                                            <p class="text-sm">{{ $appointment->professional->professionalProfile->tempat_praktek }}</p>
                                                        @endif
                                                        @if($appointment->professional->professionalProfile->kota)
                                                            <p class="text-xs text-gray-500">{{ $appointment->professional->professionalProfile->kota }}, {{ $appointment->professional->professionalProfile->provinsi }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800">Catatan Konsultasi</h3>
                        </div>
                        
                        <div class="bg-gradient-to-r from-gray-50 to-gray-50 rounded-xl p-5 border border-gray-100">
                            @if($appointment->notes)
                                <p class="text-gray-700 leading-relaxed">{{ $appointment->notes }}</p>
                            @else
                                <div class="text-center py-8">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-gray-500">Tidak ada catatan</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Review Section -->
                    @if($appointment->status === 'completed' && $appointment->review)
                        <div class="mb-8">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Ulasan Anda</h3>
                            </div>
                            
                            <div class="bg-gradient-to-r from-yellow-50 to-yellow-50/50 rounded-xl p-5 border border-yellow-100">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-5 h-5 {{ $i <= $appointment->review->rating ? 'text-yellow-400' : 'text-gray-300' }} fill-current" viewBox="0 0 24 24">
                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $appointment->review->created_at->diffForHumans() }}</span>
                                </div>
                                
                                <div class="bg-white rounded-lg p-4 border border-gray-100">
                                    <p class="text-gray-700 italic">"{{ $appointment->review->comment ?? 'Tidak ada komentar tertulis.' }}"</p>
                                </div>
                                
                                @if($appointment->review->admin_reply)
                                    <div class="mt-4 pt-4 border-t border-yellow-200">
                                        <div class="flex items-center gap-2 mb-2">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                            </svg>
                                            <span class="text-sm font-semibold text-gray-600">Tanggapan Admin</span>
                                        </div>
                                        <div class="bg-gray-50 rounded-lg p-3">
                                            <p class="text-sm text-gray-700">{{ $appointment->review->admin_reply }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-gray-100">
                        <a 
                            href="{{ route('client.appointments.index') }}" 
                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors duration-200 w-full sm:w-auto text-center"
                        >
                            Kembali ke Daftar
                        </a>
                        
                        <div class="flex flex-wrap gap-3 w-full sm:w-auto justify-center">
                            @if($appointment->status === 'completed' && !$appointment->review)
                                <a 
                                    href="{{ route('client.reviews.create', $appointment) }}" 
                                    class="inline-flex items-center px-5 py-3 bg-gradient-to-r from-yellow-500 to-amber-500 text-white font-medium rounded-xl hover:opacity-90 transition-opacity duration-200"
                                >
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                    </svg>
                                    Beri Ulasan
                                </a>
                            @endif

                            @if(in_array($appointment->status, ['pending', 'awaiting_payment']))
                                <form 
                                    action="{{ route('client.appointments.destroy', $appointment) }}" 
                                    method="POST" 
                                    class="inline"
                                    onsubmit="return confirm('Apakah Anda yakin ingin membatalkan janji temu ini?');"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button 
                                        type="submit" 
                                        class="inline-flex items-center px-5 py-3 bg-gradient-to-r from-red-500 to-pink-500 text-white font-medium rounded-xl hover:opacity-90 transition-opacity duration-200"
                                    >
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        Batalkan Janji
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Help Text -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    Butuh bantuan dengan janji temu ini? 
                    <a href="mailto:help@mindcare.id" class="text-[#8ab4f8] hover:text-[#6a9af5] font-medium">
                        Hubungi tim support kami
                    </a>
                </p>
            </div>
        </div>
    </div>

    <!-- Report Modal -->
    <div id="reportModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center">
            <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeReportModal()"></div>
            
            <div class="relative inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-2xl shadow-xl">
                <!-- Modal Header -->
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Laporkan Profesional</h3>
                        <p class="text-sm text-gray-500 mt-1">Laporan Anda bersifat rahasia</p>
                    </div>
                </div>

                <!-- Modal Content -->
                <form action="{{ route('appointments.report', $appointment) }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Pelaporan</label>
                            <select 
                                name="reason" 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-400 focus:border-transparent outline-none transition-colors duration-200 appearance-none cursor-pointer"
                                required
                            >
                                <option value="">Pilih alasan pelaporan...</option>
                                <option value="Perilaku Tidak Profesional">Perilaku Tidak Profesional</option>
                                <option value="Pelecehan / Kekerasan Verbal">Pelecehan / Kekerasan Verbal</option>
                                <option value="Penipuan">Penipuan</option>
                                <option value="Tidak Hadir Tanpa Kabar">Tidak Hadir Tanpa Kabar</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Detail</label>
                            <textarea 
                                name="description" 
                                rows="4" 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-400 focus:border-transparent outline-none transition-colors duration-200 resize-none placeholder:text-gray-400"
                                placeholder="Jelaskan kronologi kejadian secara detail..."
                                required
                            ></textarea>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                        <button 
                            type="button" 
                            onclick="closeReportModal()" 
                            class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors duration-200"
                        >
                            Batal
                        </button>
                        <button 
                            type="submit" 
                            class="px-5 py-2.5 bg-gradient-to-r from-red-500 to-pink-500 text-white font-medium rounded-xl hover:opacity-90 transition-opacity duration-200"
                        >
                            Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openReportModal() { 
            document.getElementById('reportModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeReportModal() { 
            document.getElementById('reportModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeReportModal();
            }
        });

        // Close modal when clicking outside
        document.getElementById('reportModal')?.addEventListener('click', function(event) {
            if (event.target === this) {
                closeReportModal();
            }
        });
    </script>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-app-layout>