<x-guest-layout>

    <!-- Estado de la sesión -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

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
                autofocus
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
                autocomplete="current-password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />
        </div>

        <!-- Recordarme -->
        <div class="flex items-center">

            <input
                id="remember_me"
                type="checkbox"
                class="rounded border-gray-300 text-blue-700 shadow-sm focus:ring-blue-600"
                name="remember">

            <label
                for="remember_me"
                class="ml-2 text-sm text-slate-600">

                Recuérdame

            </label>

        </div>

        <!-- Botón + Recuperar contraseña -->
        <div class="space-y-4">

            @if (Route::has('password.request'))

                <div class="text-right">

                    <a
                        class="text-sm text-blue-700 hover:text-blue-900 hover:underline"
                        href="{{ route('password.request') }}">

                        ¿Olvidaste tu contraseña?

                    </a>

                </div>

            @endif

            <button
                type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-xl transition duration-200 shadow-md">

                Iniciar sesión

            </button>

                @if (Route::has('register'))
                    <div class="text-center pt-4">
                        <span class="text-slate-600">
                            ¿No tienes una cuenta?
                        </span>

                        <a
                            href="{{ route('register') }}"
                            class="text-blue-700 font-semibold hover:underline ml-1"
                        >
                            Regístrate aquí
                        </a>
                    </div>
                @endif

        </div>

    </form>

</x-guest-layout>