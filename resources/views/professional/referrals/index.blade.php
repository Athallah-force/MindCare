<x-app-layout>

    <div class="min-h-screen py-8 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-7xl mx-auto">
            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <!-- Header -->
                <div class="p-6 border-b border-gray-100">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center space-x-3">
                                <div class="p-2 rounded-xl" style="background: linear-gradient(135deg, #a7e9af 0%, #8ab4f8 100%);">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-xl font-bold text-gray-900">Riwayat Surat Rujukan</h1>
                                    <p class="text-gray-600 text-sm">Dokumen rujukan yang telah dibuat untuk pasien</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-blue-50 text-blue-600">
                                {{ $referrals->total() }} dokumen
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Referrals List -->
                <div class="overflow-hidden">
                    @forelse($referrals as $referral)
                        <div class="px-6 py-5 border-b border-gray-50 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                <!-- Left Section - Basic Info -->
                                <div class="flex-1">
                                    <div class="flex items-start space-x-4">
                                        <div class="p-3 rounded-xl bg-gradient-to-br from-blue-50 to-green-50">
                                            <svg class="w-6 h-6" style="color: #8ab4f8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                                                <div>
                                                    <h4 class="font-bold text-gray-900">{{ $referral->client->name ?? 'N/A' }}</h4>
                                                    <div class="flex items-center text-sm text-gray-500 mt-1">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                        </svg>
                                                        {{ $referral->created_at->format('d M Y') }}
                                                    </div>
                                                </div>
                                                
                                                <!-- Destination Info -->
                                                <div class="text-right">
                                                    <div class="text-sm font-medium text-gray-900">{{ $referral->destination_facility }}</div>
                                                    @if($referral->destination_doctor)
                                                        <div class="text-xs text-gray-500">{{ $referral->destination_doctor }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <!-- Diagnosis Preview -->
                                            <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                                                <div class="flex items-start space-x-2">
                                                    <div class="mt-1">
                                                        <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <p class="text-xs text-gray-600 font-medium mb-1">Diagnosis</p>
                                                        <p class="text-sm text-gray-900 line-clamp-2">{{ $referral->diagnosis }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Section - Actions -->
                                <div class="lg:w-48 lg:text-right">
                                    <a href="{{ route('professional.referrals.show', $referral) }}" 
                                       target="_blank"
                                       class="inline-flex items-center justify-center w-full lg:w-auto px-5 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold rounded-xl shadow-sm transition-all duration-300 hover:shadow-md hover:scale-[1.02] group">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                        Lihat PDF
                                        <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                    <p class="text-xs text-gray-500 mt-2 text-center lg:text-right">
                                        Dibuat oleh {{ $referral->professional->name }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-16 text-center">
                            <div class="mx-auto w-20 h-20 mb-6 text-gray-300">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-700 mb-2">Belum ada riwayat rujukan</h4>
                            <p class="text-gray-500 mb-6">Surat rujukan yang Anda buat akan muncul di sini</p>
                            <a href="{{ route('professional.appointments.index') }}" 
                               class="inline-flex items-center px-5 py-2.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Kembali ke Janji Temu
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($referrals->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $referrals->links('vendor.pagination.simple-tailwind') }}
                    </div>
                @endif
            </div>

            <!-- Info Section -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-lg bg-blue-50 mr-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800">Dokumen Resmi</h4>
                    </div>
                    <p class="text-sm text-gray-600">Setiap surat rujukan dibuat dengan format standar dan tanda tangan digital</p>
                </div>
                
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-lg bg-green-50 mr-3">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800">Arsip Digital</h4>
                    </div>
                    <p class="text-sm text-gray-600">Semua dokumen tersimpan aman dan dapat diakses kapan saja</p>
                </div>
                
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-lg bg-purple-50 mr-3">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800">Kerahasiaan Terjamin</h4>
                    </div>
                    <p class="text-sm text-gray-600">Informasi pasien dilindungi sesuai etika profesi kesehatan mental</p>
                </div>
            </div>

            <!-- Quick Stats -->
            @if($referrals->isNotEmpty())
                <div class="mt-8">
                    <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                        <h4 class="font-semibold text-gray-800 mb-4">Statistik Rujukan</h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="text-center p-4 bg-blue-50 rounded-lg">
                                <p class="text-2xl font-bold text-blue-600">{{ $referrals->total() }}</p>
                                <p class="text-sm text-gray-600">Total Rujukan</p>
                            </div>
                            <div class="text-center p-4 bg-green-50 rounded-lg">
                                <p class="text-2xl font-bold text-green-600">{{ $referrals->count() }}</p>
                                <p class="text-sm text-gray-600">Ditampilkan</p>
                            </div>
                            <div class="text-center p-4 bg-amber-50 rounded-lg">
                                @php
                                    $uniquePatients = $referrals->unique('client_id')->count();
                                @endphp
                                <p class="text-2xl font-bold text-amber-600">{{ $uniquePatients }}</p>
                                <p class="text-sm text-gray-600">Pasien Unik</p>
                            </div>
                            <div class="text-center p-4 bg-purple-50 rounded-lg">
                                @php
                                    $thisMonth = $referrals->where('created_at', '>=', now()->startOfMonth())->count();
                                @endphp
                                <p class="text-2xl font-bold text-purple-600">{{ $thisMonth }}</p>
                                <p class="text-sm text-gray-600">Bulan Ini</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>