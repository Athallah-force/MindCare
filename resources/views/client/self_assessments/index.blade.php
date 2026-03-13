<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Tes Kesehatan Mental</h1>
                        <p class="text-gray-600 mt-1">Pahami kondisi mental Anda dengan assessment yang valid</p>
                    </div>
                    <div class="text-sm text-gray-500">
                        {{ $history->total() }} tes telah diselesaikan
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-gradient-to-r from-emerald-50 to-green-50 border border-emerald-200 rounded-xl p-4 animate-fade-in">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-emerald-700 font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Available Tests -->
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">Pilihan Tes</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($tests as $key => $test)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300 group">
                            <div class="p-6">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform duration-200">
                                        <svg class="w-6 h-6 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-semibold text-gray-800 mb-2">{{ $test['title'] }}</h4>
                                        <p class="text-gray-600 text-sm mb-4">{{ $test['description'] }}</p>
                                        <a 
                                            href="{{ route('client.self_assessments.show', $key) }}" 
                                            class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-medium rounded-xl hover:opacity-90 transition-opacity duration-200 text-sm"
                                        >
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                            </svg>
                                            Mulai Tes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Test History -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- History Header -->
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Riwayat Tes</h3>
                                <p class="text-gray-500 text-sm mt-1">Pelacakan perkembangan hasil assessment Anda</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- History Content -->
                <div class="p-8">
                    @if($history->count() > 0)
                        <div class="space-y-4">
                            @foreach($history as $item)
                                <div class="bg-gradient-to-r from-gray-50 to-gray-50/50 rounded-xl border border-gray-100 p-5 hover:shadow-sm transition-shadow duration-200">
                                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                                        <!-- Test Info -->
                                        <div class="flex items-start gap-4 flex-1">
                                            <div class="w-12 h-12 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                                <span class="text-lg font-bold text-[#8ab4f8]">{{ $item->score }}</span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-2">
                                                    <h4 class="font-semibold text-gray-800 truncate">{{ $item->title }}</h4>
                                                    <span class="text-sm text-gray-500">{{ $item->taken_at->format('d M Y') }}</span>
                                                </div>
                                                
                                                <!-- Result & Score -->
                                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                                    <!-- Result -->
                                                    <div class="flex items-center gap-2">
                                                        <span class="text-sm text-gray-500">Hasil:</span>
                                                        <span class="font-medium text-gray-800">{{ $item->result }}</span>
                                                    </div>
                                                    
                                                    <!-- Score -->
                                                    <div class="flex items-center gap-2">
                                                        <span class="text-sm text-gray-500">Skor:</span>
                                                        <span class="px-3 py-1 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 text-[#8ab4f8] text-sm font-medium rounded-full">
                                                            {{ $item->score }}
                                                        </span>
                                                    </div>
                                                    
                                                    <!-- Time -->
                                                    <div class="flex items-center gap-2">
                                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                        <span class="text-sm text-gray-500">{{ $item->taken_at->format('H:i') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex flex-wrap gap-2 lg:justify-end">
                                            <!-- View Recommendation -->
                                            <button 
                                                type="button" 
                                                onclick="openRecommendationModal('{{ $item->recommendation }}')"
                                                class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors duration-200 text-sm"
                                            >
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                Rekomendasi
                                            </button>

                                            <!-- Download PDF -->
                                            <a 
                                                href="{{ route('client.self_assessments.download', $item) }}"
                                                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-medium rounded-lg hover:opacity-90 transition-opacity duration-200 text-sm"
                                            >
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                Unduh PDF
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($history->hasPages())
                            <div class="mt-8 pt-6 border-t border-gray-100">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div class="text-sm text-gray-600">
                                        Menampilkan {{ $history->firstItem() ?? 0 }} - {{ $history->lastItem() ?? 0 }} dari {{ $history->total() }} tes
                                    </div>
                                    <div class="flex space-x-2">
                                        @if($history->onFirstPage())
                                            <span class="px-3 py-2 border border-gray-200 rounded-lg text-gray-400 text-sm">Sebelumnya</span>
                                        @else
                                            <a href="{{ $history->previousPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Sebelumnya</a>
                                        @endif

                                        @foreach($history->getUrlRange(1, $history->lastPage()) as $page => $url)
                                            @if($page == $history->currentPage())
                                                <span class="px-3 py-2 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white rounded-lg text-sm font-medium">{{ $page }}</span>
                                            @else
                                                <a href="{{ $url }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">{{ $page }}</a>
                                            @endif
                                        @endforeach

                                        @if($history->hasMorePages())
                                            <a href="{{ $history->nextPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Selanjutnya</a>
                                        @else
                                            <span class="px-3 py-2 border border-gray-200 rounded-lg text-gray-400 text-sm">Selanjutnya</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum ada riwayat tes</h3>
                            <p class="text-gray-500 mb-6">Mulai dengan mengikuti salah satu tes di atas</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Help Text -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    Hasil tes ini bersifat informatif dan tidak menggantikan diagnosis profesional
                </p>
            </div>
        </div>
    </div>

    <!-- Recommendation Modal -->
    <div id="recommendationModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeRecommendationModal()"></div>
            
            <div class="relative inline-block w-full max-w-2xl p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-2xl shadow-xl">
                <!-- Modal Header -->
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Rekomendasi</h3>
                        <p class="text-sm text-gray-500">Saran berdasarkan hasil tes Anda</p>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-50/50 rounded-xl p-6 border border-gray-100 max-h-96 overflow-y-auto">
                    <p id="recommendation-content" class="text-gray-700 leading-relaxed whitespace-pre-line"></p>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                    <button 
                        type="button" 
                        onclick="closeRecommendationModal()" 
                        class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors duration-200"
                    >
                        Tutup
                    </button>
                </div>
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
    </style>

    <script>
        function openRecommendationModal(recommendation) {
            document.getElementById('recommendationModal').classList.remove('hidden');
            document.getElementById('recommendation-content').textContent = recommendation;
            document.body.style.overflow = 'hidden';
        }

        function closeRecommendationModal() {
            document.getElementById('recommendationModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeRecommendationModal();
            }
        });

        // Close modal when clicking outside
        document.getElementById('recommendationModal')?.addEventListener('click', function(event) {
            if (event.target === this) {
                closeRecommendationModal();
            }
        });
    </script>
</x-app-layout>