<x-layouts.auth title="Soporte - Mi Tienda">
    <h2 class="text-3xl font-bold mb-6">Soporte Técnico</h2>

    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf
        <x-input label="Nombre" name="nombre_usuario" placeholder="Tu nombre" required />
        <x-input label="Correo electrónico" name="correo" type="email" placeholder="@xmail.com" required />

        <div class="mb-6">
            <label class="block font-bold mb-2">Tipo de problema</label>
            <select name="tipo" class="input-retro" required>
                <option value="Recuperación de cuenta">Recuperación de cuenta</option>
                <option value="Problema con compra">Problema con compra</option>
                <option value="Otro">Otro</option>
            </select>
        </div>

        <div class="mb-6">
            <label class="block font-bold mb-2">Descripción</label>
            <textarea name="descripcion" rows="4" class="input-retro" placeholder="Explica tu problema..." required></textarea>
        </div>

        <button type="submit" class="btn-retro-primary mb-4">Enviar Ticket</button>
    </form>

    <div class="text-center">
        <a href="{{ route('login') }}" class="font-bold border-b-2 border-black hover:text-red-500">Volver al Login</a>
    </div>
</x-layouts.auth>
