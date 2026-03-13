<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Review Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Card Header -->
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                        </div>
                        <h1 class="text-2xl font-bold text-gray-800 mb-2">Bagaimana Pengalaman Anda?</h1>
                        <p class="text-gray-600">Berikan ulasan untuk sesi konsultasi Anda</p>
                    </div>
                </div>

                <!-- Appointment Info -->
                <div class="px-8 py-6 bg-gradient-to-r from-[#8ab4f8]/5 to-[#a7e9af]/5 border-b border-gray-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-center gap-4 text-center sm:text-left">
                        <div class="w-12 h-12 bg-white rounded-xl border border-gray-200 flex items-center justify-center flex-shrink-0">
                            @if($appointment->professional && $appointment->professional->professionalProfile && $appointment->professional->professionalProfile->profile_photo)
                                    <img src="{{ asset('storage/' . $appointment->professional->professionalProfile->profile_photo) }}" alt="{{ $appointment->professional->name }}" class="w-12 h-12 rounded-full object-cover border border-gray-200 flex-shrink-0">
                                @else
                                    <div class="w-12 h-12 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-full flex items-center justify-center text-white font-semibold text-lg flex-shrink-0">
                                        {{ substr($appointment->professional->name ?? 'U', 0, 1) }}
                                    </div>
                                @endif
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $appointment->professional->name }}</h3>
                            <div class="text-sm text-gray-600">
                                <span>{{ $appointment->schedule->hari }}, </span>
                                <span>{{ \Carbon\Carbon::parse($appointment->time ?? $appointment->schedule->jam_mulai)->format('H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="p-8">
                    <form action="{{ route('client.reviews.store', $appointment) }}" method="POST" class="space-y-8">
                        @csrf

                        <!-- Rating Section -->
                        <div class="space-y-4">
                            <div class="text-center">
                                <label class="block text-sm font-medium text-gray-700 mb-4">
                                    Berapa rating kepuasan Anda?
                                </label>
                                
                                <div class="flex justify-center gap-1">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input 
                                            type="radio" 
                                            name="rating" 
                                            id="star{{ $i }}" 
                                            value="{{ $i }}" 
                                            class="peer opacity-0 absolute" 
                                            required 
                                        />
                                        <label 
                                            for="star{{ $i }}" 
                                            class="cursor-pointer group relative"
                                        >
                                            <svg 
                                                class="w-14 h-14 transition-all duration-200 peer-checked:scale-110" 
                                                viewBox="0 0 24 24"
                                            >
                                                <path 
                                                    class="text-gray-200 fill-current group-hover:text-yellow-300 peer-checked:text-yellow-400 transition-colors duration-200"
                                                    d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"
                                                />
                                            </svg>
                                            <span class="absolute inset-0 flex items-center justify-center text-sm font-semibold text-white opacity-0 peer-checked:opacity-100 transition-opacity duration-200">
                                                {{ $i }}
                                            </span>
                                        </label>
                                    @endfor
                                </div>
                                
                                @error('rating')
                                    <p class="text-red-500 text-sm mt-3 flex items-center justify-center gap-1">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Rating Labels -->
                            <div class="flex justify-between text-xs text-gray-500 px-2">
                                <span>Tidak Puas</span>
                                <span>Sangat Puas</span>
                            </div>
                        </div>

                        <!-- Comment Section -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <label for="comment" class="block text-sm font-medium text-gray-700">
                                    Ulasan & Masukan
                                </label>
                                <span class="text-xs text-gray-400">Opsional</span>
                            </div>
                            
                            <div class="relative">
                                <textarea 
                                    name="comment" 
                                    id="comment" 
                                    rows="4" 
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 placeholder:text-gray-400 resize-none"
                                    placeholder="Ceritakan pengalaman Anda selama sesi konsultasi atau berikan masukan yang membangun..."
                                ></textarea>
                                <div class="absolute bottom-3 right-3 text-xs text-gray-400">
                                    <span id="char-count">0</span>/500
                                </div>
                            </div>
                            
                            @error('comment')
                                <p class="text-red-500 text-sm flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Anonymous Option -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Privasi Ulasan</span>
                            </div>
                            
                            <label class="flex items-start gap-3 group cursor-pointer">
                                <div class="relative flex items-center mt-0.5">
                                    <input 
                                        type="checkbox" 
                                        name="is_anonymous" 
                                        value="1" 
                                        class="sr-only peer"
                                    />
                                    <div class="w-5 h-5 border border-gray-300 rounded-md bg-white group-hover:border-[#8ab4f8] peer-checked:bg-[#8ab4f8] peer-checked:border-[#8ab4f8] transition-colors duration-200 flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <span class="text-sm text-gray-700 font-medium">Sembunyikan nama saya</span>
                                    <p class="text-xs text-gray-500 mt-1">Ulasan akan ditampilkan sebagai "Pengguna MindCare" tanpa menampilkan identitas Anda</p>
                                </div>
                                <div class="w-10 h-10 bg-gradient-to-r from-gray-100 to-gray-200 rounded-lg flex items-center justify-center group-hover:bg-gray-300 transition-colors duration-200">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </div>
                            </label>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-gray-100">
                            <a 
                                href="{{ route('client.appointments.show', $appointment) }}" 
                                class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors duration-200 w-full sm:w-auto text-center"
                            >
                                Kembali
                            </a>
                            <button 
                                type="submit" 
                                class="px-8 py-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-200 shadow-sm w-full sm:w-auto"
                            >
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                                    </svg>
                                    Kirim Ulasan
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Help Text -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    Ulasan Anda membantu profesional meningkatkan kualitas layanan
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
            // Character counter for comment
            const commentTextarea = document.getElementById('comment');
            const charCount = document.getElementById('char-count');
            
            if (commentTextarea && charCount) {
                commentTextarea.addEventListener('input', function() {
                    const currentLength = this.value.length;
                    charCount.textContent = currentLength;
                    
                    // Change color if approaching limit
                    if (currentLength > 450) {
                        charCount.classList.add('text-red-500');
                    } else {
                        charCount.classList.remove('text-red-500');
                    }
                    
                    // Limit to 500 characters
                    if (currentLength > 500) {
                        this.value = this.value.substring(0, 500);
                        charCount.textContent = 500;
                    }
                });
                
                // Initialize character count
                charCount.textContent = commentTextarea.value.length;
            }

            // Star rating interaction
            const starInputs = document.querySelectorAll('input[name="rating"]');
            starInputs.forEach(input => {
                input.addEventListener('change', function() {
                    // Get all labels for visual feedback
                    const labels = document.querySelectorAll('label[for^="star"]');
                    const selectedValue = parseInt(this.value);
                    
                    labels.forEach((label, index) => {
                        const starNumber = 5 - index;
                        const starSvg = label.querySelector('svg');
                        const starPath = starSvg.querySelector('path');
                        
                        if (starNumber <= selectedValue) {
                            starPath.classList.add('text-yellow-400');
                            starPath.classList.remove('text-gray-200', 'group-hover:text-yellow-300');
                        } else {
                            starPath.classList.remove('text-yellow-400');
                            starPath.classList.add('text-gray-200');
                        }
                    });
                });
            });

            // Add hover effect for stars
            const starLabels = document.querySelectorAll('label[for^="star"]');
            starLabels.forEach(label => {
                label.addEventListener('mouseenter', function() {
                    const starId = this.getAttribute('for');
                    const starNumber = parseInt(starId.replace('star', ''));
                    
                    // Highlight stars up to hovered star
                    starLabels.forEach((innerLabel, index) => {
                        const innerStarNumber = 5 - index;
                        const starSvg = innerLabel.querySelector('svg');
                        const starPath = starSvg.querySelector('path');
                        
                        if (innerStarNumber <= starNumber) {
                            starPath.classList.add('text-yellow-300');
                        } else {
                            starPath.classList.remove('text-yellow-300');
                        }
                    });
                });

                label.addEventListener('mouseleave', function() {
                    // Get currently selected rating
                    const selectedInput = document.querySelector('input[name="rating"]:checked');
                    const selectedValue = selectedInput ? parseInt(selectedInput.value) : 0;
                    
                    // Reset to selected state
                    starLabels.forEach((innerLabel, index) => {
                        const innerStarNumber = 5 - index;
                        const starSvg = innerLabel.querySelector('svg');
                        const starPath = starSvg.querySelector('path');
                        
                        if (selectedValue > 0 && innerStarNumber <= selectedValue) {
                            starPath.classList.add('text-yellow-400');
                            starPath.classList.remove('text-yellow-300', 'text-gray-200');
                        } else {
                            starPath.classList.remove('text-yellow-300', 'text-yellow-400');
                            starPath.classList.add('text-gray-200');
                        }
                    });
                });
            });
        });
    </script>
</x-app-layout>