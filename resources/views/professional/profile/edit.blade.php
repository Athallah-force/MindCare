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
                <div class="p-8 border-b border-gray-100">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 rounded-xl" style="background: linear-gradient(135deg, #a7e9af 0%, #8ab4f8 100%);">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Profil Profesional</h1>
                            <p class="text-gray-600 mt-1">Lengkapi data profil Anda untuk meningkatkan kredibilitas</p>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('professional.profile.update') }}" enctype="multipart/form-data" class="p-8">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-8">
                        <!-- Profile Photo -->
                        <div>
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-blue-50 mr-3">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <label class="block text-lg font-semibold text-gray-900 mb-1">Foto Profil</label>
                                    <p class="text-sm text-gray-500">Format: JPG, PNG. Maksimal 2MB. Anda dapat mengedit ukuran bingkai foto.</p>
                                </div>
                            </div>

                            <!-- Photo Upload and Edit Section -->
                            <div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 hover:border-blue-400 transition-colors duration-200">
                                <!-- Hidden file input -->
                                <input id="profile_photo" type="file" name="profile_photo" class="hidden" accept=".jpg,.jpeg,.png" onchange="handleFileSelect(event)" />

                                <!-- Current Photo Display -->
                                <div id="current-photo-section" class="{{ $profile && $profile->profile_photo ? '' : 'hidden' }} mb-4">
                                    <div class="text-center">
                                        <img id="current-photo" src="{{ $profile && $profile->profile_photo ? asset('storage/' . $profile->profile_photo) : '#' }}" alt="Current Photo" class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-md mx-auto mb-4">
                                        <div class="flex justify-center space-x-3">
                                            <label for="profile_photo" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg cursor-pointer hover:bg-blue-700 transition duration-150">
                                                Ganti Foto
                                            </label>
                                            <button type="button" onclick="openCropModal()" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition duration-150">
                                                Edit Bingkai
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Upload Placeholder -->
                                <div id="upload-placeholder" class="{{ $profile && $profile->profile_photo ? 'hidden' : '' }} text-center">
                                    <label for="profile_photo" class="cursor-pointer">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-sm text-gray-600">Klik untuk mengupload foto profil</p>
                                    </label>
                                </div>
                            </div>

                            @error('profile_photo')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Crop Modal -->
<div
    id="crop-modal"
    class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden z-50"
>
    <!-- Modal Box -->
    <div class="w-11/12 max-w-4xl h-[85vh] bg-white rounded-xl shadow-lg flex flex-col">
        
        <!-- HEADER (dipersingkat) -->
        <div class="px-6 py-3 border-b flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">
                Edit Bingkai Foto
            </h3>
            <button
                type="button"
                onclick="closeCropModal()"
                class="text-gray-400 hover:text-gray-600"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- CONTENT (AREA CROP - DIPERBESAR) -->
        <div class="flex-1 p-2 flex flex-col justify-center items-center">
            <div
                id="crop-container"
                class="w-full h-full border border-gray-300 rounded-lg bg-gray-100 overflow-hidden flex items-center justify-center"
            >
                <img
                    id="crop-image"
                    src="#"
                    alt="Crop Image"
                    class="w-full h-full object-contain"
                >
            </div>
        </div>

        <!-- FOOTER (tetap sama) -->
        <div class="px-6 py-4 border-t flex items-center justify-between">
            <p class="text-sm text-gray-600">
                Geser dan ubah ukuran untuk menyesuaikan bingkai foto
            </p>

            <div class="flex gap-3">
                <button
                    type="button"
                    onclick="closeCropModal()"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition"
                >
                    Batal
                </button>

                <button
                    type="button"
                    onclick="applyCrop()"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                >
                    Terapkan
                </button>
            </div>
        </div>

    </div>
