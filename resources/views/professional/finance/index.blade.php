<x-app-layout>
    <div class="min-h-screen py-8 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-7xl mx-auto">
            
            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-6 rounded-xl p-4 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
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
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-6 lg:mb-0">
                            <div class="flex items-center mb-4">
                                <div class="p-3 rounded-xl mr-4" style="background: linear-gradient(135deg, #a7e9af 0%, #8ab4f8 100%);">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 uppercase tracking-wider font-medium">Total Saldo Pendapatan</p>
                                    <p class="text-4xl font-bold text-gray-900 mt-1">Rp {{ number_format($profile->saldo_pendapatan, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Saldo tersedia untuk ditarik kapan saja
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('professional.finance.create') }}" 
                               class="inline-flex items-center px-8 py-3.5 text-white font-semibold rounded-xl shadow-md transition-all duration-300 hover:shadow-lg hover:scale-[1.02] transform"
                               style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                Tarik Dana
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two Column Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Income History -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 rounded-lg bg-green-50">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">Riwayat Pemasukan</h3>
                                    <p class="text-sm text-gray-500">Pendapatan dari sesi konsultasi</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-50 text-green-600">
                                {{ $incomes->total() }} transaksi
                            </span>
                        </div>
                    </div>
                    
                    <div class="overflow-hidden">
                        @forelse($incomes as $income)
                            <div class="px-6 py-4 border-b border-gray-50 hover:bg-gray-50 transition-colors duration-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <div class="p-2 rounded-lg bg-green-50">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $income->client->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $income->updated_at->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="text-right">
                                        @if($income->amount)
                                            <p class="text-lg font-bold text-green-600">+ Rp {{ number_format($income->amount - $income->admin_fee, 0, ',', '.') }}</p>
                                            <p class="text-xs text-gray-400 font-normal mt-1">
                                                Fee: Rp {{ number_format($income->admin_fee, 0, ',', '.') }}
                                            </p>
                                        @else
                                            <p class="text-lg font-bold text-green-600">+ Rp {{ number_format($profile->harga_sesi, 0, ',', '.') }}</p>
                                        @endif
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
                                <p class="text-gray-500">Belum ada riwayat pemasukan</p>
                            </div>
                        @endforelse
                    </div>
                    
                    @if($incomes->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">
                            {{ $incomes->appends(['withdrawals_page' => request('withdrawals_page')])->links('vendor.pagination.simple-tailwind') }}
                        </div>
                    @endif
                </div>

                <!-- Withdrawal History -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 rounded-lg bg-blue-50">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">Riwayat Penarikan</h3>
                                    <p class="text-sm text-gray-500">Histori permintaan tarik dana</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-blue-50 text-blue-600">
                                {{ $withdrawals->total() }} transaksi
                            </span>
                        </div>
                    </div>
                    
                    <div class="overflow-hidden">
                        @forelse($withdrawals as $withdrawal)
                            <div class="px-6 py-4 border-b border-gray-50 hover:bg-gray-50 transition-colors duration-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4">
                                        <div class="p-2 rounded-lg 
                                            {{ $withdrawal->status == 'approved' || $withdrawal->status == 'paid' ? 'bg-green-50' : 
                                               ($withdrawal->status == 'rejected' ? 'bg-red-50' : 'bg-yellow-50') }}">
                                            <svg class="w-5 h-5 
                                                {{ $withdrawal->status == 'approved' || $withdrawal->status == 'paid' ? 'text-green-600' : 
                                                   ($withdrawal->status == 'rejected' ? 'text-red-600' : 'text-yellow-600') }}" 
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                @if($withdrawal->status == 'approved' || $withdrawal->status == 'paid')
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                @elseif($withdrawal->status == 'rejected')
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                @else
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                @endif
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $withdrawal->created_at->format('d M Y') }}</p>
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium mt-1
                                                {{ $withdrawal->status == 'approved' || $withdrawal->status == 'paid' ? 'bg-green-100 text-green-800' : 
                                                   ($withdrawal->status == 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ ucfirst($withdrawal->status) }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-lg font-bold text-red-600">- Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</p>
                                        @if($withdrawal->bank_name)
                                            <p class="text-xs text-gray-400 mt-1">{{ $withdrawal->bank_name }} ••••{{ substr($withdrawal->account_number, -4) }}</p>
                                        @endif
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
                                <p class="text-gray-500">Belum ada riwayat penarikan</p>
                            </div>
                        @endforelse
                    </div>
                    
                    @if($withdrawals->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">
                            {{ $withdrawals->appends(['incomes_page' => request('incomes_page')])->links('vendor.pagination.simple-tailwind') }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Info Cards -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-lg bg-green-50 mr-3">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800">Proses Cepat</h4>
                    </div>
                    <p class="text-sm text-gray-600">Penarikan diproses dalam 1-3 hari kerja setelah disetujui</p>
                </div>
                
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-lg bg-blue-50 mr-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800">Keamanan Data</h4>
                    </div>
                    <p class="text-sm text-gray-600">Informasi rekening dilindungi dengan enkripsi tingkat tinggi</p>
                </div>
                
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-lg bg-amber-50 mr-3">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800">Biaya Transfer</h4>
                    </div>
                    <p class="text-sm text-gray-600">Biaya transfer administrasi ditanggung oleh sistem</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>