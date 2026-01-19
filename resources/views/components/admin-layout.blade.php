<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Ahmed Hossam</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Orbitron:wght@400;500;700;900&display=swap"
        rel="stylesheet">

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

        .btn-gradient-primary {
            background: linear-gradient(135deg, #4d4dff 0%, #b026ff 100%);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-gradient-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #b026ff 0%, #4d4dff 100%);
            z-index: -1;
            transition: opacity 0.3s ease;
            opacity: 0;
        }

        .btn-gradient-primary:hover::before {
            opacity: 1;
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
                            '0%': {
                                transform: 'translate(0px, 0px) scale(1)'
                            },
                            '33%': {
                                transform: 'translate(30px, -50px) scale(1.1)'
                            },
                            '66%': {
                                transform: 'translate(-20px, 20px) scale(0.9)'
                            },
                            '100%': {
                                transform: 'translate(0px, 0px) scale(1)'
                            },
                        },
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-20px)'
                            },
                        },
                        fadeInUp: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(20px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            },
                        },
                    },
                    backgroundImage: {
                        'space-gradient': 'radial-gradient(circle at 50% 0%, #1a1a3a 0%, #02020a 70%)',
                        'cyber-grid': 'linear-gradient(rgba(77, 77, 255, 0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(77, 77, 255, 0.03) 1px, transparent 1px)',
                    }
                }
            }
        }
    </script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="font-sans antialiased text-white bg-deep-space relative overflow-hidden" x-data="{ sidebarOpen: false }">
    <!-- Background Effects -->
    <div class="fixed inset-0 z-[-1] bg-grid-pattern opacity-10 pointer-events-none"></div>
    <div class="fixed top-0 left-0 w-full h-full z-[-2] bg-space-gradient"></div>

    <div class="min-h-screen flex relative z-10">

        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/80 z-20 md:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 w-64 glass-panel border-r border-white/10 transition-transform duration-300 transform md:translate-x-0 md:static md:inset-0 shadow-2xl backdrop-blur-xl">
            <div class="px-6 py-8 flex items-center justify-between border-b border-white/10 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-neon-blue/10 to-transparent pointer-events-none">
                </div>
                <a href="{{ route('home') }}"
                    class="text-xl font-bold font-orbitron text-white tracking-widest relative z-10 flex items-center gap-2 group">
                    <span
                        class="w-2 h-8 bg-neon-cyan rounded-full group-hover:bg-neon-purple transition-colors duration-300"></span>
                    AHMED.DEV
                </a>
                <button @click="sidebarOpen = false" class="md:hidden text-gray-400 hover:text-white transition-colors">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
            <nav class="mt-6 px-4 space-y-2">
                <a href="{{ route('dashboard.index') }}"
                    class="flex items-center py-3 px-4 rounded-xl transition-all duration-300 font-medium {{ request()->routeIs('dashboard.index') ? 'bg-neon-purple/20 text-white border border-neon-purple/50 shadow-[0_0_15px_rgba(176,38,255,0.2)]' : 'text-gray-400 hover:bg-white/5 hover:text-white hover:border hover:border-white/10 border border-transparent' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard.index') ? 'text-neon-cyan' : 'text-gray-500 group-hover:text-neon-cyan' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                        </path>
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('dashboard.projects.index') }}"
                    class="flex items-center py-3 px-4 rounded-xl transition-all duration-300 font-medium {{ request()->routeIs('dashboard.projects.*') ? 'bg-neon-purple/20 text-white border border-neon-purple/50 shadow-[0_0_15px_rgba(176,38,255,0.2)]' : 'text-gray-400 hover:bg-white/5 hover:text-white hover:border hover:border-white/10 border border-transparent' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard.projects.*') ? 'text-neon-cyan' : 'text-gray-500' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                        </path>
                    </svg>
                    Projects
                </a>
                <a href="{{ route('dashboard.skills.index') }}"
                    class="flex items-center py-3 px-4 rounded-xl transition-all duration-300 font-medium {{ request()->routeIs('dashboard.skills.*') ? 'bg-neon-purple/20 text-white border border-neon-purple/50 shadow-[0_0_15px_rgba(176,38,255,0.2)]' : 'text-gray-400 hover:bg-white/5 hover:text-white hover:border hover:border-white/10 border border-transparent' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard.skills.*') ? 'text-neon-cyan' : 'text-gray-500' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Skills
                </a>
                <a href="{{ route('dashboard.messages.index') }}"
                    class="flex items-center py-3 px-4 rounded-xl transition-all duration-300 font-medium {{ request()->routeIs('dashboard.messages.*') ? 'bg-neon-purple/20 text-white border border-neon-purple/50 shadow-[0_0_15px_rgba(176,38,255,0.2)]' : 'text-gray-400 hover:bg-white/5 hover:text-white hover:border hover:border-white/10 border border-transparent' }}">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard.messages.*') ? 'text-neon-cyan' : 'text-gray-500' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                    Messages
                </a>

                <div class="pt-6 mt-6 border-t border-white/10">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center py-3 px-4 bg-red-500/10 hover:bg-red-500/20 text-red-400 hover:text-red-300 rounded-xl transition-all duration-300 border border-red-500/20 hover:border-red-500/40">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 bg-transparent">
            <header
                class="glass-panel border-b border-white/5 p-4 flex justify-between items-center sticky top-0 z-20 backdrop-blur-xl">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="text-gray-400 focus:outline-none md:hidden">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <h2 class="font-bold text-xl text-white">
                        {{ $header ?? 'Dashboard' }}
                    </h2>
                </div>

                <div class="flex items-center gap-4">
                    @if (isset($actions))
                        <div class="flex items-center">
                            {{ $actions }}
                        </div>
                    @endif
                    <div class="text-sm text-gray-400 flex items-center border-l border-gray-700 pl-4">
                        <div class="flex items-center space-x-2">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-xs">
                                {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                            </div>
                            <span
                                class="mr-2 hidden sm:inline font-medium text-gray-300">{{ Auth::user()->name ?? 'Admin' }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 md:p-8 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    <x-toast />
</body>

</html>
