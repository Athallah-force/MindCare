<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $test['title'] }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Test Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Card Header -->
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">{{ $test['title'] }}</h1>
                            <p class="text-gray-500 text-sm mt-1">Jujurlah dalam menjawab untuk hasil yang akurat</p>
                        </div>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="px-8 py-6 border-b border-gray-100 bg-gradient-to-r from-[#8ab4f8]/5 to-[#a7e9af]/5">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1">Petunjuk Pengerjaan</h3>
                            <p class="text-gray-600 text-sm">
                                Dalam 2 minggu terakhir, seberapa sering Anda terganggu oleh masalah-masalah berikut?
                                Pilih satu jawaban yang paling sesuai dengan kondisi Anda.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Error Message -->
                @if($errors->any())
                    <div class="mx-8 mt-6 bg-gradient-to-r from-red-50 to-red-50 border-l-4 border-red-400 rounded-lg p-4 animate-fade-in">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <div>
                                <h4 class="font-semibold text-red-700 mb-1">Perhatian</h4>
                                <p class="text-red-600 text-sm">Mohon lengkapi semua pertanyaan sebelum melanjutkan</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Questions Form -->
                <form action="{{ route('client.self_assessments.store', $type) }}" method="POST" class="px-8 py-6">
                    @csrf
                    
                    <div class="space-y-8">
                        @foreach($test['questions'] as $index => $question)
                            <div class="pb-8 border-b border-gray-100 last:border-0 last:pb-0">
                                <!-- Question Number & Text -->
                                <div class="flex items-start gap-3 mb-6">
                                    <div class="w-8 h-8 bg-gradient-to-r from-gray-100 to-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <span class="font-semibold text-gray-700">{{ $index + 1 }}</span>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-800 pt-1">{{ $question }}</h3>
                                </div>

                                <!-- Options Grid -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                    @php
                                        $options = [
                                            0 => 'Tidak pernah',
                                            1 => 'Beberapa hari',
                                            2 => 'Lebih dari separuh waktu',
                                            3 => 'Hampir setiap hari'
                                        ];
                                    @endphp

                                    @foreach($options as $value => $label)
                                        <label class="relative cursor-pointer group">
                                            <input 
                                                type="radio" 
                                                name="q_{{ $index }}" 
                                                value="{{ $value }}" 
                                                class="sr-only peer" 
                                                {{ old("q_$index") == $value ? 'checked' : '' }} 
                                                required
                                            />
                                            <div class="bg-gradient-to-r from-gray-50 to-gray-50/50 rounded-xl border-2 border-gray-200 p-4 hover:border-[#8ab4f8] hover:bg-gradient-to-r hover:from-[#8ab4f8]/5 hover:to-[#a7e9af]/5 peer-checked:border-[#8ab4f8] peer-checked:bg-gradient-to-r peer-checked:from-[#8ab4f8]/10 peer-checked:to-[#a7e9af]/10 transition-all duration-200">
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <span class="block text-sm font-medium text-gray-800">{{ $label }}</span>
                                                        <span class="text-xs text-gray-500 mt-1">Skor: {{ $value }}</span>
                                                    </div>
                                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 bg-white peer-checked:border-[#8ab4f8] peer-checked:bg-[#8ab4f8] transition-all duration-200 flex items-center justify-center">
                                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Progress Indicator -->
                    <div class="mt-8 mb-6">
                        <div class="flex items-center justify-between text-sm text-gray-600 mb-2">
                            <span>Progress</span>
                            <span id="progress-count">0/{{ count($test['questions']) }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div id="progress-bar" class="bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-gray-100">
                        <a 
                            href="{{ route('client.self_assessments.index') }}" 
                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors duration-200 w-full sm:w-auto text-center"
                        >
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Kembali
                            </span>
                        </a>
                        <button 
                            type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-200 shadow-sm w-full sm:w-auto"
                        >
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Lihat Hasil Tes
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Help Text -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    Jawablah dengan jujur sesuai kondisi Anda dalam 2 minggu terakhir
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
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const questionCount = {{ count($test['questions']) }};
            const progressCount = document.getElementById('progress-count');
            const progressBar = document.getElementById('progress-bar');
            
            // Initialize progress
            updateProgress();

            // Add event listeners to all radio buttons
            const radioButtons = document.querySelectorAll('input[type="radio"]');
            radioButtons.forEach(radio => {
                radio.addEventListener('change', updateProgress);
            });

            function updateProgress() {
                // Count answered questions
                let answeredCount = 0;
                
                for (let i = 0; i < questionCount; i++) {
                    const radioName = `q_${i}`;
                    const radios = document.querySelectorAll(`input[name="${radioName}"]:checked`);
                    if (radios.length > 0) {
                        answeredCount++;
                    }
                }
                
                // Update progress display
                const percentage = (answeredCount / questionCount) * 100;
                progressCount.textContent = `${answeredCount}/${questionCount}`;
                progressBar.style.width = `${percentage}%`;
                
                // Update progress bar color based on completion
                if (percentage === 100) {
                    progressBar.classList.remove('from-[#8ab4f8]', 'to-[#a7e9af]');
                    progressBar.classList.add('from-emerald-500', 'to-green-500');
                } else {
                    progressBar.classList.remove('from-emerald-500', 'to-green-500');
                    progressBar.classList.add('from-[#8ab4f8]', 'to-[#a7e9af]');
                }
            }

            // Form submission validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(event) {
                let allAnswered = true;
                
                for (let i = 0; i < questionCount; i++) {
                    const radioName = `q_${i}`;
                    const radios = document.querySelectorAll(`input[name="${radioName}"]:checked`);
                    
                    if (radios.length === 0) {
                        allAnswered = false;
                        
                        // Highlight the unanswered question
                        const questionElement = document.querySelector(`input[name="${radioName}"]`).closest('.pb-8');
                        if (questionElement) {
                            questionElement.classList.add('animate-pulse');
                            setTimeout(() => {
                                questionElement.classList.remove('animate-pulse');
                            }, 2000);
                        }
                    }
                }
                
                if (!allAnswered) {
                    event.preventDefault();
                    
                    // Scroll to first unanswered question
                    for (let i = 0; i < questionCount; i++) {
                        const radioName = `q_${i}`;
                        const radios = document.querySelectorAll(`input[name="${radioName}"]:checked`);
                        
                        if (radios.length === 0) {
                            const firstRadio = document.querySelector(`input[name="${radioName}"]`);
                            if (firstRadio) {
                                const questionElement = firstRadio.closest('.pb-8');
                                questionElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                
                                // Add visual feedback
                                questionElement.classList.add('ring-2', 'ring-red-500', 'ring-opacity-50', 'rounded-xl');
                                setTimeout(() => {
                                    questionElement.classList.remove('ring-2', 'ring-red-500', 'ring-opacity-50', 'rounded-xl');
                                }, 3000);
                            }
                            break;
                        }
                    }
                    
                    return false;
                }
            });

            // Auto-save answers (optional feature)
            let autoSaveTimeout;
            radioButtons.forEach(radio => {
                radio.addEventListener('change', function() {
                    clearTimeout(autoSaveTimeout);
                    autoSaveTimeout = setTimeout(() => {
                        // Save answers to localStorage
                        const answers = {};
                        for (let i = 0; i < questionCount; i++) {
                            const radioName = `q_${i}`;
                            const selectedRadio = document.querySelector(`input[name="${radioName}"]:checked`);
                            if (selectedRadio) {
                                answers[radioName] = selectedRadio.value;
                            }
                        }
                        localStorage.setItem('self_assessment_{{ $type }}', JSON.stringify(answers));
                    }, 500);
                });
            });

            // Load saved answers on page load
            const savedAnswers = localStorage.getItem('self_assessment_{{ $type }}');
            if (savedAnswers) {
                try {
                    const answers = JSON.parse(savedAnswers);
                    Object.keys(answers).forEach(questionName => {
                        const value = answers[questionName];
                        const radio = document.querySelector(`input[name="${questionName}"][value="${value}"]`);
                        if (radio) {
                            radio.checked = true;
                            
                            // Trigger change event to update UI
                            const event = new Event('change');
                            radio.dispatchEvent(event);
                        }
                    });
                } catch (e) {
                    console.error('Error loading saved answers:', e);
                }
            }

            // Clear saved answers on form submission
            form.addEventListener('submit', function() {
                localStorage.removeItem('self_assessment_{{ $type }}');
            });
        });
    </script>
</x-app-layout>