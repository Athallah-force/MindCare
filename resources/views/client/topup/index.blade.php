<x-app-layout>

    <div class="min-h-screen py-8 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-7xl mx-auto">
            
            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-6 rounded-xl p-4 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Balance Card -->
            <div class="mb-8">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                    <div class="p-8">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div class="mb-6 md:mb-0">
                                <div class="flex items-center mb-4">
                                    <div class="p-3 rounded-xl mr-4" style="background: linear-gradient(135deg, #a7e9af 0%, #8ab4f8 100%);">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Saldo Saat Ini</p>
                                        <p class="text-4xl font-bold text-gray-900 mt-1">Rp {{ number_format($balance, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <a href="{{ route('client.topup.create') }}" 
                                   class="inline-flex items-center px-6 py-3.5 rounded-xl font-semibold text-white text-lg transition-all duration-300 hover:shadow-lg hover:scale-[1.02] transform"
                                   style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Isi Saldo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Top Up History -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-gray-800">Riwayat Top Up</h3>
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-blue-50 text-blue-600">
                                {{ $topups->total() }} transaksi
                            </span>
                        </div>
                    </div>
                    
                    <div class="overflow-hidden">
                        @forelse($topups as $topup)
                            <div class="px-6 py-4 border-b border-gray-50 hover:bg-gray-50 transition-colors duration-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <div class="p-2 rounded-lg {{ $topup->status === 'success' ? 'bg-green-50' : ($topup->status === 'pending' ? 'bg-yellow-50' : 'bg-red-50') }}">
                                            <svg class="w-5 h-5 {{ $topup->status === 'success' ? 'text-green-600' : ($topup->status === 'pending' ? 'text-yellow-600' : 'text-red-600') }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $topup->created_at->format('d M Y, H:i') }}</p>
                                            <p class="text-xs text-gray-500 capitalize">{{ str_replace('_', ' ', $topup->payment_method) }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-lg font-bold text-gray-900">Rp {{ number_format($topup->amount, 0, ',', '.') }}</p>
                                        <div class="flex items-center justify-end space-x-2 mt-1">
                                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                                {{ $topup->status === 'success' ? 'bg-green-100 text-green-800' : ($topup->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                {{ ucfirst($topup->status) }}
                                            </span>
                                            @if($topup->status === 'pending')
                                                <a href="{{ route('client.topup.payment', $topup) }}" 
                                                   class="text-xs font-medium text-blue-600 hover:text-blue-800 hover:underline transition-colors">
                                                    Lanjutkan
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-12 text-center">
                                <div class="mx-auto w-16 h-16 mb-4 text-gray-300">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.801 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.801 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                                    </svg>
                                </div>
                                <p class="text-gray-500">Belum ada riwayat transaksi</p>
                            </div>
                        @endforelse
                    </div>
                    
                    @if($topups->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">
                            {{ $topups->appends(['payments_page' => request('payments_page')])->links('vendor.pagination.simple-tailwind') }}
                        </div>
                    @endif
                </div>

                <!-- Consultation Payments History -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-gray-800">Riwayat Konsultasi</h3>
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-purple-50 text-purple-600">
                                {{ $consultationPayments->total() }} sesi
                            </span>
                        </div>
                    </div>
                    
                    <div class="overflow-hidden">
                        @forelse($consultationPayments as $payment)
                            <div class="px-6 py-4 border-b border-gray-50 hover:bg-gray-50 transition-colors duration-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <div class="p-2 rounded-lg bg-purple-50">
                                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $payment->updated_at->format('d M Y, H:i') }}</p>
                                            <p class="text-xs text-gray-500">{{ Str::limit($payment->professional->name, 25) }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-lg font-bold text-red-600">- Rp {{ number_format($payment->professional->professionalProfile->harga_sesi ?? 0, 0, ',', '.') }}</p>
                                        <span class="inline-flex items-center px-2 py-1 mt-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                            Lunas
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-12 text-center">
                                <div class="mx-auto w-16 h-16 mb-4 text-gray-300">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                    </svg>
                                </div>
                                <p class="text-gray-500">Belum ada riwayat pembayaran konsultasi</p>
                            </div>
                        @endforelse
                    </div>
                    
                    @if($consultationPayments->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">
                            {{ $consultationPayments->appends(['topups_page' => request('topups_page')])->links('vendor.pagination.simple-tailwind') }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Info Section -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-lg bg-blue-50 mr-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800">Saldo Aman</h4>
                    </div>
                    <p class="text-sm text-gray-600">Saldo Anda disimpan dengan sistem keamanan terenkripsi</p>
                </div>
                
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-lg bg-green-50 mr-3">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800">Transaksi Instan</h4>
                    </div>
                    <p class="text-sm text-gray-600">Top up diproses secara real-time untuk pengalaman terbaik</p>
                </div>
                
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-lg bg-purple-50 mr-3">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800">Privasi Terjaga</h4>
                    </div>
                    <p class="text-sm text-gray-600">Data transaksi Anda dijamin kerahasiaannya</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>