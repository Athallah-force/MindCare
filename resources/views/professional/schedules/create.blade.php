<x-app-layout>

    <div class="min-h-screen py-8 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-3xl mx-auto">
            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <!-- Header -->
                <div class="p-8 border-b border-gray-100">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="p-3 rounded-xl" style="background: linear-gradient(135deg, #a7e9af 0%, #8ab4f8 100%);">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Tambah Jadwal Praktik</h1>
                            <p class="text-gray-600 mt-1">Atur ketersediaan waktu untuk konsultasi dengan klien</p>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form action="{{ route('professional.schedules.store') }}" method="POST" class="p-8">
                    @csrf

                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
                            <div class="flex items-start space-x-3">
                                <svg class="w-6 h-6 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <div>
                                    <h4 class="font-bold text-red-800 mb-2">Perlu Perbaikan</h4>
                                    <ul class="text-sm text-red-700 space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li class="flex items-start">
                                                <span class="mr-2">•</span>
                                                <span>{{ $error }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-8">
                        <!-- Days Selection -->
                        <div>
                            <div class="flex items-center mb-6">
                                <div class="p-2 rounded-lg bg-blue-50 mr-3">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <label class="block text-lg font-semibold text-gray-900 mb-2">Pilih Hari Praktik</label>
                                    <p class="text-sm text-gray-600">Pilih satu atau beberapa hari untuk jadwal yang sama</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                                    <label class="relative">
                                        <input type="checkbox" 
                                               name="hari[]" 
                                               value="{{ $day }}" 
                                               class="hidden peer"
                                               {{ (is_array(old('hari')) && in_array($day, old('hari'))) ? 'checked' : '' }}>
                                        <div class="flex items-center justify-center p-4 rounded-xl border-2 border-gray-200 text-gray-700 font-medium cursor-pointer transition-all duration-200 hover:border-blue-400 hover:bg-blue-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700 peer-checked:shadow-sm">
                                            <span>{{ $day }}</span>
                                            <svg class="w-4 h-4 ml-2 hidden peer-checked:block text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <p class="text-sm text-gray-500 mt-4 text-center">
                                <svg class="w-4 h-4 inline mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Pilih hari yang sama untuk jam praktik yang seragam
                            </p>
                        </div>

                        <!-- Time Selection -->
                        <div>
                            <div class="flex items-center mb-6">
                                <div class="p-2 rounded-lg bg-green-50 mr-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Waktu Praktik</h3>
                                    <p class="text-sm text-gray-600">Tentukan jam praktik untuk hari yang dipilih</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Start Time -->
                                <div>
                                    <label for="jam_mulai" class="block text-sm font-semibold text-gray-700 mb-3">Jam Mulai</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <input type="time" 
                                               name="jam_mulai" 
                                               id="jam_mulai" 
                                               class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5"
                                               value="{{ old('jam_mulai') }}" 
                                               required>
                                    </div>
                                    @error('jam_mulai')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- End Time -->
                                <div>
                                    <label for="jam_selesai" class="block text-sm font-semibold text-gray-700 mb-3">Jam Selesai</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <input type="time" 
                                               name="jam_selesai" 
                                               id="jam_selesai" 
                                               class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5"
                                               value="{{ old('jam_selesai') }}" 
                                               required>
                                    </div>
                                    @error('jam_selesai')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Time Duration Preview -->
                            <div class="mt-6 p-4 bg-gray-50 rounded-xl border border-gray-200">
                                <div class="flex items-center justify-center space-x-4">
                                    <div class="text-center">
                                        <p class="text-sm text-gray-600">Durasi Praktik</p>
                                        <p id="duration-preview" class="text-lg font-bold text-gray-900">--:--</p>
                                    </div>
                                    <div class="text-gray-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                        </svg>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-sm text-gray-600">Total Jam</p>
                                        <p id="hours-preview" class="text-lg font-bold text-gray-900">0 jam</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row gap-3 justify-end mt-8 pt-6 border-t border-gray-100">
                        <a href="{{ route('professional.schedules.index') }}" 
                           class="px-6 py-3.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300 hover:shadow-sm text-center">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-8 py-3.5 text-white font-semibold rounded-xl shadow-md transition-all duration-300 hover:shadow-lg hover:scale-[1.02] transform"
                                style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                            Simpan Jadwal
                        </button>
                    </div>
                </form>

                <!-- Help Text -->
                <div class="px-8 pb-8">
                    <div class="bg-blue-50 rounded-xl border border-blue-100 p-5">
                        <div class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-blue-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <h4 class="font-bold text-blue-900 mb-2">Tips Pengaturan Jadwal</h4>
                                <ul class="text-sm text-blue-700 space-y-2">
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Atur jadwal sesuai dengan waktu nyaman Anda untuk konsultasi
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Pastikan ada jeda waktu antar sesi untuk persiapan
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Klien hanya dapat memesan pada jam praktik yang tersedia
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Anda dapat mengubah jadwal kapan saja sesuai kebutuhan
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startTimeInput = document.getElementById('jam_mulai');
            const endTimeInput = document.getElementById('jam_selesai');
            const durationPreview = document.getElementById('duration-preview');
            const hoursPreview = document.getElementById('hours-preview');

            function calculateDuration() {
                if (!startTimeInput.value || !endTimeInput.value) {
                    durationPreview.textContent = '--:--';
                    hoursPreview.textContent = '0 jam';
                    return;
                }

                const [startHour, startMinute] = startTimeInput.value.split(':').map(Number);
                const [endHour, endMinute] = endTimeInput.value.split(':').map(Number);

                let startMinutes = startHour * 60 + startMinute;
                let endMinutes = endHour * 60 + endMinute;

                // Handle overnight schedules
                if (endMinutes < startMinutes) {
                    endMinutes += 24 * 60; // Add 24 hours
                }

                const totalMinutes = endMinutes - startMinutes;
                const hours = Math.floor(totalMinutes / 60);
                const minutes = totalMinutes % 60;

                durationPreview.textContent = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
                hoursPreview.textContent = `${hours} jam ${minutes > 0 ? `${minutes} menit` : ''}`.trim();
            }

            startTimeInput.addEventListener('change', calculateDuration);
            endTimeInput.addEventListener('change', calculateDuration);

            // Calculate on page load if values exist
            if (startTimeInput.value && endTimeInput.value) {
                calculateDuration();
            }

            // Set default time values if empty
            if (!startTimeInput.value) {
                startTimeInput.value = '09:00';
            }
            if (!endTimeInput.value) {
                endTimeInput.value = '17:00';
            }

            // Calculate with default values
            if (startTimeInput.value && endTimeInput.value) {
                calculateDuration();
            }
        });
    </script>
</x-app-layout>