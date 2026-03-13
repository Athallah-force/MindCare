<x-guest-layout full-width="true">
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-12 relative overflow-hidden">
        <!-- Background Image dengan Blur -->
        <div class="absolute inset-0 blur-md" style="background-image: url('{{ asset('images/background.jpg') }}'); background-size: cover; background-position: center; z-index: -1;"></div>
        
        <div class="w-full max-w-md relative z-10">
            <div class="bg-white rounded-2xl shadow-lg p-8">
                
                <!-- Logo Section -->
                <div class="flex flex-col items-center mb-10">
                    <div class="w-28 h-28 rounded-full bg-gradient-to-br from-[#8ab4f8] to-[#a7e9af] p-1 mb-4 shadow-lg">
                        <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                            <img src="{{ asset('images/logo.png') }}" alt="MindCare Logo" class="w-full h-full rounded-full object-cover">
                        </div>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">MindCare</h1>
                    <p class="text-gray-600 text-center">Mitra Profesional</p>
                </div>

                <!-- Heading -->
                <h2 class="text-2xl font-semibold text-gray-800 mb-8 text-center">Daftar sebagai Profesional</h2>

                <form method="POST" action="{{ route('register.professional') }}">
                    @csrf

                    <!-- Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap (dengan Gelar)
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200"
                            placeholder="Contoh: Dr. Andi, M.Psi, Psikolog"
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
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200"
                            placeholder="nama@email.com"
                        />
                        @if ($errors->has('email'))
                            <p class="mt-2 text-sm text-red-600">
                                {{ $errors->first('email') }}
                            </p>
                        @endif
                    </div>

                    <!-- Nomor STR -->
                    <div class="mb-6">
                        <label for="no_str" class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor STR
                        </label>
                        <input
                            id="no_str"
                            type="text"
                            name="no_str"
                            value="{{ old('no_str') }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200"
                            placeholder="Nomor Surat Tanda Registrasi"
                        />
                        @if ($errors->has('no_str'))
                            <p class="mt-2 text-sm text-red-600">
                                {{ $errors->first('no_str') }}
                            </p>
                        @endif
                    </div>

                    <!-- Nomor SIPP -->
                    <div class="mb-6">
                        <label for="no_sipp" class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor SIPP
                        </label>
                        <input
                            id="no_sipp"
                            type="text"
                            name="no_sipp"
                            value="{{ old('no_sipp') }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200"
                            placeholder="Nomor Surat Izin Praktik Psikolog"
                        />
                        @if ($errors->has('no_sipp'))
                            <p class="mt-2 text-sm text-red-600">
                                {{ $errors->first('no_sipp') }}
                            </p>
                        @endif
                    </div>

                    <!-- Harga Sesi -->
                    <div class="mb-6">
                        <label for="harga_sesi" class="block text-sm font-medium text-gray-700 mb-2">
                            Harga per Sesi (IDR)
                        </label>
                        <input
                            id="harga_sesi"
                            type="number"
                            name="harga_sesi"
                            value="{{ old('harga_sesi') }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200"
                            placeholder="Contoh: 150000"
                        />
                        @if ($errors->has('harga_sesi'))
                            <p class="mt-2 text-sm text-red-600">
                                {{ $errors->first('harga_sesi') }}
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
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200 pr-10"
                                placeholder="••••••••"
                            />
                            <button type="button" onclick="togglePassword('password', 'eye-icon-pass-prof')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg id="eye-icon-pass-prof" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8ab4f8] focus:border-transparent outline-none transition duration-200 pr-10"
                                placeholder="••••••••"
                            />
                            <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-conf-prof')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg id="eye-icon-conf-prof" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                        class="w-full bg-gradient-to-r from-[#8ab4f8] to-[#a7e9af] text-white font-semibold py-3 px-4 rounded-lg hover:opacity-90 transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#8ab4f8] mb-6"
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