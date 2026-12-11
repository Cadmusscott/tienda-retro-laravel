<x-layouts.admin title="Mensajes - Admin">

        <div class="flex bg-white dark:bg-gray-900 border-4 border-black dark:border-gray-600 rounded-xl shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] dark:shadow-[6px_6px_0px_0px_rgba(255,255,255,0.2)] overflow-hidden" style="height: 600px;">

        <!-- Columna Izquierda: Lista de Contactos (Ancho fijo del 30%) -->
        <div style="width: 30%;" class="border-r-4 border-black dark:border-gray-600 flex flex-col bg-gray-50 dark:bg-gray-800">
            <div class="p-4 border-b-4 border-black dark:border-gray-600">
                <h2 class="text-xl font-bold dark:text-white">Contactos</h2>
            </div>

            <div class="overflow-y-auto flex-1">
                @foreach($usuarios as $user)
                    <button onclick="seleccionarContacto({{ $user->id }}, '{{ $user->name }}', this)"
                            class="contacto-item w-full text-left p-4 border-b-2 border-gray-300 dark:border-gray-700 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-400 border-2 border-black rounded-full flex items-center justify-center font-bold text-white uppercase shrink-0">
                            {{ substr($user->name, 0, 2) }}
                        </div>
                        <span class="font-bold dark:text-white truncate">{{ $user->name }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Columna Derecha: Chat Activo (Ancho fijo del 70%) -->
        <div style="width: 70%;" class="flex flex-col bg-gray-100 dark:bg-gray-900 relative">

            <!-- Mensaje si no hay contacto seleccionado -->
            <div id="no-chat" class="flex-1 flex flex-col items-center justify-center text-gray-400 dark:text-gray-600">
                <span class="text-6xl mb-4">💬</span>
                <p class="text-xl font-bold text-center px-4">Selecciona un contacto para chatear</p>
            </div>

            <!-- Contenedor del Chat Activo (Oculto por defecto) -->
            <div id="chat-activo" class="hidden flex-col h-full w-full">

                <!-- Cabecera del Chat -->
                <div class="bg-gray-200 dark:bg-gray-800 p-4 border-b-4 border-black dark:border-gray-600 flex items-center gap-3">
                    <div class="w-10 h-10 bg-red-400 border-2 border-black rounded-full flex items-center justify-center font-bold text-white uppercase" id="chat-avatar">
                        --
                    </div>
                    <h3 class="font-bold text-lg dark:text-white" id="chat-nombre">Nombre</h3>
                </div>

                <!-- Área de Mensajes -->
                <div id="chat-box" class="flex-1 overflow-y-auto p-6 space-y-4">
                    <!-- Los mensajes se inyectan por JS -->
                </div>

                <!-- Input para enviar -->
                <div class="p-4 bg-gray-200 dark:bg-gray-800 border-t-4 border-black dark:border-gray-600">
                    <form id="form-mensaje" class="flex gap-4">
                        @csrf
                        <input type="hidden" id="receptor-id" value="">
                        <input type="text" id="input-mensaje" placeholder="Escribe un mensaje..." class="input-retro" style="width: 100%;" autocomplete="off" required>
                        <button type="submit" class="btn-retro-primary w-auto px-6">Enviar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let contactoActivoId = null;
        const miId = {{ Auth::id() }};

        const noChat = document.getElementById('no-chat');
        const chatHeader = document.getElementById('chat-header');
        const chatBox = document.getElementById('chat-box');
        const chatInputContainer = document.getElementById('chat-input-container');
        const receptorIdInput = document.getElementById('receptor-id');
        const inputMensaje = document.getElementById('input-mensaje');

        // Función al hacer clic en un contacto
        function seleccionarContacto(id, nombre, boton) {
            contactoActivoId = id;

            document.querySelectorAll('.contacto-item').forEach(btn => {
                btn.classList.remove('bg-gray-300', 'dark:bg-gray-600');
            });
            boton.classList.add('bg-gray-300', 'dark:bg-gray-600');

            // Ocultar el mensaje de "selecciona un contacto"
            document.getElementById('no-chat').classList.add('hidden');
            document.getElementById('no-chat').classList.remove('flex');

            // Mostrar el contenedor del chat activo
            const chatActivo = document.getElementById('chat-activo');
            chatActivo.classList.remove('hidden');
            chatActivo.classList.add('flex');

            // Actualizar datos
            document.getElementById('chat-nombre').innerText = nombre;
            document.getElementById('chat-avatar').innerText = nombre.substring(0, 2);
            document.getElementById('receptor-id').value = id;

            // Cargar mensajes
            cargarMensajes();
        }

        // Cargar mensajes
        function cargarMensajes() {
            if (!contactoActivoId) return;

            fetch(`/admin/mensajes/fetch/${contactoActivoId}`)
                .then(response => response.json())
                .then(mensajes => {
                    chatBox.innerHTML = '';
                    mensajes.forEach(msg => {
                        const esMio = msg.user_id === miId;

                        const div = document.createElement('div');
                        div.className = `flex ${esMio ? 'justify-end' : 'justify-start'}`;

                        div.innerHTML = `
                            <div class="max-w-[70%] p-3 border-2 border-black rounded-lg shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]
                                ${esMio ? 'bg-red-200 dark:bg-red-900 text-black dark:text-white' : 'bg-white dark:bg-gray-700 text-black dark:text-white'}">
                                <p class="text-sm font-mono">${msg.contenido}</p>
                                <p class="text-[10px] text-right mt-1 opacity-50">${new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</p>
                            </div>
                        `;
                        chatBox.appendChild(div);
                    });
                    chatBox.scrollTop = chatBox.scrollHeight;
                });
        }

        // Enviar mensaje
        document.getElementById('form-mensaje').addEventListener('submit', function(e) {
            e.preventDefault();
            const contenido = inputMensaje.value.trim();
            const receptor = receptorIdInput.value;

            if (!contenido || !receptor) return;

            fetch('{{ route("admin.mensajes.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ contenido: contenido, receptor_id: receptor })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    inputMensaje.value = '';
                    cargarMensajes();
                }
            });
        });

        // Refrescar cada 2 segundos si hay un chat activo
        setInterval(cargarMensajes, 2000);
    </script>
</x-layouts.admin>
