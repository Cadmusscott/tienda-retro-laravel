<x-layouts.auth title="Recuperar Cuenta - Mi Tienda">

    <h2 class="text-3xl font-bold mb-6">Recuperar Cuenta</h2>

    <form method="POST" action="{{ route('recuperar-cuenta.store') }}">
        @csrf

        <!-- Selector de problema -->
        <div class="mb-6">
            <label class="block font-bold mb-2">¿Qué olvidaste?</label>
            <select name="tipo_problema" id="tipo_problema" class="input-retro" required>
                <option value="Olvidé mi contraseña">Olvidé mi contraseña</option>
                <option value="Olvidé mi usuario">Olvidé mi usuario</option>
            </select>
        </div>

        <!-- Usamos el componente de input para el correo -->
        <x-input label="Correo electrónico" name="correo" type="email" placeholder="@xmail.com" required />

        <!-- Campo de contraseña (se oculta con JS si olvidó el usuario) -->
        <div id="campo-contrasena">
            <x-input label="Última contraseña (Opcional)" name="ultima_contrasena" type="password" placeholder="Solo si la recuerdas" />
        </div>

        <!-- Botón con la clase reutilizable -->
        <button type="submit" class="btn-retro-primary mt-4">
            Enviar Solicitud
        </button>
    </form>

    <!-- Enlace para volver al login -->
    <div class="text-center mt-6">
        <a href="{{ route('login') }}" class="font-bold border-b-2 border-black dark:border-white hover:text-red-500">Volver al Ingreso</a>
    </div>

    <!-- Script para ocultar el campo de contraseña si olvidó el usuario -->
    <script>
        const select = document.getElementById('tipo_problema');
        const campoContrasena = document.getElementById('campo-contrasena');

        select.addEventListener('change', function() {
            if (this.value === 'Olvidé mi usuario') {
                campoContrasena.style.display = 'none';
            } else {
                campoContrasena.style.display = 'block';
            }
        });
    </script>

</x-layouts.auth>
