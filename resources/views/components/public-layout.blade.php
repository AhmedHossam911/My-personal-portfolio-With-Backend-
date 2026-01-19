<!DOCTYPE html>
@props(['socialLinks' => []])
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ahmed Hossam | Backend Developer</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Orbitron:wght@400;500;700;900&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Premium Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #02020a;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #4d4dff, #b026ff);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #5e5eff, #c045ff);
        }

        /* Modern Glass Utilities */
        .glass-panel {
            background: rgba(10, 10, 20, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        
        .glass-card-hover {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.03) 0%, rgba(255, 255, 255, 0.01) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(176, 38, 255, 0.3), transparent);
            margin: 0 auto;
            width: 100%;
            max-width: 80%;
        }
        
        /* Smooth Text Selection */
        ::selection {
            background: rgba(176, 38, 255, 0.3);
            color: white;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        orbitron: ['Orbitron', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        'neon-purple': '#b026ff',
                        'neon-blue': '#4d4dff',
                        'neon-cyan': '#00f3ff',
                        'deep-space': '#02020a',
                        'space-dark': '#0a0a1f',
                        'space-light': '#14142e',
                        'accent-pink': '#ff2a6d',
                    },
                    boxShadow: {
                        'neon': '0 0 15px rgba(176, 38, 255, 0.4), 0 0 30px rgba(176, 38, 255, 0.2)',
                        'neon-blue': '0 0 15px rgba(77, 77, 255, 0.4), 0 0 30px rgba(77, 77, 255, 0.2)',
                        'glow': '0 0 20px rgba(255, 255, 255, 0.1)',
                    },
                    animation: {
                        'blob': 'blob 7s infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'spin-slow': 'spin 15s linear infinite',
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        glow: {
                            'from': { boxShadow: '0 0 10px rgba(176, 38, 255, 0.2)' },
                            'to': { boxShadow: '0 0 20px rgba(176, 38, 255, 0.6), 0 0 10px rgba(77, 77, 255, 0.6)' }
                        }
                    },
                    backgroundImage: {
                        'space-gradient': 'radial-gradient(circle at 50% 0%, #1a1a3a 0%, #02020a 70%)',
                        'cyber-grid': 'linear-gradient(rgba(77, 77, 255, 0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(77, 77, 255, 0.03) 1px, transparent 1px)',
                    }
                }
            }
        }
    </script>
</head>

<body class="font-sans antialiased text-gray-100 bg-deep-space selection:bg-neon-purple selection:text-white"
    x-data="{
        activeSection: 'hero',
        mobileMenuOpen: false,
        init() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        this.activeSection = entry.target.id;
                    }
                });
            }, { threshold: 0.3 });
    
            document.querySelectorAll('section').forEach(section => {
                observer.observe(section);
            });
        }
    }">
    <!-- Fixed Background Elements -->
    <div
        class="fixed inset-0 z-[-1] bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 brightness-100 contrast-150 mix-blend-overlay">
    </div>
    <div class="fixed top-0 left-0 w-full h-full z-[-2] bg-space-gradient"></div>

    <x-toast />
    <x-chatbot />

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 glass-panel border-b-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center shrink-0">
                    <a href="#" class="group relative">
                        <span
                            class="text-2xl font-orbitron font-bold text-white tracking-widest group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-neon-blue group-hover:to-neon-purple transition-all duration-300">
                            AHMED.DEV
                        </span>
                        <div
                            class="absolute -bottom-1 left-0 w-0 h-0.5 bg-neon-purple transition-all duration-300 group-hover:w-full">
                        </div>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        @foreach (['hero' => 'Home', 'about' => 'About', 'skills' => 'Skills', 'projects' => 'Projects', 'certificates' => 'Certificates', 'contact' => 'Contact'] as $id => $label)
                            @if ($id === 'certificates' ? $socialLinks['certificates_count'] > 0 : $settings[$id . '_visible'] ?? true)
                                <a href="#{{ $id }}"
                                    class="relative px-3 py-2 text-sm font-medium transition-colors duration-300 tracking-wide font-orbitron"
                                    :class="activeSection === '{{ $id }}' ? 'text-neon-purple' :
                                        'text-gray-400 hover:text-white'">
                                    {{ $label }}
                                    <span
                                        class="absolute bottom-0 left-1/2 w-1 h-1 bg-neon-purple rounded-full transform -translate-x-1/2 transition-all duration-300"
                                        :class="activeSection === '{{ $id }}' ?
                                            'opacity-100 w-full rounded-none h-0.5' : 'opacity-0'"></span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="text-gray-300 hover:text-white focus:outline-none p-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                :d="mobileMenuOpen ? 'M6 18L18 6M6 6l12 12' : 'M4 6h16M4 12h16M4 18h16'" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden glass-panel border-t border-gray-800 absolute w-full">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                @foreach (['hero' => 'Home', 'about' => 'About', 'skills' => 'Skills', 'projects' => 'Projects', 'certificates' => 'Certificates', 'contact' => 'Contact'] as $id => $label)
                    @if ($id === 'certificates' ? $socialLinks['certificates_count'] > 0 : $settings[$id . '_visible'] ?? true)
                        <a href="#{{ $id }}" @click="mobileMenuOpen = false"
                            class="block px-3 py-2 rounded-md text-base font-medium font-orbitron hover:bg-white/5"
                            :class="activeSection === '{{ $id }}' ? 'text-neon-purple bg-white/5' : 'text-gray-300'">
                            {{ $label }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </nav>

    <main class="relative z-10 pt-20">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="relative bg-black/80 border-t border-gray-800 py-12 mt-20 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-center md:text-left">
                    <span class="text-2xl font-orbitron font-bold text-white tracking-widest">
                        AHMED.DEV
                    </span>
                    <p class="text-gray-500 text-sm mt-2">Building the future, one line of code at a time.</p>
                </div>

                <div class="flex space-x-6">
                    @if ($socialLinks['github'])
                        <a href="{{ $socialLinks['github'] }}" target="_blank"
                            class="text-gray-400 hover:text-white transition-colors transform hover:scale-110">
                            <span class="sr-only">GitHub</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd"
                                    d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                    @endif
                    @if ($socialLinks['linkedin'])
                        <a href="{{ $socialLinks['linkedin'] }}" target="_blank"
                            class="text-gray-400 hover:text-white transition-colors transform hover:scale-110">
                            <span class="sr-only">LinkedIn</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd"
                                    d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                    @endif
                    @if ($socialLinks['email'])
                        <a href="mailto:{{ $socialLinks['email'] }}"
                            class="text-gray-400 hover:text-white transition-colors transform hover:scale-110">
                            <span class="sr-only">Email</span>
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </a>
                    @endif

                    @auth
                        <a href="{{ route('dashboard.index') }}"
                            class="text-gray-400 hover:text-neon-blue transition-colors transform hover:scale-110"
                            title="Command Center">
                            <span class="sr-only">Dashboard</span>
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </a>
                    @endauth
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-800 text-center text-sm text-gray-600">
                &copy; {{ date('Y') }} Ahmed Hossam. All rights reserved.
            </div>
        </div>
    </footer>
</body>

</html>
