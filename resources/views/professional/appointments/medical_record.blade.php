<x-app-layout>

    <div class="min-h-screen py-8 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-4xl mx-auto">
            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <!-- Header -->
                <div class="p-8 border-b border-gray-100">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="p-3 rounded-xl" style="background: linear-gradient(135deg, #a7e9af 0%, #8ab4f8 100%);">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Catatan Medis & Resep</h1>
                            <p class="text-gray-600 mt-1">Lengkapi catatan medis untuk sesi konsultasi</p>
                        </div>
                    </div>

                    <!-- Patient Info Card -->
                    <div class="bg-gradient-to-r from-blue-50 to-green-50 rounded-xl border border-blue-100 p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <div class="flex items-center space-x-2 mb-2">
                                    <div class="p-2 rounded-lg bg-white">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Nama Pasien</p>
                                        <p class="font-bold text-gray-900 text-lg">{{ $appointment->client->name }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <div class="flex items-center space-x-2 mb-2">
                                    <div class="p-2 rounded-lg bg-white">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Jadwal Konsultasi</p>
                                        <p class="font-bold text-gray-900">
                                            {{ $appointment->schedule->hari }}, 
                                            @if(!empty($appointment->time))
                                                {{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }}
                                            @else
                                                {{ \Carbon\Carbon::parse($appointment->schedule->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($appointment->schedule->jam_selesai)->format('H:i') }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="md:col-span-2">
                                <div class="pt-4 border-t border-blue-200">
                                    <div class="flex items-start space-x-2">
                                        <div class="p-2 rounded-lg bg-white mt-1">
                                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 mb-2">Keluhan / Catatan Awal Pasien</p>
                                            <div class="bg-white rounded-lg p-4 border border-gray-200">
                                                <p class="text-gray-900 italic">"{{ $appointment->notes ?? 'Tidak ada catatan' }}"</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Section -->
                <form action="{{ route('professional.appointments.medical_record.update', $appointment) }}" method="POST" class="p-8">
                    @csrf
                    @method('PUT')

                    <!-- Medical Notes -->
                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <label for="catatan_medis" class="block text-lg font-bold text-gray-900 mb-2">Catatan Medis / Diagnosis</label>
                                <p class="text-sm text-gray-600">Tuliskan hasil diagnosis, observasi, dan catatan sesi konsultasi</p>
                            </div>
                            <div class="flex items-center text-xs text-red-500 bg-red-50 px-3 py-1 rounded-full">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                Rahasia Medis
                            </div>
                        </div>
                        <textarea name="catatan_medis" 
                                id="catatan_medis" 
                                rows="8" 
                                class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm px-4 py-3 text-gray-900 placeholder-gray-400 transition-all duration-200"
                                placeholder="Contoh: Pasien mengalami gejala kecemasan dengan tingkat sedang. Observasi menunjukkan pola tidur terganggu selama 2 minggu terakhir. Rekomendasi: teknik relaksasi pernapasan dan jurnal harian...">{{ old('catatan_medis', $appointment->catatan_medis) }}</textarea>
                    </div>

                    <!-- Digital Prescription -->
                    <div class="mb-8">
                        <div class="flex items-center mb-4">
                            <div class="p-2 rounded-lg bg-green-50 mr-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <label for="resep_digital" class="block text-lg font-bold text-gray-900 mb-2">Resep Digital / Rekomendasi</label>
                                <p class="text-sm text-gray-600">Rekomendasi obat atau tindak lanjut (opsional)</p>
                            </div>
                        </div>
                        <textarea name="resep_digital" 
                                id="resep_digital" 
                                rows="6" 
                                class="w-full rounded-xl border-2 border-gray-300 focus:border-green-500 focus:ring-green-500 shadow-sm px-4 py-3 text-gray-900 placeholder-gray-400 transition-all duration-200"
                                placeholder="Contoh: 1. Diazepam 2mg - 1x sehari sebelum tidur (7 hari)
2. Terapi kognitif perilaku 2x seminggu
3. Olahraga ringan 30 menit setiap hari
4. Kontrol ulang dalam 2 minggu...">{{ old('resep_digital', $appointment->resep_digital) }}</textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-gray-100">
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Catatan akan tersimpan secara otomatis setelah disimpan
                        </div>
                        
                        <div class="flex gap-3">
                            <a href="{{ route('professional.appointments.index') }}" 
                               class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300 hover:shadow-sm">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="px-8 py-3 text-white font-semibold rounded-xl shadow-md transition-all duration-300 hover:shadow-lg hover:scale-[1.02] transform"
                                    style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                                Simpan Catatan Medis
                            </button>
                        </div>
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
                                <h4 class="font-bold text-blue-900 mb-2">Panduan Pengisian</h4>
                                <ul class="text-sm text-blue-700 space-y-2">
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Gunakan bahasa yang jelas dan mudah dipahami pasien
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Cantumkan diagnosis, observasi, dan rencana perawatan
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Untuk resep obat, tulis dengan dosis dan aturan pakai yang jelas
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Semua data dijamin kerahasiaannya sesuai etika profesi
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Notice -->
            <div class="mt-6 text-center">
                <div class="inline-flex items-center text-sm text-gray-600 bg-white rounded-xl px-4 py-2 border border-gray-200">
                    <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Semua catatan medis dienkripsi dan dilindungi sesuai standar privasi kesehatan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>