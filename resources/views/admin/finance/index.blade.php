<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Manajemen Keuangan</h2>
                <p class="text-sm text-gray-600 mt-1">Kelola komisi dan penarikan dana platform</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Pengaturan Komisi -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center mb-6">
                            <div class="p-2 bg-blue-100 rounded-lg mr-3">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Pengaturan Komisi</h3>
                        </div>
                        
                        <form action="{{ route('admin.finance.settings') }}" method="POST">
                            @csrf
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Potongan Platform (%)
                                </label>
                                <div class="relative">
                                    <input type="number" 
                                           name="commission" 
                                           value="{{ $commission }}" 
                                           min="0" 
                                           max="100" 
                                           step="0.1"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150"
                                           required>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">%</span>
                                    </div>
                                </div>
                                <p class="mt-2 text-sm text-gray-500">
                                    Persentase yang dipotong dari setiap sesi konsultasi yang selesai
                                </p>
                            </div>
                            <button type="submit" 
                                    class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg 
                                           focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                                           transition duration-150 ease-in-out">
                                Simpan Pengaturan
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Daftar Withdrawal -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center">
                                <div class="p-2 bg-red-100 rounded-lg mr-3">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900">Permintaan Penarikan Dana</h3>
                            </div>
                            <div class="text-sm text-gray-500">
                                Total: {{ $withdrawals->total() }} permintaan
                            </div>
                        </div>
                        
                        <div class="overflow-x-auto border border-gray-200 rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Profesional
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Info Bank
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Jumlah
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($withdrawals as $wd)
                                        <tr class="hover:bg-gray-50 transition duration-150">
                                            <td class="px-4 py-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $wd->professional->name ?? 'User Tidak Ditemukan' }}
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ $wd->created_at->format('d M Y, H:i') }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-4">
                                                <div class="text-sm text-gray-900 font-medium">{{ $wd->bank_name }}</div>
                                                <div class="text-sm text-gray-900">{{ $wd->account_number }}</div>
                                                <div class="text-xs text-gray-500">a.n {{ $wd->account_name }}</div>
                                            </td>
                                            <td class="px-4 py-4 text-right">
                                                <div class="text-sm font-bold text-gray-900">
                                                    Rp {{ number_format($wd->amount, 0, ',', '.') }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-4">
                                                <div class="flex justify-center">
                                                    @if($wd->status === 'pending')
                                                        <span class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">
                                                            Menunggu
                                                        </span>
                                                    @elseif($wd->status === 'approved' || $wd->status === 'paid')
                                                        <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                                            Disetujui
                                                        </span>
                                                    @elseif($wd->status === 'rejected')
                                                        <span class="px-3 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                                                            Ditolak
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-4 py-4">
                                                @if($wd->status === 'pending')
                                                    <div class="flex justify-center space-x-2">
                                                        <form action="{{ route('admin.finance.approve', $wd) }}" 
                                                              method="POST" 
                                                              onsubmit="return confirm('Setujui penarikan ini? Pastikan Anda telah mentransfer dana.');">
                                                            @csrf @method('PATCH')
                                                            <button type="submit" 
                                                                    class="px-3 py-1 text-xs font-medium text-white bg-green-600 hover:bg-green-700 
                                                                           rounded-lg transition duration-150">
                                                                Approve
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('admin.finance.reject', $wd) }}" 
                                                              method="POST" 
                                                              onsubmit="return confirm('Tolak penarikan ini? Dana akan dikembalikan ke saldo profesional.');">
                                                            @csrf @method('PATCH')
                                                            <button type="submit" 
                                                                    class="px-3 py-1 text-xs font-medium text-white bg-red-600 hover:bg-red-700 
                                                                           rounded-lg transition duration-150">
                                                                Reject
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <div class="text-center">
                                                        <span class="text-xs text-gray-400">-</span>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                                <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <p>Belum ada data penarikan dana</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($withdrawals->hasPages())
                            <div class="mt-6 px-4">
                                {{ $withdrawals->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Statistik Keuangan -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Penarikan Disetujui</p>
                            <p class="text-2xl font-bold text-gray-900 mt-2">
                                Rp {{ number_format($totalApprovedWithdrawals, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="p-3 bg-green-50 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Penarikan Tertunda</p>
                            <p class="text-2xl font-bold text-gray-900 mt-2">
                                Rp {{ number_format($totalPendingWithdrawals, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="p-3 bg-yellow-50 rounded-lg">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Penarikan Ditolak</p>
                            <p class="text-2xl font-bold text-gray-900 mt-2">
                                Rp {{ number_format($totalRejectedWithdrawals, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="p-3 bg-red-50 rounded-lg">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>