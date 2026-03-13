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
                            <h1 class="text-2xl font-bold text-gray-900">Edit Jadwal Praktik</h1>
                            <p class="text-gray-600 mt-1">Perbarui ketersediaan waktu konsultasi Anda</p>
                        </div>
                    </div>

                    <!-- Current Schedule Info -->
                    <div class="bg-gradient-to-r from-blue-50 to-green-50 rounded-xl border border-blue-100 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Jadwal Saat Ini</p>
                                <p class="text-xl font-bold text-gray-900 mt-1">
                                    {{ $schedule->hari }}, 
                                    {{ \Carbon\Carbon::parse($schedule->jam_mulai)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($schedule->jam_selesai)->format('H:i') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                    {{ $schedule->is_booked ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                    {{ $schedule->is_booked ? 'Terbooking' : 'Tersedia' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('professional.schedules.update', $schedule) }}" class="p-8">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-8">
                        <!-- Day Selection -->
                        <div>
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-blue-50 mr-3">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <label for="hari" class="block text-lg font-semibold text-gray-900 mb-2">Hari Praktik</label>
                                    <p class="text-sm text-gray-600">Pilih hari untuk jadwal yang akan diperbarui</p>
                                </div>
                            </div>
                            <select id="hari" 
                                    name="hari" 
                                    class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm px-4 py-3.5">
                                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                                    <option value="{{ $day }}" 
                                            class="py-2"
                                            {{ old('hari', $schedule->hari) == $day ? 'selected' : '' }}>
                                        {{ $day }}
                                    </option>
                                @endforeach
                            </select>
                            @error('hari')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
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
                                    <p class="text-sm text-gray-600">Tentukan jam praktik yang baru</p>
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
                                               id="jam_mulai" 
                                               name="jam_mulai" 
                                               class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5"
                                               value="{{ old('jam_mulai', \Carbon\Carbon::parse($schedule->jam_mulai)->format('H:i')) }}" 
                                               required />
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
                                               id="jam_selesai" 
                                               name="jam_selesai" 
                                               class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5"
                                               value="{{ old('jam_selesai', \Carbon\Carbon::parse($schedule->jam_selesai)->format('H:i')) }}" 
                                               required />
                                    </div>
                                    @error('jam_selesai')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Duration Preview -->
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

                        <!-- Booking Status -->
                        <div>
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-amber-50 mr-3">
                                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Status Ketersediaan</h3>
                                    <p class="text-sm text-gray-600">Atur apakah jadwal ini tersedia untuk booking</p>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-5 border border-gray-200">
                                <label class="flex items-center justify-between cursor-pointer group">
                                    <div class="flex items-center space-x-3">
                                        <div class="relative">
                                            <input type="checkbox" 
                                                   name="is_booked" 
                                                   value="1" 
                                                   class="sr-only peer"
                                                   {{ old('is_booked', $schedule->is_booked) ? 'checked' : '' }}>
                                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                                        </div>
                                        <div>
                                            <span class="font-medium text-gray-900">Tandai sebagai Terbooking</span>
                                            <p class="text-sm text-gray-600 mt-1">Jika dicentang, jadwal ini tidak akan tersedia untuk klien baru</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div id="status-indicator" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                            {{ $schedule->is_booked ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                            {{ $schedule->is_booked ? 'Terbooking' : 'Tersedia' }}
                                        </div>
                                    </div>
                                </label>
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
                            Perbarui Jadwal
                        </button>
                    </div>
                </form>

                <!-- Warning Alert for Booked Slots -->
                @if($schedule->is_booked)
                    <div class="px-8 pb-8">
                        <div class="bg-red-50 rounded-xl border border-red-100 p-5">
                            <div class="flex items-start space-x-3">
                                <svg class="w-6 h-6 text-red-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <div>
                                    <h4 class="font-bold text-red-900 mb-2">Perhatian: Jadwal Sedang Terbooking</h4>
                                    <p class="text-sm text-red-700">
                                        Saat ini jadwal ini telah terbooking oleh klien. Mengubah jam atau hari mungkin mempengaruhi janji temu yang sudah ada. Pastikan untuk berkoordinasi dengan klien jika diperlukan.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Help Text -->
                <div class="px-8 pb-8">
                    <div class="bg-blue-50 rounded-xl border border-blue-100 p-5">
                        <div class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-blue-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <h4 class="font-bold text-blue-900 mb-2">Tips Perubahan Jadwal</h4>
                                <ul class="text-sm text-blue-700 space-y-2">
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Perubahan jadwal akan otomatis memperbarui ketersediaan untuk klien baru
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Janji temu yang sudah dijadwalkan akan tetap pada waktu aslinya
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Pastikan jadwal baru tidak bertabrakan dengan komitmen lainnya
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Klien akan mendapat notifikasi jika ada perubahan signifikan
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
            const statusCheckbox = document.querySelector('input[name="is_booked"]');
            const statusIndicator = document.getElementById('status-indicator');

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

            function updateStatusIndicator() {
                if (statusCheckbox.checked) {
                    statusIndicator.textContent = 'Terbooking';
                    statusIndicator.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800';
                } else {
                    statusIndicator.textContent = 'Tersedia';
                    statusIndicator.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800';
                }
            }

            // Event Listeners
            startTimeInput.addEventListener('change', calculateDuration);
            endTimeInput.addEventListener('change', calculateDuration);
            statusCheckbox.addEventListener('change', updateStatusIndicator);

            // Initial calculations
            calculateDuration();
            updateStatusIndicator();
        });
    </script>
</x-app-layout>