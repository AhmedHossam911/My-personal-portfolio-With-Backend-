<x-admin-layout>
    <x-slot name="header">
        Edit Custom Section
    </x-slot>

    <div class="glass-panel rounded-2xl p-8 md:p-12 relative overflow-hidden">
        <form action="{{ route('dashboard.sections.update', $section) }}" method="POST" class="space-y-8 relative z-10">
            @csrf
            @method('PUT')

            <!-- Type Selector -->
            <div class="space-y-2">
                <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Section Type</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <label class="cursor-pointer group">
                        <input type="radio" name="type" value="text" class="peer sr-only"
                            {{ $section->type === 'text' ? 'checked' : '' }}>
                        <div
                            class="p-4 rounded-xl bg-white/5 border border-white/10 hover:border-neon-blue peer-checked:bg-neon-blue/20 peer-checked:border-neon-blue transition-all text-center group-hover:scale-105">
                            <span class="block font-bold text-white mb-1">Text</span>
                            <span class="text-xs text-gray-400 group-hover:text-gray-300">Simple content</span>
                        </div>
                    </label>
                    <label class="cursor-pointer group">
                        <input type="radio" name="type" value="html" class="peer sr-only"
                            {{ $section->type === 'html' ? 'checked' : '' }}>
                        <div
                            class="p-4 rounded-xl bg-white/5 border border-white/10 hover:border-neon-purple peer-checked:bg-neon-purple/20 peer-checked:border-neon-purple transition-all text-center group-hover:scale-105">
                            <span class="block font-bold text-white mb-1">HTML</span>
                            <span class="text-xs text-gray-400 group-hover:text-gray-300">Custom Code</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Titles -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Section
                        Title</label>
                    <input type="text" name="title" value="{{ $section->title }}" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 placeholder-gray-600 focus:bg-white/10 shadow-inner">
                </div>
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Nav Title
                        (Optional)</label>
                    <input type="text" name="nav_title" value="{{ $section->nav_title }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 placeholder-gray-600 focus:bg-white/10 shadow-inner">
                </div>
            </div>

            <!-- Content -->
            <div class="space-y-2">
                <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Content</label>
                <textarea name="content" rows="8" required
                    class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 font-mono text-sm leading-relaxed shadow-inner placeholder-gray-600 focus:bg-white/10">{{ $section->content }}</textarea>
                <p class="mt-2 text-xs text-gray-500 font-mono">Supports HTML tags for formatting.</p>
            </div>

            <!-- Order & Visibility -->
            <div class="flex flex-col md:flex-row gap-8 md:items-end">
                <div class="flex-1 space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Order</label>
                    <input type="number" name="order" value="{{ $section->order }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 placeholder-gray-600 focus:bg-white/10 shadow-inner">
                </div>
                <div class="pb-3 pt-2 md:pt-0">
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" name="is_visible" class="sr-only peer" value="1"
                            {{ $section->is_visible ? 'checked' : '' }}>
                        <div
                            class="w-14 h-8 bg-gray-900 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-neon-green/80 transition-colors border border-white/10 relative">
                        </div>
                        <span
                            class="ml-4 text-sm font-bold text-gray-400 group-hover:text-white transition-colors uppercase tracking-wide">Visible
                            on Site</span>
                    </label>
                </div>
            </div>

            <div
                class="flex flex-col-reverse md:flex-row justify-end pt-8 border-t border-white/10 md:items-center gap-4 md:gap-0">
                <form action="{{ route('dashboard.sections.destroy', $section) }}" method="POST"
                    class="md:mr-auto w-full md:w-auto" onsubmit="return confirm('Delete this section completely?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full md:w-auto px-6 py-3 text-red-400 hover:text-white hover:bg-red-500/20 rounded-xl transition-colors border border-transparent hover:border-red-500/50 font-medium">Delete
                        Section</button>
                </form>

                <div class="flex items-center justify-end w-full md:w-auto">
                    <a href="{{ route('dashboard.sections.index') }}"
                        class="px-6 py-3 text-gray-400 hover:text-white transition-colors mr-4 text-sm font-medium rounded-xl hover:bg-white/5">Cancel</a>
                    <button type="submit"
                        class="btn-gradient-primary px-8 py-3 text-white font-bold rounded-xl shadow-lg hover:shadow-neon transition-all transform hover:-translate-y-1">
                        Update Section
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-admin-layout>
