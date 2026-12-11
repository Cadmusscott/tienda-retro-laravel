<x-layouts.admin title="Tickets - Admin">

    @if(session('success'))
        <div class="bg-green-100 border-4 border-black text-black p-4 mb-6 rounded-xl font-bold shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-3xl font-bold dark:text-white">Gestión de Tickets</h2>
        <a href="{{ route('admin.tickets') }}" class="btn-retro-secondary">Actualizar Lista</a>
    </div>

    <!-- Barra de Búsqueda y Filtros -->
    <div class="bg-white dark:bg-gray-800 border-4 border-black dark:border-gray-600 p-4 rounded-xl shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)] mb-6">
        <form method="GET" action="{{ route('admin.tickets') }}" class="flex flex-wrap gap-4 items-end">

            <!-- Buscar general -->
            <div class="flex-1 min-w-[200px]">
                <label class="block font-bold mb-1 dark:text-white text-sm">Buscar (Código, Usuario, Correo)</label>
                <input type="text" name="buscar" value="{{ request('buscar') }}" class="input-retro w-full" placeholder="Ej: SOL2026 o Carolina...">
            </div>

            <!-- Filtro de Fecha -->
            <div>
                <label class="block font-bold mb-1 dark:text-white text-sm">Fecha</label>
                <input type="date" name="fecha" value="{{ request('fecha') }}" class="input-retro">
            </div>

            <!-- Filtro de Estado -->
            <div>
                <label class="block font-bold mb-1 dark:text-white text-sm">Estado</label>
                <select name="estado" class="input-retro">
                    <option value="">Todos</option>
                    <option value="Pendiente" {{ request('estado') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="Aprobado" {{ request('estado') == 'Aprobado' ? 'selected' : '' }}>Aprobado</option>
                    <option value="Rechazado" {{ request('estado') == 'Rechazado' ? 'selected' : '' }}>Rechazado</option>
                </select>
            </div>

            <!-- Botones -->
            <div class="flex gap-2">
                <button type="submit" class="btn-retro-secondary">Filtrar</button>
                <a href="{{ route('admin.tickets') }}" class="text-sm font-bold underline dark:text-white self-center">Limpiar</a>
            </div>
        </form>
    </div>

    <!-- Lista de Tickets -->
    <div class="grid grid-cols-1 gap-6">
        @forelse($tickets as $ticket)
            <div class="bg-white dark:bg-gray-800 border-4 border-black dark:border-gray-600 p-6 rounded-xl shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)]">

                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 border-b-2 border-gray-200 dark:border-gray-700 pb-4">
                    <div>
                        <span class="bg-gray-200 dark:bg-gray-700 text-black dark:text-white px-3 py-1 border-2 border-black rounded font-bold text-sm">
                            {{ $ticket->codigo }}
                        </span>
                        <span class="ml-4 text-sm text-gray-500">{{ $ticket->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <span class="mt-2 md:mt-0 px-3 py-1 text-sm font-bold rounded border-2 border-black
                        {{ $ticket->estado == 'Pendiente' ? 'bg-yellow-300 text-black' : '' }}
                        {{ $ticket->estado == 'Aprobado' ? 'bg-green-400 text-white' : '' }}
                        {{ $ticket->estado == 'Rechazado' ? 'bg-red-500 text-white' : '' }}
                        {{ $ticket->estado == 'Completado' ? 'bg-blue-400 text-white' : '' }}">
                        {{ $ticket->estado }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <p class="text-xs text-gray-500 font-bold">TIPO</p>
                        <p class="font-bold dark:text-white">{{ $ticket->tipo }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold">USUARIO</p>
                        <p class="font-bold dark:text-white">{{ $ticket->nombre_usuario }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold">CORREO</p>
                        <p class="font-bold dark:text-white">{{ $ticket->correo }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-xs text-gray-500 font-bold mb-1">DESCRIPCIÓN</p>
                    <p class="bg-gray-100 dark:bg-gray-900 p-3 rounded border-2 border-gray-200 dark:border-gray-700 font-mono text-sm dark:text-white">{{ $ticket->descripcion }}</p>
                </div>

                <!-- Datos de la tarjeta (solo si existe) -->
                @if($ticket->datos_tarjeta)
                    <div class="mb-4 bg-blue-50 dark:bg-blue-900/20 p-3 rounded border-2 border-blue-200 dark:border-blue-800">
                        <p class="text-xs text-blue-600 dark:text-blue-400 font-bold mb-1">DATOS DE PAGO</p>
                        <p class="font-mono text-sm dark:text-white">{{ $ticket->datos_tarjeta }}</p>
                    </div>
                @endif

                <!-- Formulario de Gestión (Solo si está Pendiente) -->
                @if($ticket->estado == 'Pendiente')
                    <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="mt-4 pt-4 border-t-2 border-gray-200 dark:border-gray-700">
                        @csrf
                        @method('PUT')
                        <div class="flex flex-col md:flex-row gap-4 items-end">
                            <div class="flex-1">
                                <label class="block text-xs text-gray-500 font-bold mb-1">RESPUESTA AL CLIENTE (Opcional)</label>
                                <input type="text" name="respuesta_admin" class="input-retro" placeholder="Mensaje para el cliente...">
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" name="estado" value="Aprobado" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 border-2 border-black rounded shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-y-0.5">Aprobar</button>
                                <button type="submit" name="estado" value="Rechazado" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 border-2 border-black rounded shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] active:translate-y-0.5">Rechazar</button>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="mt-4 pt-4 border-t-2 border-gray-200 dark:border-gray-700">
                        <p class="text-xs text-gray-500 font-bold">RESPUESTA DEL ADMIN</p>
                        <p class="font-mono text-sm dark:text-white">{{ $ticket->respuesta_admin ?? 'Ninguna' }}</p>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center p-10 border-4 border-dashed border-gray-400 rounded-xl dark:text-white bg-white dark:bg-gray-800">
                No hay tickets de soporte.
            </div>
        @endforelse
    </div>
</x-layouts.admin>
