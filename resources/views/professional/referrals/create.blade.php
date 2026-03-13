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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Buat Surat Rujukan</h1>
                            <p class="text-gray-600 mt-1">Kirim rujukan untuk tindak lanjut perawatan pasien</p>
                        </div>
                    </div>

                    <!-- Patient Info Card -->
                    <div class="bg-gradient-to-r from-blue-50 to-green-50 rounded-xl border border-blue-100 p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <div class="flex items-center space-x-3">
                                    <div class="p-2 rounded-lg bg-white">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Nama Pasien</p>
                                        <p class="font-bold text-gray-900">{{ $appointment->client->name }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <div class="flex items-center space-x-3">
                                    <div class="p-2 rounded-lg bg-white">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Tanggal Konsultasi</p>
                                        <p class="font-bold text-gray-900">
                                            {{ $appointment->schedule->hari }}, 
                                            {{ \Carbon\Carbon::parse($appointment->time ?? $appointment->schedule->jam_mulai)->format('d M Y') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form action="{{ route('professional.referrals.store', $appointment->id) }}" method="POST" class="p-8">
                    @csrf

                    <div class="space-y-8">
                        <!-- Destination Facility -->
                        <div>
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-blue-50 mr-3">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <div>
                                    <label for="destination_facility" class="block text-lg font-semibold text-gray-900 mb-2">Fasilitas Kesehatan Tujuan</label>
                                    <p class="text-sm text-gray-600">Nama rumah sakit atau klinik tujuan rujukan</p>
                                </div>
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <input id="destination_facility" 
                                       name="destination_facility" 
                                       type="text" 
                                       required
                                       class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5 placeholder-gray-400 transition-all duration-200"
                                       placeholder="Contoh: RS Jiwa Dr. Soeharto Heerdjan" />
                            </div>
                            @error('destination_facility')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Destination Doctor -->
                        <div>
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-green-50 mr-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <label for="destination_doctor" class="block text-lg font-semibold text-gray-900 mb-2">Dokter Tujuan (Opsional)</label>
                                    <p class="text-sm text-gray-600">Spesialis dokter yang dituju jika diketahui</p>
                                </div>
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                    </svg>
                                </div>
                                <input id="destination_doctor" 
                                       name="destination_doctor" 
                                       type="text" 
                                       class="w-full rounded-xl border-2 border-gray-300 focus:border-green-500 focus:ring-green-500 shadow-sm pl-10 pr-4 py-3.5 placeholder-gray-400 transition-all duration-200"
                                       placeholder="Contoh: dr. Sp.KJ (Psikiater)" />
                            </div>
                            @error('destination_doctor')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Diagnosis -->
                        <div>
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-red-50 mr-3">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <label for="diagnosis" class="block text-lg font-semibold text-gray-900 mb-2">Diagnosis Sementara / Masalah Utama</label>
                                    <p class="text-sm text-gray-600">Ringkasan kondisi medis yang ditemukan</p>
                                </div>
                            </div>
                            <textarea id="diagnosis" 
                                      name="diagnosis" 
                                      rows="4"
                                      required
                                      class="w-full rounded-xl border-2 border-gray-300 focus:border-red-500 focus:ring-red-500 shadow-sm px-4 py-3.5 placeholder-gray-400 transition-all duration-200 resize-none"
                                      placeholder="Tuliskan diagnosis atau masalah utama yang ditemukan selama konsultasi..."></textarea>
                            @error('diagnosis')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Reason for Referral -->
                        <div>
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-purple-50 mr-3">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <label for="reason" class="block text-lg font-semibold text-gray-900 mb-2">Alasan Rujukan</label>
                                    <p class="text-sm text-gray-600">Penjelasan mengapa pasien perlu dirujuk</p>
                                </div>
                            </div>
                            <textarea id="reason" 
                                      name="reason" 
                                      rows="4"
                                      required
                                      class="w-full rounded-xl border-2 border-gray-300 focus:border-purple-500 focus:ring-purple-500 shadow-sm px-4 py-3.5 placeholder-gray-400 transition-all duration-200 resize-none"
                                      placeholder="Jelaskan mengapa pasien perlu dirujuk, termasuk pertimbangan klinis dan kebutuhan perawatan lanjutan..."></textarea>
                            @error('reason')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Additional Notes -->
                        <div>
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-amber-50 mr-3">
                                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <label for="notes" class="block text-lg font-semibold text-gray-900 mb-2">Catatan Tambahan / Tindakan yang Sudah Dilakukan</label>
                                    <p class="text-sm text-gray-600">Riwayat penanganan dan rekomendasi tambahan</p>
                                </div>
                            </div>
                            <textarea id="notes" 
                                      name="notes" 
                                      rows="4"
                                      class="w-full rounded-xl border-2 border-gray-300 focus:border-amber-500 focus:ring-amber-500 shadow-sm px-4 py-3.5 placeholder-gray-400 transition-all duration-200 resize-none"
                                      placeholder="Tuliskan tindakan yang sudah dilakukan, obat yang diberikan, atau instruksi khusus untuk dokter tujuan..."></textarea>
                            @error('notes')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row gap-3 justify-end mt-8 pt-6 border-t border-gray-100">
                        <a href="{{ route('professional.appointments.index') }}" 
                           class="px-6 py-3.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300 hover:shadow-sm text-center">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-8 py-3.5 text-white font-semibold rounded-xl shadow-md transition-all duration-300 hover:shadow-lg hover:scale-[1.02] transform"
                                style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                            Buat & Kirim Surat Rujukan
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
                                <h4 class="font-bold text-blue-900 mb-2">Panduan Pembuatan Surat Rujukan</h4>
                                <ul class="text-sm text-blue-700 space-y-2">
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Pastikan diagnosis dan alasan rujukan dijelaskan dengan jelas
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Cantumkan informasi fasilitas kesehatan tujuan yang lengkap
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Surat rujukan akan otomatis dikirim ke pasien melalui email
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Arsip surat rujukan dapat diakses melalui menu Riwayat Rujukan
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Notice -->
            <div class="mt-6 text-center">
                <div class="inline-flex items-center text-sm text-gray-600 bg-white rounded-xl px-4 py-3 border border-gray-200">
                    <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Semua informasi medis dijamin kerahasiaannya sesuai etika profesi
                </div>
            </div>
        </div>
    </div>
</x-app-layout>