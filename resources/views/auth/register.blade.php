<x-layouts.auth title="Registro - Mi Tienda">

    <h2 class="text-4xl font-bold text-center mb-8">Registro</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <x-input label="Nombre" name="name" placeholder="Tu nombre" required autofocus />
        <x-input label="Correo electrónico" name="email" type="email" placeholder="@xmail.com" required />
        <x-input label="Contraseña" name="password" type="password" placeholder="••••••••" required />
        <x-input label="Confirmar contraseña" name="password_confirmation" type="password" placeholder="••••••••" required />

        <button type="submit" class="w-full bg-red-400 hover:bg-red-500 text-white font-bold py-3 px-4 border-2 border-black rounded shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] transition-transform active:translate-y-1 active:shadow-none mb-6">
            Registrarse
        </button>
    </form>

    <div class="text-center">
        <p>¿Ya tienes cuenta? <a href="{{ route('login') }}" class="font-bold border-b-2 border-black hover:text-red-500">Ingresa</a></p>
    </div>

</x-layouts.auth>
