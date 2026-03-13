<nav x-data="{ open: false }" class="bg-white shadow-sm">
    @php
        $userRole = strtolower(trim(Auth::user()->role ?? ''));
        $dashboardRoute = 'client.dashboard';
        $profileRoute = 'client.profile.edit';

        if ($userRole === 'admin') {
            $dashboardRoute = 'admin.dashboard';
            $profileRoute = 'admin.profile.edit';
        } elseif ($userRole === 'profesional') {
            $dashboardRoute = 'professional.dashboard';
            $profileRoute = 'professional.profile.edit';
        } elseif ($userRole === 'user') {
            $dashboardRoute = 'client.dashboard';
            $profileRoute = 'client.profile.edit';
        } else {
            $dashboardRoute = 'client.dashboard';
            $profileRoute = 'client.profile.edit';
        }
    @endphp
    
    <!-- Primary Navigation Menu -->
    <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="MindCare Logo"
                         class="h-16 w-auto transition-transform duration-300 hover:scale-105">
                </a>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route($dashboardRoute)" :active="request()->routeIs($dashboardRoute)"
                                class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if($userRole === 'admin')
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Pasien') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.professionals_list.index')" :active="request()->routeIs('admin.professionals_list.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Profesional') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.professionals.index')" :active="request()->routeIs('admin.professionals.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Verifikasi') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.finance.index')" :active="request()->routeIs('admin.finance.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Keuangan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.reviews.index')" :active="request()->routeIs('admin.reviews.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Ulasan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Laporan') }}
                        </x-nav-link>
                        
                    @elseif($userRole === 'profesional')
                        <x-nav-link :href="route('professional.schedules.index')" :active="request()->routeIs('professional.schedules.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Jadwal') }}
                        </x-nav-link>
                        <x-nav-link :href="route('professional.appointments.index')" :active="request()->routeIs('professional.appointments.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Janji Temu') }}
                        </x-nav-link>
                        <x-nav-link :href="route('professional.finance.index')" :active="request()->routeIs('professional.finance.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Keuangan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('professional.reviews.index')" :active="request()->routeIs('professional.reviews.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Ulasan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('professional.settings.index')" :active="request()->routeIs('professional.settings.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Pengaturan') }}
                        </x-nav-link>



                    @elseif($userRole === 'user')
                        <x-nav-link :href="route('client.psychologists.index')" :active="request()->routeIs('client.psychologists.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Cari Psikolog') }}
                        </x-nav-link>
                        <x-nav-link :href="route('client.appointments.index')" :active="request()->routeIs('client.appointments.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Jadwal Saya') }}
                        </x-nav-link>
                        <x-nav-link :href="route('moods.index')" :active="request()->routeIs('moods.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Jurnal Mood') }}
                        </x-nav-link>
                        <x-nav-link :href="route('client.self_assessments.index')" :active="request()->routeIs('client.self_assessments.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Self Assessment') }}
                        </x-nav-link>
                        <x-nav-link :href="route('client.referrals.index')" :active="request()->routeIs('client.referrals.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Surat Rujukan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('client.topup.index')" :active="request()->routeIs('client.topup.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Top Up') }}
                        </x-nav-link>
                        <x-nav-link :href="route('client.settings.index')" :active="request()->routeIs('client.settings.*')"
                                    class="px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-[#f0f9ff]">
                            {{ __('Pengaturan') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Right Section -->
            <div class="hidden sm:flex sm:items-center sm:space-x-4">
                <x-notifications-menu />

                <!-- User Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2.5 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-[#f0f9ff] border border-gray-200 hover:border-[#8ab4f8] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#8ab4f8] focus:ring-opacity-20">
                            <div class="flex items-center space-x-2">
                                <div class="h-8 w-8 rounded-full bg-gradient-to-r from-[#a7e9af] to-[#8ab4f8] flex items-center justify-center text-white font-semibold text-sm">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="font-medium">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="py-1">
                            <x-dropdown-link :href="route($profileRoute)" class="px-4 py-2.5 text-sm hover:bg-[#f0f9ff] transition-colors duration-150">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span>{{ __('Profile') }}</span>
                                </div>
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();"
                                        class="px-4 py-2.5 text-sm hover:bg-red-50 text-red-600 transition-colors duration-150">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        <span>{{ __('Log Out') }}</span>
                                    </div>
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" 
                        class="inline-flex items-center justify-center p-3 rounded-lg text-gray-600 hover:text-[#8ab4f8] hover:bg-[#f0f9ff] focus:outline-none focus:ring-2 focus:ring-[#8ab4f8] focus:ring-opacity-20 transition-all duration-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-gray-100 shadow-lg">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route($dashboardRoute)" :active="request()->routeIs($dashboardRoute)"
                                   class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if($userRole === 'admin')
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Pasien') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.professionals_list.index')" :active="request()->routeIs('admin.professionals_list.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Profesional') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.professionals.index')" :active="request()->routeIs('admin.professionals.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Verifikasi') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.finance.index')" :active="request()->routeIs('admin.finance.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Keuangan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reviews.index')" :active="request()->routeIs('admin.reviews.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Ulasan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Laporan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.specializations.index')" :active="request()->routeIs('admin.specializations.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Spesialisasi') }}
                </x-responsive-nav-link>

                
            @elseif($userRole === 'profesional')
                <x-responsive-nav-link :href="route('professional.schedules.index')" :active="request()->routeIs('professional.schedules.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Jadwal') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('professional.appointments.index')" :active="request()->routeIs('professional.appointments.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Janji Temu') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('professional.finance.index')" :active="request()->routeIs('professional.finance.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Keuangan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('professional.reviews.index')" :active="request()->routeIs('professional.reviews.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Ulasan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('professional.settings.index')" :active="request()->routeIs('professional.settings.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Pengaturan') }}
                </x-responsive-nav-link>
                
            @elseif($userRole === 'user')
                <x-responsive-nav-link :href="route('client.psychologists.index')" :active="request()->routeIs('client.psychologists.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Cari Psikolog') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.appointments.index')" :active="request()->routeIs('client.appointments.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Jadwal Saya') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('moods.index')" :active="request()->routeIs('moods.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Jurnal Mood') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.self_assessments.index')" :active="request()->routeIs('client.self_assessments.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Self Assessment') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.referrals.index')" :active="request()->routeIs('client.referrals.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Surat Rujukan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.topup.index')" :active="request()->routeIs('client.topup.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Top Up') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.settings.index')" :active="request()->routeIs('client.settings.*')"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    {{ __('Pengaturan') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Mobile User Info & Settings -->
        <div class="pt-4 pb-3 border-t border-gray-200">
            <div class="px-4">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 rounded-full bg-gradient-to-r from-[#a7e9af] to-[#8ab4f8] flex items-center justify-center text-white font-semibold text-base">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="font-medium text-gray-900">{{ Auth::user()->name }}</div>
                        <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route($profileRoute)"
                                       class="px-4 py-3 text-base font-medium hover:bg-[#f0f9ff]">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>{{ __('Profile') }}</span>
                    </div>
                </x-responsive-nav-link>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="px-4 py-3 text-base font-medium hover:bg-red-50 text-red-600">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>{{ __('Log Out') }}</span>
                        </div>
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>