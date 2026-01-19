<x-admin-layout>
    <x-slot name="header">
        Section Visibility Settings
    </x-slot>



    <div class="max-w-5xl mx-auto glass-panel rounded-2xl overflow-hidden relative" x-data="{ activeTab: 'general' }">
        <div
            class="absolute top-0 right-0 w-96 h-96 bg-neon-purple/5 rounded-full filter blur-3xl pointer-events-none -translate-y-1/2 translate-x-1/3">
        </div>
        <div
            class="absolute bottom-0 left-0 w-64 h-64 bg-neon-blue/5 rounded-full filter blur-3xl pointer-events-none translate-y-1/3 -translate-x-1/3">
        </div>

        <!-- Tabs Header -->
        <div class="flex border-b border-white/10 overflow-x-auto relative z-10 backdrop-blur-md bg-white/5">
            <button @click="activeTab = 'general'"
                :class="activeTab === 'general' ? 'text-white border-b-2 border-neon-purple bg-white/5' :
                    'text-gray-400 hover:text-white hover:bg-white/5'"
                class="px-6 py-4 font-orbitron text-xs tracking-wider font-bold transition-all whitespace-nowrap uppercase">
                General
            </button>
            <button @click="activeTab = 'hero'"
                :class="activeTab === 'hero' ? 'text-white border-b-2 border-neon-purple bg-white/5' :
                    'text-gray-400 hover:text-white hover:bg-white/5'"
                class="px-6 py-4 font-orbitron text-xs tracking-wider font-bold transition-all whitespace-nowrap uppercase">
                Hero
            </button>
            <button @click="activeTab = 'about'"
                :class="activeTab === 'about' ? 'text-white border-b-2 border-neon-purple bg-white/5' :
                    'text-gray-400 hover:text-white hover:bg-white/5'"
                class="px-6 py-4 font-orbitron text-xs tracking-wider font-bold transition-all whitespace-nowrap uppercase">
                About
            </button>
            <button @click="activeTab = 'sections'"
                :class="activeTab === 'sections' ? 'text-white border-b-2 border-neon-purple bg-white/5' :
                    'text-gray-400 hover:text-white hover:bg-white/5'"
                class="px-6 py-4 font-orbitron text-xs tracking-wider font-bold transition-all whitespace-nowrap uppercase">
                Titles
            </button>
            <button @click="activeTab = 'social'"
                :class="activeTab === 'social' ? 'text-white border-b-2 border-neon-purple bg-white/5' :
                    'text-gray-400 hover:text-white hover:bg-white/5'"
                class="px-6 py-4 font-orbitron text-xs tracking-wider font-bold transition-all whitespace-nowrap uppercase">
                Social
            </button>
        </div>

        <form action="{{ route('dashboard.settings.update') }}" method="POST" enctype="multipart/form-data"
            class="p-8 space-y-8 relative z-10">
            @csrf

            <!-- GENERAL TAB -->
            <div x-show="activeTab === 'general'" class="space-y-8"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0">
                <!-- Profile Image -->
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-white font-orbitron">Profile & Visibility</h3>
                    <div class="flex items-center gap-6 p-6 bg-white/5 rounded-2xl border border-white/10">
                        @if (isset($settings['profile_image']))
                            <div
                                class="w-24 h-24 rounded-full overflow-hidden border-2 border-neon-purple shadow-[0_0_15px_rgba(176,38,255,0.3)] shrink-0">
                                <img src="{{ asset('storage/' . $settings['profile_image']) }}" alt="Profile"
                                    class="w-full h-full object-cover">
                            </div>
                        @endif
                        <div class="flex-1">
                            <label
                                class="block text-gray-300 font-orbitron text-xs uppercase tracking-wider mb-3">Profile
                                Picture</label>
                            <input type="file" name="profile_image"
                                class="w-full text-sm text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-neon-purple file:text-white hover:file:bg-neon-purple/80 cursor-pointer file:transition-colors file:font-semibold">
                        </div>
                    </div>
                </div>

                <!-- CV -->
                <div class="flex items-center gap-6 p-6 bg-white/5 rounded-2xl border border-white/10">
                    <div class="shrink-0 text-red-400">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <label class="block text-gray-300 font-orbitron text-xs uppercase tracking-wider mb-3">CV /
                            Resume (PDF)</label>
                        <input type="file" name="cv_file"
                            class="w-full text-sm text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-red-500 file:text-white hover:file:bg-red-600 cursor-pointer file:transition-colors file:font-semibold">
                        @if (isset($settings['cv_file']))
                            <span class="text-xs text-green-400 mt-2 block font-medium flex items-center"><span
                                    class="w-1.5 h-1.5 bg-green-400 rounded-full mr-2 shadow-[0_0_5px_#22c55e]"></span>
                                Current file active</span>
                        @endif
                    </div>
                </div>

                <!-- Visibility -->
                <div class="space-y-4 pt-4 border-t border-white/10">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest font-orbitron">Section
                        Visibility</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach (['hero' => '🏠 Hero', 'about' => '👤 About', 'skills' => '⚡ Skills', 'projects' => '🚀 Projects', 'contact' => '📧 Contact'] as $key => $label)
                            <label
                                class="flex items-center p-3 bg-white/5 rounded-xl border border-white/5 hover:border-neon-blue cursor-pointer transition-all group">
                                <input type="checkbox" name="{{ $key }}_visible"
                                    class="w-5 h-5 text-neon-blue rounded bg-gray-900 border-gray-600 focus:ring-neon-blue focus:ring-offset-gray-900"
                                    {{ ($settings[$key . '_visible'] ?? '1') == '1' ? 'checked' : '' }}>
                                <span
                                    class="ml-3 text-gray-300 text-sm font-medium group-hover:text-white transition-colors">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- HERO TAB -->
            <div x-show="activeTab === 'hero'" class="space-y-6" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="p-6 bg-white/5 rounded-2xl border border-white/10 space-y-6">
                    <h3 class="text-xl font-bold text-white mb-6 font-orbitron">Hero Content</h3>

                    <div>
                        <label
                            class="block text-gray-400 text-xs uppercase font-orbitron font-bold mb-2 tracking-wider">Greeting
                            (Small Top
                            Text)</label>
                        <input type="text" name="hero_greeting"
                            value="{{ $settings['hero_greeting'] ?? 'Hello, I\'m' }}"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple placeholder-gray-600 transition-all">
                    </div>

                    <div>
                        <label
                            class="block text-gray-400 text-xs uppercase font-orbitron font-bold mb-2 tracking-wider">Main
                            Title (Your
                            Name)</label>
                        <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? 'Ahmed Hossam' }}"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white font-bold text-lg focus:ring-2 focus:ring-neon-purple focus:border-neon-purple placeholder-gray-600 transition-all">
                    </div>

                    <div>
                        <label
                            class="block text-gray-400 text-xs uppercase font-orbitron font-bold mb-2 tracking-wider">Subtitle
                            / Role</label>
                        <textarea name="hero_subtitle" rows="3"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple placeholder-gray-600 transition-all font-mono text-sm leading-relaxed">{{ $settings['hero_subtitle'] ?? '<span class="text-neon-purple">&lt;</span> Junior Backend Developer <span class="text-neon-purple">/&gt;</span> focusing on scalable architectures.' }}</textarea>
                        <p class="text-xs text-gray-500 mt-2">Supports HTML tags.</p>
                    </div>

                    <div class="pt-6 border-t border-white/10 space-y-4">
                        <label class="block text-gray-300 font-orbitron text-xs uppercase tracking-wider">Hero
                            Image</label>
                        @if (isset($settings['hero_image']))
                            <div class="w-48 h-32 rounded-xl overflow-hidden border-2 border-neon-purple/50 shadow-lg">
                                <img src="{{ asset('storage/' . $settings['hero_image']) }}" alt="Hero"
                                    class="w-full h-full object-cover">
                            </div>
                        @endif
                        <input type="file" name="hero_image"
                            class="w-full text-sm text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-neon-blue file:text-white hover:file:bg-neon-blue/80 cursor-pointer file:font-semibold">
                    </div>
                </div>
            </div>

            <!-- ABOUT TAB -->
            <div x-show="activeTab === 'about'" class="space-y-6" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="p-6 bg-white/5 rounded-2xl border border-white/10 space-y-6">
                    <h3 class="text-xl font-bold text-white mb-6 font-orbitron">About Me Content</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label
                                class="block text-gray-400 text-xs uppercase font-orbitron font-bold mb-2 tracking-wider">Section
                                Title</label>
                            <input type="text" name="about_title"
                                value="{{ $settings['about_title'] ?? 'About Me' }}"
                                class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple placeholder-gray-600 transition-all">
                        </div>
                        <div>
                            <label
                                class="block text-gray-400 text-xs uppercase font-orbitron font-bold mb-2 tracking-wider">Role
                                Title</label>
                            <input type="text" name="about_role"
                                value="{{ $settings['about_role'] ?? 'Junior Backend Developer' }}"
                                class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple placeholder-gray-600 transition-all">
                        </div>
                    </div>

                    <div>
                        <label
                            class="block text-gray-400 text-xs uppercase font-orbitron font-bold mb-2 tracking-wider">University
                            /
                            Education</label>
                        <input type="text" name="about_education"
                            value="{{ $settings['about_education'] ?? 'Helwan University (BIS)' }}"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple placeholder-gray-600 transition-all">
                    </div>

                    <div>
                        <label
                            class="block text-gray-400 text-xs uppercase font-orbitron font-bold mb-2 tracking-wider">Bio
                            Text (HTML
                            Supported)</label>
                        <textarea name="about_text" rows="6"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white font-mono text-sm focus:ring-2 focus:ring-neon-purple focus:border-neon-purple placeholder-gray-600 transition-all leading-relaxed">{{ $settings['about_text'] ?? '<p>I am a <span class="text-white font-bold">Backend Engineer</span>...</p>' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- SECTIONS TAB -->
            <div x-show="activeTab === 'sections'" class="space-y-6"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="p-6 bg-white/5 rounded-2xl border border-white/10 space-y-8">
                    <h3 class="text-xl font-bold text-white font-orbitron">Section Titles & Subtitles</h3>

                    <!-- Skills -->
                    <div class="space-y-3">
                        <label class="text-neon-blue font-bold text-sm uppercase tracking-wider font-orbitron">Skills
                            Section</label>
                        <input type="text" name="skills_title"
                            value="{{ $settings['skills_title'] ?? 'Skills & Technologies' }}"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white mb-2 focus:ring-2 focus:ring-neon-blue focus:border-neon-blue"
                            placeholder="Title">
                        <textarea name="skills_subtitle" rows="2"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white text-sm focus:ring-2 focus:ring-neon-blue focus:border-neon-blue"
                            placeholder="Subtitle">{{ $settings['skills_subtitle'] ?? 'The tools and technologies I use to build scalable solutions.' }}</textarea>
                    </div>

                    <div class="h-px bg-white/10"></div>

                    <!-- Projects -->
                    <div class="space-y-3">
                        <label
                            class="text-neon-purple font-bold text-sm uppercase tracking-wider font-orbitron">Projects
                            Section</label>
                        <input type="text" name="projects_title"
                            value="{{ $settings['projects_title'] ?? 'My Projects' }}"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple"
                            placeholder="Title">
                    </div>

                    <div class="h-px bg-white/10"></div>

                    <!-- Certificates -->
                    <div class="space-y-3">
                        <label
                            class="text-blue-400 font-bold text-sm uppercase tracking-wider font-orbitron">Certificates
                            Section</label>
                        <input type="text" name="certificates_title"
                            value="{{ $settings['certificates_title'] ?? 'Certifications' }}"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white focus:ring-2 focus:ring-blue-400 focus:border-blue-400"
                            placeholder="Title">
                    </div>

                    <div class="h-px bg-white/10"></div>

                    <!-- Contact -->
                    <div class="space-y-3">
                        <label class="text-green-400 font-bold text-sm uppercase tracking-wider font-orbitron">Contact
                            Section</label>
                        <input type="text" name="contact_title"
                            value="{{ $settings['contact_title'] ?? 'Contact Me' }}"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white mb-2 focus:ring-2 focus:ring-green-400 focus:border-green-400"
                            placeholder="Title">
                        <textarea name="contact_subtitle" rows="2"
                            class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white text-sm focus:ring-2 focus:ring-green-400 focus:border-green-400"
                            placeholder="Subtitle">{{ $settings['contact_subtitle'] ?? 'Have a project in mind? Get in touch.' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- SOCIAL TAB -->
            <div x-show="activeTab === 'social'" class="space-y-6"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="p-6 bg-white/5 rounded-2xl border border-white/10 space-y-6">
                    <div class="flex items-center justify-between mb-4 border-b border-white/10 pb-4">
                        <h3 class="text-xl font-bold text-white font-orbitron">Social Media Links</h3>
                        <a href="{{ route('dashboard.social.index') }}"
                            class="text-xs text-neon-blue hover:text-white underline font-medium tracking-wide">Manage
                            Icons & Colors</a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach (['email', 'phone', 'whatsapp', 'linkedin', 'github', 'facebook', 'instagram', 'youtube', 'telegram'] as $social)
                            <div>
                                <label
                                    class="block text-gray-400 text-xs uppercase font-orbitron font-bold mb-2 flex items-center gap-2 tracking-wider">
                                    @if ($social == 'email')
                                        📧
                                    @elseif($social == 'phone')
                                        📞
                                    @elseif($social == 'github')
                                        💻
                                    @elseif($social == 'linkedin')
                                        💼
                                    @else
                                        🌐
                                    @endif
                                    {{ ucfirst($social) }}
                                </label>
                                <input type="text" name="{{ $social }}"
                                    value="{{ $settings[$social] ?? '' }}"
                                    class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white focus:ring-2 focus:ring-neon-purple focus:border-neon-purple placeholder-gray-600 text-sm transition-all"
                                    placeholder="{{ $social == 'email' ? 'me@example.com' : 'https://...' }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-6 border-t border-white/10">
                <button type="submit"
                    class="btn-gradient-primary px-10 py-4 text-white font-bold rounded-xl shadow-lg hover:shadow-neon transition-all transform hover:-translate-y-1 text-sm uppercase tracking-wide">
                    Save All Changes
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
