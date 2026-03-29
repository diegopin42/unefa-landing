<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UNEFA - Gestión de Tesis')</title>
    
    <!-- Vite: Tailwind 4 -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js via CDN (Fallback) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-unefa-blue: #003399;
            --color-unefa-gold: #ffcc00;
        }
        body {
            font-family: 'Outfit', sans-serif;
        }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900 antialiased">

    <!-- Fondo Decorativo -->
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] rounded-full bg-blue-100/50 blur-3xl opacity-60 animate-pulse"></div>
        <div class="absolute top-[20%] -right-[5%] w-[30%] h-[40%] rounded-full bg-yellow-50/50 blur-3xl opacity-40"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.03]"></div>
    </div>

    <!-- Header / Navbar -->
    <header class="fixed top-0 w-full z-50 glass border-b border-slate-200/50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-white rounded-xl shadow-sm border border-slate-100">
                    <img src="{{ asset('img/unefa-seeklogo.png') }}" alt="Logo UNEFA" class="h-12 w-auto">
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-xl text-[#003399] tracking-tight leading-none uppercase">Unefa</span>
                    <span class="text-[0.65rem] font-semibold text-slate-500 uppercase tracking-[0.2em]">Caracas</span>
                </div>
            </div>
            <nav class="hidden md:flex items-center gap-8">
                <a href="#" class="text-sm font-medium text-slate-600 hover:text-[#003399] transition-colors">Inicio</a>
                <a href="#" class="text-sm font-medium text-slate-600 hover:text-[#003399] transition-colors">Proceso</a>
                <a href="#" class="px-5 py-2.5 bg-[#003399] text-white text-sm font-semibold rounded-full shadow-lg shadow-blue-900/10 hover:shadow-blue-900/20 hover:-translate-y-0.5 transition-all">Soporte</a>
            </nav>
        </div>
    </header>

    @yield('content')

    <footer class="py-10 border-t border-slate-200 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm text-slate-500 font-medium">
                &copy; {{ date('Y') }} UNEFA Caracas. Sistema de Gestión Externa conectado vía API v2.0
            </p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
