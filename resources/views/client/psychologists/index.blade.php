<x-app-layout>


    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Cari Psikolog</h1>
                        <p class="text-gray-600 mt-1">Temukan profesional kesehatan mental yang tepat untuk Anda</p>
                    </div>
                    <div class="text-sm text-gray-500">
                        {{ $psychologists->total() }} profesional tersedia
                    </div>
                </div>
            </div>

            <!-- Search & Filter Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
                <form method="GET" action="{{ route('client.psychologists.index') }}" class="space-y-4 sm:space-y-0 sm:flex sm:items-end sm:gap-4">
                    <!-- Search Input -->
                    <div class="flex-1">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Cari Psikolog</label>
                        <div class="relative">
                            <input
                                type="text"
                                name="search"
                                id="search"
                                value="{{ request('search') }}"
                                placeholder="Cari berdasarkan nama atau keahlian..."
                                class="w-full px-4 py-3 pl-11 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 placeholder:text-gray-400"
                            />
                            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Specialization Filter -->
                    <div class="flex-1">
                        <label for="specialization" class="block text-sm font-medium text-gray-700 mb-2">Spesialisasi</label>
                        <div class="relative">
                            <select
                                name="specialization"
                                id="specialization"
                                onchange="this.form.submit()"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 appearance-none cursor-pointer"
                            >
                                <option value="">Semua Spesialisasi</option>
                                @foreach($specializations as $spec)
                                    <option value="{{ $spec->id }}" {{ request('specialization') == $spec->id ? 'selected' : '' }}>
                                        {{ $spec->nama_spesialisasi }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Submit Button (for mobile) -->
                    <div class="sm:hidden">
                        <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-200">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- Results Grid -->
            @if($psychologists->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($psychologists as $psychologist)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300 h-full flex flex-col">
                            <!-- Profile Header -->
                            <div class="px-6 pt-6 pb-4">
                                <div class="flex items-start gap-4">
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
                                    
                                    <!-- Name & Specializations -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-semibold text-gray-800 truncate">{{ $psychologist->name }}</h3>
                                        
                                        <!-- Specializations -->
                                        @if($psychologist->professionalProfile->specializations->isNotEmpty())
                                            <div class="flex flex-wrap gap-1 mt-2">
                                                @foreach($psychologist->professionalProfile->specializations as $spec)
                                                    <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">
                                                        {{ $spec->nama_spesialisasi }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Bio -->
                            <div class="px-6 pb-4 flex-1">
                                <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                                    {{ Str::limit($psychologist->professionalProfile->bio, 120) }}
                                </p>
                            </div>

                            <!-- Rating & Location -->
                            <div class="px-6 pb-4">
                                <!-- Rating -->
                                <div class="flex items-center gap-2 mb-3">
                                    <div class="flex items-center gap-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= round($psychologist->reviews_received_avg_rating ?? 0) ? 'text-yellow-400 fill-current' : 'text-gray-300 fill-current' }}" viewBox="0 0 24 24">
                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">{{ number_format($psychologist->reviews_received_avg_rating ?? 0, 1) }}</span>
                                    <span class="text-xs text-gray-500">({{ $psychologist->reviews_received_count ?? 0 }})</span>
                                </div>

                                <!-- Location -->
                                @if($psychologist->professionalProfile->tempat_praktek || $psychologist->professionalProfile->kota)
                                    <div class="flex items-center gap-2 text-gray-600">
                                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="text-sm truncate">
                                            @if($psychologist->professionalProfile->tempat_praktek)
                                                {{ $psychologist->professionalProfile->tempat_praktek }}
                                                @if($psychologist->professionalProfile->kota)
                                                    , {{ $psychologist->professionalProfile->kota }}
                                                @endif
                                            @elseif($psychologist->professionalProfile->kota)
                                                {{ $psychologist->professionalProfile->kota }}
                                            @endif
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- Price & Action -->
                            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs text-gray-500 mb-1">Biaya Konsultasi</div>
                                        <span class="font-bold text-gradient bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] bg-clip-text text-transparent text-lg">
                                            Rp {{ number_format($psychologist->professionalProfile->harga_sesi, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    
                                    <button 
                                        onclick="openBookingModal('{{ $psychologist->id }}', '{{ $psychologist->name }}')"
                                        class="px-4 py-2 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-medium rounded-lg hover:opacity-90 transition-opacity duration-200 text-sm"
                                    >
                                        Buat Janji
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($psychologists->hasPages())
                    <div class="mt-8 bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-600">
                                Menampilkan {{ $psychologists->firstItem() ?? 0 }} - {{ $psychologists->lastItem() ?? 0 }} dari {{ $psychologists->total() }} psikolog
                            </div>
                            <div class="flex space-x-2">
                                @if($psychologists->onFirstPage())
                                    <span class="px-3 py-2 border border-gray-200 rounded-lg text-gray-400 text-sm">Sebelumnya</span>
                                @else
                                    <a href="{{ $psychologists->previousPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Sebelumnya</a>
                                @endif

                                @foreach($psychologists->getUrlRange(1, $psychologists->lastPage()) as $page => $url)
                                    @if($page == $psychologists->currentPage())
                                        <span class="px-3 py-2 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white rounded-lg text-sm font-medium">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if($psychologists->hasMorePages())
                                    <a href="{{ $psychologists->nextPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Selanjutnya</a>
                                @else
                                    <span class="px-3 py-2 border border-gray-200 rounded-lg text-gray-400 text-sm">Selanjutnya</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
                    <div class="w-24 h-24 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Tidak ada psikolog ditemukan</h3>
                    <p class="text-gray-500 mb-6">Coba gunakan kata kunci lain atau filter spesialisasi yang berbeda</p>
                    <a href="{{ route('client.psychologists.index') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors duration-200">
                        Tampilkan Semua Psikolog
                    </a>
                </div>
            @endif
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
                    <input type="hidden" name="professional_id" id="modal-professional-id">
                    <input type="hidden" name="schedule_id" id="real_schedule_id">
                    
                    <!-- Date Selection -->
                    <div>
                        <label for="modal_date_input" class="block text-sm font-medium text-gray-700 mb-2">Pilih Tanggal</label>
                        <div class="relative">
                            <input 
                                type="date"
                                name="date"
                                id="modal_date_input"
                                required
                                disabled
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                            />
                            <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p id="modal-schedule-info" class="text-sm text-gray-600 mt-2 hidden"></p>
                        <p id="modal-schedule-error" class="text-sm text-red-500 mt-2 hidden"></p>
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
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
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
        let flatpickrInstance = null;

        function openBookingModal(id, name) {
            document.getElementById('bookingModal').classList.remove('hidden');
            document.getElementById('modal-professional-id').value = id;
            document.getElementById('modal-professional-name').textContent = 'dengan ' + name;
            document.body.style.overflow = 'hidden';

            const dateInput = document.getElementById('modal_date_input');
            const timeSelect = document.getElementById('time_slot');
            const scheduleInfo = document.getElementById('modal-schedule-info');
            const scheduleError = document.getElementById('modal-schedule-error');

            document.getElementById('real_schedule_id').value = '';

            // Initialize flatpickr if it hasn't been
            if (!flatpickrInstance) {
                flatpickrInstance = flatpickr(dateInput, {
                    dateFormat: "Y-m-d",
                    minDate: "today",
                    disableMobile: "true",
                    locale: "id",
                    onChange: function(selectedDates, dateStr, instance) {
                        dateInput.dispatchEvent(new Event('change'));
                    }
                });
            }

            // Reset state
            flatpickrInstance.clear();
            flatpickrInstance.set('disable', [function(date) { return true; }]);
            dateInput.disabled = true;
            timeSelect.innerHTML = '<option value="">Pilih jadwal terlebih dahulu...</option>';
            timeSelect.disabled = true;
            document.getElementById('end_time_display').value = '';
            scheduleInfo.classList.add('hidden');
            scheduleError.classList.add('hidden');
            scheduleError.textContent = 'Memuat jadwal...'; // Use error field for loading message
            scheduleError.classList.remove('hidden');
            scheduleError.classList.remove('text-red-500');
            scheduleError.classList.add('text-gray-500');

            // Fetch schedules via AJAX
            fetch(`{{ route('client.appointments.getSchedules') }}?professional_id=${id}`)
                .then(response => response.json())
                .then(data => {
                    availableSchedules = data;
                    scheduleError.classList.add('hidden');

                    if (data.length === 0) {
                        scheduleError.textContent = 'Belum ada jadwal tersedia untuk profesional ini.';
                        scheduleError.classList.remove('hidden');
                        scheduleError.classList.add('text-red-500');
                        scheduleError.classList.remove('text-gray-500');
                    } else {
                        const availableDates = data.map(schedule => schedule.date);
                        flatpickrInstance.set('enable', availableDates);
                        dateInput.disabled = false;
                    }
                })
                .catch(err => {
                    console.error(err);
                    scheduleError.textContent = 'Gagal memuat jadwal.';
                    scheduleError.classList.remove('hidden');
                    scheduleError.classList.add('text-red-500');
                    scheduleError.classList.remove('text-gray-500');
                });
        }

        function closeModal() {
            document.getElementById('bookingModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('modal_date_input');
            const timeSelect = document.getElementById('time_slot');
            const realScheduleIdInput = document.getElementById('real_schedule_id');
            const scheduleInfo = document.getElementById('modal-schedule-info');
            const scheduleError = document.getElementById('modal-schedule-error');

            dateInput.addEventListener('change', function() {
                const selectedDate = this.value;
                const schedule = availableSchedules.find(s => s.date === selectedDate);

                timeSelect.innerHTML = '<option value="">Pilih jam...</option>';
                document.getElementById('end_time_display').value = '';
                scheduleInfo.classList.add('hidden');
                scheduleError.classList.add('hidden');

                if (schedule && schedule.available_slots && schedule.available_slots.length > 0) {
                    realScheduleIdInput.value = schedule.schedule_id;
                    scheduleInfo.textContent = `Jadwal tersedia untuk: ${schedule.formatted_date}`;
                    scheduleInfo.classList.remove('hidden');
                    schedule.available_slots.forEach(slot => {
                        timeSelect.innerHTML += `<option value="${slot}">${slot}</option>`;
                    });
                    timeSelect.disabled = false;
                } else {
                    scheduleError.textContent = 'Tidak ada slot waktu tersedia pada tanggal ini.';
                    scheduleError.classList.remove('hidden');
                    timeSelect.disabled = true;
                    realScheduleIdInput.value = '';
                }
            });
        });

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
        const bookingModal = document.getElementById('bookingModal');
        if (bookingModal) {
            bookingModal.addEventListener('click', function(event) {
                if (event.target === this) {
                    closeModal();
                }
            });
        }
    </script>
</x-app-layout>
