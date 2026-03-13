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

            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <!-- Header with Search -->
                <div class="p-6 border-b border-gray-100">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Manajemen Janji Temu</h3>
                            <p class="text-gray-600 text-sm mt-1">Kelola semua janji konsultasi dengan klien</p>
                        </div>
                        <form method="GET" action="{{ route('professional.appointments.index') }}" class="flex flex-col sm:flex-row gap-3">
                            <div class="flex gap-3">
                                <select name="status" 
                                        class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm text-sm px-4 py-2.5 border-2 min-w-[140px]">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>

                                <input type="text" 
                                       name="search" 
                                       value="{{ request('search') }}" 
                                       placeholder="Cari nama client..." 
                                       class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm px-4 py-2.5 border-2 w-full sm:w-64 text-sm">
                            </div>
                            <button type="submit" 
                                    class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-2.5 px-6 rounded-xl shadow-sm transition-all duration-300 hover:shadow-md">
                                Cari
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Appointments List -->
                <div class="overflow-hidden">
                    @forelse($appointments as $appointment)
                        <div class="px-6 py-5 border-b border-gray-50 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                <!-- Client Info -->
                                <div class="flex items-start space-x-4 flex-1">
                                    <div class="p-3 rounded-xl bg-gradient-to-br from-blue-50 to-green-50">
                                        <svg class="w-6 h-6" style="color: #8ab4f8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                            <div>
                                                <h4 class="font-bold text-gray-900">{{ $appointment->client->name }}</h4>
                                                <div class="flex items-center flex-wrap gap-3 mt-2">
                                                    <!-- Status Badge -->
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                                        {{ $appointment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                        {{ $appointment->status === 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                                        {{ $appointment->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                                                        {{ $appointment->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                                        {{ ucfirst($appointment->status) }}
                                                    </span>
                                                    
                                                    <!-- Consultation Type -->
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700">
                                                        {{ ucfirst($appointment->consultation_type) }}
                                                    </span>
                                                </div>
                                            </div>
                                            
                                            <!-- Schedule Info -->
                                            <div class="text-right">
                                                <p class="text-sm font-semibold text-gray-900">
                                                    {{ \Carbon\Carbon::parse($appointment->date)->translatedFormat('l, d F Y') }}
                                                </p>
                                                <p class="text-sm text-gray-600 mt-1">
                                                    @if(!empty($appointment->time))
                                                        {{ \Carbon\Carbon::parse($appointment->time)->format('H:i') }} - {{ \Carbon\Carbon::parse($appointment->time)->addHour()->format('H:i') }}
                                                    @else
                                                        {{ \Carbon\Carbon::parse($appointment->schedule->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($appointment->schedule->jam_selesai)->format('H:i') }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <!-- Notes -->
                                        @if($appointment->notes)
                                            <div class="mt-3">
                                                <p class="text-sm text-gray-600 line-clamp-2">{{ $appointment->notes }}</p>
                                            </div>
                                        @endif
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

                                <div class="flex flex-wrap gap-2 lg:ml-4">
                                    @if($appointment->status === 'pending')
                                        <form action="{{ route('professional.appointments.update', $appointment) }}" method="POST" class="flex-1 min-w-[100px]">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" 
                                                    class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold py-2 px-4 rounded-xl text-sm transition-all duration-300 hover:shadow-md flex items-center justify-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Terima
                                            </button>
                                        </form>
                                        <form action="{{ route('professional.appointments.update', $appointment) }}" method="POST" 
                                              onsubmit="return confirm('Apakah Anda yakin ingin menolak janji ini? Dana akan dikembalikan ke client.');"
                                              class="flex-1 min-w-[100px]">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" 
                                                    class="w-full bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-semibold py-2 px-4 rounded-xl text-sm transition-all duration-300 hover:shadow-md flex items-center justify-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                Tolak
                                            </button>
                                        </form>
                                    @elseif($appointment->status === 'confirmed')
                                        <form action="{{ route('professional.appointments.update', $appointment) }}" method="POST" class="flex-1 min-w-[120px]">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" 
                                                    class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-2 px-4 rounded-xl text-sm transition-all duration-300 hover:shadow-md flex items-center justify-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Selesai
                                            </button>
                                        </form>
                                        
                                    @elseif($appointment->status === 'completed')
                                        <a href="{{ route('professional.appointments.medical_record', $appointment) }}" 
                                           class="flex-1 min-w-[140px] bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-semibold py-2 px-4 rounded-xl text-sm transition-all duration-300 hover:shadow-md flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            Catatan Medis
                                        </a>
                                    @endif

                                    <!-- Referral Button -->
                                    @if($appointment->status == 'completed' || $appointment->status == 'confirmed')
                                        <a href="{{ route('professional.referrals.create', $appointment->id) }}"
                                           class="flex-1 min-w-[140px] bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white font-semibold py-2 px-4 rounded-xl text-sm transition-all duration-300 hover:shadow-md flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            Buat Rujukan
                                        </a>
                                    @endif

                                    <!-- Report Button -->
                                    <button type="button" 
                                            onclick="openReportModal('{{ route('appointments.report', $appointment) }}')" 
                                            class="flex-1 min-w-[100px] bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-semibold py-2 px-4 rounded-xl text-sm transition-all duration-300 hover:shadow-md flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        Lapor
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-16 text-center">
                            <div class="mx-auto w-20 h-20 mb-6 text-gray-300">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-700 mb-2">Belum ada janji temu</h4>
                            <p class="text-gray-500">Tidak ada janji temu yang ditemukan dengan kriteria pencarian Anda.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($appointments->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $appointments->links('vendor.pagination.simple-tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Report Modal -->
    <div id="reportModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity" aria-hidden="true" onclick="closeReportModal()"></div>
            
            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg transform transition-all">
                <div class="p-6">
                    <!-- Modal Header -->
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="p-3 rounded-xl bg-gradient-to-r from-red-100 to-pink-100">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Laporkan Client</h3>
                            <p class="text-gray-600 text-sm mt-1">Laporan bersifat rahasia dan akan ditinjau admin</p>
                        </div>
                    </div>

                    <!-- Modal Form -->
                    <form id="reportForm" action="" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Pelaporan</label>
                                <select name="reason" 
                                        class="w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-xl shadow-sm px-4 py-3 border-2" 
                                        required>
                                    <option value="">-- Pilih Alasan --</option>
                                    <option value="Perilaku Kasar / Tidak Sopan">Perilaku Kasar / Tidak Sopan</option>
                                    <option value="Pelecehan / Kekerasan Verbal">Pelecehan / Kekerasan Verbal</option>
                                    <option value="Tidak Hadir (No Show)">Tidak Hadir (No Show)</option>
                                    <option value="Penipuan">Penipuan</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Detail</label>
                                <textarea name="description" 
                                          rows="4" 
                                          class="w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-xl shadow-sm px-4 py-3 border-2" 
                                          placeholder="Jelaskan kronologi kejadian dengan jelas..." 
                                          required></textarea>
                            </div>
                        </div>

                        <!-- Modal Actions -->
                        <div class="flex gap-3 mt-8">
                            <button type="button" 
                                    onclick="closeReportModal()" 
                                    class="flex-1 border-2 border-gray-300 text-gray-700 font-semibold py-3 px-6 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                                Batal
                            </button>
                            <button type="submit" 
                                    class="flex-1 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold py-3 px-6 rounded-xl shadow-md transition-all duration-300 hover:shadow-lg">
                                Kirim Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openReportModal(url) { 
            document.getElementById('reportForm').action = url;
            document.getElementById('reportModal').classList.remove('hidden'); 
            document.body.style.overflow = 'hidden';
        }
        
        function closeReportModal() { 
            document.getElementById('reportModal').classList.add('hidden'); 
            document.body.style.overflow = 'auto';
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeReportModal();
            }
        });
    </script>
</x-app-layout>