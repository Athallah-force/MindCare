<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Jurnal Mood</h1>
                        <p class="text-gray-600 mt-1">Pantau dan catat perkembangan perasaan Anda setiap hari</p>
                    </div>
                </div>
            </div>

            <!-- Mood Input Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <!-- Card Header -->
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Bagaimana perasaan Anda hari ini?</h3>
                            <p class="text-gray-500 text-sm mt-1">Catat mood Anda untuk melacak perkembangan kesehatan mental</p>
                        </div>
                    </div>
                </div>

                <!-- Card Content -->
                <div class="p-8">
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

                    @if($errors->any())
                        <div class="mb-6 bg-gradient-to-r from-red-50 to-red-50 border-l-4 border-red-400 rounded-xl p-4">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <div>
                                    <h4 class="font-semibold text-red-700 mb-2">Perhatian</h4>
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

                    <form action="{{ route('moods.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Mood Score Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-4">
                                Pilih tingkat mood Anda saat ini
                            </label>
                            <div class="grid grid-cols-5 gap-3">
                                @foreach([1 => 'Sangat Buruk', 2 => 'Buruk', 3 => 'Netral', 4 => 'Baik', 5 => 'Sangat Baik'] as $score => $label)
                                    @php
                                        $activeClass = match($score) {
                                            1 => 'peer-checked:border-red-500 peer-checked:bg-red-50',
                                            2 => 'peer-checked:border-orange-500 peer-checked:bg-orange-50',
                                            3 => 'peer-checked:border-yellow-400 peer-checked:bg-yellow-50',
                                            4 => 'peer-checked:border-blue-500 peer-checked:bg-blue-50',
                                            5 => 'peer-checked:border-green-500 peer-checked:bg-green-50',
                                        };
                                        $textClass = match($score) {
                                            1 => 'peer-checked:text-red-600',
                                            2 => 'peer-checked:text-orange-600',
                                            3 => 'peer-checked:text-yellow-600',
                                            4 => 'peer-checked:text-blue-600',
                                            5 => 'peer-checked:text-green-600',
                                        };
                                        $dotClass = match($score) {
                                            1 => 'peer-checked:bg-red-500',
                                            2 => 'peer-checked:bg-orange-500',
                                            3 => 'peer-checked:bg-yellow-400',
                                            4 => 'peer-checked:bg-blue-500',
                                            5 => 'peer-checked:bg-green-500',
                                        };
                                    @endphp
                                    <label class="cursor-pointer group">
                                        <input 
                                            type="radio" 
                                            name="mood_score" 
                                            value="{{ $score }}" 
                                            class="sr-only peer" 
                                            {{ old('mood_score') == $score ? 'checked' : '' }}
                                        />
                                        <div class="bg-gray-50 rounded-xl p-4 border-2 border-gray-200 {{ $activeClass }} hover:border-gray-300 transition-all duration-200">
                                            <div class="text-center mb-2">
                                                <span class="text-3xl block transform group-hover:scale-110 transition-transform duration-200">
                                                    @switch($score)
                                                        @case(1) 😫 @break
                                                        @case(2) 😔 @break
                                                        @case(3) 😐 @break
                                                        @case(4) 🙂 @break
                                                        @case(5) 😁 @break
                                                    @endswitch
                                                </span>
                                            </div>
                                            <div class="text-center">
                                                <span class="text-xs font-medium text-gray-600 {{ $textClass }}">{{ $label }}</span>
                                                <div class="flex justify-center mt-1">
                                                    @for($i = 1; $i <= $score; $i++)
                                                        <div class="w-1 h-1 mx-0.5 rounded-full bg-gray-300 {{ $dotClass }}"></div>
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="space-y-3">
                            <label for="catatan" class="block text-sm font-medium text-gray-700">
                                Catatan Tambahan <span class="text-gray-400 font-normal">(Opsional)</span>
                            </label>
                            <div class="relative">
                                <textarea 
                                    name="catatan" 
                                    id="catatan" 
                                    rows="3" 
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 placeholder:text-gray-400 resize-none"
                                    placeholder="Ceritakan apa yang membuat Anda merasa demikian atau apa yang sedang Anda alami..."
                                >{{ old('catatan') }}</textarea>
                                <div class="absolute bottom-3 right-3 text-xs text-gray-400">
                                    <span id="char-count">0</span>/500
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button 
                                type="submit" 
                                class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-200 shadow-sm"
                            >
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Simpan Jurnal Mood
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Mood History -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Card Header -->
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#8ab4f8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Riwayat Mood</h3>
                            <p class="text-gray-500 text-sm mt-1">Pelacakan mood harian Anda</p>
                        </div>
                    </div>
                </div>

                <!-- Card Content -->
                <div class="p-8">
                    @if($moods->count() > 0)
                        <div class="space-y-4">
                            @foreach($moods as $mood)
                                <div class="bg-gradient-to-r from-gray-50 to-gray-50/50 rounded-xl border border-gray-100 p-5 hover:shadow-sm transition-shadow duration-200">
                                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                        <!-- Date & Time -->
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-gradient-to-r from-[#8ab4f8]/10 to-[#a7e9af]/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                                <span class="text-2xl">
                                                    {{ $mood->mood_score == 1 ? '😫' : ($mood->mood_score == 2 ? '😔' : ($mood->mood_score == 3 ? '😐' : ($mood->mood_score == 4 ? '🙂' : '😁'))) }}
                                                </span>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-800">{{ $mood->tanggal->format('d M Y') }}</h4>
                                                <p class="text-gray-500 text-sm">{{ $mood->created_at->format('H:i') }}</p>
                                            </div>
                                        </div>

                                        <!-- Mood Info -->
                                        <div class="flex items-center gap-4">
                                            <div class="text-center">
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $mood->mood_score >= 4 ? 'bg-emerald-100 text-emerald-700' : ($mood->mood_score == 3 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                                    {{ $mood->mood_score }}/5
                                                </span>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    @switch($mood->mood_score)
                                                        @case(1) Sangat Buruk @break
                                                        @case(2) Buruk @break
                                                        @case(3) Netral @break
                                                        @case(4) Baik @break
                                                        @case(5) Sangat Baik @break
                                                    @endswitch
                                                </p>
                                            </div>
                                            <div class="w-16">
                                                <div class="flex items-center justify-center space-x-0.5">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <div class="w-2 h-8 rounded-full {{ $i <= $mood->mood_score ? 'bg-gradient-to-b from-[#8ab4f8] to-[#a7e9af]' : 'bg-gray-200' }}"></div>
                                                    @endfor
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Notes Preview -->
                                        <div class="md:text-right flex-1 min-w-0">
                                            @if($mood->catatan)
                                                <p class="text-gray-600 text-sm truncate md:text-clip" title="{{ $mood->catatan }}">
                                                    "{{ Str::limit($mood->catatan, 80) }}"
                                                </p>
                                            @else
                                                <p class="text-gray-400 text-sm italic">Tidak ada catatan</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($moods->hasPages())
                            <div class="mt-6 pt-6 border-t border-gray-100">
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-gray-600">
                                        Menampilkan {{ $moods->firstItem() ?? 0 }} - {{ $moods->lastItem() ?? 0 }} dari {{ $moods->total() }} entri
                                    </div>
                                    <div class="flex space-x-2">
                                        @if($moods->onFirstPage())
                                            <span class="px-3 py-2 border border-gray-200 rounded-lg text-gray-400 text-sm">Sebelumnya</span>
                                        @else
                                            <a href="{{ $moods->previousPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Sebelumnya</a>
                                        @endif

                                        @foreach($moods->getUrlRange(1, $moods->lastPage()) as $page => $url)
                                            @if($page == $moods->currentPage())
                                                <span class="px-3 py-2 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white rounded-lg text-sm font-medium">{{ $page }}</span>
                                            @else
                                                <a href="{{ $url }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">{{ $page }}</a>
                                            @endif
                                        @endforeach

                                        @if($moods->hasMorePages())
                                            <a href="{{ $moods->nextPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Selanjutnya</a>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum ada riwayat mood</h3>
                            <p class="text-gray-500 mb-6">Mulai dengan mencatat mood pertama Anda hari ini</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Help Text -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    Tips: Catat mood Anda setiap hari untuk pola yang lebih jelas
                </p>
            </div>
        </div>
    </div>

    <style>
        .form-input-focus:focus {
            box-shadow: 0 0 0 3px rgba(138, 180, 248, 0.15);
            border-color: #8ab4f8;
        }
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Character counter for notes
            const notesTextarea = document.getElementById('catatan');
            const charCount = document.getElementById('char-count');
            
            if (notesTextarea && charCount) {
                notesTextarea.addEventListener('input', function() {
                    charCount.textContent = this.value.length;
                });
                // Initialize character count
                charCount.textContent = notesTextarea.value.length;
            }
        });
    </script>
</x-app-layout>