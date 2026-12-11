<x-layouts.auth title="Ingreso - Mi Tienda">

    <h2 class="text-4xl font-bold text-center mb-8">Ingreso</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <x-input label="Usuario" name="email" type="email" placeholder="Usuario" required autofocus />
        <x-input label="Contraseña" name="password" type="password" placeholder="••••••••" required />

        <!-- Usamos btn-retro-primary -->
        <button type="submit" class="btn-retro-primary mb-6">
            Ingresar
        </button>
    </form>

    <div class="text-center mb-4">
        <p>¿No tienes cuenta? <a href="{{ route('register') }}" class="font-bold border-b-2 border-black hover:text-red-500">Regístrate aquí</a></p>
    </div>

    <div class="text-center">
        <!-- Usamos btn-retro-primary aquí también -->
        <a href="{{ route('recuperar-cuenta') }}" class="block btn-retro-primary">
            ¿Olvidaste tu cuenta o contraseña?
        </a>
    </div>

</x-layouts.auth>
