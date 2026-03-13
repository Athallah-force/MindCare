<x-guest-layout full-width="true">
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-12 relative overflow-hidden">
        <!-- Background Image dengan Blur -->
        <div class="absolute inset-0 blur-md" style="background-image: url('{{ asset('images/background.jpg') }}'); background-size: cover; background-position: center; z-index: -1;"></div>
        
        <div class="w-full max-w-md relative z-10">
            
            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-md text-center shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-lg p-8">
                
                <!-- Logo Section -->
                <div class="flex flex-col items-center mb-10">
                    <div class="w-28 h-28 rounded-full bg-gradient-to-br from-[#8ab4f8] to-[#a7e9af] p-1 mb-4 shadow-lg">
                        <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                            <img src="{{ asset('images/logo.png') }}" alt="MindCare Logo" class="w-full h-full rounded-full object-cover">
                        </div>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">MindCare</h1>
                    <p class="text-gray-600 text-center">Lupa Password Anda?</p>
                </div>

                <!-- Heading -->
                <div class="mb-8 text-center">
                    <p class="text-sm text-gray-600">
                        Tidak masalah. Cukup beritahu kami alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200"
                            placeholder="nama@email.com"
                        />
                        @if ($errors->has('email'))
                            <p class="mt-2 text-sm text-red-600">
                                {{ $errors->first('email') }}
                            </p>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold py-3 px-4 rounded-lg hover:opacity-90 transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#8ab4f8] mb-6">
                        Kirim Tautan Reset Password
                    </button>

                    <!-- Back to Login Link -->
                    <div class="text-center">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-[#8ab4f8] hover:text-[#6a9af5] transition duration-200">
                            &larr; Kembali ke Login
                        </a>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-gray-500 text-sm">
                <p>© {{ date('Y') }} MindCare. Hak cipta dilindungi undang-undang.</p>
            </div>
        </div>
    </div>
</x-guest-layout>
