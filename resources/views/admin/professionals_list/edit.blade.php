<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Edit Data Profesional</h2>
                <p class="text-sm text-gray-600 mt-1">Perbarui informasi untuk {{ $professional->name }}</p>
            </div>
            <a href="{{ route('admin.professionals_list.index') }}" 
               class="text-sm font-medium text-gray-700 hover:text-gray-900 transition duration-150">
                ← Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Flash Messages -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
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

            <!-- Form Edit Profesional -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                <form method="POST" action="{{ route('admin.professionals_list.update', $professional) }}" class="space-y-8" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <!-- Informasi Akun -->
                    <div class="border-b border-gray-200 pb-6">
                        <div class="flex items-center mb-6">
                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Informasi Akun</h3>
                        </div>

                        <!-- Profile Photo Upload -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Foto Profil</label>
                            <div class="flex items-center space-x-6">
                                <div class="shrink-0">
                                    <img id="preview_image" class="h-20 w-20 object-cover rounded-full border border-gray-200" 
                                        src="{{ $professional->professionalProfile && $professional->professionalProfile->profile_photo ? asset('storage/' . $professional->professionalProfile->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($professional->name) }}" 
                                        alt="Current profile photo" />
                                </div>
                                <label class="block">
                                    <span class="sr-only">Pilih foto profil</span>
                                    <input type="file" name="profile_photo" id="profile_photo" accept="image/*"
                                        class="block w-full text-sm text-slate-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-full file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-blue-50 file:text-blue-700
                                        hover:file:bg-blue-100 cursor-pointer"/>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Lengkap -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Lengkap
                                </label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $professional->name) }}"
                                       required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email
                                </label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $professional->email) }}"
                                       required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>
                        </div>
                    </div>

                    <!-- Detail Profesi -->
                    <div class="border-b border-gray-200 pb-6">
                        <div class="flex items-center mb-6">
                            <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Detail Profesi</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Nomor STR -->
                            <div>
                                <label for="no_str" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor STR
                                </label>
                                <input type="text" 
                                       id="no_str" 
                                       name="no_str" 
                                       value="{{ old('no_str', $professional->professionalProfile?->no_str ?? '') }}"
                                       required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>

                            <!-- Nomor SIPP -->
                            <div>
                                <label for="no_sipp" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nomor SIPP
                                </label>
                                <input type="text" 
                                       id="no_sipp" 
                                       name="no_sipp" 
                                       value="{{ old('no_sipp', $professional->professionalProfile?->no_sipp ?? '') }}"
                                       required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>

                            <!-- Harga Sesi -->
                            <div>
                                <label for="harga_sesi" class="block text-sm font-medium text-gray-700 mb-2">
                                    Harga Sesi (IDR)
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">Rp</span>
                                    </div>
                                    <input type="number" 
                                           id="harga_sesi" 
                                           name="harga_sesi" 
                                           value="{{ old('harga_sesi', $professional->professionalProfile?->harga_sesi ?? 0) }}"
                                           required
                                           min="0"
                                           class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Verifikasi Status -->
                    <div class="pb-6">
                        <div class="flex items-start p-4 border border-gray-200 rounded-lg">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3 flex-1">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <label for="is_verified" class="text-sm font-medium text-gray-900">
                                            Status Verifikasi Profesional
                                        </label>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Tentukan apakah profesional ini sudah diverifikasi dan dapat menerima sesi konsultasi.
                                        </p>
                                    </div>
                                    <div class="relative inline-block w-12 mr-2 align-middle select-none">
                                        <input type="checkbox" 
                                               id="is_verified" 
                                               name="is_verified" 
                                               value="1"
                                               {{ $professional->professionalProfile?->is_verified ? 'checked' : '' }}
                                               class="sr-only toggle-checkbox">
                                        <label for="is_verified" 
                                               class="block overflow-hidden h-6 rounded-full bg-gray-200 cursor-pointer toggle-label">
                                            <span class="toggle-dot absolute top-0.5 left-0.5 bg-white w-5 h-5 rounded-full transition-transform duration-300 ease-in-out"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.professionals_list.index') }}" 
                           class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                            Batal
                        </a>
                        <button type="submit" 
                                class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                            Update Data Profesional
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tindakan Administratif -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.072 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Tindakan Administratif</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Status Akun -->
                    <div class="border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-semibold text-gray-900">Status Akun</h4>
                            @if($professional->is_banned)
                                <span class="px-3 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                                    DIBLOKIR
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                    AKTIF
                                </span>
                            @endif
                        </div>
                        
                        @if($professional->is_banned)
                            <form action="{{ route('admin.users.unban', $professional) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="w-full py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150">
                                    Buka Blokir Akun
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.users.ban', $professional) }}" method="POST" 
                                  onsubmit="return confirm('Apakah Anda yakin ingin memblokir profesional ini?');">
                                @csrf
                                <button type="submit" 
                                        class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150">
                                    Blokir Akun
                                </button>
                            </form>
                        @endif
                        
                        <p class="mt-3 text-sm text-gray-500">
                            @if($professional->is_banned)
                                Akun saat ini diblokir dan tidak dapat mengakses platform.
                            @else
                                Blokir akun untuk membatasi akses profesional ke platform.
                            @endif
                        </p>
                    </div>

                    <!-- Kirim Peringatan -->
                    <div class="border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-semibold text-gray-900">Kirim Peringatan</h4>
                            <a href="{{ route('admin.users.warnings', $professional) }}" 
                               class="text-sm font-medium text-blue-600 hover:text-blue-800 transition duration-150">
                                Lihat Riwayat
                            </a>
                        </div>
                        
                        <form action="{{ route('admin.users.warn', $professional) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="warning_message" class="block text-sm font-medium text-gray-700 mb-2">
                                    Pesan Peringatan
                                </label>
                                <textarea id="warning_message" 
                                          name="message" 
                                          rows="3" 
                                          required
                                          placeholder="Tulis pesan peringatan atau teguran untuk profesional..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition duration-150"></textarea>
                            </div>
                            <button type="submit" 
                                    class="w-full py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition duration-150">
                                Kirim Peringatan
                            </button>
                        </form>
                        
                        <p class="mt-3 text-sm text-gray-500">
                            Peringatan akan dikirim ke email profesional dan tercatat dalam riwayat.
                        </p>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex items-start text-sm text-gray-500">
                        <svg class="w-4 h-4 text-gray-400 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <p>
                            Tindakan administratif ini dicatat dalam log sistem dan dapat mempengaruhi aktivitas profesional di platform.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Professional Info Summary -->
            <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h4 class="text-sm font-semibold text-gray-900 mb-4">Informasi Profesional</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Bergabung Sejak</p>
                        <p class="font-medium text-gray-900">{{ $professional->created_at->format('d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Total Sesi</p>
                        <p class="font-medium text-gray-900">{{ $professional->appointments_count ?? 0 }} sesi</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Rating</p>
                        <p class="font-medium text-gray-900">
                            {{ number_format($professional->reviews_received_avg_rating ?? 0, 1) }} ⭐
                            ({{ $professional->reviews_received_count ?? 0 }} ulasan)
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Crop Modal -->
    <div id="cropModal" class="fixed z-50 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Sesuaikan Foto</h3>
                        <div class="mt-4">
                            <div class="img-container w-full h-96 bg-gray-100 rounded-lg overflow-hidden">
                                <img id="imageToCrop" src="" alt="Picture" class="max-w-full">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" id="cropButton" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">Potong & Simpan</button>
                    <button type="button" id="cancelCrop" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Toggle Switch Styling */
        .toggle-checkbox:checked + .toggle-label {
            background-color: #10b981;
        }
        .toggle-checkbox:checked + .toggle-label .toggle-dot {
            transform: translateX(calc(100% - 0.125rem));
            background-color: white;
        }
    </style>

    <script>
        let cropper;
        const image = document.getElementById('imageToCrop');
        const input = document.getElementById('profile_photo');
        const modal = document.getElementById('cropModal');
        const preview = document.getElementById('preview_image');

        input.addEventListener('change', function(e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                const file = files[0];
                const reader = new FileReader();
                reader.onload = function(e) {
                    image.src = e.target.result;
                    modal.classList.remove('hidden');
                    if (cropper) {
                        cropper.destroy();
                    }
                    cropper = new Cropper(image, {
                        aspectRatio: 1,
                        viewMode: 1,
                        autoCropArea: 1,
                    });
                };
                reader.readAsDataURL(file);
            }
        });

        document.getElementById('cropButton').addEventListener('click', function() {
            const canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
            canvas.toBlob(function(blob) {
                const file = new File([blob], "profile_photo.jpg", { type: "image/jpeg" });
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                input.files = dataTransfer.files;
                preview.src = canvas.toDataURL();
                modal.classList.add('hidden');
            });
        });

        document.getElementById('cancelCrop').addEventListener('click', function() {
            modal.classList.add('hidden');
            input.value = '';
        });
    </script>
</x-app-layout>