<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Kelola Jadwal Konsultasi') }}
                </h2>
                <p class="text-gray-600 text-sm mt-1">Atur ketersediaan waktu untuk sesi konsultasi</p>
            </div>
            <a href="{{ route('professional.schedules.create') }}" 
               class="inline-flex items-center px-5 py-2.5 text-white font-semibold rounded-xl shadow-md transition-all duration-300 hover:shadow-lg hover:scale-[1.02] transform"
               style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Jadwal
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen py-8 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-7xl mx-auto">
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
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 rounded-xl bg-gradient-to-br from-blue-50 to-green-50">
                                <svg class="w-6 h-6" style="color: #8ab4f8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Jadwal Praktik Anda</h3>
                                <p class="text-sm text-gray-500">Total {{ $schedules->count() }} slot waktu yang diatur</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="flex items-center">
                                <div class="w-2 h-2 rounded-full bg-green-500 mr-2"></div>
                                <span class="text-xs text-gray-600">Tersedia: {{ $schedules->where('is_booked', false)->count() }}</span>
                            </div>
                            <div class="flex items-center ml-3">
                                <div class="w-2 h-2 rounded-full bg-red-500 mr-2"></div>
                                <span class="text-xs text-gray-600">Terbooking: {{ $schedules->where('is_booked', true)->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Schedule List -->
                <div class="overflow-hidden">
                    @forelse($schedules as $schedule)
                        <div class="px-6 py-5 border-b border-gray-50 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                <!-- Schedule Info -->
                                <div class="flex items-start space-x-4 flex-1">
                                    <div class="p-3 rounded-xl {{ $schedule->is_booked ? 'bg-red-50' : 'bg-green-50' }}">
                                        <svg class="w-6 h-6 {{ $schedule->is_booked ? 'text-red-600' : 'text-green-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                            <div>
                                                <h4 class="font-bold text-gray-900 text-lg">{{ $schedule->hari }}</h4>
                                                <div class="flex items-center text-sm text-gray-500 mt-1">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                    {{ \Carbon\Carbon::parse($schedule->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->jam_selesai)->format('H:i') }}
                                                    <span class="mx-2">•</span>
                                                    @php
                                                        $start = \Carbon\Carbon::parse($schedule->jam_mulai);
                                                        $end = \Carbon\Carbon::parse($schedule->jam_selesai);
                                                        $duration = $end->diff($start);
                                                    @endphp
                                                    {{ $duration->h }} jam {{ $duration->i > 0 ? $duration->i . ' menit' : '' }}
                                                </div>
                                            </div>
                                            
                                            <div class="flex items-center space-x-2">
                                                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $schedule->is_booked ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                                    {{ $schedule->is_booked ? 'Terbooking' : 'Tersedia' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-2 lg:ml-4">
                                    <a href="{{ route('professional.schedules.edit', $schedule) }}" 
                                       class="inline-flex items-center px-4 py-2 border-2 border-blue-500 text-blue-600 font-semibold rounded-xl hover:bg-blue-50 transition-all duration-300 hover:shadow-sm">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('professional.schedules.destroy', $schedule) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?');"
                                          class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-4 py-2 border-2 border-red-500 text-red-600 font-semibold rounded-xl hover:bg-red-50 transition-all duration-300 hover:shadow-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <!-- Empty State -->
                        <div class="px-6 py-16 text-center">
                            <div class="mx-auto w-20 h-20 mb-6 text-gray-300">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-700 mb-2">Belum ada jadwal</h4>
                            <p class="text-gray-500 mb-6">Tambahkan jadwal praktik untuk menerima permintaan konsultasi dari klien</p>
                            <a href="{{ route('professional.schedules.create') }}" 
                               class="inline-flex items-center px-5 py-2.5 text-white font-semibold rounded-xl shadow-md transition-all duration-300 hover:shadow-lg hover:scale-[1.02] transform"
                               style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Jadwal Pertama
                            </a>
                        </div>
                    @endforelse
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
                        <h4 class="font-semibold text-gray-800">Fleksibilitas Waktu</h4>
                    </div>
                    <p class="text-sm text-gray-600">Atur jadwal sesuai kenyamanan dan ubah kapan saja sesuai kebutuhan</p>
                </div>
                
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-lg bg-green-50 mr-3">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800">Otomatis Tersinkron</h4>
                    </div>
                    <p class="text-sm text-gray-600">Jadwal langsung tersedia untuk booking oleh klien setelah disimpan</p>
                </div>
                
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="p-2 rounded-lg bg-purple-50 mr-3">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-gray-800">Kontrol Penuh</h4>
                    </div>
                    <p class="text-sm text-gray-600">Anda dapat mengubah status menjadi terbooking untuk waktu yang tidak tersedia</p>
                </div>
            </div>

            <!-- Stats Overview -->
            @if($schedules->isNotEmpty())
                <div class="mt-8">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-6">Ringkasan Jadwal</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="text-center p-4 bg-blue-50 rounded-xl">
                                <p class="text-2xl font-bold text-blue-600">{{ $schedules->count() }}</p>
                                <p class="text-sm text-gray-600">Total Slot</p>
                            </div>
                            <div class="text-center p-4 bg-green-50 rounded-xl">
                                @php
                                    $available = $schedules->where('is_booked', false)->count();
                                @endphp
                                <p class="text-2xl font-bold text-green-600">{{ $available }}</p>
                                <p class="text-sm text-gray-600">Slot Tersedia</p>
                            </div>
                            <div class="text-center p-4 bg-red-50 rounded-xl">
                                @php
                                    $booked = $schedules->where('is_booked', true)->count();
                                @endphp
                                <p class="text-2xl font-bold text-red-600">{{ $booked }}</p>
                                <p class="text-sm text-gray-600">Slot Terbooking</p>
                            </div>
                            <div class="text-center p-4 bg-amber-50 rounded-xl">
                                @php
                                    $uniqueDays = $schedules->pluck('hari')->unique()->count();
                                @endphp
                                <p class="text-2xl font-bold text-amber-600">{{ $uniqueDays }}</p>
                                <p class="text-sm text-gray-600">Hari Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>