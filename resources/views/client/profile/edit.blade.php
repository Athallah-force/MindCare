<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100/50 py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Profile Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Card Header -->
                <div class="px-8 pt-8 pb-6 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-800">Biodata Diri</h1>
                            <p class="text-gray-500 text-sm mt-1">Lengkapi informasi profil Anda untuk pengalaman yang lebih personal</p>
                        </div>
                    </div>
                </div>

                <!-- Card Content -->
                <div class="p-8">
                    <!-- Success Message -->
                    @if (session('status'))
                        <div class="mb-6 bg-gradient-to-r from-emerald-50 to-green-50 border border-emerald-200 rounded-xl p-4 animate-fade-in">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-emerald-700 font-medium">{{ session('status') }}</span>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('client.profile.update') }}" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <!-- Nama Lengkap -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <label for="nama_lengkap" class="block text-sm font-medium text-gray-700">
                                    Nama Lengkap
                                </label>
                                <span class="text-xs text-gray-500">Wajib</span>
                            </div>
                            <input
                                id="nama_lengkap"
                                name="nama_lengkap"
                                type="text"
                                value="{{ old('nama_lengkap', $profile?->nama_lengkap ?? $user->name) }}"
                                required
                                autofocus
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 placeholder:text-gray-400"
                                placeholder="Masukkan nama lengkap Anda"
                            />
                            @if ($errors->has('nama_lengkap'))
                                <p class="text-sm text-red-500 flex items-center gap-1">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $errors->first('nama_lengkap') }}
                                </p>
                            @endif
                        </div>

                        <!-- Grid: Tanggal Lahir & Gender -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Tanggal Lahir -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <label for="tgl_lahir" class="block text-sm font-medium text-gray-700">
                                        Tanggal Lahir
                                    </label>
                                    <span class="text-xs text-gray-500">Opsional</span>
                                </div>
                                <div class="relative">
                                    <input
                                        id="tgl_lahir"
                                        name="tgl_lahir"
                                        type="date"
                                        value="{{ old('tgl_lahir', optional($profile?->tgl_lahir)->format('Y-m-d')) }}"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 appearance-none"
                                    />
                                    <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                @if ($errors->has('tgl_lahir'))
                                    <p class="text-sm text-red-500 flex items-center gap-1">
                                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $errors->first('tgl_lahir') }}
                                    </p>
                                @endif
                            </div>

                            <!-- Gender -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <label for="gender" class="block text-sm font-medium text-gray-700">
                                        Jenis Kelamin
                                    </label>
                                    <span class="text-xs text-gray-500">Opsional</span>
                                </div>
                                <div class="relative">
                                    <select
                                        id="gender"
                                        name="gender"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 appearance-none cursor-pointer"
                                    >
                                        <option value="">Pilih jenis kelamin</option>
                                        <option value="male" {{ old('gender', $profile?->gender ?? '') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="female" {{ old('gender', $profile?->gender ?? '') == 'female' ? 'selected' : '' }}>Perempuan</option>
                                        <option value="other" {{ old('gender', $profile?->gender ?? '') == 'other' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                @if ($errors->has('gender'))
                                    <p class="text-sm text-red-500 flex items-center gap-1">
                                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $errors->first('gender') }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Grid: Provinsi & Kota -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Provinsi -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <label for="provinsi" class="block text-sm font-medium text-gray-700">
                                        Provinsi
                                    </label>
                                    <span class="text-xs text-gray-500">Opsional</span>
                                </div>
                                <div class="relative">
                                    <select
                                        id="provinsi"
                                        name="provinsi"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 appearance-none cursor-pointer"
                                    >
                                        <option value="">Pilih provinsi</option>
                                        @foreach($provinces as $province)
                                            <option value="{{ $province->name }}" data-id="{{ $province->id }}" {{ old('provinsi', $profile?->provinsi ?? '') == $province->name ? 'selected' : '' }}>
                                                {{ $province->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                @if ($errors->has('provinsi'))
                                    <p class="text-sm text-red-500 flex items-center gap-1">
                                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $errors->first('provinsi') }}
                                    </p>
                                @endif
                            </div>

                            <!-- Kota/Kabupaten -->
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <label for="kota" class="block text-sm font-medium text-gray-700">
                                        Kota/Kabupaten
                                    </label>
                                    <span class="text-xs text-gray-500">Opsional</span>
                                </div>
                                <div class="relative">
                                    <select
                                        id="kota"
                                        name="kota"
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 appearance-none cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                        disabled
                                    >
                                        <option value="">Pilih provinsi terlebih dahulu</option>
                                        @if($profile?->kota)
                                            <option value="{{ $profile->kota }}" selected>{{ $profile->kota }}</option>
                                        @endif
                                    </select>
                                    <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                @if ($errors->has('kota'))
                                    <p class="text-sm text-red-500 flex items-center gap-1">
                                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $errors->first('kota') }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Nomor HP -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <label for="no_hp" class="block text-sm font-medium text-gray-700">
                                    Nomor HP
                                </label>
                                <span class="text-xs text-gray-500">Opsional</span>
                            </div>
                            <div class="relative">
                                <input
                                    id="no_hp"
                                    name="no_hp"
                                    type="text"
                                    value="{{ old('no_hp', $profile?->no_hp ?? '') }}"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl form-input-focus outline-none transition-colors duration-200 placeholder:text-gray-400"
                                    placeholder="08xxxxxxxxxx"
                                />
                                <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            @if ($errors->has('no_hp'))
                                <p class="text-sm text-red-500 flex items-center gap-1">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $errors->first('no_hp') }}
                                </p>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-gray-100">
                            <a 
                                href="{{ url()->previous() }}" 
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
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Simpan Perubahan
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Help Text -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    Informasi Anda dilindungi dengan kebijakan privasi kami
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
            const provinsiSelect = document.getElementById('provinsi');
            const kotaSelect = document.getElementById('kota');
            const currentKota = "{{ old('kota', $profile?->kota ?? '') }}";

            function loadCities(provinceId, selectedCity = null) {
                kotaSelect.innerHTML = '<option value="">Memuat...</option>';
                kotaSelect.disabled = true;

                fetch(`{{ url('/regions/cities') }}/${provinceId}`)
                    .then(response => response.json())
                    .then(data => {
                        kotaSelect.innerHTML = '<option value="">Pilih kota/kabupaten</option>';
                        data.forEach(city => {
                            const isSelected = selectedCity === city.name ? 'selected' : '';
                            kotaSelect.innerHTML += `<option value="${city.name}" ${isSelected}>${city.name}</option>`;
                        });
                        kotaSelect.disabled = false;
                    })
                    .catch(error => {
                        console.error('Error loading cities:', error);
                        kotaSelect.innerHTML = '<option value="">Gagal memuat data</option>';
                        kotaSelect.disabled = true;
                    });
            }

            provinsiSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const provinceId = selectedOption.getAttribute('data-id');
                
                if (provinceId) {
                    loadCities(provinceId);
                } else {
                    kotaSelect.innerHTML = '<option value="">Pilih provinsi terlebih dahulu</option>';
                    kotaSelect.disabled = true;
                }
            });

            // Load cities on page load if province is selected
            const initialProvinceOption = provinsiSelect.options[provinsiSelect.selectedIndex];
            if (initialProvinceOption && initialProvinceOption.value && initialProvinceOption.getAttribute('data-id')) {
                const initialProvinceId = initialProvinceOption.getAttribute('data-id');
                loadCities(initialProvinceId, currentKota);
            }

            // Format phone number input
            const phoneInput = document.getElementById('no_hp');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.startsWith('0')) {
                        value = value.substring(0, 12); // Limit to 12 digits
                    } else {
                        value = value.substring(0, 13); // Limit to 13 digits for country code
                    }
                    e.target.value = value;
                });
            }

            // Set max date for birth date (today)
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tgl_lahir').max = today;
        });
    </script>
</x-app-layout>