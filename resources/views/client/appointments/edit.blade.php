<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Janji Temu') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                            <p class="font-bold">Terjadi Kesalahan</p>
                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('client.appointments.update', $appointment) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Professional Selection -->
                        <div class="mb-5">
                            <label for="professional_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Profesional</label>
                            <select name="professional_id" id="professional_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="">-- Pilih Profesional --</option>
                                @foreach($professionals as $pro)
                                    <option value="{{ $pro->id }}" {{ (old('professional_id', $appointment->professional_id) == $pro->id) ? 'selected' : '' }}>
                                        {{ $pro->name }} 
                                        @if($pro->professionalProfile && $pro->professionalProfile->specializations->isNotEmpty())
                                            ({{ $pro->professionalProfile->specializations->pluck('nama_spesialisasi')->join(', ') }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Schedule Selection -->
                        <div class="mb-5">
                            <label for="schedule_id" class="block text-sm font-medium text-gray-700 mb-2">Pilih Jadwal</label>
                            <select name="schedule_id" id="schedule_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100 disabled:text-gray-500" required>
                                <option value="">-- Pilih Profesional Terlebih Dahulu --</option>
                            </select>
                            <p id="schedule-loading" class="text-sm text-blue-500 mt-1 hidden">Sedang memuat jadwal...</p>
                        </div>

                        <!-- Consultation Type -->
                        <div class="mb-5">
                            <label for="consultation_type" class="block text-sm font-medium text-gray-700 mb-2">Tipe Konsultasi</label>
                            <select name="consultation_type" id="consultation_type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="online" {{ old('consultation_type', $appointment->consultation_type) == 'online' ? 'selected' : '' }}>Online (Chat/Video Call)</option>
                                <option value="offline" {{ old('consultation_type', $appointment->consultation_type) == 'offline' ? 'selected' : '' }}>Offline (Tatap Muka)</option>
                            </select>
                        </div>

                        <!-- Notes -->
                        <div class="mb-6">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                            <textarea name="notes" id="notes" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('notes', $appointment->notes) }}</textarea>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('client.appointments.index') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium">
                                Batal
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-md shadow-sm transition duration-150 ease-in-out">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const professionalSelect = document.getElementById('professional_id');
            const scheduleSelect = document.getElementById('schedule_id');
            const loadingText = document.getElementById('schedule-loading');
            
            // Data jadwal saat ini (untuk keperluan edit)
            const originalProfessionalId = "{{ $appointment->professional_id }}";
            const originalScheduleId = "{{ $appointment->schedule_id }}";
            const originalScheduleText = "{{ $appointment->schedule->hari }}, {{ \Carbon\Carbon::parse($appointment->schedule->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($appointment->schedule->jam_selesai)->format('H:i') }}";

            function fetchSchedules(professionalId) {
                if (!professionalId) {
                    scheduleSelect.innerHTML = '<option value="">-- Pilih Profesional Terlebih Dahulu --</option>';
                    scheduleSelect.disabled = true;
                    return;
                }

                loadingText.classList.remove('hidden');
                scheduleSelect.disabled = true;
                scheduleSelect.innerHTML = '<option value="">Memuat...</option>';

                fetch(`{{ route('client.appointments.getSchedules') }}?professional_id=${professionalId}`)
                    .then(response => response.json())
                    .then(data => {
                        scheduleSelect.innerHTML = '<option value="">-- Pilih Jadwal --</option>';
                        
                        // Jika profesional yang dipilih adalah profesional asli dari appointment ini,
                        // masukkan jadwal saat ini (yang statusnya booked) ke dalam opsi agar bisa dipilih kembali.
                        if (professionalId == originalProfessionalId) {
                            scheduleSelect.innerHTML += `<option value="${originalScheduleId}" selected>${originalScheduleText} (Saat Ini)</option>`;
                        }

                        data.forEach(schedule => {
                            // Format jam
                            const jamMulai = schedule.jam_mulai.substring(0, 5);
                            const jamSelesai = schedule.jam_selesai.substring(0, 5);
                            const optionText = `${schedule.hari}, ${jamMulai} - ${jamSelesai}`;
                            
                            scheduleSelect.innerHTML += `<option value="${schedule.id}">${optionText}</option>`;
                        });
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        scheduleSelect.innerHTML = '<option value="">Gagal memuat jadwal</option>';
                    })
                    .finally(() => {
                        loadingText.classList.add('hidden');
                        scheduleSelect.disabled = false;
                    });
            }

            // Load jadwal saat halaman pertama kali dibuka
            if (professionalSelect.value) {
                fetchSchedules(professionalSelect.value);
            }

            // Load jadwal saat user mengganti pilihan profesional
            professionalSelect.addEventListener('change', function() {
                fetchSchedules(this.value);
            });
        });
    </script>
</x-app-layout>