<x-admin-layout>
    <x-slot name="header">
        Inbox
    </x-slot>



    <div class="mb-8">
        <form action="{{ route('dashboard.messages.index') }}" method="GET" class="flex items-center max-w-md">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search messages..."
                class="flex-1 glass-panel border border-white/10 rounded-l-xl py-3 px-5 text-gray-300 focus:outline-none focus:border-neon-purple focus:ring-1 focus:ring-neon-purple transition-all placeholder-gray-500">
            <button type="submit"
                class="bg-white/5 border border-l-0 border-white/10 rounded-r-xl px-5 py-3 text-gray-300 hover:bg-white/10 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
        </form>
    </div>

    <div class="glass-panel rounded-2xl overflow-hidden relative">
        <div class="absolute inset-0 bg-gradient-to-b from-white/5 to-transparent pointer-events-none"></div>

        <!-- Desktop Table -->
        <table class="w-full text-left hidden md:table relative z-10">
            <thead class="border-b border-white/10 text-gray-400 uppercase text-xs tracking-wider font-orbitron">
                <tr>
                    <th class="p-6 font-medium">Status</th>
                    <th class="p-6 font-medium">Name</th>
                    <th class="p-6 font-medium">Subject/Message</th>
                    <th class="p-6 font-medium">Date</th>
                    <th class="p-6 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-gray-200">
                @forelse($messages as $message)
                    <tr
                        class="hover:bg-white/5 transition-colors duration-200 {{ $message->is_read ? '' : 'bg-neon-purple/5' }}">
                        <td class="p-6">
                            @if (!$message->is_read)
                                <span class="relative flex h-3 w-3">
                                    <span
                                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-neon-purple opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-neon-purple"></span>
                                </span>
                            @else
                                <span class="text-gray-500 text-xs font-mono uppercase">Read</span>
                            @endif
                        </td>
                        <td class="p-6 font-bold text-white">{{ $message->name }}</td>
                        <td class="p-6 text-sm text-gray-400 truncate max-w-xs">{{ Str::limit($message->message, 50) }}
                        </td>
                        <td class="p-6 text-xs text-gray-500 font-mono">{{ $message->created_at->diffForHumans() }}</td>
                        <td class="p-6 flex space-x-4 items-center">
                            <a href="{{ route('dashboard.messages.show', $message) }}"
                                class="text-neon-cyan hover:text-white transition-colors text-sm font-medium">
                                View
                            </a>

                            @if ($message->is_read)
                                <form action="{{ route('dashboard.messages.unread', $message) }}" method="POST"
                                    class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="text-yellow-500 hover:text-yellow-400 transition-colors text-sm"
                                        title="Mark as Unread">
                                        Unread
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('dashboard.messages.destroy', $message) }}" method="POST"
                                onsubmit="return confirm('Are you sure?')" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-red-400 hover:text-red-300 transition-colors text-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-gray-600 mb-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                    </path>
                                </svg>
                                <p class="text-lg">No messages found in your inbox.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Mobile Cards -->
        <div class="md:hidden space-y-4 p-4">
            @forelse($messages as $message)
                <div
                    class="glass-panel p-5 rounded-xl border border-white/5 {{ $message->is_read ? '' : 'border-l-4 border-l-neon-purple' }}">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="font-bold text-white">{{ $message->name }}</h3>
                            <p class="text-xs text-gray-400">{{ $message->email }}</p>
                        </div>
                        <span
                            class="text-xs text-gray-500 font-mono">{{ $message->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-300 mb-4 line-clamp-2">{{ Str::limit($message->message, 80) }}</p>
                    <div class="flex justify-end space-x-4 border-t border-white/10 pt-3 items-center">
                        @if ($message->is_read)
                            <form action="{{ route('dashboard.messages.unread', $message) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="text-yellow-500 hover:text-yellow-400 text-xs font-medium uppercase tracking-wide">
                                    Mark Unread
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('dashboard.messages.show', $message) }}"
                            class="text-neon-cyan hover:text-white transition-colors text-sm font-medium">View</a>
                        <form action="{{ route('dashboard.messages.destroy', $message) }}" method="POST"
                            onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-red-400 hover:text-red-300 transition-colors text-sm">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center text-gray-500 py-8">No messages found.</div>
            @endforelse
        </div>

        <div class="p-6 border-t border-white/10">
            {{ $messages->links() }}
        </div>
    </div>
</x-admin-layout>
