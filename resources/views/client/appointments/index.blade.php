<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Janji Temu Saya</h1>
                        <p class="text-gray-600 mt-1">Kelola semua konsultasi kesehatan mental Anda</p>
                    </div>
                    <a 
                        href="{{ route('client.psychologists.index') }}" 
                        class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-200 shadow-sm"
                    >
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Buat Janji Baru
                    </a>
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

            <!-- Appointment Cards -->
            @forelse($appointments as $appointment)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-4 hover:shadow-md transition-shadow duration-300">
                    <div class="p-6">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                            <!-- Professional Info -->
                            <div class="flex items-start gap-4 flex-1">
                                @if($appointment->professional && $appointment->professional->professionalProfile && $appointment->professional->professionalProfile->profile_photo)
                                    <img src="{{ asset('storage/' . $appointment->professional->professionalProfile->profile_photo) }}" alt="{{ $appointment->professional->name }}" class="w-12 h-12 rounded-full object-cover border border-gray-200 flex-shrink-0">
                                @else
                                    <div class="w-12 h-12 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-full flex items-center justify-center text-white font-semibold text-lg flex-shrink-0">
                                        {{ substr($appointment->professional->name ?? 'U', 0, 1) }}
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-2">
                                        <h3 class="font-semibold text-gray-800 truncate">{{ $appointment->professional->name }}</h3>
                                        <div class="flex items-center gap-2">
                                            <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-full">
                                                {{ ucfirst($appointment->consultation_type) }}
                                            </span>
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                                {{ $appointment->status === 'awaiting_payment' ? 'bg-orange-100 text-orange-700' : '' }}
                                                {{ $appointment->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                {{ $appointment->status === 'confirmed' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                                {{ $appointment->status === 'completed' ? 'bg-blue-100 text-blue-700' : '' }}
                                                {{ $appointment->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                                                {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <!-- Schedule -->
                                        <div class="flex items-center gap-2 text-gray-600">
                                            <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <div>
                                                <p class="text-sm font-medium">{{ \Carbon\Carbon::parse($appointment->date)->translatedFormat('l, d F Y') }}</p>
                                                <p class="text-xs">
                                                    @if(!empty($appointment->time))
                                                        {{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }} - {{ \Carbon\Carbon::parse($appointment->time)->addHour()->format('H:i') }}
                                                    @else
                                                        {{ \Carbon\Carbon::parse($appointment->schedule->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($appointment->schedule->jam_selesai)->format('H:i') }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Notes -->
                                        <div class="flex items-start gap-2 text-gray-600">
                                            <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <p class="text-sm truncate" title="{{ $appointment->notes ?? 'Tidak ada catatan' }}">
                                                {{ $appointment->notes ? Str::limit($appointment->notes, 50) : 'Tidak ada catatan' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->

                            <!-- Tombol Chat / Riwayat Chat -->
@if($appointment->consultation_type === 'online' && in_array($appointment->status, ['confirmed', 'completed', 'cancelled']))
    <a href="{{ route('chat.show', $appointment->id) }}" 
       class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md {{ $appointment->status === 'confirmed' ? 'text-white bg-blue-600 hover:bg-blue-700' : 'text-blue-700 bg-blue-100 hover:bg-blue-200' }} focus:outline-none transition ease-in-out duration-150">
        @if($appointment->status === 'confirmed')
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            Chat Sekarang
        @else
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Lihat Riwayat
        @endif
    </a>
@endif

                            <div class="flex flex-wrap gap-2 lg:justify-end">
                                <a 
                                    href="{{ route('client.appointments.show', $appointment) }}" 
                                    class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors duration-200 text-sm"
                                >
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Detail
                                </a>

                                @if($appointment->status === 'awaiting_payment')
                                    <a 
                                        href="{{ route('client.appointments.payment', $appointment) }}" 
                                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-emerald-500 to-green-500 hover:opacity-90 text-white font-medium rounded-lg transition-opacity duration-200 text-sm"
                                    >
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Bayar
                                    </a>
                                @endif

                                @if($appointment->status === 'completed' && !$appointment->review)
                                    <a 
                                        href="{{ route('client.reviews.create', $appointment) }}" 
                                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-500 to-indigo-500 hover:opacity-90 text-white font-medium rounded-lg transition-opacity duration-200 text-sm"
                                    >
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                        </svg>
                                        Ulasan
                                    </a>
                                @endif

                                @if(in_array($appointment->status, ['awaiting_payment', 'pending']))
                                    <form 
                                        action="{{ route('client.appointments.destroy', $appointment) }}" 
                                        method="POST" 
                                        class="inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin membatalkan janji temu ini?');"
                                    >
                                        @csrf @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-500 to-pink-500 hover:opacity-90 text-white font-medium rounded-lg transition-opacity duration-200 text-sm"
                                        >
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Batal
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
                    <div class="w-24 h-24 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum ada janji temu</h3>
                    <p class="text-gray-500 mb-6">Mulai perjalanan kesehatan mental Anda dengan menjadwalkan konsultasi pertama</p>
                    <a 
                        href="{{ route('client.psychologists.index') }}" 
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold rounded-xl hover:opacity-90 transition-opacity duration-200 shadow-sm"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Buat Janji Pertama
                    </a>
                </div>
            @endforelse

            <!-- Pagination -->
            @if($appointments->hasPages())
                <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            Menampilkan {{ $appointments->firstItem() ?? 0 }} - {{ $appointments->lastItem() ?? 0 }} dari {{ $appointments->total() }} janji temu
                        </div>
                        <div class="flex space-x-2">
                            @if($appointments->onFirstPage())
                                <span class="px-3 py-2 border border-gray-200 rounded-lg text-gray-400 text-sm">Sebelumnya</span>
                            @else
                                <a href="{{ $appointments->previousPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Sebelumnya</a>
                            @endif

                            @foreach($appointments->getUrlRange(1, $appointments->lastPage()) as $page => $url)
                                @if($page == $appointments->currentPage())
                                    <span class="px-3 py-2 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white rounded-lg text-sm font-medium">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if($appointments->hasMorePages())
                                <a href="{{ $appointments->nextPageUrl() }}" class="px-3 py-2 border border-gray-200 hover:border-[#8ab4f8] hover:text-[#8ab4f8] rounded-lg text-gray-600 text-sm transition-colors duration-200">Selanjutnya</a>
                            @else
                                <span class="px-3 py-2 border border-gray-200 rounded-lg text-gray-400 text-sm">Selanjutnya</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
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
</x-app-layout>