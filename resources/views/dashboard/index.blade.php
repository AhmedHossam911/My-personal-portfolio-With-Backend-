<x-admin-layout>
    <x-slot name="header">
        Dashboard Overview
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stats Cards -->
        <div
            class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:bg-white/5 transition-all duration-500 hover:shadow-[0_0_20px_rgba(176,38,255,0.15)] hover:border-neon-purple/50">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-30 transition-opacity duration-500">
                <svg class="w-16 h-16 text-neon-purple transform group-hover:scale-110 transition-transform duration-500"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                    </path>
                </svg>
            </div>
            <div class="text-gray-400 text-sm font-medium mb-1 font-orbitron tracking-wide">Total Visits</div>
            <div
                class="text-3xl font-black text-white font-orbitron tracking-widest group-hover:text-neon-purple transition-colors duration-300">
                {{ number_format($totalVisits) }}</div>
            <div class="w-full h-1 bg-white/10 mt-4 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-neon-blue to-neon-purple w-2/3 shadow-[0_0_10px_#b026ff]">
                </div>
            </div>
        </div>

        <div
            class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:bg-white/5 transition-all duration-500 hover:shadow-[0_0_20px_rgba(0,243,255,0.15)] hover:border-neon-cyan/50">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-30 transition-opacity duration-500">
                <svg class="w-16 h-16 text-neon-cyan transform group-hover:scale-110 transition-transform duration-500"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="text-gray-400 text-sm font-medium mb-1 font-orbitron tracking-wide">Today's Visits</div>
            <div
                class="text-3xl font-black text-white font-orbitron tracking-widest group-hover:text-neon-cyan transition-colors duration-300">
                {{ number_format($todayVisits) }}</div>
            <div class="w-full h-1 bg-white/10 mt-4 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-neon-blue to-neon-cyan w-1/2 shadow-[0_0_10px_#00f3ff]"></div>
            </div>
        </div>

        <div
            class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:bg-white/5 transition-all duration-500 hover:shadow-[0_0_20px_rgba(34,197,94,0.15)] hover:border-green-500/50">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-30 transition-opacity duration-500">
                <svg class="w-16 h-16 text-green-500 transform group-hover:scale-110 transition-transform duration-500"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                    </path>
                </svg>
            </div>
            <div class="text-gray-400 text-sm font-medium mb-1 font-orbitron tracking-wide">Unread Messages</div>
            <div
                class="text-3xl font-black text-white font-orbitron tracking-widest group-hover:text-green-400 transition-colors duration-300">
                {{ $unreadMessages }}</div>
            <div class="w-full h-1 bg-white/10 mt-4 rounded-full overflow-hidden">
                <div
                    class="h-full bg-green-500 {{ $unreadMessages > 0 ? 'w-full animate-pulse shadow-[0_0_10px_#22c55e]' : 'w-0' }}">
                </div>
            </div>
        </div>

        <div
            class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:bg-white/5 transition-all duration-500 hover:shadow-[0_0_20px_rgba(255,42,109,0.15)] hover:border-accent-pink/50">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-30 transition-opacity duration-500">
                <svg class="w-16 h-16 text-accent-pink transform group-hover:scale-110 transition-transform duration-500"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                    </path>
                </svg>
            </div>
            <div class="text-gray-400 text-sm font-medium mb-1 font-orbitron tracking-wide">Total Projects</div>
            <div
                class="text-3xl font-black text-white font-orbitron tracking-widest group-hover:text-accent-pink transition-colors duration-300">
                {{ $totalProjects }}</div>
            <div class="w-full h-1 bg-white/10 mt-4 rounded-full overflow-hidden">
                <div class="h-full bg-accent-pink w-3/4 shadow-[0_0_10px_#ff2a6d]"></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Visits Chart -->
        <div class="glass-panel p-6 rounded-2xl relative">
            <h3 class="text-lg font-bold mb-6 text-white font-orbitron flex items-center tracking-wide">
                <span class="w-1 h-6 bg-neon-purple mr-3 rounded-full shadow-[0_0_10px_#b026ff]"></span>
                Visitor Traffic
            </h3>
            <div class="relative z-10">
                <canvas id="visitsChart"></canvas>
            </div>
        </div>

        <!-- Top Pages -->
        <div class="glass-panel p-6 rounded-2xl relative">
            <h3 class="text-lg font-bold mb-6 text-white font-orbitron flex items-center tracking-wide">
                <span class="w-1 h-6 bg-neon-blue mr-3 rounded-full shadow-[0_0_10px_#4d4dff]"></span>
                Top Pages
            </h3>
            <div class="overflow-x-auto relative z-10">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="text-gray-400 border-b border-white/5 text-xs uppercase tracking-wider font-orbitron">
                            <th class="pb-4 pl-4">Page URL</th>
                            <th class="pb-4 text-right pr-4">Visits</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-sm">
                        @foreach ($visitsPerPage as $page)
                            <tr class="hover:bg-white/5 transition-colors duration-300">
                                <td class="py-4 pl-4 font-mono text-neon-cyan break-all">{{ $page->page_url }}</td>
                                <td class="py-4 text-right pr-4 text-white font-bold">{{ $page->total }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('visitsChart').getContext('2d');
        const chartData = @json($chartData);

        // Create gradient
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(176, 38, 255, 0.5)');
        gradient.addColorStop(1, 'rgba(176, 38, 255, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.map(d => d.date),
                datasets: [{
                    label: 'Visits',
                    data: chartData.map(d => d.count),
                    borderColor: '#b026ff',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#b026ff',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 12, 41, 0.9)',
                        titleColor: '#fff',
                        bodyColor: '#b026ff',
                        borderColor: '#b026ff',
                        borderWidth: 1,
                        padding: 10,
                        displayColors: false,
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#9ca3af'
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#9ca3af',
                            stepSize: 1
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-admin-layout>
