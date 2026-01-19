<x-admin-layout>
    <x-slot name="header">
        Manage Projects
    </x-slot>
    <div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-6">
        <form action="{{ route('dashboard.projects.index') }}" method="GET" class="flex items-center w-full max-w-md">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search projects..."
                class="flex-1 glass-panel border border-white/10 rounded-l-xl py-3 px-5 text-gray-300 focus:outline-none focus:border-neon-purple focus:ring-1 focus:ring-neon-purple transition-all placeholder-gray-500">
            <button type="submit"
                class="bg-white/5 border border-l-0 border-white/10 rounded-r-xl px-5 py-3 text-gray-300 hover:bg-white/10 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
        </form>

        <a href="{{ route('dashboard.projects.create') }}"
            class="hidden md:inline-flex btn-gradient-primary items-center px-6 py-3 text-white text-sm font-bold rounded-xl shadow-neon hover:shadow-neon-blue transition-all duration-300 transform hover:-translate-y-1">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add New Project
        </a>
    </div>

    <div class="glass-panel rounded-2xl overflow-hidden relative">
        <div class="absolute inset-0 bg-gradient-to-b from-white/5 to-transparent pointer-events-none"></div>

        <!-- Desktop Table -->
        <table class="w-full text-left hidden md:table relative z-10">
            <thead class="border-b border-white/10 text-gray-400 uppercase text-xs tracking-wider font-orbitron">
                <tr>
                    <th class="p-6 font-medium">Order</th>
                    <th class="p-6 font-medium">Title</th>
                    <th class="p-6 font-medium">Tech Stack</th>
                    <th class="p-6 font-medium">Status</th>
                    <th class="p-6 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-gray-200">
                @foreach ($projects as $project)
                    <tr class="hover:bg-white/5 transition-colors duration-200 group">
                        <td class="p-6 font-mono text-sm text-neon-cyan">#{{ $project->order }}</td>
                        <td class="p-6">
                            <div class="font-bold text-lg text-white group-hover:text-neon-purple transition-colors">
                                {{ $project->title }}</div>
                        </td>
                        <td class="p-6">
                            <span
                                class="inline-block px-3 py-1 bg-white/5 rounded-lg text-xs text-blue-300 border border-white/10 backdrop-blur-sm">
                                {{ $project->tech_stack }}
                            </span>
                        </td>
                        <td class="p-6">
                            @if ($project->is_visible)
                                <div class="flex items-center">
                                    <div
                                        class="w-2 h-2 rounded-full bg-green-500 shadow-[0_0_10px_#22c55e] mr-3 animate-pulse">
                                    </div>
                                    <span class="text-green-400 text-xs font-bold uppercase tracking-wide">Live</span>
                                </div>
                            @else
                                <div class="flex items-center">
                                    <div class="w-2 h-2 rounded-full bg-gray-500 mr-3"></div>
                                    <span class="text-gray-500 text-xs font-bold uppercase tracking-wide">Hidden</span>
                                </div>
                            @endif
                        </td>
                        <td class="p-6 text-right space-x-3">
                            <a href="{{ route('dashboard.projects.edit', $project) }}"
                                class="text-gray-400 hover:text-white transition-colors hover:underline underline-offset-4 decoration-neon-blue font-medium">Edit</a>

                            <form action="{{ route('dashboard.projects.destroy', $project) }}" method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Are you sure you want to delete this project?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-red-400 hover:text-red-300 transition-colors hover:underline underline-offset-4 decoration-red-500 font-medium">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Mobile Cards Grid -->
        <div class="md:hidden grid grid-cols-1 gap-4 p-4">
            @foreach ($projects as $project)
                <div
                    class="bg-gray-800/40 p-5 rounded-xl border border-gray-700/50 shadow-lg hover:border-neon-purple/50 transition-all duration-300 relative group overflow-hidden">
                    <div
                        class="absolute top-0 left-0 w-1 h-full {{ $project->is_visible ? 'bg-gradient-to-b from-green-400 to-emerald-600' : 'bg-gray-700' }}">
                    </div>

                    <div class="flex justify-between items-start mb-3 pl-3">
                        <h3 class="font-bold text-xl text-white group-hover:text-neon-purple transition-colors">
                            {{ $project->title }}</h3>
                        <span
                            class="text-xs font-mono text-gray-500 bg-gray-900/50 px-2 py-1 rounded">#{{ $project->order }}</span>
                    </div>

                    <div class="pl-3 mb-4">
                        <span
                            class="inline-block px-2 py-1 bg-gray-700/30 rounded text-xs text-blue-300 border border-blue-900/30">
                            {{ $project->tech_stack }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center border-t border-gray-700/50 pt-4 pl-3">
                        @if ($project->is_visible)
                            <span class="flex items-center text-green-400 text-xs font-bold uppercase">
                                <span class="w-2 h-2 rounded-full bg-green-400 mr-2 shadow-[0_0_8px_#22c55e]"></span>
                                Visible
                            </span>
                        @else
                            <span class="flex items-center text-gray-500 text-xs font-bold uppercase">
                                <span class="w-2 h-2 rounded-full bg-gray-500 mr-2"></span> Hidden
                            </span>
                        @endif
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('dashboard.projects.edit', $project) }}"
                                class="text-sm font-medium text-gray-300 hover:text-white transition-colors">Edit</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($projects->isEmpty())
            <div class="p-20 text-center relative z-10">
                <div
                    class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-white/5 border border-white/10 mb-8 shadow-inner animate-float">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                        </path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-white mb-3 font-orbitron">No projects found</h3>
                <p class="text-gray-400 mb-8 max-w-md mx-auto">Start building your portfolio by adding your first
                    project to the system.</p>
                <a href="{{ route('dashboard.projects.create') }}"
                    class="btn-gradient-primary inline-flex items-center px-8 py-3 text-white font-bold rounded-xl shadow-lg transition-all transform hover:scale-105">
                    Launch Project 🚀
                </a>
            </div>
        @endif
    </div>
</x-admin-layout>
