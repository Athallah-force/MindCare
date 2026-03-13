<x-app-layout>
    
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Surat Rujukan Saya</h1>
                        <p class="text-gray-600 mt-1">Kelola dokumen rujukan kesehatan mental dari profesional Anda</p>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-6 bg-gradient-to-r from-emerald-50 to-green-50 border border-emerald-200 rounded-xl p-4 animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-emerald-700 font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Referrals Container -->
            @if($referrals->count() > 0)
                <div class="space-y-4">
                    @foreach($referrals as $referral)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                            <div class="p-6">
                                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                                    <!-- Left Section: Professional Info -->
                                    <div class="flex items-start gap-4 flex-1">
                                        <div class="flex items-start gap-4">
                                    <!-- Profile Photo -->
                                    @if($referral->professional->professionalProfile->profile_photo)
                                        <img
                                            src="{{ asset('storage/' . $referral->professional->professionalProfile->profile_photo) }}"
                                            alt="{{ $referral->professional->name }}"
                                            class="w-16 h-16 rounded-xl object-cover border-2 border-white shadow-sm"
                                        />
                                    @else
                                        <div class="w-16 h-16 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-xl flex items-center justify-center text-white font-semibold text-xl shadow-sm">
                                            {{ substr($referral->professional->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-2">
                                                <h3 class="font-semibold text-gray-800 truncate">{{ $referral->professional->name }}</h3>
                                                <span class="text-sm text-gray-500">
                                                    {{ $referral->created_at->format('d M Y') }}
                                                </span>
                                            </div>
                                            
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <!-- Created Date -->
                                                <div class="flex items-center gap-2 text-gray-600">
                                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                    <div>
                                                        <p class="text-sm font-medium">Tanggal Rujukan</p>
                                                        <p class="text-xs">{{ $referral->created_at->format('d M Y') }}</p>
                                                    </div>
                                                </div>

                                                <!-- Time -->
                                                <div class="flex items-center gap-2 text-gray-600">
                                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                    <div>
                                                        <p class="text-sm font-medium">Waktu</p>
                                                        <p class="text-xs">{{ $referral->created_at->format('H:i') }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Section: Action Button -->
                                    <div class="flex-shrink-0">
                                        <a 
                                            href="{{ route('client.referrals.download', $referral) }}"
                                            class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-medium rounded-xl hover:opacity-90 transition-opacity duration-200 shadow-sm group"
                                        >
                                            <svg class="w-5 h-5 mr-2 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            Download PDF
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Info (if any referral details) -->
                            @if($referral->alasan_rujukan || $referral->rekomendasi)
                                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                                    <details class="group">
                                        <summary class="flex items-center justify-between cursor-pointer text-sm font-medium text-gray-700 hover:text-gray-900">
                                            <span>Detail Rujukan</span>
                                            <svg class="w-4 h-4 text-gray-400 group-open:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </summary>
                                        <div class="mt-3 space-y-3 text-sm text-gray-600">
                                            @if($referral->alasan_rujukan)
                                                <div>
                                                    <p class="font-medium text-gray-700 mb-1">Alasan Rujukan:</p>
                                                    <p class="bg-white p-3 rounded-lg border border-gray-200">{{ $referral->alasan_rujukan }}</p>
                                                </div>
                                            @endif
                                            @if($referral->rekomendasi)
                                                <div>
                                                    <p class="font-medium text-gray-700 mb-1">Rekomendasi:</p>
                                                    <p class="bg-white p-3 rounded-lg border border-gray-200">{{ $referral->rekomendasi }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </details>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($referrals->hasPages())
                    <div class="mt-8 bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="text-sm text-gray-600">
                                Menampilkan {{ $referrals->firstItem() ?? 0 }} - {{ $referrals->lastItem() ?? 0 }} dari {{ $referrals->total() }} surat rujukan
                            </div>
                            <div class="flex space-x-2">
                                @if($referrals->onFirstPage())
                                    <span class="px-3 py-2 border border-gray-200 rounded-lg text-gray-400 text-sm">Sebelumnya</span>
                                @else
                                    <a href="{{ $referrals->previousPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Sebelumnya</a>
                                @endif

                                @foreach($referrals->getUrlRange(1, $referrals->lastPage()) as $page => $url)
                                    @if($page == $referrals->currentPage())
                                        <span class="px-3 py-2 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white rounded-lg text-sm font-medium">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if($referrals->hasMorePages())
                                    <a href="{{ $referrals->nextPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Selanjutnya</a>
                                @else
                                    <span class="px-3 py-2 border border-gray-200 rounded-lg text-gray-400 text-sm">Selanjutnya</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
                    <div class="w-24 h-24 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum ada surat rujukan</h3>
                    <p class="text-gray-500 mb-6">Surat rujukan akan tersedia setelah sesi konsultasi dengan profesional</p>
                    <a 
                        href="{{ route('client.psychologists.index') }}" 
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-200 shadow-sm"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Buat Janji Konsultasi
                    </a>
                </div>
            @endif

            <!-- Help Text -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    Surat rujukan hanya dapat dibuat oleh profesional setelah sesi konsultasi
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
        .animate-bounce {
            animation: bounce 1s infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }
    </style>
</x-app-layout>