</div>

                        <!-- Personal Information -->
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">Informasi Pribadi</h3>
                            
                            <div class="space-y-6">
                                <!-- Full Name -->
                                <div>
                                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap (dengan Gelar)</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        </div>
                                        <input id="name" 
                                               name="name" 
                                               type="text" 
                                               value="{{ old('name', $user->name) }}"
                                               class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5"
                                               required
                                               placeholder="Contoh: Dr. John Doe, M.Psi" />
                                    </div>
                                    @error('name')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Gender -->
                                <div>
                                    <label for="gender" class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kelamin</label>
                                    <select id="gender" 
                                            name="gender"
                                            class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm px-4 py-3.5">
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="male" {{ old('gender', $profile?->gender ?? '') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="female" {{ old('gender', $profile?->gender ?? '') == 'female' ? 'selected' : '' }}>Perempuan</option>
                                        <option value="other" {{ old('gender', $profile?->gender ?? '') == 'other' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('gender')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Professional Credentials -->
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">Kredensial Profesional</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- STR Number -->
                                <div>
                                    <label for="no_str" class="block text-sm font-semibold text-gray-700 mb-2">Nomor STR</label>
                                    <input id="no_str" 
                                           name="no_str" 
                                           type="text"
                                           value="{{ old('no_str', $profile?->no_str ?? '') }}"
                                           class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm px-4 py-3.5"
                                           required
                                           placeholder="Masukkan nomor STR" />
                                    @error('no_str')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- SIPP Number -->
                                <div>
                                    <label for="no_sipp" class="block text-sm font-semibold text-gray-700 mb-2">Nomor SIPP</label>
                                    <input id="no_sipp" 
                                           name="no_sipp" 
                                           type="text"
                                           value="{{ old('no_sipp', $profile?->no_sipp ?? '') }}"
                                           class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm px-4 py-3.5"
                                           required
                                           placeholder="Masukkan nomor SIPP" />
                                    @error('no_sipp')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Documents Upload -->
                            <div class="space-y-6 mt-6">
                                <!-- STR Document -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">Dokumen STR</label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-2xl p-4 hover:border-blue-400 transition-colors duration-200">
                                        <input id="dokumen_str" 
                                               type="file" 
                                               name="dokumen_str" 
                                               class="hidden"
                                               accept=".pdf,.jpg,.jpeg,.png" />
                                        <label for="dokumen_str" class="cursor-pointer flex items-center justify-between">
                                            <div class="flex items-center space-x-3">
                                                <div class="p-2 rounded-lg bg-blue-50">
                                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="text-sm text-gray-900 font-medium">Upload dokumen STR</p>
                                                    <p class="text-xs text-gray-500">Format: PDF, JPG, PNG (Maks. 5MB)</p>
                                                </div>
                                            </div>
                                            <span class="text-sm text-blue-600 font-medium">Pilih File</span>
                                        </label>
                                    </div>
                                    @if(isset($profile) && $profile->dokumen_str)
                                        <div class="mt-2 flex items-center p-2 bg-green-50 border border-green-200 rounded-lg text-green-700 animate-fade-in-up">
                                            <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-sm font-medium">Dokumen STR sudah terunggah</span>
                                        </div>
                                    @endif
                                    @error('dokumen_str')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                    @if($profile && $profile->dokumen_str)
                                        <div class="mt-3">
                                            <a href="{{ route('professional.document.show', ['id' => $profile->id, 'type' => 'str']) }}" 
                                               target="_blank"
                                               class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 font-medium">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                </svg>
                                                Lihat dokumen saat ini
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                <!-- SIPP Document -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">Dokumen SIPP</label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-2xl p-4 hover:border-blue-400 transition-colors duration-200">
                                        <input id="dokumen_sipp" 
                                               type="file" 
                                               name="dokumen_sipp" 
                                               class="hidden"
                                               accept=".pdf,.jpg,.jpeg,.png" />
                                        <label for="dokumen_sipp" class="cursor-pointer flex items-center justify-between">
                                            <div class="flex items-center space-x-3">
                                                <div class="p-2 rounded-lg bg-green-50">
                                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="text-sm text-gray-900 font-medium">Upload dokumen SIPP</p>
                                                    <p class="text-xs text-gray-500">Format: PDF, JPG, PNG (Maks. 5MB)</p>
                                                </div>
                                            </div>
                                            <span class="text-sm text-green-600 font-medium">Pilih File</span>
                                        </label>
                                    </div>
                                    @if(isset($profile) && $profile->dokumen_sipp)
                                        <div class="mt-2 flex items-center p-2 bg-green-50 border border-green-200 rounded-lg text-green-700 animate-fade-in-up">
                                            <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-sm font-medium">Dokumen SIPP sudah terunggah</span>
                                        </div>
                                    @endif
                                    @error('dokumen_sipp')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                    @if($profile && $profile->dokumen_sipp)
                                        <div class="mt-3">
                                            <a href="{{ route('professional.document.show', ['id' => $profile->id, 'type' => 'sipp']) }}" 
                                               target="_blank"
                                               class="inline-flex items-center text-sm text-green-600 hover:text-green-800 font-medium">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                </svg>
                                                Lihat dokumen saat ini
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Location & Pricing -->
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">Lokasi & Harga</h3>
                            
                            <div class="space-y-6">
                                <!-- Province & City -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="provinsi" class="block text-sm font-semibold text-gray-700 mb-2">Provinsi</label>
                                        <select id="provinsi" 
                                                name="provinsi"
                                                class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm px-4 py-3.5">
                                            <option value="">-- Pilih Provinsi --</option>
                                            @foreach($provinces as $province)
                                                <option value="{{ $province->name }}" 
                                                        data-id="{{ $province->id }}"
                                                        {{ old('provinsi', $user->professionalProfile?->provinsi ?? '') == $province->name ? 'selected' : '' }}>
                                                    {{ $province->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('provinsi')
                                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="kota" class="block text-sm font-semibold text-gray-700 mb-2">Kota/Kabupaten</label>
                                        <select id="kota" 
                                                name="kota"
                                                class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm px-4 py-3.5">
                                            <option value="">-- Pilih Provinsi Terlebih Dahulu --</option>
                                            @if($user->professionalProfile?->kota)
                                                <option value="{{ $user->professionalProfile->kota }}" selected>{{ $user->professionalProfile->kota }}</option>
                                            @endif
                                        </select>
                                        @error('kota')
                                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Practice Location -->
                                <div>
                                    <label for="tempat_praktek" class="block text-sm font-semibold text-gray-700 mb-2">Tempat Praktek (Opsional)</label>
                                    <input type="text" 
                                           name="tempat_praktek" 
                                           id="tempat_praktek" 
                                           value="{{ old('tempat_praktek', $profile->tempat_praktek ?? '') }}"
                                           class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm px-4 py-3.5"
                                           placeholder="Contoh: RS Harapan Bunda / Klinik Pribadi" />
                                    @error('tempat_praktek')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Session Price -->
                                <div>
                                    <label for="harga_sesi" class="block text-sm font-semibold text-gray-700 mb-2">Harga Per Sesi (Rp)</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 font-medium">Rp</span>
                                        </div>
                                        <input id="harga_sesi" 
                                               name="harga_sesi" 
                                               type="number"
                                               value="{{ old('harga_sesi', $profile?->harga_sesi ?? 0) }}"
                                               class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-12 pr-4 py-3.5"
                                               required />
                                    </div>
                                    @error('harga_sesi')
                                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Specializations -->
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">Spesialisasi</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($specializations as $specialization)
                                    <label class="flex items-center p-3 rounded-xl border border-gray-200 hover:border-blue-300 hover:bg-blue-50 transition-colors duration-200 cursor-pointer">
                                        <input type="checkbox" 
                                               name="specializations[]" 
                                               value="{{ $specialization->id }}" 
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                               {{ in_array($specialization->id, old('specializations', $profile?->specializations->pluck('id')->toArray() ?? [])) ? 'checked' : '' }}>
                                        <span class="ml-3 text-sm text-gray-700">{{ $specialization->nama_spesialisasi }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('specializations')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Biography -->
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">Biografi Singkat</h3>
                            
                            <div>
                                <textarea id="bio" 
                                          name="bio" 
                                          rows="5"
                                          class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm px-4 py-3.5 resize-none"
                                          placeholder="Ceritakan tentang latar belakang pendidikan, pengalaman, dan pendekatan terapi Anda...">{{ old('bio', $profile?->bio ?? '') }}</textarea>
                                @error('bio')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Account Status -->
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-2">Status Akun</h3>
                                    <p class="text-sm text-gray-600">Atur ketersediaan Anda untuk menerima klien baru</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input id="is_active" 
                                           type="checkbox" 
                                           name="is_active" 
                                           value="1"
                                           class="sr-only peer"
                                           {{ old('is_active', $profile?->is_active ?? false) ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            <p class="text-sm text-gray-500 mt-3">
                                <span class="font-medium">Akun Aktif</span> - Profil Anda akan tampil di pencarian klien dan dapat menerima permintaan konsultasi baru.
                            </p>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex flex-col sm:flex-row gap-3 justify-end pt-6 border-t border-gray-100">
                            <button type="submit" 
                                    class="px-8 py-3.5 text-white font-semibold rounded-xl shadow-md transition-all duration-300 hover:shadow-lg hover:scale-[1.02] transform"
                                    style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        cropper-canvas {
            width: 100%;
            height: 100%;
        }
    </style>

    <script>
        let cropper = null;
        let selectedFile = null;

        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('crop-modal');
            const cropImage = document.getElementById('crop-image');
            const currentPhoto = document.getElementById('current-photo');
            const fileInput = document.getElementById('profile_photo');

            const provinsiSelect = document.getElementById('provinsi');
            const kotaSelect = document.getElementById('kota');
            const currentKota = @json(old('kota', $user->professionalProfile?->kota ?? ''));

            function loadCities(provinceId, selectedCity = null) {
                kotaSelect.innerHTML = '<option value="">Memuat...</option>';
                kotaSelect.disabled = true;

                fetch(`{{ url('/regions/cities') }}/${provinceId}`)
                    .then(response => response.json())
                    .then(data => {
                        kotaSelect.innerHTML = '<option value="">-- Pilih Kota/Kabupaten --</option>';
                        data.forEach(city => {
                            const isSelected = selectedCity === city.name ? 'selected' : '';
                            kotaSelect.innerHTML += `<option value="${city.name}" ${isSelected}>${city.name}</option>`;
                        });
                        kotaSelect.disabled = false;
                    })
                    .catch(error => {
                        kotaSelect.innerHTML = '<option value="">Error memuat data</option>';
                        console.error('Error loading cities:', error);
                    });
            }

            provinsiSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const provinceId = selectedOption.getAttribute('data-id');

                if (provinceId) {
                    loadCities(provinceId);
                } else {
                    kotaSelect.innerHTML = '<option value="">-- Pilih Provinsi Terlebih Dahulu --</option>';
                    kotaSelect.disabled = true;
                }
            });

            // Load cities on page load if province is selected
            const initialProvinceOption = provinsiSelect.options[provinsiSelect.selectedIndex];
            if (initialProvinceOption && initialProvinceOption.value) {
                const initialProvinceId = initialProvinceOption.getAttribute('data-id');
                if (initialProvinceId) {
                    loadCities(initialProvinceId, currentKota);
                }
            }

            // --- Cropper Logic ---

            // Setup event listeners for the cropper image element
            cropImage.addEventListener('load', () => {
                if (cropper) {
                    cropper.destroy();
                }
                if (typeof Cropper !== 'function') {
                    console.error("Cropper library not loaded");
                    alert("Editor gambar tidak tersedia. Silakan refresh halaman.");
                    closeCropModal();
                    return;
                }
                try {
                    cropper = new Cropper(cropImage, {
                        aspectRatio: 1,
                        viewMode: 1,
                        dragMode: 'move',
                        responsive: true,
                        restore: false,
                        checkCrossOrigin: false,
                        checkOrientation: false,
                        modal: true,
                        guides: true,
                        center: true,
                        highlight: false,
                        background: false,
                        autoCrop: true,
                        autoCropArea: 0.9,
                        cropBoxMovable: true,
                        cropBoxResizable: true,
                        toggleDragModeOnDblclick: false,
                    });
                } catch (e) {
                    console.error("Cropper initialization failed:", e);
                    alert("Gagal menginisialisasi editor gambar.");
                    closeCropModal();
                }
            });

            cropImage.addEventListener('error', function() {
                // Abaikan error jika src adalah placeholder '#' atau kosong
                if (this.getAttribute('src') === '#' || !this.getAttribute('src')) {
                    return;
                }
                alert('Gagal memuat gambar untuk diedit.');
                closeCropModal();
            });

            // Define functions and attach them to the window object to be accessible from HTML onclick
            window.handleFileSelect = function(event) {
                const file = event.target.files[0];
                if (file) {
                    selectedFile = file;
                    openCropModal();
                }
            }

            window.openCropModal = function() {
                if (selectedFile) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        cropImage.src = e.target.result;
                    };
                    reader.readAsDataURL(selectedFile);
                    modal.classList.remove('hidden');
                } else if (currentPhoto.src && !currentPhoto.src.includes('#')) {
                    cropImage.crossOrigin = "anonymous";
                    if (currentPhoto.src.startsWith('data:')) {
                        cropImage.src = currentPhoto.src;
                    } else {
                        cropImage.src = currentPhoto.src + '?t=' + new Date().getTime();
                    }
                    modal.classList.remove('hidden');
                } else {
                    alert('Tidak ada foto untuk diedit. Silakan upload foto baru.');
                }
            }

            window.closeCropModal = function() {
                modal.classList.add('hidden');
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                // If the user cancels while a new file was selected, clear the file input
                if (selectedFile) {
                    fileInput.value = '';
                    selectedFile = null;
                }
            }

            window.applyCrop = async function() {
                if (!cropper) {
                    alert('Editor gambar tidak siap. Silakan coba lagi.');
                    return;
                }

                let canvas;
                if (typeof cropper.getCroppedCanvas === 'function') {
                    canvas = cropper.getCroppedCanvas({
                        width: 400,
                        height: 400,
                        imageSmoothingEnabled: true,
                        imageSmoothingQuality: 'high',
                    });
                } else if (typeof cropper.getCropperSelection === 'function') {
                    const selection = cropper.getCropperSelection();
                    if (selection) canvas = await selection.$toCanvas({ width: 400, height: 400 });
                }

                if (!canvas) {
                    alert('Gagal mendapatkan gambar yang dipotong.');
                    return;
                }

                const fileType = selectedFile ? selectedFile.type : 'image/jpeg';

                canvas.toBlob(function(blob) {
                    if (!blob) {
                        alert('Gagal memproses gambar.');
                        return;
                    }

                    const croppedFile = new File([blob], selectedFile ? selectedFile.name : 'profile_photo.jpg', {
                        type: fileType,
                        lastModified: Date.now()
                    });

                    const dt = new DataTransfer();
                    dt.items.add(croppedFile);
                    fileInput.files = dt.files;

                    currentPhoto.src = canvas.toDataURL(fileType);

                    // Ensure the photo section is visible after applying a new photo
                    document.getElementById('current-photo-section').classList.remove('hidden');
                    document.getElementById('upload-placeholder').classList.add('hidden');

                    // Reset selectedFile to null BEFORE calling closeCropModal to prevent input clearing
                    selectedFile = null;

                    closeCropModal();
                }, fileType, 0.9);
            }
        });
    </script>
</x-app-layout>