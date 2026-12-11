<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Mi Tienda' }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white flex items-center justify-center min-h-screen font-mono py-10">

    <!-- La tarjeta principal con el borde negro -->
    <div class="bg-white border-4 border-black p-10 rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] w-full max-w-md mx-4">

        <!-- Aquí se inyectará el contenido de cada página -->
        {{ $slot }}

    </div>
</body>
</html>
