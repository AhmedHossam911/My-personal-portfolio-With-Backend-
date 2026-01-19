<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Ahmed Hossam</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Orbitron:wght@400;500;700;900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        orbitron: ['Orbitron', 'sans-serif'],
                    },
                    colors: {
                        'neon-purple': '#b026ff',
                        'neon-blue': '#4d4dff',
                        'deep-space': '#0f0c29',
                    },
                    boxShadow: {
                        'neon': '0 0 10px #b026ff, 0 0 20px #b026ff',
                        'neon-blue': '0 0 10px #4d4dff, 0 0 20px #4d4dff',
                    }
                }
            }
        }
    </script>
</head>

<body class="font-sans antialiased text-white bg-deep-space flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 glass-card">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-orbitron font-bold text-neon-purple">ADMIN ACCESS</h1>
        </div>
        {{ $slot }}
    </div>
</body>

</html>
