<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Progress Indicator -->
            <div class="mb-8">
                <div class="flex items-center justify-center">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-full flex items-center justify-center text-white font-semibold">
                            1
                        </div>
                        <div class="h-1 w-16 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af]"></div>
                        <div class="w-8 h-8 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-full flex items-center justify-center text-white font-semibold">
                            2
                        </div>
                        <div class="h-1 w-16 bg-gray-200"></div>
                        <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 font-semibold">
                            3
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-2 text-sm text-gray-600">
                    <span class="font-medium text-[#8ab4f8]">Pilih Profesional</span>
                    <span class="font-medium text-[#8ab4f8]">Pilih Jadwal</span>
                    <span>Konfirmasi</span>
                </div>
            </div>

            <!-- Booking Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Card Header -->
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-800">Buat Janji Konsultasi</h1>
                            <p class="text-gray-600 text-sm mt-1">Langkah mudah untuk mendapatkan bantuan profesional</p>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="p-8">
                    @if ($errors->any())
                        <div class="mb-6 bg-gradient-to-r from-red-50 to-red-50 border-l-4 border-red-400 rounded-lg p-4 animate-fade-in">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <div>
                                    <p class="font-semibold text-red-700 mb-2">Perhatian</p>
                                    <ul class="space-y-1 text-sm text-red-600">
                                        @foreach ($errors->all() as $error)
                                            <li class="flex items-start">
                                                <span class="w-1.5 h-1.5 bg-red-400 rounded-full mt-1.5 mr-2 flex-shrink-0"></span>
                                                {{ $error }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('client.appointments.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Professional Selection -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="block text-sm font-medium text-gray-700">
                                    Pilih Profesional
                                </label>
                                <span class="text-xs text-gray-500">Wajib</span>
                            </div>
                            
                            @if($selectedProfessional)
                                <!-- Selected Professional Card -->
                                <div class="bg-gradient-to-r from-[#8ab4f8]/5 to-[#a7e9af]/5 rounded-xl border border-[#8ab4f8]/20 p-5">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-start gap-4">
                                            @if($selectedProfessional->professionalProfile && $selectedProfessional->professionalProfile->profile_photo)
                                                <img 
                                                    src="{{ asset('storage/' . $selectedProfessional->professionalProfile->profile_photo) }}" 
                                                    alt="{{ $selectedProfessional->name }}"
                                                    class="w-12 h-12 rounded-full object-cover border border-gray-200"
                                                />
                                            @else
                                                <div class="w-12 h-12 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-full flex items-center justify-center text-white font-semibold text-lg">
                                                    {{ substr($selectedProfessional->name, 0, 1) }}
                                                </div>
                                            @endif
                                            <div>
                                                <h3 class="font-semibold text-gray-800">{{ $selectedProfessional->name }}</h3>
                                                @if($selectedProfessional->professionalProfile && $selectedProfessional->professionalProfile->specializations->isNotEmpty())
                                                    <div class="flex flex-wrap gap-1 mt-2">
                                                        @foreach($selectedProfessional->professionalProfile->specializations->pluck('nama_spesialisasi') as $specialization)
                                                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">
                                                                {{ $specialization }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                                @if($selectedProfessional->professionalProfile && $selectedProfessional->professionalProfile->tempat_praktek)
                                                    <p class="text-sm text-gray-600 mt-2 flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        </svg>
                                                        {{ $selectedProfessional->professionalProfile->tempat_praktek }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                        <a href="{{ route('client.psychologists.index') }}" class="text-sm text-[#8ab4f8] hover:text-[#6a9af5] font-medium whitespace-nowrap">
                                            Ganti
                                        </a>
                                    </div>
                                </div>
                                <input type="hidden" name="professional_id" value="{{ $selectedProfessional->id }}">
                            @else
                                <!-- Professional Select Dropdown -->
                                <div class="relative">
                                    <select 
                                        name="professional_id" 
                                        id="professional_id" 
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 text-gray-700 appearance-none cursor-pointer"
                                        required
                                    >
                                        <option value="">Pilih profesional yang sesuai...</option>
                                        @foreach($professionals as $pro)
                                            <option 
                                                value="{{ $pro->id }}" 
                                                data-price="{{ $pro->professionalProfile->harga_sesi ?? 0 }}"
                                                {{ (old('professional_id', $selectedProfessionalId) == $pro->id) ? 'selected' : '' }}
                                            >
                                                {{ $pro->name }} 
                                                @if($pro->professionalProfile && $pro->professionalProfile->specializations->isNotEmpty())
                                                    - {{ $pro->professionalProfile->specializations->pluck('nama_spesialisasi')->join(', ') }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Schedule Selection -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="block text-sm font-medium text-gray-700">
                                    Pilih Jadwal
                                </label>
                                <span class="text-xs text-gray-500">Wajib</span>
                            </div>
                            
                            @if($selectedSchedule)
                                <!-- Selected Schedule Card -->
                                <div class="bg-gradient-to-r from-[#8ab4f8]/5 to-[#a7e9af]/5 rounded-xl border border-[#8ab4f8]/20 p-5">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                                <svg class="w-6 h-6 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}</h3>
                                                @php
                                                    $displayTime = old('time', $selectedTime ?? \Carbon\Carbon::parse($selectedSchedule->jam_mulai)->format('H:i'));
                                                @endphp
                                                <p class="text-gray-600 text-sm mt-1">
                                                    {{ $displayTime }} - {{ \Carbon\Carbon::parse($displayTime)->addHour()->format('H:i') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="schedule_id" value="{{ $selectedSchedule->id }}">
                                <input type="hidden" name="date" value="{{ $selectedDate }}">
                                <input type="hidden" name="time" value="{{ $displayTime }}">
                            @else
                                <!-- Schedule Select Dropdown -->
                                <div class="relative">
                                    <input type="hidden" name="schedule_id" id="real_schedule_id" required>
                                    <input 
                                        type="date" 
                                        name="date"
                                        id="date_input" 
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 text-gray-700 appearance-none cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                        disabled
                                        min="{{ date('Y-m-d') }}"
                                        required
                                    >
                                </div>
                                <p id="schedule-loading" class="text-sm text-[#8ab4f8] mt-2 hidden flex items-center gap-2">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    Memuat jadwal tersedia...
                                </p>
                                <p id="schedule-info" class="text-sm text-gray-600 mt-2 hidden"></p>
                                <p id="schedule-error" class="text-sm text-red-500 mt-2 hidden"></p>
                            @endif
                        </div>

                        <!-- Time Slot Selection (Dynamic) -->
                        <div class="space-y-3 {{ $selectedSchedule ? 'hidden' : '' }}" id="time-slot-container">
                            <label class="block text-sm font-medium text-gray-700">
                                Pilih Jam Konsultasi
                            </label>
                            <div class="relative">
                                <select 
                                    name="time" 
                                    id="time_slot" 
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 text-gray-700 appearance-none cursor-pointer disabled:opacity-50"
                                    required
                                    disabled
                                >
                                    <option value="">Pilih jadwal terlebih dahulu...</option>
                                </select>
                                <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500">Durasi konsultasi adalah 1 jam per sesi.</p>
                        </div>

                        <!-- Consultation Type -->
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-gray-700">
                                Tipe Konsultasi
                            </label>
                            <div class="bg-gradient-to-r from-[#8ab4f8]/5 to-[#a7e9af]/5 rounded-xl border border-[#8ab4f8]/20 p-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-800">Konsultasi Online</h3>
                                        <p class="text-gray-600 text-sm mt-1">Chat & Video Call via platform MindCare</p>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="consultation_type" value="online">
                        </div>

                        <!-- Notes -->
                        <div class="space-y-3">
                            <label for="notes" class="block text-sm font-medium text-gray-700">
                                Catatan Tambahan <span class="text-gray-400 font-normal">(Opsional)</span>
                            </label>
                            <div class="relative">
                                <textarea 
                                    name="notes" 
                                    id="notes" 
                                    rows="4" 
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 placeholder:text-gray-400 resize-none"
                                    placeholder="Ceritakan sedikit tentang apa yang ingin Anda konsultasikan atau harapan Anda dari sesi ini..."
                                >{{ old('notes') }}</textarea>
                                <div class="absolute bottom-3 right-3 text-xs text-gray-400">
                                    <span id="char-count">0</span>/500
                                </div>
                            </div>
                        </div>

                        <!-- Price Summary -->
                        <div class="bg-gradient-to-r from-[#8ab4f8]/5 to-[#a7e9af]/5 rounded-xl border border-[#8ab4f8]/20 p-5">
                            <h3 class="font-semibold text-gray-800 mb-4">Rincian Pembayaran</h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Biaya Konsultasi</span>
                                    <span class="font-medium text-gray-800" id="price-display">
                                        @if($selectedProfessional)
                                            Rp {{ number_format($selectedProfessional->professionalProfile->harga_sesi ?? 0, 0, ',', '.') }}
                                        @else
                                            Rp 0
                                        @endif
                                    </span>
                                </div>
                                <div class="flex items-center justify-between border-t border-gray-200 pt-3">
                                    <span class="text-gray-800 font-semibold">Total</span>
                                    <span class="text-2xl font-bold text-gradient bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] bg-clip-text text-transparent" id="total-price-display">
                                        @if($selectedProfessional)
                                            Rp {{ number_format($selectedProfessional->professionalProfile->harga_sesi ?? 0, 0, ',', '.') }}
                                        @else
                                            Rp 0
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between pt-6">
                            <a 
                                href="{{ route('client.appointments.index') }}" 
                                class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors duration-200"
                            >
                                Kembali
                            </a>
                            <button 
                                type="submit" 
                                class="px-8 py-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-200 shadow-sm"
                            >
                                Lanjutkan ke Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    Butuh bantuan? 
                    <a href="mailto:help@mindcare.id" class="text-[#8ab4f8] hover:text-[#6a9af5] font-medium">
                        Hubungi tim support kami
                    </a>
                </p>
            </div>
        </div>
    </div>

    <style>
        .form-input-focus:focus {
            box-shadow: 0 0 0 3px rgba(138, 180, 248, 0.15);
            border-color: #8ab4f8;
        }
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .text-gradient {
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>

    <script>
        const getSchedulesUrl = "{{ route('client.appointments.getSchedules') }}";

        document.addEventListener('DOMContentLoaded', function() {
            const professionalSelect = document.getElementById('professional_id');
            const dateInput = document.getElementById('date_input');
            const realScheduleIdInput = document.getElementById('real_schedule_id');
            const timeSlotSelect = document.getElementById('time_slot');
            const loadingText = document.getElementById('schedule-loading');
            const scheduleInfo = document.getElementById('schedule-info');
            const scheduleError = document.getElementById('schedule-error');
            const priceDisplay = document.getElementById('price-display');
            const totalPriceDisplay = document.getElementById('total-price-display');
            const notesTextarea = document.getElementById('notes');
            const charCount = document.getElementById('char-count');

            const selectedScheduleId = "{{ old('schedule_id', $selectedScheduleId) }}";

            if (!professionalSelect || professionalSelect.tagName !== 'SELECT') {
                return;
            }

            // Initialize Flatpickr
            const flatpickrInstance = flatpickr(dateInput, {
                dateFormat: "Y-m-d",
                minDate: "today",
                disableMobile: "true",
                locale: "id",
                onReady: function(selectedDates, dateStr, instance) {
                    instance.set('disable', [function(date) { return true; }]);
                },
                onChange: function(selectedDates, dateStr, instance) {
                    dateInput.dispatchEvent(new Event('change'));
                }
            });

            // Character counter for notes
            if (notesTextarea && charCount) {
                notesTextarea.addEventListener('input', function() {
                    charCount.textContent = this.value.length;
                });
                charCount.textContent = notesTextarea.value.length;
            }

            function formatPrice(price) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(price);
            }

            function updatePrice() {
                if (professionalSelect.value) {
                    const selectedOption = professionalSelect.options[professionalSelect.selectedIndex];
                    const price = selectedOption.getAttribute('data-price') || 0;
                    priceDisplay.textContent = formatPrice(price);
                    totalPriceDisplay.textContent = formatPrice(price);
                } else {
                    priceDisplay.textContent = formatPrice(0);
                    totalPriceDisplay.textContent = formatPrice(0);
                }
            }

            function fetchSchedules(professionalId) {
                if (!professionalId) {
                    if (dateInput) {
                        dateInput.disabled = true;
                        dateInput.value = '';
                    }
                    flatpickrInstance.clear();
                    flatpickrInstance.set('disable', [function(date) { return true; }]);
                    timeSlotSelect.innerHTML = '<option value="">Pilih jadwal terlebih dahulu...</option>';
                    timeSlotSelect.disabled = true;
                    return;
                }

                loadingText.classList.remove('hidden');
                if (dateInput) dateInput.disabled = true;
                timeSlotSelect.disabled = true;
                if (scheduleInfo) scheduleInfo.classList.add('hidden');
                if (scheduleError) scheduleError.classList.add('hidden');

                fetch(`${getSchedulesUrl}?professional_id=${professionalId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length === 0) {
                            if (scheduleError) {
                                scheduleError.textContent = 'Belum ada jadwal tersedia untuk profesional ini.';
                                scheduleError.classList.remove('hidden');
                                flatpickrInstance.set('disable', [function(date) { return true; }]);
                            }
                        } else {
                            window.availableSchedules = data;
                            const availableDates = data.map(schedule => schedule.date);
                            flatpickrInstance.set('enable', availableDates);

                            if (selectedScheduleId && dateInput) {
                                const preSelected = data.find(s => s.schedule_id == selectedScheduleId);
                                if (preSelected) {
                                    dateInput.value = preSelected.date;
                                    dateInput.dispatchEvent(new Event('change'));
                                }
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        if (scheduleError) {
                            scheduleError.textContent = 'Gagal memuat jadwal.';
                            scheduleError.classList.remove('hidden');
                        }
                    })
                    .finally(() => {
                        loadingText.classList.add('hidden');
                        if (dateInput) dateInput.disabled = false;
                    });
            }

            if (dateInput) {
                dateInput.addEventListener('change', function() {
                    const selectedId = this.value;
                    timeSlotSelect.innerHTML = '<option value="">Pilih jam...</option>';
                    timeSlotSelect.disabled = true;
                    if (scheduleInfo) scheduleInfo.classList.add('hidden');
                    if (scheduleError) scheduleError.classList.add('hidden');

                    if (selectedId && window.availableSchedules) {
                        const schedule = window.availableSchedules.find(s => s.date === selectedId);
                        
                        if (schedule && schedule.available_slots) {
                            realScheduleIdInput.value = schedule.schedule_id;
                            
                            if (scheduleInfo) {
                                scheduleInfo.textContent = `Jadwal tersedia: ${schedule.formatted_date}`;
                                scheduleInfo.classList.remove('hidden');
                            }

                            schedule.available_slots.forEach(slot => {
                                const option = document.createElement('option');
                                option.value = slot;
                                option.textContent = `${slot} - ${parseInt(slot.split(':')[0]) + 1}:00`;
                                timeSlotSelect.appendChild(option);
                            });
                            timeSlotSelect.disabled = false;
                        } else {
                            if (scheduleError) {
                                scheduleError.textContent = 'Tidak ada jadwal tersedia pada tanggal ini.';
                                scheduleError.classList.remove('hidden');
                            }
                            realScheduleIdInput.value = '';
                        }
                    }
                });
            }

            if (professionalSelect.value) {
                fetchSchedules(professionalSelect.value);
                updatePrice();
            }

            professionalSelect.addEventListener('change', function() {
                fetchSchedules(this.value);
                updatePrice();
            });
        });
    </script>
</x-app-layout>
