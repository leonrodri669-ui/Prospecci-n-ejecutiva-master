<x-guest-layout>

    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-slate-800">
            Autenticación de dos factores
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Introduce el código de 6 dígitos de tu aplicación autenticadora.
        </p>
    </div>

    <form method="POST" action="{{ route('two-factor.challenge.verify') }}" class="space-y-6">
        @csrf

        <div>
            <x-input-label
                for="code"
                :value="'Código de autenticación'"
                class="text-slate-700 font-semibold"
            />

            <x-text-input
                id="code"
                name="code"
                type="text"
                inputmode="numeric"
                autocomplete="one-time-code"
                maxlength="6"
                class="block mt-2 w-full rounded-lg border-slate-300 focus:border-blue-600 focus:ring-blue-600"
                required
                autofocus
            />

            <x-input-error
                :messages="$errors->get('code')"
                class="mt-2"
            />
        </div>

        <button
            type="submit"
            class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-xl transition duration-200 shadow-md"
        >
            Verificar código
        </button>
    </form>

</x-guest-layout>