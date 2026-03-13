<x-guest-layout>
    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="flex justify-center">
                <!-- Logo atau ikon aplikasi -->
                <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                    <span class="text-white font-semibold text-xl">MC</span>
                </div>
            </div>
            
            <div class="mt-6 text-center">
                <h2 class="text-3xl font-bold text-gray-900">Registrasi Admin</h2>
                <p class="mt-2 text-sm text-gray-600">Buat akun Administrator baru untuk MindCare</p>
            </div>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-6 shadow-sm rounded-lg sm:px-10 border border-gray-100">
                <form method="POST" action="{{ route('admin.register') }}" class="space-y-6">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Lengkap
                        </label>
                        <input id="name" 
                               name="name" 
                               type="text" 
                               value="{{ old('name') }}"
                               required 
                               autofocus 
                               autocomplete="name"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                      transition duration-150 ease-in-out">
                        
                        @if ($errors->has('name'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('name') }}</p>
                        @endif
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email Administrator
                        </label>
                        <input id="email" 
                               name="email" 
                               type="email" 
                               value="{{ old('email') }}"
                               required 
                               autocomplete="username"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                      transition duration-150 ease-in-out">
                        
                        @if ($errors->has('email'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('email') }}</p>
                        @endif
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                            Password
                        </label>
                        <input id="password" 
                               name="password" 
                               type="password" 
                               required 
                               autocomplete="new-password"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                      transition duration-150 ease-in-out">
                        
                        @if ($errors->has('password'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('password') }}</p>
                        @endif
                        
                        <div class="mt-2 text-xs text-gray-500">
                            <p>Password harus minimal 8 karakter dan mengandung kombinasi huruf dan angka.</p>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                            Konfirmasi Password
                        </label>
                        <input id="password_confirmation" 
                               name="password_confirmation" 
                               type="password" 
                               required 
                               autocomplete="new-password"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                      transition duration-150 ease-in-out">
                        
                        @if ($errors->has('password_confirmation'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('password_confirmation') }}</p>
                        @endif
                    </div>

                    <!-- Submit Button & Login Link -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <a href="{{ route('admin.login') }}" 
                           class="text-sm font-medium text-blue-600 hover:text-blue-500 transition duration-150 ease-in-out">
                            ← Sudah punya akun?
                        </a>

                        <button type="submit"
                                class="py-2.5 px-6 border border-transparent rounded-md shadow-sm 
                                       text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 
                                       focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                                       transition duration-150 ease-in-out">
                            Daftar Admin
                        </button>
                    </div>
                </form>
            </div>

            <!-- Security Notice -->
            <div class="mt-8 p-4 bg-blue-50 rounded-lg border border-blue-100">
                <div class="flex">
                    <svg class="h-5 w-5 text-blue-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Keamanan Administrator</h3>
                        <p class="mt-1 text-sm text-blue-700">
                            Pastikan hanya memberikan akses admin kepada personel yang berwenang. 
                            Semua aktivitas admin akan tercatat dalam log sistem.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>