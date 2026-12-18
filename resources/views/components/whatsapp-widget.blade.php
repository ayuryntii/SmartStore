<!-- FLOATING WHATSAPP CHATBOT WIDGET FOR UMKM -->
<div x-data="whatsappChatbotWidget()" class="fixed bottom-6 right-6 z-50 font-sans">
    
    <!-- Floating Circular Action Button -->
    <button @click="toggleChat()" type="button"
            class="group relative flex items-center gap-2.5 px-4 py-3 rounded-full bg-[#25D366] hover:bg-[#20ba5a] text-white shadow-2xl shadow-emerald-950/30 transition-all duration-200 hover:scale-105 focus:outline-none">
        <span class="relative flex h-3 w-3">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
        </span>
        <i data-lucide="message-circle" class="w-5 h-5 shrink-0"></i>
        <span class="text-xs font-extrabold tracking-wide hidden sm:inline">Tanya Chatbot WA</span>
        
        <!-- Unread Notification Badge -->
        <span x-show="!isOpen && unreadCount > 0" x-cloak
              class="absolute -top-1.5 -right-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-rose-500 text-[10px] font-black text-white shadow">
            1
        </span>
    </button>

    <!-- Chat Modal Window -->
    <div x-show="isOpen" x-cloak @click.away="isOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="absolute bottom-16 right-0 w-[92vw] sm:w-[410px] bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col h-[520px] max-h-[85vh]">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-[#075E54] to-[#128C7E] text-white p-3.5 flex items-center justify-between shadow-sm shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="relative">
                    <div class="w-10 h-10 rounded-full bg-emerald-900 border-2 border-emerald-300 flex items-center justify-center text-base shadow-sm">
                        🏪
                    </div>
                    <span class="w-3 h-3 rounded-full bg-emerald-400 absolute bottom-0 right-0 border-2 border-[#075E54]"></span>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <h4 class="text-xs font-bold leading-tight tracking-tight">Chatbot Warung Sembako</h4>
                        <span class="px-1.5 py-0.2 rounded text-[9px] font-extrabold bg-emerald-500/30 text-emerald-100 border border-emerald-400/30">Auto AI</span>
                    </div>
                    <span class="text-[10px] text-emerald-100/90 block leading-tight">WA: <strong>0821-2519-8230</strong> &bull; Aktif 24 Jam</span>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <button @click="clearHistory()" title="Bersihkan Percakapan" class="text-emerald-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </button>
                <button @click="isOpen = false" class="text-emerald-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- Quick Chips Bar -->
        <div class="px-3 py-2 bg-slate-50 border-b border-slate-200/80 flex items-center gap-1.5 overflow-x-auto text-[11px] whitespace-nowrap scrollbar-none shrink-0">
            <button type="button" @click="sendQuick('apakah beras ramos ready?')" class="px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 shadow-xs transition">
                📦 Beras Ramos?
            </button>
            <button type="button" @click="sendQuick('ada minyak goreng bimoli?')" class="px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 shadow-xs transition">
                🍳 Minyak Bimoli?
            </button>
            <button type="button" @click="sendQuick('berapa harga telur ayam?')" class="px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 shadow-xs transition">
                🥚 Harga Telur?
            </button>
            <button type="button" @click="sendQuick('promo hari ini apa saja?')" class="px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 shadow-xs transition">
                🎁 Promo Hari Ini
            </button>
            <button type="button" @click="sendQuick('nomor rekening transfer')" class="px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 shadow-xs transition">
                💳 No. Rekening
            </button>
            <button type="button" @click="sendQuick('jam buka warung')" class="px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-emerald-500 hover:text-emerald-700 font-semibold text-slate-700 shadow-xs transition">
                🕒 Jam Buka
            </button>
        </div>

        <!-- Message History Body -->
        <div id="widgetChatHistory" class="flex-1 p-3.5 overflow-y-auto space-y-3 bg-[#E5DDD5]/35 text-xs">
            <template x-for="(msg, index) in messages" :key="index">
                <div>
                    <!-- User Message Bubble -->
                    <template x-if="msg.sender === 'user'">
                        <div class="flex items-end justify-end gap-1.5">
                            <div class="bg-[#DCF8C6] p-3 rounded-2xl rounded-tr-none shadow-xs max-w-[85%] border border-emerald-200/80 leading-relaxed text-slate-800">
                                <span class="block font-medium" x-text="msg.text"></span>
                                <span class="text-[9px] text-slate-400 block mt-1 text-right" x-text="msg.time"></span>
                            </div>
                        </div>
                    </template>

                    <!-- Bot Message Bubble -->
                    <template x-if="msg.sender === 'bot'">
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 rounded-full bg-emerald-800 text-white flex items-center justify-center text-[10px] font-bold shrink-0 mt-1 shadow-xs">
                                🤖
                            </div>
                            <div class="bg-white p-3.5 rounded-2xl rounded-tl-none shadow-xs max-w-[85%] border border-slate-200/80 leading-relaxed text-slate-800 space-y-2.5">
                                <div class="whitespace-pre-line text-xs font-normal" x-html="formatBotText(msg.text)"></div>
                                
                                <!-- Action to continue in WhatsApp -->
                                <div class="pt-1.5 border-t border-slate-100 flex items-center justify-between">
                                    <span class="text-[9px] text-slate-400" x-text="msg.time"></span>
                                    <a :href="'https://wa.me/6282125198230?text=' + encodeURIComponent(msg.origQuery || 'Halo warung, saya mau pesan')" target="_blank"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-[#075E54] font-bold text-[10px] transition border border-emerald-200">
                                        <i data-lucide="message-circle" class="w-3 h-3"></i>
                                        <span>Buka di WA (082125198230)</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            <!-- Typing Indicator -->
            <div x-show="isTyping" class="flex items-center gap-2 text-slate-500 text-xs italic">
                <div class="w-6 h-6 rounded-full bg-emerald-800 text-white flex items-center justify-center text-[10px] font-bold shrink-0">
                    🤖
                </div>
                <div class="bg-white px-3.5 py-2 rounded-2xl rounded-tl-none border border-slate-200 shadow-xs flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-bounce"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-bounce [animation-delay:0.2s]"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-bounce [animation-delay:0.4s]"></span>
                    <span class="text-[10px] text-slate-400 font-medium ml-1">Mengecek data stok...</span>
                </div>
            </div>
        </div>

        <!-- Chat Input Form -->
        <div class="p-2.5 bg-white border-t border-slate-200 shrink-0">
            <form @submit.prevent="sendMessage()" class="flex items-center gap-2">
                <label for="widget-wa-input" class="sr-only">Pesan Chatbot WhatsApp</label>
                <input id="widget-wa-input" type="text" x-model="inputText" placeholder="Tanya stok, harga, atau jam toko..." 
                       class="flex-1 text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50"
                       :disabled="isTyping">
                <button type="submit" :disabled="isTyping || !inputText.trim()"
                        class="p-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white shadow-sm transition">
                    <i data-lucide="send" class="w-4 h-4"></i>
                </button>
            </form>
            <div class="flex items-center justify-between px-1 pt-1.5 text-[10px] text-slate-400">
                <span>Terhubung ke nomor resmi: <strong>0821-2519-8230</strong></span>
                <a href="https://wa.me/6282125198230" target="_blank" class="text-emerald-700 font-bold hover:underline">
                    Buka WhatsApp &rarr;
                </a>
            </div>
        </div>

    </div>
</div>

<script>
    function whatsappChatbotWidget() {
        return {
            isOpen: false,
            isTyping: false,
            inputText: '',
            unreadCount: 1,
            messages: [
                {
                    sender: 'bot',
                    text: 'Halo Bunda & Sahabat Warung! 👋\nSaya asisten virtual toko siap menjawab ketersediaan stok sembako, harga, tagihan, dan promo hari ini secara otomatis.\n\nSilakan ketik pertanyaan Anda (contoh: *"apakah beras ramos ready?"* atau *"harga minyak bimoli"*).',
                    time: 'Otomatis',
                    origQuery: 'Halo Warung'
                }
            ],

            toggleChat() {
                this.isOpen = !this.isOpen;
                if (this.isOpen) {
                    this.unreadCount = 0;
                    this.scrollToBottom();
                    setTimeout(() => { if (window.lucide) lucide.createIcons(); }, 50);
                }
            },

            sendQuick(text) {
                this.inputText = text;
                this.sendMessage();
            },

            sendMessage() {
                const text = this.inputText.trim();
                if (!text || this.isTyping) return;

                const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                this.messages.push({
                    sender: 'user',
                    text: text,
                    time: time
                });

                const currentQuery = text;
                this.inputText = '';
                this.isTyping = true;
                this.scrollToBottom();

                fetch("{{ route('whatsapp.simulate') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ message: currentQuery })
                })
                .then(res => res.json())
                .then(data => {
                    this.isTyping = false;
                    const replyTime = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    this.messages.push({
                        sender: 'bot',
                        text: data.bot_reply,
                        time: replyTime,
                        origQuery: currentQuery
                    });
                    this.scrollToBottom();
                    setTimeout(() => { if (window.lucide) lucide.createIcons(); }, 50);
                })
                .catch(err => {
                    this.isTyping = false;
                    this.messages.push({
                        sender: 'bot',
                        text: 'Maaf, terjadi gangguan saat menghubungi server. Silakan hubungi langsung via WhatsApp 082125198230.',
                        time: 'Error',
                        origQuery: currentQuery
                    });
                    this.scrollToBottom();
                });
            },

            clearHistory() {
                this.messages = [
                    {
                        sender: 'bot',
                        text: 'Percakapan telah direset. Silakan ketik pertanyaan stok sembako atau info toko yang Anda butuhkan! 😊',
                        time: 'Baru saja',
                        origQuery: 'Halo'
                    }
                ];
                setTimeout(() => { if (window.lucide) lucide.createIcons(); }, 50);
            },

            formatBotText(raw) {
                // Convert WhatsApp markdown (*bold*, _italic_) to HTML
                let formatted = raw.replace(/\*(.*?)\*/g, '<strong>$1</strong>');
                formatted = formatted.replace(/_(.*?)_/g, '<em>$1</em>');
                return formatted;
            },

            scrollToBottom() {
                this.$nextTick(() => {
                    const el = document.getElementById('widgetChatHistory');
                    if (el) el.scrollTop = el.scrollHeight;
                });
            }
        };
    }
</script>
