<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Retro - Mi Tienda</title>
    @vite(['resources/css/app.css'])

    <!-- Script para cargar el modo oscuro sin parpadeos -->
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-orange-500 dark:bg-gray-950 min-h-screen font-mono p-8 transition-colors duration-300">

    <!-- Botón de Modo Oscuro flotante -->
    <div class="absolute top-6 right-6 z-50">
        <x-theme-toggle />
    </div>

    <div class="max-w-6xl mx-auto">

        <!-- Header de la Tienda -->
        <div class="flex flex-col md:flex-row justify-between items-center bg-white dark:bg-gray-800 border-4 border-black dark:border-gray-600 p-6 rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] dark:shadow-[8px_8px_0px_0px_rgba(255,255,255,0.2)] mb-8 transition-colors">
            <h1 class="text-4xl font-bold dark:text-white mb-4 md:mb-0">🎮 Tienda Retro</h1>

            <div class="flex gap-4 items-center">
                @auth
                    <span class="font-bold text-lg dark:text-white">Bienvenido, {{ Auth::user()->name }} 👋</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-400 hover:bg-red-500 text-white font-bold py-2 px-6 border-2 border-black rounded shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-black dark:text-white font-bold py-2 px-6 border-2 border-black dark:border-gray-500 rounded shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="btn-retro-primary w-auto">Registrarse</a>
                @endauth
            </div>
        </div>

        <!-- Buscador -->
        <div class="bg-white dark:bg-gray-800 border-4 border-black dark:border-gray-600 p-4 rounded-xl shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)] mb-8 transition-colors">
            <form method="GET" action="{{ route('tienda.index') }}" class="flex gap-4">
                <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Busca tu juego favorito..." class="input-retro flex-1">
                <button type="submit" class="btn-retro-secondary">Buscar</button>
            </form>
        </div>

        <!-- Catálogo de Juegos -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($juegos as $juego)
                <div class="bg-white dark:bg-gray-800 border-4 border-black dark:border-gray-600 p-6 rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] dark:shadow-[8px_8px_0px_0px_rgba(255,255,255,0.2)] flex flex-col hover:-translate-y-1 transition-all">

                    <!-- Imagen -->
                    <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 border-2 border-black dark:border-gray-600 rounded mb-4 flex items-center justify-center overflow-hidden">
                        @if($juego->imagen_frente)
                            <img src="{{ asset('storage/' . $juego->imagen_frente) }}" class="w-full h-full object-contain">
                        @else
                            <span class="text-gray-500 dark:text-gray-400 font-bold">Sin Imagen</span>
                        @endif
                    </div>

                    <!-- Info -->
                    <h3 class="text-xl font-bold mb-1 dark:text-white">{{ $juego->titulo }}</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">{{ $juego->consola }} | {{ $juego->anio }}</p>

                    <div class="mt-auto pt-4 border-t-2 border-black dark:border-gray-600">
                        <p class="text-2xl font-bold mb-2 dark:text-white">${{ number_format($juego->precio_usd, 2) }}</p>

                        @if($juego->stock > 0)
                            @auth
                                <!-- Si está logueado, abre el modal de compra -->
                                <button onclick="abrirModalCompra({{ $juego->id }}, '{{ $juego->titulo }}', {{ $juego->precio_usd }})" class="block w-full text-center bg-green-400 hover:bg-green-500 dark:bg-green-600 dark:hover:bg-green-500 text-black dark:text-white font-bold py-2 border-2 border-black dark:border-gray-500 rounded shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] transition-transform active:translate-y-1 active:shadow-none">
                                    Comprar Ahora
                                </button>
                            @else
                                <!-- Si no está logueado, lo manda al login -->
                                <a href="{{ route('login') }}" class="block text-center w-full bg-green-400 hover:bg-green-500 dark:bg-green-600 dark:hover:bg-green-500 text-black dark:text-white font-bold py-2 border-2 border-black dark:border-gray-500 rounded shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] transition-transform active:translate-y-1 active:shadow-none">
                                    Comprar Ahora
                                </a>
                            @endauth
                        @else
                            <button disabled class="w-full bg-gray-300 dark:bg-gray-700 text-gray-500 dark:text-gray-500 font-bold py-2 border-2 border-black dark:border-gray-600 rounded cursor-not-allowed">
                                Agotado
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center p-10 border-4 border-dashed border-black dark:border-gray-600 rounded-xl">
                    <p class="text-xl font-bold dark:text-white">No se encontraron juegos.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- MODAL DE COMPRA FLOTANTE -->
    <div id="modal-compra" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-900 border-4 border-black dark:border-gray-600 p-8 rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] w-full max-w-md max-h-[90vh] overflow-y-auto">
            <h3 class="text-2xl font-bold mb-6 dark:text-white">Datos de Pago</h3>
            <p class="text-sm mb-4 dark:text-gray-300">Estás comprando: <strong id="modal-juego-titulo" class="text-green-600 dark:text-green-400"></strong> por <strong id="modal-juego-precio"></strong></p>

            <form method="POST" action="{{ route('tienda.comprar') }}">
                @csrf
                <input type="hidden" name="juego_id" id="modal-juego-id">

                <x-input label="Nombre del Titular" name="titular" required placeholder="Como aparece en la tarjeta" />
                <x-input label="Cédula de Identidad (CI)" name="ci" required placeholder="V-12345678" />
                <x-input label="Número de Tarjeta" name="tarjeta" required placeholder="0000 0000 0000 0000" />

                <div class="grid grid-cols-2 gap-4">
                    <x-input label="Vencimiento" name="vencimiento" required placeholder="MM/AA" />
                    <x-input label="CVC" name="cvc" required placeholder="123" />
                </div>

                <div class="flex justify-end gap-4 mt-6">
                    <button type="button" onclick="document.getElementById('modal-compra').classList.add('hidden')" class="btn-retro-secondary">Cancelar</button>
                    <button type="submit" class="btn-retro-primary">Pagar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        function abrirModalCompra(id, titulo, precio) {
            document.getElementById('modal-juego-id').value = id;
            document.getElementById('modal-juego-titulo').innerText = titulo;
            document.getElementById('modal-juego-precio').innerText = '$' + precio.toFixed(2);
            document.getElementById('modal-compra').classList.remove('hidden');
        }
    </script>

    <x-chat-widget />

</body>
</html>
