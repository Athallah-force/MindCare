<x-app-layout>

    <div class="min-h-screen py-12" style="background: linear-gradient(135deg, #a7e9af 0%, #8ab4f8 100%);">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-2xl backdrop-blur-sm bg-white/95">
                <div class="p-8">
                    <!-- Header Section -->
                    <div class="mb-10 text-center">
                        <div class="flex justify-center mb-4">
                            <div class="p-3 rounded-full" style="background: linear-gradient(135deg, #a7e9af 0%, #8ab4f8 100%);">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <h1 class="text-2xl font-bold text-gray-800 mb-2">Top Up Saldo</h1>
                        <p class="text-gray-600">Tambahkan saldo untuk konsultasi kesehatan mental</p>
                    </div>

                    <form action="{{ route('client.topup.store') }}" method="POST">
                        @csrf
                        
                        <!-- Amount Selection -->
                        <div class="mb-8">
                            <label class="block text-sm font-semibold text-gray-700 mb-4">Pilih Nominal Top Up</label>
                            <div class="grid grid-cols-2 gap-3 mb-6">
                                <button type="button" onclick="setAmount(50000)" 
                                    class="border border-gray-200 rounded-xl p-4 hover:border-blue-400 hover:shadow-md transition-all duration-300 text-center group hover:scale-[1.02]"
                                    style="background-color: #f8fafc;">
                                    <span class="text-lg font-semibold text-gray-800 group-hover:text-blue-600">Rp 50.000</span>
                                </button>
                                <button type="button" onclick="setAmount(100000)" 
                                    class="border border-gray-200 rounded-xl p-4 hover:border-blue-400 hover:shadow-md transition-all duration-300 text-center group hover:scale-[1.02]"
                                    style="background-color: #f8fafc;">
                                    <span class="text-lg font-semibold text-gray-800 group-hover:text-blue-600">Rp 100.000</span>
                                </button>
                                <button type="button" onclick="setAmount(250000)" 
                                    class="border border-gray-200 rounded-xl p-4 hover:border-blue-400 hover:shadow-md transition-all duration-300 text-center group hover:scale-[1.02]"
                                    style="background-color: #f8fafc;">
                                    <span class="text-lg font-semibold text-gray-800 group-hover:text-blue-600">Rp 250.000</span>
                                </button>
                                <button type="button" onclick="setAmount(500000)" 
                                    class="border border-gray-200 rounded-xl p-4 hover:border-blue-400 hover:shadow-md transition-all duration-300 text-center group hover:scale-[1.02]"
                                    style="background-color: #f8fafc;">
                                    <span class="text-lg font-semibold text-gray-800 group-hover:text-blue-600">Rp 500.000</span>
                                </button>
                            </div>
                            <div class="relative">
                                <input type="number" 
                                       name="amount" 
                                       id="amount" 
                                       class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-400 focus:ring-blue-400 py-4 px-4 text-lg placeholder-gray-400 border-2 transition-all duration-300"
                                       placeholder="Atau masukkan nominal lain (Min. Rp 10.000)" 
                                       min="10000" 
                                       required>
                                <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500 font-medium">IDR</span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-500 mt-2 ml-1">Minimum top up: Rp 10.000</p>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-10">
                            <label class="block text-sm font-semibold text-gray-700 mb-4">Metode Pembayaran</label>
                            <div class="space-y-3">
                                <select name="payment_method" 
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-400 focus:ring-blue-400 py-4 px-4 text-lg border-2 transition-all duration-300 appearance-none"
                                        required>
                                    <option value="bank_transfer" class="py-2">Transfer Bank (Virtual Account)</option>
                                    <option value="e_wallet" class="py-2">E-Wallet (GoPay, OVO, Dana)</option>
                                    <option value="credit_card" class="py-2">Kartu Kredit / Debit</option>
                                </select>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end gap-4 pt-6 border-t border-gray-100">
                            <a href="{{ route('client.topup.index') }}" 
                               class="px-8 py-3.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-300 font-medium text-lg hover:shadow-md">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="px-8 py-3.5 text-white rounded-xl font-medium text-lg transition-all duration-300 hover:shadow-lg hover:scale-[1.02]"
                                    style="background: linear-gradient(135deg, #8ab4f8 0%, #a7e9af 100%);">
                                Lanjut Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Security Note -->
            <div class="mt-6 text-center">
                <div class="flex items-center justify-center text-gray-600 text-sm">
                    <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Pembayaran aman dan terenkripsi
                </div>
            </div>
        </div>
    </div>

    <script>
        function setAmount(value) {
            const input = document.getElementById('amount');
            input.value = value;
            
            // Add visual feedback
            input.focus();
            input.classList.add('border-blue-400');
            setTimeout(() => {
                input.classList.remove('border-blue-400');
            }, 500);
        }
        
        // Format input for better readability
        document.getElementById('amount').addEventListener('input', function(e) {
            if (e.target.value < 10000 && e.target.value !== '') {
                e.target.setCustomValidity('Minimum top up adalah Rp 10.000');
            } else {
                e.target.setCustomValidity('');
            }
        });
    </script>
</x-app-layout>