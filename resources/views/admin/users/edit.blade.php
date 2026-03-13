<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Edit Data User</h2>
                <p class="text-sm text-gray-600 mt-1">Perbarui informasi untuk {{ $user->name }}</p>
            </div>
            <a href="{{ route('admin.users.index') }}" 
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

            <!-- User Profile Overview -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                <div class="flex items-center">
                    <div class="h-16 w-16 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                        <span class="text-2xl font-bold text-blue-600">
                            {{ substr($user->name, 0, 1) }}
                        </span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">{{ $user->name }}</h3>
                                <p class="text-gray-600">{{ $user->email }}</p>
                                <div class="flex items-center mt-2">
                                    <span class="text-sm text-gray-500 mr-4">
                                        Bergabung {{ $user->created_at->format('d F Y') }}
                                    </span>
                                    <span class="text-sm font-medium capitalize px-2 py-1 rounded-full 
                                          {{ $user->role === 'professional' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $user->role === 'professional' ? 'Profesional' : 'Pasien' }}
                                    </span>
                                    @if($user->is_banned)
                                        <span class="ml-2 text-sm font-medium px-2 py-1 rounded-full bg-red-100 text-red-800">
                                            Diblokir
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit User Form -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Informasi Akun</h3>
                        <p class="text-sm text-gray-600 mt-1">Perbarui data akun user</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
                    @csrf @method('PUT')

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $user->name) }}"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                        @if ($errors->has('name'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('name') }}</p>
                        @endif
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $user->email) }}"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                        @if ($errors->has('email'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('email') }}</p>
                        @endif
                    </div>

                    <!-- Password -->
                    <div class="pt-4 border-t border-gray-200">
                        <h4 class="text-sm font-semibold text-gray-900 mb-4">Ubah Password</h4>
                        <div class="space-y-6">
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                    Password Baru (Opsional)
                                </label>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Biarkan kosong jika tidak ingin mengubah password"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                                <p class="mt-2 text-xs text-gray-500">
                                    Minimal 8 karakter dengan kombinasi huruf dan angka
                                </p>
                                @if ($errors->has('password'))
                                    <p class="mt-2 text-sm text-red-600">{{ $errors->first('password') }}</p>
                                @endif
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                    Konfirmasi Password Baru
                                </label>
                                <input type="password" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       placeholder="Konfirmasi password baru"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="pt-6 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <a href="{{ route('admin.users.index') }}" 
                               class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-150">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                                Perbarui Data User
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Administrative Actions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.072 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Tindakan Administratif</h3>
                        <p class="text-sm text-gray-600 mt-1">Kelola status dan peringatan untuk user ini</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Account Status -->
                    <div class="border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-semibold text-gray-900">Status Akun</h4>
                            <div class="flex items-center">
                                <div class="h-3 w-3 rounded-full {{ $user->is_banned ? 'bg-red-500' : 'bg-green-500' }} mr-2"></div>
                                @if($user->is_banned)
                                    <span class="text-sm font-medium text-red-600">DIBLOKIR</span>
                                @else
                                    <span class="text-sm font-medium text-green-600">AKTIF</span>
                                @endif
                            </div>
                        </div>
                        
                        @if($user->is_banned)
                            <form action="{{ route('admin.users.unban', $user) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="w-full py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150">
                                    Buka Blokir Akun
                                </button>
                            </form>
                            <p class="mt-3 text-sm text-gray-500">
                                User akan dapat login kembali ke platform
                            </p>
                        @else
                            <form action="{{ route('admin.users.ban', $user) }}" method="POST" 
                                  onsubmit="return confirm('Apakah Anda yakin ingin memblokir user ini? User tidak akan bisa login.');">
                                @csrf
                                <button type="submit" 
                                        class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-150">
                                    Blokir Akun
                                </button>
                            </form>
                            <p class="mt-3 text-sm text-gray-500">
                                User tidak akan dapat login ke platform
                            </p>
                        @endif
                    </div>

                    <!-- Send Warning -->
                    <div class="border border-gray-200 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-semibold text-gray-900">Kirim Peringatan</h4>
                            <a href="{{ route('admin.users.warnings', $user) }}" 
                               class="text-sm font-medium text-blue-600 hover:text-blue-800 transition duration-150">
                                Lihat Riwayat
                            </a>
                        </div>
                        
                        <form action="{{ route('admin.users.warn', $user) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="warning_message" class="block text-sm font-medium text-gray-700 mb-2">
                                    Pesan Peringatan
                                </label>
                                <textarea id="warning_message" 
                                          name="message" 
                                          rows="3" 
                                          required
                                          placeholder="Tulis pesan peringatan atau teguran untuk user..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition duration-150"></textarea>
                                <p class="mt-2 text-xs text-gray-500">
                                    Peringatan akan dikirim ke email user dan tercatat dalam sistem
                                </p>
                            </div>
                            <button type="submit" 
                                    class="w-full py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition duration-150">
                                Kirim Peringatan
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex items-start text-sm text-gray-500">
                        <svg class="w-4 h-4 text-gray-400 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <p>
                            Tindakan administratif ini dicatat dalam log sistem dan dapat mempengaruhi aktivitas user di platform.
                        </p>
                    </div>
                </div>
            </div>

            <!-- User Stats -->
            <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h4 class="text-sm font-semibold text-gray-900 mb-4">Statistik User</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Total Konsultasi</p>
                        <p class="font-medium text-gray-900">{{ $user->appointments_count ?? 0 }} sesi</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Login Terakhir</p>
                        <p class="font-medium text-gray-900">
                            {{ $user->last_login_at ? $user->last_login_at->format('d M Y, H:i') : 'Belum ada data' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-500">Peringatan</p>
                        <p class="font-medium text-gray-900">{{ $user->warnings_count ?? 0 }} kali</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>