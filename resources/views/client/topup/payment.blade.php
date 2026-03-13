<x-app-layout>

    <div class="min-h-screen py-12 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-lg mx-auto">
            <!-- Payment Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                <!-- Header -->
                <div class="relative">
                    <div class="h-2 w-full" style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);"></div>
                    <div class="p-8 text-center">
                        <div class="relative inline-flex items-center justify-center mb-6">
                            <div class="absolute inset-0 animate-ping rounded-full opacity-20" style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);"></div>
                            <div class="relative p-4 rounded-2xl shadow-lg" style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">Selesaikan Pembayaran</h1>
                        <div class="inline-flex items-center px-4 py-2 rounded-full bg-gray-100 text-gray-700 text-sm font-medium">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                            </svg>
                            Order ID: #TOPUP-{{ $topUp->id }}
                        </div>
                    </div>
                </div>

                <!-- Payment Details -->
                <div class="px-8 pb-8">
                    <div class="space-y-6">
                        <!-- Payment Info Card -->
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="p-2 rounded-lg bg-blue-50">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-500">Metode Pembayaran</p>
                                            <p class="font-medium text-gray-900 capitalize">{{ str_replace('_', ' ', $topUp->payment_method) }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="pt-4 border-t border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm text-gray-500">Total Pembayaran</p>
                                            <p class="text-3xl font-bold text-gray-900 mt-1">Rp {{ number_format($topUp->amount, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <svg class="w-3 h-3 mr-1 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                </svg>
                                                Menunggu
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Instructions -->
                        <div class="rounded-xl border border-blue-100 bg-blue-50 p-5">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <h4 class="font-medium text-blue-900 mb-2">Simulasi Payment Gateway</h4>
                                    <p class="text-sm text-blue-700">
                                        Ini adalah halaman simulasi untuk proses pembayaran. Klik tombol "Konfirmasi Pembayaran" di bawah untuk menyelesaikan transaksi.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Button -->
                        <form action="{{ route('client.topup.process', $topUp) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="w-full py-4 px-6 rounded-xl font-semibold text-white text-lg transition-all duration-300 hover:shadow-xl hover:scale-[1.02] transform flex items-center justify-center space-x-3"
                                    style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Konfirmasi Pembayaran</span>
                            </button>
                        </form>

                        <!-- Timer (Simulation) -->
                        <div class="text-center">
                            <div class="inline-flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Selesaikan dalam 24 jam
                            </div>
                        </div>

                        <!-- Cancel Link -->
                        <div class="text-center pt-4">
                            <a href="{{ route('client.topup.index') }}" 
                               class="inline-flex items-center text-gray-600 hover:text-gray-900 font-medium transition-colors duration-200 group">
                                <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Kembali ke Dompet
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Info -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex items-center justify-center text-center text-sm text-gray-600 p-3">
                    <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Pembayaran Aman & Terenkripsi
                </div>
                <div class="flex items-center justify-center text-center text-sm text-gray-600 p-3">
                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Transaksi Diproses Secara Real-time
                </div>
                <div class="flex items-center justify-center text-center text-sm text-gray-600 p-3">
                    <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Privasi Transaksi Terjamin
                </div>
            </div>
        </div>
    </div>
</x-app-layout>