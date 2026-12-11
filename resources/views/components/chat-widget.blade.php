@auth
<div id="chat-widget-container" class="fixed bottom-6 right-6 z-50">
    <!-- Botón Flotante -->
    <button onclick="toggleChatWidget()" class="bg-red-500 hover:bg-red-600 text-white p-4 rounded-full shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] border-4 border-black transition-transform active:translate-y-1 active:shadow-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>
    </button>

    <!-- Ventana del Chat (Oculta por defecto) -->
    <div id="chat-widget-window" class="hidden absolute bottom-20 right-0 w-80 bg-white dark:bg-gray-800 border-4 border-black dark:border-gray-600 rounded-xl shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] flex flex-col h-96">

        <!-- Cabecera -->
        <div class="bg-gray-200 dark:bg-gray-900 p-3 border-b-4 border-black dark:border-gray-600 flex justify-between items-center rounded-t-lg">
            <h3 class="font-bold dark:text-white">Soporte</h3>
            <button onclick="toggleChatWidget()" class="text-red-500 font-bold text-xl">×</button>
        </div>

        <!-- Lista de Contactos (Admins) -->
        <div id="chat-contactos-list" class="flex-1 overflow-y-auto p-2">
            <!-- Se llena por JS -->
        </div>

        <!-- Chat Activo -->
        <div id="chat-widget-active" class="hidden flex-col h-full">
            <div class="bg-gray-100 dark:bg-gray-700 p-2 border-b-2 border-black dark:border-gray-600 flex justify-between items-center">
                <span id="chat-widget-nombre" class="font-bold text-sm dark:text-white"></span>
                <button onclick="volverContactos()" class="text-xs text-blue-600 underline">Volver</button>
            </div>
            <div id="chat-widget-box" class="flex-1 overflow-y-auto p-3 space-y-2 bg-gray-50 dark:bg-gray-800"></div>
            <div class="p-2 border-t-2 border-black dark:border-gray-600">
                <form id="chat-widget-form" class="flex gap-2">
                    <input type="hidden" id="chat-widget-receptor" value="">
                    <input type="text" id="chat-widget-input" class="input-retro text-sm p-2 w-full" placeholder="Escribe..." required>
                    <button type="submit" class="bg-red-400 text-white font-bold px-3 rounded border-2 border-black">➤</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const chatWidgetWindow = document.getElementById('chat-widget-window');
    const contactosList = document.getElementById('chat-contactos-list');
    const chatActive = document.getElementById('chat-widget-active');
    const chatBox = document.getElementById('chat-widget-box');
    const receptorInput = document.getElementById('chat-widget-receptor');
    const inputMensaje = document.getElementById('chat-widget-input');
    const miId = {{ Auth::id() }};
    let contactoActivoId = null;

    function toggleChatWidget() {
        chatWidgetWindow.classList.toggle('hidden');
        if (!chatWidgetWindow.classList.contains('hidden')) {
            cargarContactos();
        }
    }

    function cargarContactos() {
        fetch('{{ route("chat.contactos") }}')
            .then(res => res.json())
            .then(admins => {
                contactosList.innerHTML = '';
                if (admins.length === 0) {
                    contactosList.innerHTML = '<p class="text-center text-gray-500 text-sm mt-4">No hay administradores disponibles.</p>';
                }
                admins.forEach(admin => {
                    const btn = document.createElement('button');
                    btn.className = 'w-full text-left p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded flex items-center gap-2 mb-1';
                    btn.onclick = () => abrirChatConAdmin(admin.id, admin.name);
                    btn.innerHTML = `
                        <div class="w-8 h-8 bg-red-400 rounded-full flex items-center justify-center text-white font-bold text-xs uppercase">${admin.name.substring(0,2)}</div>
                        <span class="font-bold text-sm dark:text-white">${admin.name}</span>
                    `;
                    contactosList.appendChild(btn);
                });
            });
    }

    function abrirChatConAdmin(id, nombre) {
        contactoActivoId = id;
        receptorInput.value = id;
        document.getElementById('chat-widget-nombre').innerText = nombre;
        contactosList.classList.add('hidden');
        chatActive.classList.remove('hidden');
        chatActive.classList.add('flex');
        cargarMensajes();
    }

    function volverContactos() {
        contactoActivoId = null;
        chatActive.classList.add('hidden');
        chatActive.classList.remove('flex');
        contactosList.classList.remove('hidden');
        cargarContactos();
    }

    function cargarMensajes() {
        if (!contactoActivoId) return;
        fetch(`/chat/fetch/${contactoActivoId}`)
            .then(res => res.json())
            .then(mensajes => {
                chatBox.innerHTML = '';
                mensajes.forEach(msg => {
                    const esMio = msg.user_id === miId;
                    const div = document.createElement('div');
                    div.className = `flex ${esMio ? 'justify-end' : 'justify-start'}`;
                    div.innerHTML = `
                        <div class="max-w-[80%] p-2 rounded border-2 border-black ${esMio ? 'bg-red-200 dark:bg-red-900 text-black dark:text-white' : 'bg-white dark:bg-gray-700 text-black dark:text-white'}">
                            <p class="text-xs">${msg.contenido}</p>
                        </div>
                    `;
                    chatBox.appendChild(div);
                });
                chatBox.scrollTop = chatBox.scrollHeight;
            });
    }

    document.getElementById('chat-widget-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const contenido = inputMensaje.value.trim();
        if (!contenido || !contactoActivoId) return;

        fetch('{{ route("chat.enviar") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ contenido: contenido, receptor_id: contactoActivoId })
        }).then(() => {
            inputMensaje.value = '';
            cargarMensajes();
        });
    });

    // Refrescar mensajes cada 3 segundos si está abierto
    setInterval(() => {
        if (!chatWidgetWindow.classList.contains('hidden') && contactoActivoId) {
            cargarMensajes();
        }
    }, 3000);
</script>
@endauth
