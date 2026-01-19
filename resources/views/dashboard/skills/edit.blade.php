<x-admin-layout>
    <x-slot name="header">
        Edit Skill
    </x-slot>

    <div class="glass-panel rounded-2xl p-8 md:p-12 relative overflow-hidden">
        <div
            class="absolute top-0 right-0 w-64 h-64 bg-neon-purple/5 rounded-full filter blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2">
        </div>

        <form action="{{ route('dashboard.skills.update', $skill) }}" method="POST" class="space-y-8 relative z-10">
            @csrf
            @method('PUT')

            <!-- Name & Icon -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Skill Name</label>
                    <input type="text" name="name" value="{{ $skill->name }}" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 shadow-inner hover:border-gray-500">
                </div>
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Icon</label>
                    <input type="text" name="icon" value="{{ $skill->icon }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-blue focus:border-neon-blue transition-all duration-300 shadow-inner hover:border-gray-500">
                </div>
            </div>

            <!-- Category & Proficiency -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Category</label>
                    <div class="relative">
                        <select name="category"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 appearance-none focus:bg-white/10">
                            <option value="technical" {{ $skill->category === 'technical' ? 'selected' : '' }}
                                class="bg-gray-900 text-white">Technical
                                Skill</option>
                            <option value="soft" {{ $skill->category === 'soft' ? 'selected' : '' }}
                                class="bg-gray-900 text-white">Soft Skill</option>
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Proficiency
                        (%)</label>
                    <input type="number" name="proficiency" min="0" max="100"
                        value="{{ $skill->proficiency }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-cyan focus:border-neon-cyan transition-all duration-300 shadow-inner hover:border-gray-500">
                </div>
            </div>

            <!-- Order & Visibility -->
            <div class="flex flex-col md:flex-row gap-8 items-end">
                <div class="flex-1 space-y-2 w-full">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Order</label>
                    <input type="number" name="order" value="{{ $skill->order }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 shadow-inner hover:border-white/20">
                </div>
                <div class="pb-4 w-full md:w-auto">
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" name="is_visible" class="sr-only peer" value="1"
                            {{ $skill->is_visible ? 'checked' : '' }}>
                        <div
                            class="w-14 h-8 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-gray-300 after:border-gray-300 after:border after:rounded-full after:h-7 after:w-7 after:transition-all peer-checked:bg-neon-purple relative transition-colors">
                        </div>
                        <span
                            class="ml-3 text-sm font-medium text-gray-300 group-hover:text-white transition-colors">Visible
                            on Site</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end pt-8 border-t border-white/10">
                <a href="{{ route('dashboard.skills.index') }}"
                    class="px-6 py-3 text-gray-400 hover:text-white transition-colors mr-4 text-sm font-medium rounded-xl hover:bg-white/5">Cancel</a>
                <button type="submit"
                    class="btn-gradient-primary px-8 py-3 text-white font-bold rounded-xl shadow-lg hover:shadow-neon transition-all transform hover:-translate-y-1">
                    Update Skill
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
