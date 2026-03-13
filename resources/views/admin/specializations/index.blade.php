<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Kelola Spesialisasi</h2>
                <p class="text-sm text-gray-600 mt-1">Kelola bidang spesialisasi untuk profesional di platform</p>
            </div>
            <a href="{{ route('admin.specializations.create') }}" 
               class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg 
                      focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 
                      transition duration-150 ease-in-out inline-flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Spesialisasi
            </a>
        </div>
    </x-slot>

    @php
        $totalSpecializations = \App\Models\Specialization::count();
        $mostUsedSpecialization = \App\Models\Specialization::withCount('professionals')
            ->orderBy('professionals_count', 'desc')
            ->value('nama_spesialisasi');
        $totalProfessionalsWithSpecializations = \App\Models\ProfessionalProfile::has('specializations')->count();
        $specializations = \App\Models\Specialization::withCount('professionals')->latest()->paginate(10);
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Flash Messages -->
            @if (session('status'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <p class="text-green-700 font-medium">{{ session('status') }}</p>
                    </div>
                </div>
            @endif

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Spesialisasi</p>
                            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $totalSpecializations ?? $specializations->count() }}</p>
                        </div>
                        <div class="p-3 bg-indigo-50 rounded-lg">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Paling Banyak Digunakan</p>
                            <p class="text-xl font-bold text-gray-900 mt-2 truncate">{{ $mostUsedSpecialization ?? '-' }}</p>
                        </div>
                        <div class="p-3 bg-blue-50 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Profesional</p>
                            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $totalProfessionalsWithSpecializations ?? 0 }}</p>
                        </div>
                        <div class="p-3 bg-purple-50 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Specializations Table -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <!-- Table Header -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900">Daftar Spesialisasi</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $specializations->count() }} spesialisasi ditemukan</p>
                        </div>
                        <!-- Search can be added here -->
                    </div>
                </div>

                <!-- Table Content -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Spesialisasi
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Profesional
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Dibuat
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($specializations as $specialization)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <!-- Specialization Name -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-semibold mr-3">
                                                {{ substr($specialization->nama_spesialisasi, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $specialization->nama_spesialisasi }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Professional Count -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <span class="text-sm font-bold text-gray-900 mr-2">
                                                {{ $specialization->professionals_count ?? 0 }}
                                            </span>
                                            <span class="text-sm text-gray-500">profesional</span>
                                        </div>
                                        @if(($specialization->professionals_count ?? 0) > 0)
                                            <div class="mt-1">
                                                <div class="flex -space-x-2 overflow-hidden">
                                                    @foreach($specialization->professionals->take(3) as $professional)
                                                        <div class="inline-block h-6 w-6 rounded-full bg-blue-100 border-2 border-white flex items-center justify-center text-blue-600 text-xs font-semibold" 
                                                             title="{{ $professional->name }}">
                                                            {{ substr($professional->name, 0, 1) }}
                                                        </div>
                                                    @endforeach
                                                    @if(($specialization->professionals_count ?? 0) > 3)
                                                        <div class="inline-block h-6 w-6 rounded-full bg-gray-100 border-2 border-white flex items-center justify-center text-gray-600 text-xs font-semibold">
                                                            +{{ ($specialization->professionals_count ?? 0) - 3 }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Created Date -->
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-500">
                                            {{ $specialization->created_at ? $specialization->created_at->format('d M Y') : '-' }}
                                        </div>
                                        <div class="text-xs text-gray-400">
                                            {{ $specialization->created_at ? $specialization->created_at->diffForHumans() : '-' }}
                                        </div>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end items-center space-x-3">
                                            <a href="{{ route('admin.specializations.edit', $specialization) }}" 
                                               class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 rounded-lg transition duration-150">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                Edit
                                            </a>
                                            
                                            <form action="{{ route('admin.specializations.destroy', $specialization) }}" 
                                                  method="POST" 
                                                  onsubmit="return confirmDeleteSpecialization(this, {{ $specialization->professionals_count ?? 0 }}, '{{ $specialization->nama_spesialisasi }}')"
                                                  class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition duration-150">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                            </svg>
                                            <p class="text-gray-500 mb-2">Belum ada spesialisasi</p>
                                            <a href="{{ route('admin.specializations.create') }}" 
                                               class="text-indigo-600 hover:text-indigo-800 font-medium">
                                                Tambah spesialisasi pertama
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($specializations->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $specializations->links() }}
                    </div>
                @endif
            </div>

            <!-- Guidance -->
            <div class="mt-6 bg-indigo-50 border border-indigo-200 rounded-lg p-6">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-indigo-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h4 class="text-sm font-semibold text-indigo-900 mb-2">Panduan Pengelolaan Spesialisasi</h4>
                        <ul class="text-sm text-indigo-700 space-y-2">
                            <li class="flex items-start">
                                <svg class="w-4 h-4 text-indigo-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Spesialisasi membantu pengguna menemukan profesional dengan keahlian spesifik</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-4 h-4 text-indigo-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Periksa jumlah profesional sebelum menghapus spesialisasi</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-4 h-4 text-indigo-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Gunakan nama yang jelas dan mudah dipahami oleh semua pengguna</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDeleteSpecialization(form, professionalCount, specializationName) {
            if (professionalCount > 0) {
                return confirm(
                    `Spesialisasi "${specializationName}" sedang digunakan oleh ${professionalCount} profesional.\n\n` +
                    'Menghapus spesialisasi ini akan berdampak pada profil profesional terkait.\n\n' +
                    'Apakah Anda yakin ingin melanjutkan?'
                );
            }
            return confirm(`Apakah Anda yakin ingin menghapus spesialisasi "${specializationName}"?`);
        }
    </script>
</x-app-layout>