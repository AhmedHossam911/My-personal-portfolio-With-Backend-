<div x-data="{
    open: false,
    messages: [
        { role: 'assistant', text: 'Hi! I\'m Ahmed\'s Assistant. 🤖\nI can tell you about his projects, skills, and experience.\n\nType a question or click a topic below!' }
    ],
    userInput: '',
    loading: false,
    quickReplies: [
        'Tell me about your projects',
        'What are your main skills?',
        'How can I contact you?',
        'Tell me about yourself'
    ],
    async sendMessage(text = null) {
        text = text || this.userInput;
        if (!text.trim() || this.loading) return;

        this.messages.push({ role: 'user', text: text });
        this.userInput = '';
        this.loading = true;
        this.scrollToBottom();

        try {
            const response = await fetch('{{ route('chat') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: text })
            });

            const data = await response.json();

            if (data.reply) {
                // Simulate typing delay for realism
                setTimeout(() => {
                    this.messages.push({ role: 'assistant', text: data.reply });
                    this.scrollToBottom();
                }, 500);
            } else {
                this.messages.push({ role: 'assistant', text: 'I am having trouble responding right now.' });
            }
        } catch (error) {
            console.error(error);
            this.messages.push({ role: 'assistant', text: 'Sorry, I encountered an error.' });
        } finally {
            // Keep loading true slightly longer for the delay
            setTimeout(() => {
                this.loading = false;
                this.scrollToBottom();
            }, 600);
        }
    },
    scrollToBottom() {
        this.$nextTick(() => {
            const chatBox = document.getElementById('chat-messages');
            chatBox.scrollTop = chatBox.scrollHeight;
        });
    }
}" class="fixed bottom-6 right-6 z-50 font-sans">

    <!-- Chat Trigger Button -->
    <button @click="open = !open"
        class="w-16 h-16 rounded-full bg-gradient-to-r from-neon-blue to-neon-purple text-white shadow-neon flex items-center justify-center transform transition-all duration-300 hover:scale-110 active:scale-95 focus:outline-none ring-2 ring-white/20">
        <svg x-show="!open" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
            </path>
        </svg>
        <svg x-show="open" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    <!-- Chat Window -->
    <div x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-10 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-10 scale-95" x-cloak
        class="absolute bottom-20 right-0 w-[calc(100vw-3rem)] sm:w-[400px] h-[500px] bg-space-dark/95 backdrop-blur-xl border border-gray-700/50 rounded-2xl shadow-2xl flex flex-col overflow-hidden">

        <!-- Header -->
        <div
            class="px-6 py-4 bg-gradient-to-r from-neon-blue/20 to-neon-purple/20 border-b border-gray-700 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                <h3 class="font-orbitron font-bold text-white tracking-widest text-sm">AHMED_ASSISTANT</h3>
            </div>
            <div class="text-xs text-neon-blue font-mono border border-neon-blue/30 px-2 py-0.5 rounded">AI V1.0</div>
        </div>

        <!-- Messages Area -->
        <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'"
                    class="animate-fade-in-up">
                    <div :class="msg.role === 'user' ?
                        'bg-gradient-to-r from-neon-blue to-neon-purple text-white rounded-tr-none' :
                        'bg-white/10 text-gray-200 border border-white/5 rounded-tl-none backdrop-blur-sm'"
                        class="max-w-[85%] rounded-2xl px-4 py-3 text-sm leading-relaxed shadow-lg pb-1">
                        <p x-html="msg.text.replace(/\n/g, '<br>')"></p>
                    </div>
                </div>
            </template>

            <!-- Quick Replies -->
            <div x-show="messages.length === 1 && !loading" class="grid grid-cols-2 gap-2 mt-4 animate-fade-in-up">
                <template x-for="reply in quickReplies">
                    <button @click="sendMessage(reply)"
                        class="px-3 py-2 text-xs font-medium text-gray-300 bg-white/5 border border-white/10 rounded-xl hover:bg-neon-purple/20 hover:border-neon-purple/50 hover:text-white transition-all duration-300 text-left">
                        <span x-text="reply"></span>
                    </button>
                </template>
            </div>

            <!-- Loading Indicator -->
            <div x-show="loading" class="flex justify-start animate-pulse">
                <div
                    class="bg-white/5 border border-white/5 text-gray-400 rounded-2xl rounded-tl-none px-4 py-3 shadow-lg flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 bg-neon-blue rounded-full animate-bounce"></span>
                    <span class="w-1.5 h-1.5 bg-neon-purple rounded-full animate-bounce"
                        style="animation-delay: 0.2s"></span>
                    <span class="w-1.5 h-1.5 bg-neon-cyan rounded-full animate-bounce"
                        style="animation-delay: 0.4s"></span>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-4 bg-gray-900/50 border-t border-gray-700">
            <form @submit.prevent="sendMessage()" class="relative">
                <input type="text" x-model="userInput" placeholder="Ask about Ahmed..."
                    class="w-full bg-black/50 border border-gray-700/50 rounded-xl pl-4 pr-12 py-3.5 text-white text-sm focus:outline-none focus:border-neon-purple focus:ring-1 focus:ring-neon-purple/50 transition-all placeholder-gray-500 backdrop-blur-sm">
                <button type="submit" :disabled="!userInput.trim() || loading"
                    class="absolute right-2 top-1/2 transform -translate-y-1/2 p-1.5 text-neon-blue hover:text-white transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>
