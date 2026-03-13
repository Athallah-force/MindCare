<div class="relative ml-3" x-data="{ open: false }">
    <button @click="open = !open" class="relative p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        <span class="sr-only">View notifications</span>
        <!-- Bell Icon -->
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        
        <!-- Red Dot if Unread -->
        @if(Auth::user()->unreadNotifications->count() > 0)
            <span class="absolute top-0 right-0 block h-2.5 w-2.5 rounded-full ring-2 ring-white bg-red-500"></span>
        @endif
    </button>

    <!-- Dropdown Menu -->
    <div x-show="open" @click.away="open = false" class="origin-top-right absolute right-0 mt-2 w-80 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50" style="display: none;">
        <div class="px-4 py-2 border-b border-gray-100 font-semibold text-gray-700 text-sm">Notifikasi</div>
        @forelse(Auth::user()->unreadNotifications->take(5) as $notification)
            <a href="{{ route('notifications.read', $notification->id) }}" class="block px-4 py-3 hover:bg-gray-50 transition duration-150 ease-in-out border-b border-gray-50 last:border-0">
                <p class="text-sm text-gray-800 font-medium">{{ $notification->data['message'] ?? 'Notifikasi baru' }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
            </a>
        @empty
            <div class="px-4 py-3 text-sm text-gray-500 text-center">Tidak ada notifikasi baru.</div>
        @endforelse
        <div class="px-4 py-2 border-t border-gray-100 text-center bg-gray-50">
            <a href="{{ route('notifications.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900 font-medium hover:underline">Lihat Semua Notifikasi</a>
        </div>
    </div>
</div>