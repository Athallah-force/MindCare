<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Verifikasi Profesional</h2>
                <p class="text-sm text-gray-600 mt-1">Kelola permintaan verifikasi profesional MindCare</p>
            </div>
        </div>
    </x-slot>

    @php
        $totalProfessionals = \App\Models\User::where('role', 'profesional')->count();
        $pendingVerifications = \App\Models\ProfessionalProfile::where('is_verified', false)->count();
        $verifiedProfessionals = \App\Models\ProfessionalProfile::where('is_verified', true)->count();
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

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex">
                        <svg class="w-5 h-5 text-red-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                        <div>
                            <p class="text-red-700 font-medium mb-2">Terdapat kesalahan:</p>
                            <ul class="text-red-600 text-sm list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Profesional</p>
                            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $totalProfessionals ?? 0 }}</p>
                        </div>
                        <div class="p-3 bg-blue-50 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Menunggu Verifikasi</p>
                            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $pendingVerifications ?? 0 }}</p>
                        </div>
                        <div class="p-3 bg-yellow-50 rounded-lg">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Terverifikasi</p>
                            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $verifiedProfessionals ?? 0 }}</p>
                        </div>
                        <div class="p-3 bg-green-50 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Professionals Table -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Daftar Profesional</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama / Email
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Data Profesi
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Dokumen
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($professionals as $pro)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <!-- Name & Email -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="flex items-center">
                                            <div class="flex items-start gap-4 flex-1">
                                @if($pro->professionalProfile && $pro->professionalProfile->profile_photo)
                                    <img src="{{ asset('storage/' . $pro->professionalProfile->profile_photo) }}" alt="{{ $pro->name }}" class="w-12 h-12 rounded-full object-cover border border-gray-200 flex-shrink-0">
                                @else
                                    <div class="w-12 h-12 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-full flex items-center justify-center text-white font-semibold text-lg flex-shrink-0">
                                        {{ substr($pro->name ?? 'U', 0, 1) }}
                                    </div>
                                @endif
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $pro->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $pro->email }}</div>
                                                <div class="text-xs text-gray-400 mt-1">
                                                    Bergabung {{ $pro->created_at->format('d M Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Professional Data -->
                                    <td class="px-6 py-4">
                                        @if($pro->professionalProfile)
                                            <div class="space-y-2">
                                                <div>
                                                    <span class="text-xs font-medium text-gray-500">STR:</span>
                                                    <span class="text-sm text-gray-900 ml-1">{{ $pro->professionalProfile->no_str }}</span>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-medium text-gray-500">SIPP:</span>
                                                    <span class="text-sm text-gray-900 ml-1">{{ $pro->professionalProfile->no_sipp }}</span>
                                                </div>
                                                <div class="flex flex-wrap gap-1 mt-2">
                                                    @foreach($pro->professionalProfile->specializations as $spec)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                            {{ $spec->nama_spesialisasi }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-sm text-red-500">Profil belum lengkap</span>
                                        @endif
                                    </td>

                                    <!-- Documents -->
                                    <td class="px-6 py-4">
                                        @if($pro->professionalProfile)
                                            <div class="space-y-2">
                                                @if($pro->professionalProfile->dokumen_str)
                                                    <a href="{{ route('professional.document.show', ['id' => $pro->professionalProfile->id, 'type' => 'str']) }}" 
                                                       target="_blank"
                                                       class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                                        </svg>
                                                        STR
                                                    </a>
                                                @endif
                                                @if($pro->professionalProfile->dokumen_sipp)
                                                    <a href="{{ route('professional.document.show', ['id' => $pro->professionalProfile->id, 'type' => 'sipp']) }}" 
                                                       target="_blank"
                                                       class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                                        </svg>
                                                        SIPP
                                                    </a>
                                                @endif
                                                @if(!$pro->professionalProfile->dokumen_str && !$pro->professionalProfile->dokumen_sipp)
                                                    <span class="text-sm text-gray-400">Tidak ada dokumen</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-sm text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4">
                                        @if($pro->professionalProfile && $pro->professionalProfile->is_verified)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Terverifikasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Menunggu
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-2">
                                            @if($pro->professionalProfile && !$pro->professionalProfile->is_verified)
                                                <form action="{{ route('admin.professionals.verify', $pro) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" 
                                                            onclick="return confirm('Verifikasi profesional ini?')"
                                                            class="px-3 py-1.5 text-xs font-medium text-white bg-green-600 hover:bg-green-700 rounded-lg transition duration-150">
                                                        Verifikasi
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            <form action="{{ route('admin.professionals.destroy', $pro) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        onclick="return confirm('Apakah Anda yakin ingin menolak dan menghapus data profesional ini?')"
                                                        class="px-3 py-1.5 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition duration-150">
                                                    {{ $pro->professionalProfile && $pro->professionalProfile->is_verified ? 'Hapus' : 'Tolak' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                            <p class="text-gray-500">Belum ada data profesional</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($professionals->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $professionals->links() }}
                    </div>
                @endif
            </div>

            <!-- Instructions -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h4 class="text-sm font-semibold text-blue-900 mb-2">Panduan Verifikasi</h4>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• Periksa dokumen STR dan SIPP dengan teliti sebelum verifikasi</li>
                            <li>• Pastikan nomor STR dan SIPP valid</li>
                            <li>• Verifikasi hanya untuk profesional yang memenuhi syarat</li>
                            <li>• Tolak permintaan jika dokumen tidak valid atau tidak lengkap</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>