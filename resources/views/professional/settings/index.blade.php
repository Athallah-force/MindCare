<x-app-layout>

    <div class="min-h-screen py-8 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-2xl mx-auto">
            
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Pengaturan Profesional</h1>
                            <p class="text-gray-600 text-sm mt-1">Kelola informasi login dan keamanan akun Anda</p>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('professional.settings.update') }}" class="p-8">
                    @csrf
                    @method('PUT')

                    <div class="space-y-8">
                        <!-- Email Address -->
                        <div>
                            <div class="flex items-center mb-4">
                                <div class="p-2 rounded-lg bg-blue-50 mr-3">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <label for="email" class="block text-lg font-semibold text-gray-900 mb-2">Alamat Email</label>
                                    <p class="text-sm text-gray-600">Email utama untuk notifikasi dan login</p>
                                </div>
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                    </svg>
                                </div>
                                <input id="email" 
                                       name="email" 
                                       type="email" 
                                       value="{{ old('email', $user->email) }}"
                                       class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5 placeholder-gray-400 transition-all duration-200"
                                       required 
                                       placeholder="nama@email.com" />
                            </div>
                            @error('email')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Change Section -->
                        <div>
                            <div class="flex items-center mb-6">
                                <div class="p-2 rounded-lg bg-green-50 mr-3">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Ubah Password</h3>
                                    <p class="text-sm text-gray-600">Biarkan kosong jika tidak ingin mengubah password</p>
                                </div>
                            </div>

                            <!-- Current Password -->
                            <div class="mb-6">
                                <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-3">Password Saat Ini</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    </div>
                                    <input id="current_password" 
                                           name="current_password" 
                                           type="password" 
                                           class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5 placeholder-gray-400 transition-all duration-200"
                                           required
                                           placeholder="Masukkan password lama untuk konfirmasi" />
                                </div>
                                @error('current_password')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div class="mb-6">
                                <label for="password" class="block text-sm font-semibold text-gray-700 mb-3">Password Baru</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    </div>
                                    <input id="password" 
                                           name="password" 
                                           type="password" 
                                           class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5 placeholder-gray-400 transition-all duration-200"
                                           placeholder="Minimal 8 karakter" />
                                </div>
                                <div class="flex items-center text-sm text-gray-500 mt-3">
                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Password baru harus minimal 8 karakter dengan kombinasi huruf dan angka
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-2">
                                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-3">Konfirmasi Password Baru</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <input id="password_confirmation" 
                                           name="password_confirmation" 
                                           type="password" 
                                           class="w-full rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm pl-10 pr-4 py-3.5 placeholder-gray-400 transition-all duration-200"
                                           placeholder="Ketik ulang password baru" />
                                </div>
                            </div>
                        </div>

                        <!-- Password Strength Guide -->
                        <div class="bg-gradient-to-r from-blue-50 to-green-50 rounded-xl border border-blue-100 p-5">
                            <div class="flex items-start space-x-3">
                                <svg class="w-6 h-6 text-blue-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <h4 class="font-bold text-blue-900 mb-2">Tips Password Aman</h4>
                                    <ul class="text-sm text-blue-700 space-y-2">
                                        <li class="flex items-start">
                                            <span class="text-blue-500 mr-2">•</span>
                                            Gunkan minimal 8 karakter dengan kombinasi huruf besar, kecil, angka, dan simbol
                                        </li>
                                        <li class="flex items-start">
                                            <span class="text-blue-500 mr-2">•</span>
                                            Hindari menggunakan informasi pribadi seperti nama atau tanggal lahir
                                        </li>
                                        <li class="flex items-start">
                                            <span class="text-blue-500 mr-2">•</span>
                                            Gunakan password yang unik dan berbeda dari akun lainnya
                                        </li>
                                        <li class="flex items-start">
                                            <span class="text-blue-500 mr-2">•</span>
                                            Pertimbangkan untuk menggunakan frasa yang mudah diingat namun sulit ditebak
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-end pt-6 border-t border-gray-100">
                            <button type="submit" 
                                    class="px-8 py-3.5 text-white font-semibold rounded-xl shadow-md transition-all duration-300 hover:shadow-lg hover:scale-[1.02] transform"
                                    style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Security Information -->
                <div class="px-8 pb-8">
                    <div class="bg-gray-50 rounded-xl border border-gray-200 p-5">
                        <div class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-gray-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2">Informasi Keamanan</h4>
                                <p class="text-sm text-gray-600 mb-3">
                                    Kami menggunakan enkripsi tingkat tinggi untuk melindungi semua data Anda. 
                                    Perubahan pada email atau password akan memerlukan verifikasi untuk keamanan ekstra.
                                </p>
                                <div class="flex items-center text-sm text-blue-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Semua data Anda terlindungi dengan standar enkripsi tertinggi
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>