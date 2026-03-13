<x-app-layout>

    <div class="min-h-screen py-8 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-4xl mx-auto">
            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <!-- Header -->
                <div class="p-6 border-b border-gray-100">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="p-3 rounded-xl" style="background: linear-gradient(135deg, #a7e9af 0%, #8ab4f8 100%);">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">Notifikasi</h1>
                                <p class="text-gray-600 text-sm mt-1">Update terbaru tentang aktivitas dan sistem</p>
                            </div>
                        </div>
                        @if($notifications->count() > 0)
                            <form action="{{ route('notifications.markAllRead') }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 border-2 border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-all duration-300 hover:shadow-sm text-sm">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Tandai Semua Dibaca
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Notifications List -->
                <div class="p-6">
                    @if($notifications->count() > 0)
                        <div class="space-y-4">
                            @foreach($notifications as $notification)
                                <div class="flex items-start p-5 rounded-2xl border border-gray-200 hover:shadow-md transition-all duration-200 {{ $notification->read_at ? 'bg-white' : 'bg-gradient-to-r from-blue-50 to-indigo-50 border-blue-200' }}">
                                    <!-- Notification Icon -->
                                    <div class="flex-shrink-0 mr-4 mt-1">
                                        @if($notification->type === 'App\Notifications\AdminWarningNotification')
                                            <div class="p-3 rounded-xl bg-gradient-to-br from-red-100 to-red-50">
                                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                </svg>
                                            </div>
                                        @elseif(in_array($notification->type, ['App\Notifications\AppointmentStatusNotification', 'App\Notifications\AppointmentReminderNotification']))
                                            <div class="p-3 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @elseif($notification->type === 'App\Notifications\TopUpSuccessNotification')
                                            <div class="p-3 rounded-xl bg-gradient-to-br from-green-100 to-green-50">
                                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            </div>
                                        @elseif($notification->type === 'App\Notifications\WithdrawalStatusNotification')
                                            <div class="p-3 rounded-xl bg-gradient-to-br from-amber-100 to-amber-50">
                                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a4 4 0 00-8 0v2H5a2 2 0 00-2 2v6a2 2 0 002 2h14a2 2 0 002-2v-6a2 2 0 00-2-2h-2zm-6 0h4v2h-4V9z"/>
                                                </svg>
                                            </div>
                                        @else
                                            <div class="p-3 rounded-xl bg-gradient-to-br from-gray-100 to-gray-50">
                                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Notification Content -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 mb-3">
                                            <h4 class="text-base font-bold text-gray-900 leading-tight">
                                                {{ $notification->data['title'] ?? 'Notifikasi' }}
                                            </h4>
                                            <div class="flex items-center space-x-2">
                                                <span class="text-xs text-gray-500">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </span>
                                                @if(!$notification->read_at)
                                                    <span class="inline-flex items-center">
                                                        <span class="relative flex h-2 w-2">
                                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                                                        </span>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-700 leading-relaxed">
                                            {{ $notification->data['message'] ?? '' }}
                                        </p>
                                    </div>

                                    <!-- Action Button -->
                                    <div class="flex-shrink-0 ml-4 self-start">
                                        @if($notification->read_at)
                                            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Dibaca
                                            </div>
                                        @else
                                            <a href="{{ route('notifications.read', $notification->id) }}" 
                                               class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium shadow-sm transition-all duration-300 hover:shadow-md hover:scale-[1.02] 
                                               {{ $notification->type === 'App\Notifications\AdminWarningNotification' ? 'bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white' : 'bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white' }}">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                {{ $notification->type === 'App\Notifications\AdminWarningNotification' ? 'Tinjau' : 'Lihat' }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            {{ $notifications->links('vendor.pagination.simple-tailwind') }}
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="px-6 py-16 text-center">
                            <div class="mx-auto w-20 h-20 mb-6 text-gray-300">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-700 mb-2">Tidak ada notifikasi</h4>
                            <p class="text-gray-500 mb-6">Semua aktivitas Anda sudah tersimpan dan terkelola</p>
                            <div class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-xl font-medium">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Semua notifikasi sudah ditangani
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>