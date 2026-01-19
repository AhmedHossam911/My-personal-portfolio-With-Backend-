<x-admin-layout>
    <x-slot name="header">
        Edit Certificate
    </x-slot>

    <div class="glass-panel rounded-2xl p-8 md:p-12 relative overflow-hidden">
        <form action="{{ route('dashboard.certificates.update', $certificate) }}" method="POST"
            class="space-y-8 relative z-10">
            @csrf
            @method('PUT')

            <!-- Name & Issuer -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Certificate
                        Name</label>
                    <input type="text" name="name" value="{{ $certificate->name }}" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 placeholder-gray-600 focus:bg-white/10 shadow-inner">
                </div>
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Issuer</label>
                    <input type="text" name="issuer" value="{{ $certificate->issuer }}" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 placeholder-gray-600 focus:bg-white/10 shadow-inner">
                </div>
            </div>

            <!-- Date & Link -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Date
                        Issued</label>
                    <input type="date" name="issue_date" value="{{ $certificate->issue_date->format('Y-m-d') }}"
                        required
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 shadow-inner [color-scheme:dark]">
                </div>
                <div class="space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Credential URL
                        (Optional)</label>
                    <input type="url" name="credential_url" value="{{ $certificate->credential_url }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 placeholder-gray-600 focus:bg-white/10 shadow-inner">
                </div>
            </div>

            <!-- Order & Visibility -->
            <div class="flex flex-col md:flex-row gap-8 md:items-end">
                <div class="flex-1 space-y-2">
                    <label class="block text-gray-400 font-orbitron text-xs uppercase tracking-wider">Order</label>
                    <input type="number" name="order" value="{{ $certificate->order }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple transition-all duration-300 placeholder-gray-600 focus:bg-white/10 shadow-inner">
                </div>
                <div class="pb-3 pt-2 md:pt-0">
                    <label class="inline-flex items-center cursor-pointer group">
                        <input type="checkbox" name="is_visible" class="sr-only peer" value="1"
                            {{ $certificate->is_visible ? 'checked' : '' }}>
                        <div
                            class="w-14 h-8 bg-gray-900 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-neon-green/80 transition-colors border border-white/10 relative">
                        </div>
                        <span
                            class="ml-4 text-sm font-bold text-gray-400 group-hover:text-white transition-colors uppercase tracking-wide">Visible
                            on Site</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end pt-8 border-t border-white/10">
                <a href="{{ route('dashboard.certificates.index') }}"
                    class="px-6 py-3 text-gray-400 hover:text-white transition-colors mr-4 text-sm font-medium rounded-xl hover:bg-white/5">Cancel</a>
                <button type="submit"
                    class="btn-gradient-primary px-8 py-3 text-white font-bold rounded-xl shadow-lg hover:shadow-neon transition-all transform hover:-translate-y-1">
                    Update Certificate
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
