<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Mi Tienda' }}</title>
    @vite(['resources/css/app.css'])

    <!-- Script para evitar el "flash" blanco al cargar en modo oscuro -->
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-white dark:bg-black flex items-center justify-center min-h-screen font-mono py-10 transition-colors duration-300 relative">

    <!-- Botón flotante en la esquina -->
    <div class="absolute top-6 right-6">
        <x-theme-toggle />
    </div>

    <div class="card-retro">
        {{ $slot }}
    </div>

</body>
</html>
