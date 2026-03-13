<x-app-layout>
    <script src="https://meet.jit.si/external_api.js"></script>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ Auth::user()->role === 'profesional' ? route('professional.appointments.index') : route('client.appointments.index') }}" 
                   class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 transition-all duration-200 group" 
                   title="Kembali ke Daftar">
                    <svg class="w-5 h-5 text-gray-600 group-hover:text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ruang Konsultasi Online</h2>
                    <div class="flex items-center gap-2">
                        @if($appointment->status !== 'confirmed')
                            <span class="text-sm text-gray-500">{{ ucfirst($appointment->status) }}</span>
                        @endif
                        <span class="text-sm text-gray-600">•</span>
                        <span class="text-sm text-gray-600">
                            Bersama: <span class="font-medium text-gray-800">{{ Auth::user()->id === $appointment->client_id ? $appointment->professional->name : $appointment->client->name }}</span>
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-sm">
                    <div class="flex items-center">
                        <div class="w-2 h-2 rounded-full mr-2 {{ $appointment->status === 'confirmed' ? 'bg-green-500 animate-pulse' : ($appointment->status === 'completed' ? 'bg-blue-500' : 'bg-red-500') }}"></div>
                        @if($appointment->status === 'confirmed')
                            <span class="text-green-600 font-medium">Sedang Berlangsung</span>
                        @elseif($appointment->status === 'completed')
                            <span class="text-blue-600 font-medium">Selesai</span>
                        @else
                            <span class="text-red-600 font-medium">{{ ucfirst($appointment->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen py-6 px-4" style="background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);">
        <div class="max-w-7xl mx-auto h-[calc(100vh-150px)]">
            <!-- Main Container -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden h-full flex flex-col md:flex-row">
                
                <!-- Video Call Container (Hidden by default) -->
                <div id="video-container" class="hidden md:w-2/3 bg-gradient-to-br from-gray-900 to-gray-800 relative flex-col border-r border-gray-200">
                    <!-- Video Header -->
                    <div class="absolute top-4 right-4 z-10">
                        <button onclick="toggleVideo(false)" 
                                class="px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-medium rounded-xl shadow-md transition-all duration-300 hover:shadow-lg flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Tutup Video
                        </button>
                    </div>
                    <!-- Video Frame -->
                    <div id="jitsi-meet-conf-container" class="w-full h-full rounded-r-2xl bg-gray-900"></div>
                </div>

                <!-- Chat Container -->
                <div id="chat-container" class="w-full md:w-full flex flex-col h-full transition-all duration-300">
                    
                    <!-- Chat Header -->
                    <div class="p-5 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 rounded-xl bg-gradient-to-br from-blue-100 to-indigo-100">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 text-lg">Live Chat Konsultasi</h3>
                                    <p class="text-sm text-gray-600">Komunikasi real-time dengan klien</p>
                                </div>
                            </div>
                            @if($appointment->status === 'confirmed')
                            <button onclick="toggleVideo(true)" 
                                    class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-medium rounded-xl shadow-md transition-all duration-300 hover:shadow-lg hover:scale-[1.02] flex items-center gap-2 group">
                                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                Video Call
                            </button>
                            @endif
                        </div>
                    </div>

                    <!-- Messages Area -->
                    <div id="messages-list" class="flex-1 overflow-y-auto p-5 space-y-4 bg-gradient-to-b from-gray-50 to-white">
                        <!-- Loading indicator -->
                        <div id="loading-messages" class="text-center py-8">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mb-2"></div>
                            <p class="text-gray-500 text-sm">Memuat percakapan...</p>
                        </div>
                        <!-- Messages will be loaded here -->
                    </div>

                    <!-- Input Area -->
                    @if($appointment->status === 'confirmed')
                    <div class="p-5 bg-white border-t border-gray-100">
                        <!-- File Preview -->
                        <div id="file-preview" class="hidden mb-3 px-4 py-3 bg-gradient-to-r from-blue-50 to-green-50 rounded-xl border border-blue-100 flex justify-between items-center">
                            <div class="flex items-center gap-3 overflow-hidden">
                                <div class="p-2 rounded-lg bg-white">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p id="file-name" class="text-sm font-medium text-gray-900 truncate"></p>
                                    <p id="file-size" class="text-xs text-gray-500"></p>
                                </div>
                            </div>
                            <button type="button" 
                                    onclick="clearFile()" 
                                    class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Message Form -->
                        <form id="chat-form" class="flex gap-2">
                            <!-- File Attachment Button -->
                            <div class="relative">
                                <input type="file" 
                                       id="file-input" 
                                       class="hidden" 
                                       onchange="handleFileSelect(event)"
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt,.zip">
                                <button type="button" 
                                        onclick="document.getElementById('file-input').click()" 
                                        class="p-3 bg-gradient-to-br from-gray-100 to-gray-50 hover:from-gray-200 hover:to-gray-100 text-gray-600 hover:text-gray-800 rounded-xl transition-all duration-200 hover:shadow-sm group"
                                        title="Lampirkan File">
                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Message Input -->
                            <div class="flex-1 relative">
                                <input type="text" 
                                       id="message-input" 
                                       class="w-full h-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-blue-500 bg-gray-50 placeholder-gray-400"
                                       placeholder="Tulis pesan Anda di sini..."
                                       autocomplete="off">
                            </div>

                            <!-- Send Button -->
                            <button type="submit" 
                                    class="px-5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-medium rounded-xl shadow-md transition-all duration-300 hover:shadow-lg hover:scale-[1.02] flex items-center gap-2 group">
                                <span class="hidden sm:inline">Kirim</span>
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                    @else
                    <!-- Consultation Ended Message -->
                    <div class="p-5 bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200 text-center">
                        <div class="flex flex-col items-center">
                            <div class="p-3 rounded-xl bg-white mb-3">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-800 mb-2">Sesi Konsultasi Telah Berakhir</h4>
                            <p class="text-sm text-gray-600 max-w-md">
                                Anda hanya dapat melihat riwayat percakapan. Untuk konsultasi lebih lanjut, silakan jadwalkan sesi baru.
                            </p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        const appointmentId = "{{ $appointment->id }}";
        const currentUserId = {{ Auth::id() }};
        const messagesList = document.getElementById('messages-list');
        const loadingMessages = document.getElementById('loading-messages');
        const chatForm = document.getElementById('chat-form');
        const messageInput = document.getElementById('message-input');

        // File Handling
        let selectedFile = null;

        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (file) {
                selectedFile = file;
                document.getElementById('file-name').textContent = file.name;
                document.getElementById('file-size').textContent = formatFileSize(file.size);
                document.getElementById('file-preview').classList.remove('hidden');
            }
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
        }

        function clearFile() {
            selectedFile = null;
            document.getElementById('file-input').value = '';
            document.getElementById('file-preview').classList.add('hidden');
        }

        // Jitsi Meet Configuration
        const roomName = "MindCare-Consultation-{{ $appointment->id }}-{{ md5($appointment->created_at) }}";
        let jitsiApi = null;

        function toggleVideo(show) {
            const videoContainer = document.getElementById('video-container');
            const chatContainer = document.getElementById('chat-container');

            if (show) {
                videoContainer.classList.remove('hidden');
                videoContainer.classList.add('flex');
                chatContainer.classList.remove('md:w-full');
                chatContainer.classList.add('md:w-1/3');
                
                if (!jitsiApi) {
                    const domain = "meet.jit.si";
                    const options = {
                        roomName: roomName,
                        width: '100%',
                        height: '100%',
                        parentNode: document.querySelector('#jitsi-meet-conf-container'),
                        userInfo: {
                            email: @json(Auth::user()->email),
                            displayName: @json(Auth::user()->name)
                        },
                        configOverwrite: {
                            startWithAudioMuted: true,
                            startWithVideoMuted: true,
                            prejoinPageEnabled: false,
                            disableDeepLinking: true
                        },
                        lang: 'id'
                    };
                    
                    jitsiApi = new JitsiMeetExternalAPI(domain, options);
                    
                    jitsiApi.addEventListeners({
                        videoConferenceLeft: function () {
                            toggleVideo(false);
                        }
                    });
                }
            } else {
                videoContainer.classList.add('hidden');
                videoContainer.classList.remove('flex');
                chatContainer.classList.add('md:w-full');
                chatContainer.classList.remove('md:w-1/3');
                
                if (jitsiApi) {
                    jitsiApi.dispose();
                    jitsiApi = null;
                }
            }
        }

        function fetchMessages() {
            fetch(`{{ route('chat.messages', $appointment->id) }}`)
                .then(response => response.json())
                .then(data => {
                    loadingMessages.style.display = 'none';
                    messagesList.innerHTML = '';
                    
                    if (data.length === 0) {
                        messagesList.innerHTML = `
                            <div class="text-center py-8">
                                <div class="mx-auto w-16 h-16 mb-4 text-gray-300">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                </div>
                                <p class="text-gray-500">Mulai percakapan dengan mengirim pesan pertama</p>
                            </div>
                        `;
                        return;
                    }

                    data.forEach(msg => {
                        const isMe = msg.sender_id === currentUserId;
                        const alignment = isMe ? 'justify-end' : 'justify-start';
                        const bg = isMe ? 'bg-gradient-to-r from-blue-600 to-indigo-600' : 'bg-white border border-gray-200';
                        const textColor = isMe ? 'text-white' : 'text-gray-800';
                        const timeColor = isMe ? 'text-blue-100' : 'text-gray-500';
                        const time = new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                        const senderName = isMe ? 'Anda' : (msg.sender?.name || 'User');

                        // Handle Attachment Display
                        let attachmentHtml = '';
                        if (msg.attachment_url) {
                            const isImage = msg.attachment_url.match(/\.(jpeg|jpg|gif|png|webp)$/i) || 
                                          (msg.mime_type && msg.mime_type.startsWith('image/'));
                            
                            if (isImage) {
                                attachmentHtml = `
                                    <div class="mt-3">
                                        <a href="${msg.attachment_url}" target="_blank" class="block rounded-lg overflow-hidden border ${isMe ? 'border-blue-400' : 'border-gray-300'} hover:opacity-90 transition">
                                            <img src="${msg.attachment_url}" class="w-full h-auto max-h-48 object-cover" loading="lazy" alt="Lampiran">
                                        </a>
                                    </div>`;
                            } else {
                                const fileIcon = msg.mime_type?.includes('pdf') ? 
                                    '<svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>' :
                                    '<svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>';
                                
                                attachmentHtml = `
                                    <div class="mt-3">
                                        <a href="${msg.attachment_url}" target="_blank" class="flex items-center gap-3 p-3 ${isMe ? 'bg-blue-500/20' : 'bg-gray-100'} rounded-lg border ${isMe ? 'border-blue-300/30' : 'border-gray-200'} hover:opacity-90 transition">
                                            <div class="flex-shrink-0">${fileIcon}</div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-medium ${isMe ? 'text-white' : 'text-gray-900'} truncate">${msg.attachment_original_name || 'Download File'}</p>
                                                <p class="text-xs ${isMe ? 'text-blue-100' : 'text-gray-500'}" style="margin-top: 2px">Klik untuk mengunduh</p>
                                            </div>
                                        </a>
                                    </div>`;
                            }
                        }

                        const html = `
                            <div class="flex ${alignment}">
                                <div class="max-w-[85%] ${bg} rounded-2xl px-4 py-3 shadow-sm">
                                    <p class="text-xs ${isMe ? 'text-blue-100' : 'text-gray-500'} mb-1 font-medium">${senderName}</p>
                                    ${msg.message ? `<p class="text-sm ${textColor} whitespace-pre-wrap break-words leading-relaxed">${msg.message}</p>` : ''}
                                    ${attachmentHtml}
                                    <p class="text-xs ${timeColor} text-right mt-2">${time}</p>
                                </div>
                            </div>
                        `;
                        messagesList.innerHTML += html;
                    });
                    scrollToBottom();
                })
                .catch(error => {
                    loadingMessages.innerHTML = `
                        <div class="text-center py-8">
                            <div class="mx-auto w-16 h-16 mb-4 text-red-300">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <p class="text-red-500">Gagal memuat pesan</p>
                        </div>
                    `;
                });
        }

        function scrollToBottom() {
            messagesList.scrollTop = messagesList.scrollHeight;
        }

        if (chatForm) {
            chatForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const message = messageInput.value.trim();
                if (!message && !selectedFile) return;

                const formData = new FormData();
                formData.append('message', message);
                if (selectedFile) {
                    formData.append('attachment', selectedFile);
                }

                // Clear input immediately for better UX
                messageInput.value = '';
                clearFile();

                // Send message
                fetch(`{{ route('chat.send', $appointment->id) }}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        fetchMessages();
                    }
                })
                .catch(error => {
                    console.error('Error sending message:', error);
                    alert('Gagal mengirim pesan. Silakan coba lagi.');
                });
            });

            // Send message on Enter (but allow Shift+Enter for new line)
            messageInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    chatForm.dispatchEvent(new Event('submit'));
                }
            });
        }

        // Initial fetch
        fetchMessages();
        
        // Poll messages every 3 seconds for active consultations
        @if($appointment->status === 'confirmed')
        setInterval(fetchMessages, 3000);
        @endif

        // Auto-scroll to bottom on initial load
        setTimeout(scrollToBottom, 500);
    </script>
</x-app-layout>