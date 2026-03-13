<x-app-layout>
    <div class="min-h-screen py-8 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-lg mx-auto">
            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <!-- Header -->
                <div class="p-8 text-center border-b border-gray-100">
                    <div class="relative inline-flex items-center justify-center mb-6">
                        <div class="absolute inset-0 animate-ping rounded-full opacity-20" style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);"></div>
                        <div class="relative p-4 rounded-2xl shadow-lg" style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">Tarik Dana</h1>
                    <p class="text-gray-600">Ajukan penarikan saldo ke rekening bank Anda</p>
                </div>

                <!-- Balance Card -->
                <div class="p-8 border-b border-gray-100">
                    <div class="bg-gradient-to-r from-blue-50 to-green-50 rounded-xl border border-blue-100 p-6">
                        <div class="text-center">
                            <p class="text-sm text-gray-600 mb-2">Saldo Tersedia</p>
                            <p class="text-4xl font-bold text-gray-900">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form action="{{ route('professional.finance.store') }}" method="POST" class="p-8">
                    @csrf
                    
                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <div>
                                    <h4 class="font-medium text-red-800 mb-2">Perlu Perbaikan</h4>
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

                    <!-- Bank Details -->
                    <div class="space-y-6">
                        <!-- Bank Name -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Nama Bank</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                </div>
                                <input type="text" 
                                       name="bank_name" 
                                       class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5 placeholder-gray-400 transition-all duration-200"
                                       placeholder="Contoh: BCA, Mandiri, BRI" 
                                       required>
                            </div>
                        </div>

                        <!-- Account Number -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Nomor Rekening</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <input type="number" 
                                       name="account_number" 
                                       class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5 placeholder-gray-400 transition-all duration-200"
                                       placeholder="Masukkan nomor rekening" 
                                       required>
                            </div>
                        </div>

                        <!-- Account Name -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Atas Nama</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <input type="text" 
                                       name="account_name" 
                                       class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5 placeholder-gray-400 transition-all duration-200"
                                       placeholder="Nama pemilik rekening sesuai buku tabungan" 
                                       required>
                            </div>
                        </div>

                        <!-- Withdrawal Amount -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Jumlah Penarikan (Rp)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 font-medium">Rp</span>
                                </div>
                                <input type="number" 
                                       name="amount" 
                                       class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-12 pr-4 py-3.5 placeholder-gray-400 transition-all duration-200"
                                       min="50000" 
                                       max="{{ $saldo }}" 
                                       placeholder="Minimal Rp 50.000"
                                       required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 text-sm">IDR</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between mt-2">
                                <p class="text-xs text-gray-500">Minimal penarikan: Rp 50.000</p>
                                <p class="text-xs font-medium text-blue-600">Maks: Rp {{ number_format($saldo, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row gap-3 justify-end mt-8 pt-6 border-t border-gray-100">
                        <a href="{{ route('professional.finance.index') }}" 
                           class="px-6 py-3.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300 hover:shadow-sm text-center">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-8 py-3.5 text-white font-semibold rounded-xl shadow-md transition-all duration-300 hover:shadow-lg hover:scale-[1.02] transform"
                                style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                            Ajukan Penarikan
                        </button>
                    </div>
                </form>

                <!-- Info Section -->
                <div class="px-8 pb-8">
                    <div class="bg-blue-50 rounded-xl border border-blue-100 p-5">
                        <div class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-blue-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <h4 class="font-bold text-blue-900 mb-2">Informasi Penting</h4>
                                <ul class="text-sm text-blue-700 space-y-2">
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Penarikan akan diproses dalam 1-3 hari kerja
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Pastikan data rekening sudah benar
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Biaya transfer ditanggung oleh sistem
                                    </li>
                                    <li class="flex items-start">
                                        <span class="text-blue-500 mr-2">•</span>
                                        Notifikasi akan dikirim saat dana berhasil ditransfer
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
                    Data keuangan Anda dilindungi dengan enkripsi tingkat tinggi
                </div>
            </div>
        </div>
    </div>
</x-app-layout>