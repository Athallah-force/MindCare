<x-app-layout>
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                    Pertanyaan yang Sering Diajukan
                </h2>
                <p class="mt-4 text-lg text-gray-500">
                    Temukan jawaban cepat seputar layanan dan penggunaan MindCare.
                </p>
            </div>

            <!-- FAQ List -->
            <div class="space-y-6">
                <!-- FAQ Item 1 -->
                <div class="bg-white shadow-sm border border-gray-200 rounded-2xl overflow-hidden hover:shadow-md transition-shadow duration-200">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 text-[#8ab4f8] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Apa itu MindCare?
                        </h3>
                        <p class="mt-3 text-gray-600 leading-relaxed">
                            MindCare adalah platform kesehatan mental yang menghubungkan Anda dengan psikolog profesional. Kami menyediakan layanan konsultasi (online/offline), tes kesehatan mental mandiri, dan jurnal mood untuk membantu menjaga kesejahteraan mental Anda.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-white shadow-sm border border-gray-200 rounded-2xl overflow-hidden hover:shadow-md transition-shadow duration-200">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 text-[#8ab4f8] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Bagaimana cara melakukan konsultasi?
                        </h3>
                        <p class="mt-3 text-gray-600 leading-relaxed">
                            Anda dapat memilih menu <strong>Layanan Kami > Konsultasi</strong> di dashboard. Pilih psikolog yang sesuai dengan kebutuhan Anda, pilih jadwal yang tersedia, dan selesaikan pembayaran. Setelah dikonfirmasi, jadwal akan muncul di menu Riwayat.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-white shadow-sm border border-gray-200 rounded-2xl overflow-hidden hover:shadow-md transition-shadow duration-200">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 text-[#8ab4f8] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Apakah data konseling saya aman?
                        </h3>
                        <p class="mt-3 text-gray-600 leading-relaxed">
                            Ya, privasi Anda adalah prioritas kami. Semua sesi konsultasi dan catatan medis dijamin kerahasiaannya sesuai dengan kode etik psikologi dan kebijakan privasi MindCare.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-white shadow-sm border border-gray-200 rounded-2xl overflow-hidden hover:shadow-md transition-shadow duration-200">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 text-[#8ab4f8] mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            Bagaimana sistem pembayarannya?
                        </h3>
                        <p class="mt-3 text-gray-600 leading-relaxed">
                            MindCare menggunakan sistem saldo dompet. Pastikan saldo Anda mencukupi sebelum memesan jadwal. Jika jadwal dibatalkan oleh psikolog atau sistem, dana akan otomatis dikembalikan ke saldo dompet Anda.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Back Link -->
            <div class="mt-10 text-center">
                <a href="{{ url('/dashboard') }}" class="inline-flex items-center text-[#8ab4f8] font-medium hover:underline">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</x-app-layout>