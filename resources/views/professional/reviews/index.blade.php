<x-app-layout>

    <div class="min-h-screen py-8 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-4xl mx-auto">
            <!-- Success Message -->
            @if (session('status'))
                <div class="mb-6 rounded-xl p-4 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('status') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <!-- Header -->
                <div class="p-6 border-b border-gray-100">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="p-3 rounded-xl" style="background: linear-gradient(135deg, #a7e9af 0%, #8ab4f8 100%);">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">Ulasan dari Klien</h1>
                                <p class="text-gray-600 text-sm">Tinjau umpan balik dari sesi konsultasi Anda</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="px-3 py-1 text-xs font-medium rounded-full bg-blue-50 text-blue-600">
                                {{ $reviews->total() }} ulasan
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Reviews List -->
                <div class="p-6">
                    @forelse($reviews as $review)
                        <div class="border border-gray-200 rounded-2xl p-6 mb-6 hover:shadow-md transition-shadow duration-200">
                            <!-- Review Header -->
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-4">
                                <div class="flex items-start space-x-3">
                                    <div class="p-2 rounded-lg bg-gradient-to-br from-blue-50 to-green-50">
                                        @if($review->is_anonymous)
                                            <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                            </svg>
                                        @else
                                            <svg class="w-7 h-7" style="color: #8ab4f8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900">
                                            {{ $review->is_anonymous ? 'Klien Anonim' : $review->client->name }}
                                        </h3>
                                        <div class="flex items-center text-sm text-gray-500 mt-1">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $review->created_at->format('d F Y') }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Rating Stars -->
                                <div class="flex items-center">
                                    <div class="flex text-amber-400">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-6 h-6 {{ $i <= $review->rating ? 'fill-current' : 'text-gray-300 fill-current' }}" viewBox="0 0 24 24">
                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="ml-3 px-2 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-800">
                                        {{ $review->rating }}/5
                                    </span>
                                </div>
                            </div>

                            <!-- Review Comment -->
                            <div class="bg-gray-50 rounded-xl p-5 mb-6">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-5 h-5 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                    <div>
                                        <p class="text-lg text-gray-800 italic leading-relaxed">
                                            "{{ $review->comment ?? 'Klien tidak memberikan komentar tambahan.' }}"
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Professional Reply Section -->
                            @if($review->professional_reply)
                                <!-- Existing Reply -->
                                <div class="border-l-4 border-blue-500 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-5">
                                    <div class="flex items-start space-x-3">
                                        <div class="p-2 rounded-lg bg-blue-100">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-2">
                                                <h4 class="font-bold text-blue-900">Balasan Anda</h4>
                                                <div class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded-full">
                                                    Dibalas
                                                </div>
                                            </div>
                                            <p class="text-gray-800 leading-relaxed">{{ $review->professional_reply }}</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Reply Form -->
                                <form action="{{ route('professional.reviews.reply', $review) }}" method="POST" class="border-2 border-dashed border-gray-300 rounded-2xl p-5 hover:border-blue-400 transition-colors duration-200">
                                    @csrf
                                    <div class="flex items-start space-x-3 mb-4">
                                        <div class="p-2 rounded-lg bg-green-100 mt-1">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <label class="block text-sm font-semibold text-gray-900 mb-2">
                                                Balas Ulasan Klien
                                            </label>
                                            <textarea name="professional_reply" 
                                                      rows="3" 
                                                      class="w-full rounded-xl border-2 border-gray-300 focus:border-green-500 focus:ring-green-500 shadow-sm px-4 py-3 resize-none placeholder-gray-400 transition-all duration-200"
                                                      placeholder="Tulis balasan profesional Anda untuk klien ini..."
                                                      required></textarea>
                                            <p class="text-xs text-gray-500 mt-2">
                                                Balasan Anda akan dikirim ke klien dan tampil di profil publik Anda
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex justify-end">
                                        <button type="submit" 
                                                class="px-6 py-2.5 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold rounded-xl shadow-sm transition-all duration-300 hover:shadow-md hover:scale-[1.02] flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                            </svg>
                                            Kirim Balasan
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @empty
                        <!-- Empty State -->
                        <div class="px-6 py-16 text-center">
                            <div class="mx-auto w-20 h-20 mb-6 text-gray-300">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-700 mb-2">Belum ada ulasan</h4>
                            <p class="text-gray-500 mb-6">Klien belum memberikan ulasan untuk sesi konsultasi Anda</p>
                            <div class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-xl font-medium">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Ulasan akan muncul di sini setelah klien memberikan rating
                            </div>
                        </div>
                    @endforelse

                    <!-- Pagination -->
                    @if($reviews->hasPages())
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            {{ $reviews->links('vendor.pagination.simple-tailwind') }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Summary Card -->
            @if($reviews->isNotEmpty())
                <div class="mt-8">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-6">Ringkasan Ulasan</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="text-center p-4 bg-blue-50 rounded-xl">
                                <p class="text-2xl font-bold text-blue-600">{{ $reviews->total() }}</p>
                                <p class="text-sm text-gray-600">Total Ulasan</p>
                            </div>
                            <div class="text-center p-4 bg-green-50 rounded-xl">
                                @php
                                    $averageRating = $reviews->avg('rating');
                                @endphp
                                <p class="text-2xl font-bold text-green-600">{{ number_format($averageRating, 1) }}</p>
                                <p class="text-sm text-gray-600">Rating Rata-rata</p>
                            </div>
                            <div class="text-center p-4 bg-amber-50 rounded-xl">
                                @php
                                    $repliedCount = $reviews->whereNotNull('professional_reply')->count();
                                @endphp
                                <p class="text-2xl font-bold text-amber-600">{{ $repliedCount }}</p>
                                <p class="text-sm text-gray-600">Dibalas</p>
                            </div>
                            <div class="text-center p-4 bg-purple-50 rounded-xl">
                                @php
                                    $fiveStarCount = $reviews->where('rating', 5)->count();
                                @endphp
                                <p class="text-2xl font-bold text-purple-600">{{ $fiveStarCount }}</p>
                                <p class="text-sm text-gray-600">5 Bintang</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>