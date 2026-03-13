<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Error Messages -->
            @if ($errors->any())
                <div class="mb-6 bg-gradient-to-r from-red-50 to-red-50 border-l-4 border-red-400 rounded-xl p-5 animate-fade-in">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-red-700 mb-2">Pembayaran Gagal</h4>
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

            <!-- Payment Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Card Header -->
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Konfirmasi Pembayaran</h1>
                            <p class="text-gray-600 mt-2">Selesaikan pembayaran untuk mengaktifkan janji temu Anda</p>
                        </div>
                    </div>
                </div>

                <!-- Appointment Details -->
                <div class="p-8">
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Detail Konsultasi
                        </h3>
                        
                        <div class="space-y-4">
                            <!-- Professional -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between py-3 border-b border-gray-100">
                                <div class="flex items-center gap-3 mb-2 sm:mb-0">
                                    <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                    <span class="text-gray-600">Profesional</span>
                                </div>
                                <span class="font-semibold text-gray-800 text-right">{{ $appointment->professional->name }}</span>
                            </div>

                            <!-- Schedule -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between py-3 border-b border-gray-100">
                                <div class="flex items-center gap-3 mb-2 sm:mb-0">
                                    <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <span class="text-gray-600">Jadwal</span>
                                </div>
                                <div class="text-right">
                                    <span class="font-semibold text-gray-800 block">{{ \Carbon\Carbon::parse($appointment->schedule->tanggal)->translatedFormat('l, d F Y') }}</span>
                                    <span class="text-gray-600 text-sm">
                                        @if(!empty($appointment->time))
                                            {{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($appointment->time)->addHour()->format('H:i') }}
                                        @else
                                            {{ \Carbon\Carbon::parse($appointment->schedule->jam_mulai)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($appointment->schedule->jam_selesai)->format('H:i') }}
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <!-- Consultation Type -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between py-3 border-b border-gray-100">
                                <div class="flex items-center gap-3 mb-2 sm:mb-0">
                                    <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                                        </svg>
                                    </div>
                                    <span class="text-gray-600">Tipe Konsultasi</span>
                                </div>
                                <span class="font-semibold text-gray-800 text-right capitalize">{{ $appointment->consultation_type }}</span>
                            </div>

                            <!-- Notes -->
                            @if($appointment->notes)
                                <div class="flex flex-col sm:flex-row sm:items-start justify-between py-3 border-b border-gray-100">
                                    <div class="flex items-start gap-3 mb-2 sm:mb-0">
                                        <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                        <span class="text-gray-600">Catatan</span>
                                    </div>
                                    <span class="font-medium text-gray-800 text-right max-w-sm">{{ $appointment->notes }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Payment Summary -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Ringkasan Pembayaran
                        </h3>

                        <div class="bg-gradient-to-r from-[#8ab4f8]/5 to-[#a7e9af]/5 rounded-xl p-5">
                            <div class="space-y-4">
                                <!-- Consultation Fee -->
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-700">Biaya Konsultasi</span>
                                    <span class="font-semibold text-gray-800">
                                        Rp {{ number_format($appointment->professional->professionalProfile->harga_sesi ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>

                                <!-- Wallet Balance -->
                                <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        <span class="text-gray-600">Saldo Dompet</span>
                                    </div>
                                    <span class="font-semibold {{ (Auth::user()->clientProfile->saldo_dompet ?? 0) < ($appointment->professional->professionalProfile->harga_sesi ?? 0) ? 'text-red-600' : 'text-emerald-600' }}">
                                        Rp {{ number_format(Auth::user()->clientProfile->saldo_dompet ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>

                                <!-- Total -->
                                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                                    <span class="text-lg font-semibold text-gray-800">Total Pembayaran</span>
                                    <span class="text-2xl font-bold text-gradient bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] bg-clip-text text-transparent">
                                        Rp {{ number_format($appointment->professional->professionalProfile->harga_sesi ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>

                                <!-- Insufficient Balance Warning -->
                                @if((Auth::user()->clientProfile->saldo_dompet ?? 0) < ($appointment->professional->professionalProfile->harga_sesi ?? 0))
                                    <div id="wallet-warning" class="mt-4 p-3 bg-gradient-to-r from-red-50 to-red-50 border border-red-200 rounded-lg">
                                        <div class="flex items-center gap-2 text-red-700">
                                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                            <span class="text-sm font-medium">Saldo tidak cukup. Silakan top up terlebih dahulu.</span>
                                        </div>
                                        <a href="{{ route('client.topup.index') }}" class="inline-flex items-center mt-2 text-sm text-red-600 hover:text-red-700 font-medium">
                                            Top Up Sekarang
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('client.appointments.processPayment', $appointment) }}" method="POST">
                        @csrf

                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                                Pilih Metode Pembayaran
                            </h3>
                            
                            <div class="relative">
                                <select id="payment_method" name="payment_method" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition-colors duration-200 appearance-none cursor-pointer text-gray-700">
                                    <option value="wallet">Saldo Dompet (Rp {{ number_format(Auth::user()->clientProfile->saldo_dompet ?? 0, 0, ',', '.') }})</option>
                                    <option value="bank_transfer">Transfer Bank (Virtual Account)</option>
                                    <option value="qris">E-Wallet</option>
                                </select>
                                <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-gray-100">
                            <a 
                                href="{{ route('client.appointments.index') }}" 
                                class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors duration-200 w-full sm:w-auto text-center"
                            >
                                Kembali ke Janji Temu
                            </a>
                            <button 
                                type="submit" 
                                class="px-8 py-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-200 shadow-sm w-full sm:w-auto text-center"
                            >
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Konfirmasi Pembayaran
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Help Text -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    Butuh bantuan dengan pembayaran? 
                    <a href="mailto:help@mindcare.id" class="text-[#8ab4f8] hover:text-[#6a9af5] font-medium">
                        Hubungi tim support kami
                    </a>
                </p>
            </div>
        </div>
    </div>

    <style>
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
        document.addEventListener('DOMContentLoaded', function() {
            const paymentSelect = document.getElementById('payment_method');
            const walletWarning = document.getElementById('wallet-warning');

            if (paymentSelect && walletWarning) {
                paymentSelect.addEventListener('change', function() {
                    if (this.value === 'wallet') {
                        walletWarning.classList.remove('hidden');
                    } else {
                        walletWarning.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</x-app-layout>