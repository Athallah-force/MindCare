<x-guest-layout full-width="true">
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .input-focus-effect:focus {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px -2px rgba(138, 180, 248, 0.25);
        }
    </style>
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-12 relative overflow-hidden">
        <!-- Background Image dengan Blur -->
        <div class="absolute inset-0 blur-md" style="background-image: url('{{ asset('images/background.jpg') }}'); background-size: cover; background-position: center; z-index: -1;"></div>
        
        <div class="w-full max-w-md relative z-10">
            <div class="bg-white rounded-2xl shadow-lg p-8 animate-fade-in-up">
                
                <!-- Logo Section -->
                <div class="flex flex-col items-center mb-10">
                    <div class="w-28 h-28 rounded-full bg-gradient-to-br from-[#8ab4f8] to-[#a7e9af] p-1 mb-4 shadow-lg">
                        <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                            <img src="{{ asset('images/logo.png') }}" alt="MindCare Logo" class="w-full h-full rounded-full object-cover">
                        </div>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">MindCare</h1>
                    <p class="text-gray-600 text-center">Bergabunglah Bersama Kami</p>
                </div>

                <!-- Heading -->
                <h2 class="text-2xl font-semibold text-gray-800 mb-8 text-center">Buat Akun Baru</h2>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200 input-focus-effect"
                            placeholder="Nama Lengkap Anda"
                        />
                        @if ($errors->has('name'))
                            <p class="mt-2 text-sm text-red-600">
                                {{ $errors->first('name') }}
                            </p>
                        @endif
                    </div>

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
                            autocomplete="username"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200 input-focus-effect"
                            placeholder="nama@email.com"
                        />
                        @if ($errors->has('email'))
                            <p class="mt-2 text-sm text-red-600">
                                {{ $errors->first('email') }}
                            </p>
                        @endif
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200 input-focus-effect pr-10"
                                placeholder="••••••••"
                            />
                            <button type="button" onclick="togglePassword('password', 'eye-icon-pass')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg id="eye-icon-pass" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        @if ($errors->has('password'))
                            <p class="mt-2 text-sm text-red-600">
                                {{ $errors->first('password') }}
                            </p>
                        @endif
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-8">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password
                        </label>
                        <div class="relative">
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200 input-focus-effect pr-10"
                                placeholder="••••••••"
                            />
                            <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-conf')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg id="eye-icon-conf" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                        @if ($errors->has('password_confirmation'))
                            <p class="mt-2 text-sm text-red-600">
                                {{ $errors->first('password_confirmation') }}
                            </p>
                        @endif
                    </div>

                    <!-- Register Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold py-3 px-4 rounded-lg hover:opacity-90 transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#8ab4f8] mb-6 transform hover:scale-[1.02]"
                    >
                        Daftar
                    </button>

                    <!-- Login Link -->
                    <div class="text-center">
                        <span class="text-gray-600 text-sm">Sudah punya akun?</span>
                        <a
                            href="{{ route('login') }}"
                            class="ml-2 text-sm font-medium text-[#8ab4f8] hover:text-[#6a9af5] transition duration-200"
                        >
                            Masuk disini
                        </a>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-gray-500 text-sm">
                <p>© {{ date('Y') }} MindCare. Hak cipta dilindungi undang-undang.</p>
                <p class="mt-1">Layanan konsultasi kesehatan mental profesional.</p>
            </div>
        </div>
    </div>
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === "password") {
                input.type = "text";
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />';
            } else {
                input.type = "password";
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
            }
        }
    </script>
</x-guest-layout>
