<x-admin-layout>
    <x-slot name="header">
        Add New Project
    </x-slot>

    <div class="glass-panel rounded-2xl p-8 md:p-12 relative overflow-hidden">
        <div
            class="absolute top-0 right-0 w-64 h-64 bg-neon-purple/5 rounded-full filter blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/2">
        </div>

        <form action="{{ route('dashboard.projects.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-8 relative z-10">
            @csrf

            <!-- Title & Live Link -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Project
                        Title</label>
                    <input type="text" name="title" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 placeholder-gray-600 focus:bg-white/10"
                        placeholder="e.g. E-Commerce Platform">
                </div>
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Live Link
                        (Optional)</label>
                    <input type="url" name="link"
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-blue focus:border-neon-blue transition-all duration-300 placeholder-gray-600 focus:bg-white/10"
                        placeholder="https://example.com">
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-2">
                <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Description</label>
                <textarea name="description" rows="5" required
                    class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 placeholder-gray-600 focus:bg-white/10 leading-relaxed"
                    placeholder="Brief description of the project..."></textarea>
            </div>

            <!-- Tech Stack -->
            <div class="space-y-2">
                <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Tech Stack</label>
                <input type="text" name="tech_stack" required
                    class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-cyan focus:border-neon-cyan transition-all duration-300 placeholder-gray-600 focus:bg-white/10"
                    placeholder="e.g. Laravel, Vue.js, MySQL (Comma separated)">
            </div>

            <!-- Image Upload -->
            <div class="space-y-2">
                <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Project Image</label>
                <div class="flex items-center justify-center w-full">
                    <label for="image-upload"
                        class="flex flex-col items-center justify-center w-full h-48 border-2 border-white/10 border-dashed rounded-2xl cursor-pointer bg-white/5 hover:bg-white/10 hover:border-neon-purple/50 transition-all group">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-12 h-12 mb-4 text-gray-500 group-hover:text-neon-purple transition-colors duration-300"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 20 16">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                            </svg>
                            <p class="text-sm text-gray-400 group-hover:text-white transition-colors"><span
                                    class="font-bold text-neon-purple group-hover:underline">Click to upload</span> or
                                drag
                                and drop</p>
                            <p class="text-xs text-gray-600 mt-2">SVG, PNG, JPG or GIF (MAX. 2MB)</p>
                        </div>
                        <input id="image-upload" type="file" name="image" class="hidden" />
                    </label>
                </div>
            </div>

            <!-- Order & Visibility -->
            <div class="flex flex-col md:flex-row gap-8 items-end">
                <div class="flex-1 space-y-2 w-full">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Order</label>
                    <input type="number" name="order" value="0"
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 shadow-inner hover:border-white/20">
                </div>
                <div class="pb-4 w-full md:w-auto">
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" name="is_visible" class="sr-only peer" checked value="1">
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
                <a href="{{ route('dashboard.projects.index') }}"
                    class="px-6 py-3 text-gray-400 hover:text-white transition-colors mr-4 text-sm font-medium rounded-xl hover:bg-white/5">Cancel</a>
                <button type="submit"
                    class="btn-gradient-primary px-8 py-3 text-white font-bold rounded-xl shadow-lg hover:shadow-neon transition-all transform hover:-translate-y-1">
                    Save Project
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
