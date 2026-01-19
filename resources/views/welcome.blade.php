<x-public-layout :socialLinks="$socialLinks">

    <!-- Hero Section -->
    @if ($settings['hero_visible'] ?? true)
        <section id="hero"
            class="min-h-screen flex items-center justify-center relative overflow-hidden py-20 md:py-0 bg-deep-space">
            <!-- Dynamic Background -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute top-0 left-0 w-full h-full bg-grid-pattern opacity-20"></div>
                <div
                    class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-neon-purple/20 rounded-full mix-blend-screen filter blur-[100px] animate-blob">
                </div>
                <div
                    class="absolute bottom-1/4 right-1/4 w-[500px] h-[500px] bg-neon-blue/20 rounded-full mix-blend-screen filter blur-[100px] animate-blob animation-delay-2000">
                </div>
                <div
                    class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-indigo-500/10 rounded-full mix-blend-screen filter blur-[120px] animate-pulse-slow">
                </div>
            </div>

            <div
                class="z-10 px-4 w-full max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-12 lg:gap-24">
                <!-- Text Content -->
                <div class="text-center md:text-left md:w-1/2 space-y-8 relative">
                    <div
                        class="inline-block px-4 py-1.5 rounded-full border border-neon-blue/30 bg-neon-blue/10 backdrop-blur-md mb-4 animate-fade-in-up">
                        <span class="text-neon-cyan font-mono text-xs tracking-[0.2em] uppercase glow-text">Available
                            for Work</span>
                    </div>

                    <h1 class="text-5xl md:text-7xl lg:text-8xl font-black font-orbitron leading-tight tracking-tight">
                        <span class="block text-white mb-2 animate-fade-in-up"
                            style="animation-delay: 0.1s">{{ $settings['hero_greeting'] ?? "Hello, I'm" }}</span>
                        <span
                            class="block text-transparent bg-clip-text bg-gradient-to-r from-neon-purple via-white to-neon-blue animate-gradient bg-300% text-glow-purple pb-2 animate-fade-in-up"
                            style="animation-delay: 0.2s">
                            {{ $settings['hero_title'] ?? 'Ahmed Hossam' }}
                        </span>
                    </h1>

                    <p class="text-lg md:text-xl text-gray-400 font-light leading-relaxed max-w-2xl mx-auto md:mx-0 animate-fade-in-up"
                        style="animation-delay: 0.3s">
                        {!! $settings['hero_subtitle'] ??
                            '<span class="text-neon-purple font-mono">&lt;</span> Junior Backend Developer <span class="text-neon-purple font-mono">/&gt;</span> crafting scalable architectures & secure systems.' !!}
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center md:justify-start gap-6 pt-6 animate-fade-in-up"
                        style="animation-delay: 0.4s">
                        @if (isset($settings['cv_file']))
                            <a href="{{ asset('storage/' . $settings['cv_file']) }}" target="_blank"
                                class="btn-gradient-primary px-8 py-4 rounded-lg font-bold text-white shadow-neon transition-transform transform hover:scale-105 hover:shadow-neon flex items-center justify-center w-full sm:w-auto">
                                <span>Download CV</span>
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                            </a>
                        @else
                            <a href="#projects"
                                class="btn-gradient-primary px-8 py-4 rounded-lg font-bold text-white shadow-neon transition-transform transform hover:scale-105 hover:shadow-neon flex items-center justify-center w-full sm:w-auto">
                                <span>View Projects</span>
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                    </path>
                                </svg>
                            </a>
                        @endif
                        <a href="#contact"
                            class="px-8 py-4 bg-white/5 border border-white/10 hover:border-neon-cyan/50 text-gray-300 hover:text-white font-bold rounded-lg transition-all duration-300 flex items-center justify-center w-full sm:w-auto group hover:bg-white/10">
                            <span>Contact Me</span>
                            <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform text-neon-cyan"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>

                    <!-- Social Links -->
                    <div class="flex items-center justify-center md:justify-start gap-5 pt-8 animate-fade-in-up"
                        style="animation-delay: 0.5s">
                        @foreach ($socialLinksCollection as $link)
                            <a href="{{ $link->url }}" target="_blank"
                                class="text-gray-400 hover:text-white transition-all transform hover:scale-125 hover:-translate-y-1 duration-300"
                                title="{{ $link->platform }}">
                                <div class="w-6 h-6 fill-current hover:drop-shadow-[0_0_10px_rgba(255,255,255,0.8)]">
                                    {!! $link->icon_svg !!}
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Hero Image/Visual -->
                @if (isset($settings['hero_image']))
                    <div class="hidden md:block md:w-1/2 relative animate-float">
                        <div class="relative w-full max-w-lg mx-auto group">
                            <!-- Background Glow -->
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-neon-purple to-neon-blue rounded-2xl blur-xl opacity-40 group-hover:opacity-60 transition duration-1000">
                            </div>

                            <!-- Main Image Container -->
                            <div
                                class="relative rounded-2xl overflow-hidden border border-white/10 shadow-2xl bg-space-light/50 backdrop-blur-sm">
                                <div
                                    class="absolute inset-0 bg-gradient-to-tr from-neon-purple/20 to-transparent opacity-0 group-hover:opacity-40 transition-opacity duration-500 z-10">
                                </div>
                                <img src="{{ asset('storage/' . $settings['hero_image']) }}" alt="Hero Image"
                                    class="w-full h-auto object-cover transform transition-transform duration-700 group-hover:scale-105 grayscale-[20%] group-hover:grayscale-0">

                                <!-- Tech Badges Decoration -->
                                <div
                                    class="absolute -right-6 top-10 glass-panel p-3 rounded-xl border-l-4 border-neon-cyan animate-pulse-slow hidden lg:block z-20">
                                    <span class="text-neon-cyan font-bold font-mono">PHP / Laravel</span>
                                </div>
                                <div class="absolute -left-6 bottom-20 glass-panel p-3 rounded-xl border-r-4 border-neon-purple animate-pulse-slow hidden lg:block z-20"
                                    style="animation-delay: 1s;">
                                    <span class="text-neon-purple font-bold font-mono">MySQL / Redis</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce hidden md:block z-20">
                <a href="#about" class="text-gray-500 hover:text-white transition-colors p-2">
                    <svg class="w-8 h-8 opacity-50 hover:opacity-100" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </a>
            </div>
        </section>

        <div class="section-divider"></div>
    @endif

    <!-- About Section -->
    @if ($settings['about_visible'] ?? true)
        <section id="about" class="py-32 relative bg-space-light/30">
            <!-- Background Elements -->
            <div
                class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-neon-purple/5 to-transparent pointer-events-none">
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20">
                    <h2 class="text-4xl md:text-6xl font-black font-orbitron text-white mb-6 tracking-tight">
                        <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-neon-blue via-white to-neon-purple text-glow">{{ $settings['about_title'] ?? 'About Me' }}</span>
                    </h2>
                    <div class="h-1 w-24 bg-gradient-to-r from-neon-blue to-neon-purple mx-auto rounded-full"></div>
                </div>

                <div
                    class="glass-panel p-8 md:p-14 rounded-3xl border border-white/10 relative overflow-hidden group hover:border-white/20 transition-colors duration-500">
                    <!-- Decor Circle -->
                    <div
                        class="absolute -top-10 -right-10 w-40 h-40 bg-neon-blue/20 rounded-full blur-3xl group-hover:bg-neon-blue/30 transition-all duration-500">
                    </div>

                    <div class="flex flex-col md:flex-row items-center gap-16 lg:gap-24">
                        <!-- Profile Image Area -->
                        <div class="md:w-1/3 flex justify-center">
                            <div class="relative w-64 h-64 md:w-80 md:h-80">
                                <!-- Rotating Ring -->
                                <div
                                    class="absolute inset-0 border-2 border-dashed border-neon-purple/50 rounded-full animate-spin-slow">
                                </div>
                                <div
                                    class="absolute inset-4 bg-gradient-to-br from-neon-purple to-neon-blue rounded-full opacity-60 blur-md animate-pulse-slow">
                                </div>

                                <div
                                    class="absolute inset-2 bg-space-dark rounded-full z-10 p-2 overflow-hidden border border-white/10">
                                    @if (isset($settings['profile_image']))
                                        <img src="{{ asset('storage/' . $settings['profile_image']) }}" alt="Profile"
                                            class="w-full h-full object-cover rounded-full hover:scale-110 transition-transform duration-700">
                                    @else
                                        <div
                                            class="w-full h-full bg-space-light flex items-center justify-center text-gray-500 font-mono">
                                            No Image
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Content Area -->
                        <div class="md:w-2/3 space-y-10">
                            <div>
                                <h3 class="text-3xl font-bold text-white font-orbitron mb-3">
                                    {{ $settings['about_role'] ?? 'Junior Backend Developer' }}
                                </h3>
                                <div class="flex items-center gap-3">
                                    <span class="h-px w-8 bg-neon-blue"></span>
                                    <p class="text-neon-cyan font-mono tracking-wide">
                                        {{ $settings['about_education'] ?? 'Helwan University (BIS)' }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-gray-300 text-lg leading-relaxed font-light space-y-6">
                                {!! $settings['about_text'] ??
                                    '<p>I design <span class="text-white font-medium">high-performance systems</span> where logic meets efficiency. Every line of code I write is a step towards a more scalable architecture.</p>
                                                                                                                                                                    <p>Currently maintaining a <span class="text-neon-cyan font-bold">3.94 CGPA</span>, I thrive on complex challenges and clean code.</p>' !!}
                            </div>

                            <!-- Stat Cards -->
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                                <div
                                    class="bg-white/5 p-5 rounded-2xl border border-white/5 hover:bg-white/10 hover:border-neon-purple/50 transition-all duration-300 text-center group">
                                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">📅</div>
                                    <div class="text-xs text-gray-400 font-mono uppercase tracking-wider mb-1">Class Of
                                    </div>
                                    <div class="text-xl font-bold text-white">2026</div>
                                </div>
                                <div
                                    class="bg-white/5 p-5 rounded-2xl border border-white/5 hover:bg-white/10 hover:border-neon-blue/50 transition-all duration-300 text-center group">
                                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">💎</div>
                                    <div class="text-xs text-gray-400 font-mono uppercase tracking-wider mb-1">CGPA
                                    </div>
                                    <div class="text-xl font-bold text-neon-cyan">3.94</div>
                                </div>
                                <div
                                    class="bg-white/5 p-5 rounded-2xl border border-white/5 hover:bg-white/10 hover:border-accent-pink/50 transition-all duration-300 text-center group">
                                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">📍</div>
                                    <div class="text-xs text-gray-400 font-mono uppercase tracking-wider mb-1">Based in
                                    </div>
                                    <div class="text-xl font-bold text-white">Giza, EG</div>
                                </div>
                                <div
                                    class="bg-white/5 p-5 rounded-2xl border border-white/5 hover:bg-white/10 hover:border-white/50 transition-all duration-300 text-center group">
                                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">⚡</div>
                                    <div class="text-xs text-gray-400 font-mono uppercase tracking-wider mb-1">Focus
                                    </div>
                                    <div class="text-xl font-bold text-white">Backend</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="section-divider"></div>
    @endif

    <!-- Skills Section -->
    @if ($settings['skills_visible'] ?? true)
        <section id="skills" class="py-32 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-24">
                    <h2 class="text-4xl md:text-6xl font-black font-orbitron text-white mb-6">
                        {{ $settings['skills_title'] ?? 'Tech Arsenal' }}
                    </h2>
                    <p class="text-gray-400 max-w-2xl mx-auto text-lg">
                        {{ $settings['skills_subtitle'] ?? 'Weapons of choice for building scalable, high-performance applications.' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24">
                    <!-- Technical Skills -->
                    <div>
                        <div class="flex items-center mb-10">
                            <h3
                                class="shrink-0 pr-6 text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-neon-blue to-white font-orbitron">
                                Technical Skills</h3>
                            <span class="h-px flex-1 bg-gradient-to-r from-neon-blue to-transparent"></span>
                        </div>

                        <div class="space-y-8">
                            @foreach ($skills->where('category', 'technical') as $skill)
                                <div class="group">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-10 h-10 flex items-center justify-center rounded-lg bg-white/5 border border-white/10 group-hover:border-neon-blue/50 group-hover:bg-neon-blue/10 transition-all duration-300">
                                                <span
                                                    class="text-2xl filter grayscale group-hover:grayscale-0 transition-all duration-300">{{ $skill->icon }}</span>
                                            </div>
                                            <span
                                                class="font-bold text-lg text-white tracking-wide group-hover:text-neon-blue transition-colors">{{ $skill->name }}</span>
                                        </div>
                                        <span
                                            class="text-sm font-mono text-neon-blue opacity-0 group-hover:opacity-100 transition-opacity">{{ $skill->proficiency }}%</span>
                                    </div>

                                    <!-- Premium Progress Bar -->
                                    <div class="h-1.5 w-full bg-space-light rounded-full overflow-hidden relative">
                                        <div class="absolute inset-0 bg-white/5"></div>
                                        <div class="h-full bg-gradient-to-r from-neon-blue to-neon-purple rounded-full relative transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-1000 ease-out"
                                            style="width: {{ $skill->proficiency }}%; transform: scaleX(1)">
                                            <!-- Removing JS dependency for now, forcing full width render -->
                                            <div class="absolute inset-0 bg-white/30 animate-pulse-slow"></div>
                                            <div
                                                class="absolute right-0 top-1/2 -translate-y-1/2 w-2 h-2 bg-white rounded-full shadow-[0_0_10px_white]">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Soft Skills -->
                    <div>
                        <div class="flex items-center mb-10">
                            <h3
                                class="shrink-0 pr-6 text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-neon-purple to-white font-orbitron">
                                Soft Skills</h3>
                            <span class="h-px flex-1 bg-gradient-to-r from-neon-purple to-transparent"></span>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            @foreach ($skills->where('category', 'soft') as $skill)
                                <div
                                    class="glass-panel p-6 rounded-2xl border border-white/5 hover:border-neon-purple/50 transition-all duration-300 hover:-translate-y-2 group relative overflow-hidden">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-br from-neon-purple/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    </div>

                                    <div class="relative z-10 flex flex-col items-center">
                                        <div
                                            class="text-5xl mb-4 filter grayscale group-hover:grayscale-0 transition-all duration-500 transform group-hover:scale-110 drop-shadow-[0_0_15px_rgba(255,255,255,0.2)]">
                                            {{ $skill->icon }}
                                        </div>
                                        <h3
                                            class="font-bold text-center text-gray-200 group-hover:text-white transition-colors">
                                            {{ $skill->name }}</h3>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="section-divider"></div>
    @endif

    <!-- Certificates Section -->
    @if ($certificates->count() > 0)
        <section id="certificates" class="py-32 relative bg-space-light/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20">
                    <h2 class="text-4xl md:text-6xl font-black font-orbitron text-white mb-6">
                        {{ $settings['certificates_title'] ?? 'Certifications' }}</h2>
                    <div class="w-24 h-1 bg-neon-blue mx-auto rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($certificates as $cert)
                        <div class="glass-card p-8 relative overflow-hidden group hover:border-neon-blue/50">
                            <!-- Background Decor -->
                            <div
                                class="absolute -right-10 -top-10 w-40 h-40 bg-neon-blue/10 rounded-full blur-3xl group-hover:bg-neon-blue/20 transition-all duration-500">
                            </div>

                            <div class="relative z-10 flex flex-col h-full">
                                <div class="flex items-start justify-between mb-6">
                                    <div
                                        class="text-xs font-mono text-neon-cyan px-2 py-1 rounded bg-neon-cyan/10 border border-neon-cyan/20 tracking-wider uppercase">
                                        {{ $cert->issuer }}
                                    </div>
                                    <div
                                        class="text-white opacity-20 group-hover:opacity-100 group-hover:text-neon-blue transition-all duration-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                </div>

                                <h3
                                    class="text-xl font-bold text-white mb-2 leading-tight group-hover:text-neon-blue transition-colors font-orbitron">
                                    {{ $cert->name }}
                                </h3>

                                <div class="text-sm text-gray-400 mb-8 mt-auto pt-4 flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-neon-purple"></span>
                                    Issued: {{ $cert->issue_date->format('M Y') }}
                                </div>

                                <div class="pt-6 border-t border-white/5">
                                    @if ($cert->credential_url)
                                        <a href="{{ $cert->credential_url }}" target="_blank"
                                            class="w-full py-3 bg-white/5 hover:bg-neon-blue hover:text-white text-gray-300 font-bold rounded-lg flex items-center justify-center transition-all duration-300 group-hover:shadow-[0_0_15px_rgba(77,77,255,0.4)]">
                                            <span>Verify Credential</span>
                                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                                </path>
                                            </svg>
                                        </a>
                                    @else
                                        <button disabled
                                            class="w-full py-3 bg-white/5 text-gray-600 font-bold rounded-lg cursor-not-allowed border border-white/5 flex items-center justify-center">
                                            <span>Verify Credential</span>
                                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                                </path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <div class="section-divider"></div>
    @endif

    <!-- Projects Section -->
    @if ($settings['projects_visible'] ?? true)
        <section id="projects" class="py-32 relative">
            <div class="absolute inset-0 bg-grid-pattern opacity-10 pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-24">
                    <h2 class="text-4xl md:text-6xl font-black font-orbitron text-white mb-6">
                        {{ $settings['projects_title'] ?? 'Selected Works' }}
                    </h2>
                    <div class="w-24 h-1 bg-neon-purple mx-auto rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    @foreach ($projects as $project)
                        <div
                            class="glass-card group relative overflow-hidden flex flex-col h-full rounded-2xl hover:shadow-[0_0_30px_rgba(176,38,255,0.15)] transition-all duration-500">
                            <!-- Image Area -->
                            <div class="relative h-64 overflow-hidden">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-deep-space via-transparent to-transparent z-10 opacity-60">
                                </div>
                                @if ($project->image)
                                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}"
                                        class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-space-light">
                                        <span class="text-4xl opacity-50">🚀</span>
                                    </div>
                                @endif

                                <!-- Floating Tech Stack -->
                                <div
                                    class="absolute top-4 right-4 z-20 flex flex-col gap-2 translate-x-10 opacity-0 group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">
                                    @foreach (explode(',', $project->tech_stack) as $index => $tech)
                                        @if ($index < 3)
                                            <span
                                                class="px-2 py-1 text-[10px] uppercase font-bold tracking-wider rounded bg-black/50 text-white border border-white/20 backdrop-blur-md text-right">
                                                {{ trim($tech) }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            <div class="p-8 flex-1 flex flex-col relative z-20">
                                <h3
                                    class="text-2xl font-bold text-white mb-3 font-orbitron group-hover:text-neon-purple transition-colors duration-300">
                                    {{ $project->title }}
                                </h3>
                                <p
                                    class="text-gray-400 mb-8 text-sm leading-relaxed flex-1 line-clamp-3 group-hover:line-clamp-none transition-all duration-300">
                                    {{ $project->description }}
                                </p>

                                <div class="mt-auto">
                                    @if ($project->live_link)
                                        <a href="{{ $project->live_link }}" target="_blank"
                                            class="w-full py-4 bg-white/5 hover:bg-neon-purple hover:text-white text-white font-bold rounded-xl flex items-center justify-center transition-all duration-300 group/btn border border-white/5">
                                            <span class="mr-2">View Project</span>
                                            <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                            </svg>
                                        </a>
                                    @else
                                        <button disabled
                                            class="w-full py-4 bg-black/20 text-gray-600 font-bold rounded-xl cursor-not-allowed border border-white/5 flex items-center justify-center">
                                            <span>Private / Offline</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($projects->isEmpty())
                    <div class="p-12 border border-dashed border-gray-800 rounded-3xl text-center bg-white/5">
                        <p class="text-gray-500 font-mono text-lg">New projects landing soon...</p>
                    </div>
                @endif
            </div>
        </section>

        <div class="section-divider"></div>
    @endif

    <!-- Dynamic Sections -->
    @foreach ($sections as $section)
        <section id="section-{{ $section->id }}" class="py-32 relative bg-space-light/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20">
                    <h2 class="text-3xl md:text-5xl font-black font-orbitron text-white mb-4">
                        {{ $section->title }}
                    </h2>
                    <div class="w-24 h-1 bg-neon-blue mx-auto rounded-full"></div>
                </div>

                <div class="glass-panel p-8 md:p-12 rounded-2xl border border-gray-700/50">
                    <div class="prose prose-invert prose-lg max-w-none text-gray-300">
                        {!! $section->content !!}
                    </div>
                </div>
            </div>
        </section>
        <div class="section-divider"></div>
    @endforeach

    <!-- Contact Section -->
    @if ($settings['contact_visible'] ?? true)
        <section id="contact" class="py-32 relative">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div
                    class="glass-panel p-8 md:p-16 rounded-[2rem] border border-white/10 shadow-2xl relative overflow-hidden">
                    <!-- Decor -->
                    <div
                        class="absolute top-0 right-0 w-96 h-96 bg-neon-purple/20 rounded-full filter blur-[100px] -translate-y-1/2 translate-x-1/2 pointer-events-none">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 w-96 h-96 bg-neon-blue/20 rounded-full filter blur-[100px] translate-y-1/2 -translate-x-1/2 pointer-events-none">
                    </div>

                    <div class="relative z-10 text-center mb-16">
                        <h2 class="text-4xl md:text-6xl font-black font-orbitron text-white mb-6">
                            {{ $settings['contact_title'] ?? 'Get In Touch' }}
                        </h2>
                        <p class="text-gray-400 text-lg max-w-xl mx-auto">
                            {{ $settings['contact_subtitle'] ?? 'Have a project in mind or just want to discuss the latest tech? Drop me a line.' }}
                        </p>
                    </div>

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-8 relative z-10">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2 text-left group">
                                <label
                                    class="text-xs font-mono text-neon-blue uppercase tracking-widest pl-1 group-focus-within:text-neon-purple transition-colors">Name</label>
                                <input type="text" name="name" required
                                    class="input-premium w-full rounded-xl p-4 focus:ring-0 outline-none">
                            </div>
                            <div class="space-y-2 text-left group">
                                <label
                                    class="text-xs font-mono text-neon-blue uppercase tracking-widest pl-1 group-focus-within:text-neon-purple transition-colors">Phone</label>
                                <input type="tel" name="phone" required
                                    class="input-premium w-full rounded-xl p-4 focus:ring-0 outline-none">
                            </div>
                        </div>

                        <div class="space-y-2 text-left group">
                            <label
                                class="text-xs font-mono text-neon-blue uppercase tracking-widest pl-1 group-focus-within:text-neon-purple transition-colors">Email</label>
                            <input type="email" name="email" required
                                class="input-premium w-full rounded-xl p-4 focus:ring-0 outline-none">
                        </div>

                        <div class="space-y-2 text-left group">
                            <label
                                class="text-xs font-mono text-neon-blue uppercase tracking-widest pl-1 group-focus-within:text-neon-purple transition-colors">Message</label>
                            <textarea name="message" rows="5" required
                                class="input-premium w-full rounded-xl p-4 focus:ring-0 outline-none resize-none"></textarea>
                        </div>

                        <button type="submit"
                            class="btn-gradient-primary w-full py-5 rounded-xl font-black font-orbitron tracking-[0.2em] hover:shadow-neon transform hover:-translate-y-1 transition-all duration-300 uppercase text-lg">
                            Send Transmission
                        </button>
                    </form>
                </div>
            </div>
        </section>
    @endif
</x-public-layout>
