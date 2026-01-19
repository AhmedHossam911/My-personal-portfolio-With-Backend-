<x-admin-layout>
    <x-slot name="header">
        Manage Social Links
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-8">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-white">Social Media Profiles</h2>
            <a href="{{ route('dashboard.settings.index') }}"
                class="text-gray-400 hover:text-white transition-colors flex items-center gap-2 group">
                <span class="group-hover:-translate-x-1 transition-transform duration-300">&larr;</span>
                Back to Settings
            </a>
        </div>

        <div class="glass-panel rounded-2xl overflow-hidden relative border border-white/10">
            <form action="{{ route('dashboard.social.bulk') }}" method="POST" class="p-6 md:p-8">
                @csrf
                @method('PUT')

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead
                            class="border-b border-white/10 text-gray-400 uppercase text-xs tracking-wider font-orbitron">
                            <tr>
                                <th class="px-6 py-4 font-medium">Icon</th>
                                <th class="px-6 py-4 font-medium">Platform</th>
                                <th class="px-6 py-4 font-medium">URL / Contact Info</th>
                                <th class="px-6 py-4 text-center font-medium">Order</th>
                                <th class="px-6 py-4 text-center font-medium">Visible</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 text-gray-200">
                            @foreach ($links as $index => $link)
                                <tr class="hover:bg-white/5 transition-colors duration-200 group">
                                    <input type="hidden" name="links[{{ $index }}][id]"
                                        value="{{ $link->id }}">

                                    <td class="px-6 py-4">
                                        <div class="w-10 h-10 p-2 rounded-lg bg-white/5 group-hover:bg-white/10 transition-colors flex items-center justify-center shadow-lg"
                                            style="color: {{ $link->color ?? '#fff' }}">
                                            {!! $link->icon_svg !!}
                                        </div>
                                    </td>
                                    <td
                                        class="px-6 py-4 font-bold text-white group-hover:text-neon-purple transition-colors">
                                        {{ ucfirst($link->platform) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="relative">
                                            <input type="text" name="links[{{ $index }}][url]"
                                                value="{{ $link->url }}"
                                                class="w-full bg-black/40 border border-white/10 rounded-xl px-4 py-3 text-white focus:ring-1 focus:ring-neon-blue focus:border-neon-blue transition-all duration-300 text-sm placeholder-gray-600 shadow-inner group-hover:border-white/20"
                                                placeholder="https://...">
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <input type="number" name="links[{{ $index }}][order]"
                                            value="{{ $link->order }}"
                                            class="w-20 bg-black/40 border border-white/10 rounded-xl px-2 py-2 text-center text-white focus:ring-1 focus:ring-neon-blue focus:border-neon-blue transition-all duration-300 text-sm font-mono shadow-inner">
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <label class="relative inline-flex items-center cursor-pointer justify-center">
                                            <input type="checkbox" name="links[{{ $index }}][is_visible]"
                                                value="1" class="sr-only peer"
                                                {{ $link->is_visible ? 'checked' : '' }}>
                                            <div
                                                class="w-11 h-6 bg-gray-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-neon-green/80 border border-white/10">
                                            </div>
                                        </label>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-8 flex justify-end border-top border-white/10 pt-6">
                    <button type="submit"
                        class="btn-gradient-primary px-8 py-3 text-white font-bold rounded-xl shadow-lg hover:shadow-neon transition-all transform hover:-translate-y-1">
                        Save All Social Links
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
