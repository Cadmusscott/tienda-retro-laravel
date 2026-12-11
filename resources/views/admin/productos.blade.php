<x-layouts.admin title="Productos - Admin">

    @if(session('success'))
        <div class="bg-green-100 border-4 border-black text-black p-4 mb-6 rounded-xl font-bold shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
            {{ session('success') }}
        </div>
    @endif

    <!-- Barra de Búsqueda y Botón -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <form method="GET" action="{{ route('admin.productos') }}" class="flex flex-wrap gap-4 w-full md:w-auto">
            <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por código, título..." class="input-retro w-full md:w-64">

            <select name="consola" class="input-retro w-full md:w-48">
                <option value="">Todas las consolas</option>
                <option value="N64" {{ request('consola') == 'N64' ? 'selected' : '' }}>N64</option>
                <option value="GBA" {{ request('consola') == 'GBA' ? 'selected' : '' }}>GBA</option>
                <option value="GC" {{ request('consola') == 'GC' ? 'selected' : '' }}>GC</option>
                <option value="PS2" {{ request('consola') == 'PS2' ? 'selected' : '' }}>PS2</option>
            </select>

            <button type="submit" class="btn-retro-secondary">Filtrar</button>
            <a href="{{ route('admin.productos') }}" class="text-sm font-bold underline dark:text-white self-center">Limpiar</a>
        </form>

        <button onclick="document.getElementById('modal-nuevo-juego').classList.remove('hidden')" class="bg-red-400 hover:bg-red-500 text-white font-bold py-2 px-6 border-2 border-black rounded shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] transition-transform active:translate-y-1 active:shadow-none whitespace-nowrap">
            + Nuevo Juego
        </button>
    </div>

    <!-- Grid de Productos -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($juegos as $juego)
            <div class="bg-white dark:bg-gray-800 border-4 border-black dark:border-gray-600 p-6 rounded-xl shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)] flex flex-col relative">

                <!-- Botón Editar (Lápiz SVG) -->
                 <button
                    onclick="abrirModalEditar(this)"
                    data-id="{{ $juego->id }}"
                    data-titulo="{{ $juego->titulo }}"
                    data-consola="{{ $juego->consola }}"
                    data-anio="{{ $juego->anio }}"
                    data-categoria="{{ $juego->categoria }}"
                    data-stock="{{ $juego->stock }}"
                    data-precio-edit="{{ $juego->precio_usd }}"
                    class="absolute top-2 right-2 bg-yellow-300 hover:bg-yellow-400 border-2 border-black p-2 rounded shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-y-0.5 z-10"
                    title="Editar Juego">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                </button>

                <!-- Código e Imagen -->
                <div class="flex justify-between items-start mb-4 pr-10">
                    <span class="bg-gray-200 dark:bg-gray-700 text-black dark:text-white px-2 py-1 border-2 border-black rounded font-bold text-sm">
                        {{ $juego->codigo }}
                    </span>
                    <div class="w-24 h-24 bg-gray-300 border-2 border-black rounded flex items-center justify-center overflow-hidden">
                        @if($juego->imagen_frente)
                            <img src="{{ asset('storage/' . $juego->imagen_frente) }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-xs text-center">Sin Imagen</span>
                        @endif
                    </div>
                </div>

                <!-- Título y detalles -->
                <h3 class="text-xl font-bold mb-1 dark:text-white">{{ $juego->titulo }}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">{{ $juego->consola }} | {{ $juego->anio }}</p>

                <!-- Precios y Stock -->
                <div class="mt-auto pt-4 border-t-2 border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between items-end mb-2">
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 font-bold">PRECIO</p>
                            <p class="text-lg font-bold dark:text-white">${{ number_format($juego->precio_usd, 2) }}</p>
                            <p class="text-sm text-green-600 dark:text-green-400 font-bold" data-precio="{{ $juego->precio_usd }}">
                                Calculando Bs...
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500 dark:text-gray-400 font-bold">STOCK</p>
                            <p class="text-2xl font-bold {{ $juego->stock > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                {{ $juego->stock }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center p-10 border-4 border-dashed border-gray-400 rounded-xl dark:text-white">
                No se encontraron juegos.
            </div>
        @endforelse
    </div>

    <!-- MODAL: NUEVO JUEGO -->
    <div id="modal-nuevo-juego" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-900 border-4 border-black p-8 rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] w-full max-w-md max-h-[90vh] overflow-y-auto">
            <h3 class="text-2xl font-bold mb-6 dark:text-white">Agregar Juego</h3>

            <form method="POST" action="{{ route('admin.productos.store') }}" enctype="multipart/form-data">
                @csrf
                <x-input label="Título" name="titulo" required />
                <x-input label="Consola" name="consola" required />
                <x-input label="Año" name="anio" type="number" required />
                <x-input label="Categoría" name="categoria" required />
                <x-input label="Stock" name="stock" type="number" value="1" required />
                <x-input label="Precio en USD" name="precio_usd" type="number" step="0.01" required />

                <div class="mb-6">
                    <label class="block font-bold mb-2 dark:text-white">Imagen del Juego (Frente)</label>
                    <input type="file" name="imagen_frente" accept="image/*" class="w-full border-2 border-black p-2 rounded dark:bg-gray-800 dark:text-white">
                </div>

                <div class="flex justify-end gap-4">
                    <button type="button" onclick="document.getElementById('modal-nuevo-juego').classList.add('hidden')" class="btn-retro-secondary">Cancelar</button>
                    <button type="submit" class="btn-retro-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: EDITAR JUEGO -->
    <div id="modal-editar-juego" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-900 border-4 border-black p-8 rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] w-full max-w-md max-h-[90vh] overflow-y-auto">
            <h3 class="text-2xl font-bold mb-6 dark:text-white">Editar Juego</h3>

            <form id="form-editar" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <x-input label="Título" name="titulo" id="edit-titulo" required />
                <x-input label="Consola" name="consola" id="edit-consola" required />
                <x-input label="Año" name="anio" type="number" id="edit-anio" required />
                <x-input label="Categoría" name="categoria" id="edit-categoria" required />
                <x-input label="Stock" name="stock" type="number" id="edit-stock" required />
                <x-input label="Precio en USD" name="precio_usd" type="number" step="0.01" id="edit-precio" required />

                <div class="mb-6">
                    <label class="block font-bold mb-2 dark:text-white">Actualizar Imagen (Opcional)</label>
                    <input type="file" name="imagen_frente" accept="image/*" class="w-full border-2 border-black p-2 rounded dark:bg-gray-800 dark:text-white">
                </div>

                <div class="flex justify-end gap-4">
                    <button type="button" onclick="document.getElementById('modal-editar-juego').classList.add('hidden')" class="btn-retro-secondary">Cancelar</button>
                    <button type="submit" class="btn-retro-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Script para calcular Bs
        fetch('/api/tasa-bcv')
            .then(response => response.json())
            .then(data => {
                const tasa = data.tasa;
                document.querySelectorAll('[data-precio]').forEach(el => {
                    const precioUsd = parseFloat(el.getAttribute('data-precio'));
                    const precioBs = precioUsd * tasa;
                    el.innerText = new Intl.NumberFormat('es-VE', { style: 'currency', currency: 'VES' }).format(precioBs);
                });
            });

        // Script para abrir el modal de editar y llenar los datos
        function abrirModalEditar(boton) {
            const id = boton.getAttribute('data-id');
            const titulo = boton.getAttribute('data-titulo');
            const consola = boton.getAttribute('data-consola');
            const anio = boton.getAttribute('data-anio');
            const categoria = boton.getAttribute('data-categoria');
            const stock = boton.getAttribute('data-stock');
            // CAMBIO AQUÍ: leemos 'data-precio-edit' en lugar de 'data-precio'
            const precio = boton.getAttribute('data-precio-edit');

            document.getElementById('edit-titulo').value = titulo;
            document.getElementById('edit-consola').value = consola;
            document.getElementById('edit-anio').value = anio;
            document.getElementById('edit-categoria').value = categoria;
            document.getElementById('edit-stock').value = stock;
            document.getElementById('edit-precio').value = precio;

            document.getElementById('form-editar').action = `/admin/productos/${id}`;
            document.getElementById('modal-editar-juego').classList.remove('hidden');
        }
    </script>
</x-layouts.admin>
