<x-guest-layout>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Nombre -->
        <div>

            <x-input-label
                for="name"
                :value="'Nombre completo'"
                class="text-slate-700 font-semibold"
            />

            <x-text-input
                id="name"
                class="block mt-2 w-full rounded-lg border-slate-300 focus:border-blue-600 focus:ring-blue-600"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
            />

            <x-input-error
                :messages="$errors->get('name')"
                class="mt-2"
            />

        </div>

        <!-- Correo -->
        <div>

            <x-input-label
                for="email"
                :value="'Correo electrónico'"
                class="text-slate-700 font-semibold"
            />

            <x-text-input
                id="email"
                class="block mt-2 w-full rounded-lg border-slate-300 focus:border-blue-600 focus:ring-blue-600"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />

        </div>

        <!-- Contraseña -->
        <div>

            <x-input-label
                for="password"
                :value="'Contraseña'"
                class="text-slate-700 font-semibold"
            />

            <x-text-input
                id="password"
                class="block mt-2 w-full rounded-lg border-slate-300 focus:border-blue-600 focus:ring-blue-600"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>

        <!-- Confirmar contraseña -->
        <div>

            <x-input-label
                for="password_confirmation"
                :value="'Confirmar contraseña'"
                class="text-slate-700 font-semibold"
            />

            <x-text-input
                id="password_confirmation"
                class="block mt-2 w-full rounded-lg border-slate-300 focus:border-blue-600 focus:ring-blue-600"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />

        </div>

        <!-- Botón -->

        <button
            type="submit"
            class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-xl transition duration-200 shadow-md">

            Registrarse

        </button>

        <!-- Login -->

        <div class="text-center">

            <span class="text-slate-600">

                ¿Ya tienes una cuenta?

            </span>

            <a
                href="{{ route('login') }}"
                class="text-blue-700 font-semibold hover:underline ml-1">

                Inicia sesión

            </a>

        </div>

    </form>

</x-guest-layout>