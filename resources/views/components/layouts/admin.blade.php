<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Panel de Admin' }}</title>
    @vite(['resources/css/app.css'])
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <!-- Chart.js para las gráficas -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-950 font-mono transition-colors duration-300">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar (Barra Lateral) -->
        <aside class="w-64 bg-gray-900 text-white border-r-4 border-black dark:border-gray-700 flex flex-col justify-between shadow-[4px_0px_0px_0px_rgba(0,0,0,1)] z-10">
            <div>
                <div class="p-6 border-b-4 border-black dark:border-gray-700">
                    <h1 class="text-2xl font-bold">Dashboard</h1>
                </div>

                <nav class="flex flex-col mt-4">
                    <a href="{{ route('admin.resumen') }}" class="p-4 hover:bg-gray-800 border-b border-gray-700 font-bold {{ request()->routeIs('admin.resumen') ? 'bg-gray-800 border-l-4 border-red-400' : '' }}">Resumen</a>
                    <a href="{{ route('admin.productos') }}" class="p-4 hover:bg-gray-800 border-b border-gray-700 font-bold {{ request()->routeIs('admin.productos') ? 'bg-gray-800 border-l-4 border-red-400' : '' }}">Productos</a>
                    <a href="{{ route('admin.mensajes') }}" class="p-4 hover:bg-gray-800 border-b border-gray-700 font-bold {{ request()->routeIs('admin.mensajes') ? 'bg-gray-800 border-l-4 border-red-400' : '' }}">Mensajes</a>
                    <a href="{{ route('admin.tickets') }}" class="p-4 hover:bg-gray-800 border-b border-gray-700 font-bold {{ request()->routeIs('admin.tickets*') ? 'bg-gray-800 border-l-4 border-red-400' : '' }}">Tickets</a>
                </nav>
            </div>

            <!-- Footer del Sidebar -->
            <div class="p-4 border-t border-gray-700 text-sm">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="hover:text-red-400 font-bold">← Logout</button>
                </form>
            </div>
        </aside>

        <!-- Contenido Principal -->
        <main class="flex-1 overflow-y-auto">
            <!-- Barra Superior -->
            <header class="bg-white dark:bg-gray-900 border-b-4 border-black dark:border-gray-700 p-4 flex justify-between items-center shadow-[0px_4px_0px_0px_rgba(0,0,0,1)]">
                <div>
                    <h2 class="text-xl font-bold dark:text-white">Bienvenido, {{ Auth::user()->name }}.</h2>
                </div>
                <div class="flex items-center gap-4">
                    <x-theme-toggle />
                    <div class="w-10 h-10 bg-gray-300 border-2 border-black rounded-full flex items-center justify-center font-bold text-black uppercase">
                        {{ substr(Auth::user()->name, 0, 2) }}
                    </div>
                </div>
            </header>

            <!-- Aquí va el contenido de cada vista -->
            <div class="p-8">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
