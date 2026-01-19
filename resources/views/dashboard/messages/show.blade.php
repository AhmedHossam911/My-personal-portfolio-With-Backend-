<x-admin-layout>
    <x-slot name="header">
        Read Message
    </x-slot>

    <div class="glass-panel p-8 md:p-12 relative overflow-hidden rounded-2xl max-w-4xl mx-auto">
        <div
            class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 border-b border-white/10 pb-6 gap-4">
            <div>
                <h3 class="text-3xl font-bold font-orbitron text-white mb-2">{{ $message->name }}</h3>
                <a href="mailto:{{ $message->email }}"
                    class="text-neon-cyan font-mono text-sm hover:text-white transition-colors flex items-center gap-2 group">
                    <svg class="w-4 h-4 group-hover:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                    {{ $message->email }}
                </a>
            </div>
            <div class="flex items-center gap-2 text-gray-400 text-sm font-mono bg-white/5 px-4 py-2 rounded-full">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                {{ $message->created_at->format('M d, Y • H:i') }}
            </div>
        </div>

        <div class="prose prose-invert max-w-none text-gray-300 mb-10 whitespace-pre-wrap leading-relaxed">
            {{ $message->message }}
        </div>

        <div class="flex flex-col-reverse md:flex-row justify-end gap-4 border-t border-white/10 pt-8">
            <a href="{{ route('dashboard.messages.index') }}"
                class="px-6 py-3 text-gray-400 hover:text-white transition-colors text-sm font-medium rounded-xl hover:bg-white/5 text-center flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Back to Inbox
            </a>
            <a href="mailto:{{ $message->email }}"
                class="btn-gradient-primary px-8 py-3 text-white font-bold rounded-xl shadow-lg hover:shadow-neon transition-all transform hover:-translate-y-1 text-center">
                Reply via Email
            </a>
        </div>
    </div>
</x-admin-layout>
