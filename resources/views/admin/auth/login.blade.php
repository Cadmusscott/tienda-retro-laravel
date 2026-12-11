<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrativo</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center font-mono p-4">

    <!-- Tarjeta con estilo más "corporativo" (oscuro) -->
    <div class="bg-gray-800 border-4 border-black p-10 rounded-xl shadow-[8px_8px_0px_0px_rgba(255,255,255,0.1)] w-full max-w-md text-white">

        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-red-500">Acceso Admin</h2>
            <p class="text-sm text-gray-400 mt-2">Área Restringida</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-red-900/50 border-2 border-red-500 text-red-300 p-3 rounded font-bold text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf

            <div class="mb-6">
                <label class="block font-bold mb-2 text-gray-300">Correo Electrónico</label>
                <input type="email" name="email" required autofocus
                       class="w-full bg-gray-900 border-2 border-gray-600 p-3 rounded text-white focus:outline-none focus:ring-2 focus:ring-red-500 placeholder-gray-500"
                       placeholder="admin@mitienda.com">
            </div>

            <div class="mb-6">
                <label class="block font-bold mb-2 text-gray-300">Contraseña</label>
                <input type="password" name="password" required
                       class="w-full bg-gray-900 border-2 border-gray-600 p-3 rounded text-white focus:outline-none focus:ring-2 focus:ring-red-500 placeholder-gray-500"
                       placeholder="••••••••">
            </div>

            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 border-2 border-black rounded shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] transition-transform active:translate-y-1 active:shadow-none">
                Entrar al Sistema
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-sm text-gray-400 hover:text-white underline">Volver a la tienda (Clientes)</a>
        </div>
    </div>
</body>
</html>
