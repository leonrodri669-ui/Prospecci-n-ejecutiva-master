@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Información del perfil --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        @include('profile.partials.update-profile-information-form', [
            'user' => $user
        ])
    </div>


    {{-- Contraseña --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        @include('profile.partials.update-password-form')
    </div>


    {{-- Autenticación de dos factores --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

        <section>

            <header>

                <h2 class="text-lg font-semibold text-slate-800">
                    Autenticación de dos factores
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Añade una capa adicional de seguridad a tu cuenta
                    utilizando Google Authenticator u otra aplicación compatible.
                </p>

            </header>


            {{-- Mensaje de éxito --}}
            @if (session('2fa_success'))

                <div class="mt-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('2fa_success') }}
                </div>

            @endif


            {{-- Mensaje de error --}}
            @if (session('2fa_error'))

                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('2fa_error') }}
                </div>

            @endif


            {{-- 2FA activo --}}
            @if ($user->google2fa_enabled)

                <div class="mt-6 rounded-xl border border-green-200 bg-green-50 p-5">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold">
                            ✓
                        </div>

                        <div>

                            <p class="font-semibold text-slate-800">
                                Autenticación de dos factores activada
                            </p>

                            <p class="text-sm text-slate-500">
                                Tu cuenta está protegida mediante autenticación de dos factores.
                            </p>

                        </div>

                    </div>


                    @if ($user->google2fa_confirmed_at)

                        <p class="mt-4 text-sm text-slate-500">
                            Activada el
                            <span class="font-medium text-slate-700">
                                {{ $user->google2fa_confirmed_at->format('d/m/Y H:i') }}
                            </span>
                        </p>

                    @endif


                    <form
                        method="POST"
                        action="{{ route('profile.two-factor.disable') }}"
                        class="mt-6"
                    >

                        @csrf

                        <div class="max-w-sm">

                            <label
                                for="disable_2fa_code"
                                class="block text-sm font-semibold text-slate-700"
                            >
                                Código de autenticación
                            </label>

                            <input
                                id="disable_2fa_code"
                                name="code"
                                type="text"
                                inputmode="numeric"
                                maxlength="6"
                                pattern="[0-9]{6}"
                                autocomplete="one-time-code"
                                class="mt-2 block w-full rounded-lg border-slate-300 focus:border-blue-600 focus:ring-blue-600"
                                placeholder="000000"
                                required
                            >

                            @error('code')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        <button
                            type="submit"
                            class="mt-4 inline-flex items-center rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700"
                        >
                            Desactivar 2FA
                        </button>

                    </form>

                </div>

            @else

                {{-- 2FA no configurado --}}
                @if (!session('2fa_setup'))

                    <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-5">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center font-bold">
                                !
                            </div>

                            <div>

                                <p class="font-semibold text-slate-800">
                                    Autenticación de dos factores no configurada
                                </p>

                                <p class="text-sm text-slate-500">
                                    Protege tu cuenta con un código generado desde una aplicación autenticadora.
                                </p>

                            </div>

                        </div>


                        <form
                            method="POST"
                            action="{{ route('profile.two-factor.setup') }}"
                            class="mt-5"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="inline-flex items-center rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800"
                            >
                                Configurar autenticación de dos factores
                            </button>

                        </form>

                    </div>

                @else

                    {{-- Configuración de 2FA --}}
                    <div class="mt-6 rounded-xl border border-blue-200 bg-blue-50 p-6">

                        <h3 class="text-base font-semibold text-slate-800">
                            Configura tu aplicación autenticadora
                        </h3>

                        <p class="mt-2 text-sm text-slate-600">
                            Escanea el código QR con Google Authenticator,
                            Microsoft Authenticator o una aplicación compatible.
                        </p>


                        <div class="mt-6 flex flex-col items-center">

                            @if (session('2fa_qr_code_url'))

                                <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200">

                                    <img
                                        src="{{ session('2fa_qr_code_url') }}"
                                        alt="Código QR para configurar 2FA"
                                        class="w-56 h-56"
                                    >

                                </div>

                            @endif


                            <p class="mt-5 text-sm font-medium text-slate-600">
                                O introduce manualmente esta clave:
                            </p>

                            <code class="mt-2 rounded-lg bg-slate-800 px-4 py-2 text-sm text-white break-all">
                                {{ session('2fa_secret') }}
                            </code>

                        </div>


                        <form
                            method="POST"
                            action="{{ route('profile.two-factor.enable') }}"
                            class="mt-6"
                        >

                            @csrf

                            <div class="max-w-sm mx-auto">

                                <label
                                    for="enable_2fa_code"
                                    class="block text-sm font-semibold text-slate-700"
                                >
                                    Código de 6 dígitos
                                </label>

                                <input
                                    id="enable_2fa_code"
                                    name="code"
                                    type="text"
                                    inputmode="numeric"
                                    maxlength="6"
                                    pattern="[0-9]{6}"
                                    autocomplete="one-time-code"
                                    class="mt-2 block w-full rounded-lg border-slate-300 text-center text-lg tracking-[0.4em] focus:border-blue-600 focus:ring-blue-600"
                                    placeholder="000000"
                                    required
                                >

                                @error('code')
                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>


                            <div class="mt-5 flex justify-center">

                                <button
                                    type="submit"
                                    class="inline-flex items-center rounded-xl bg-blue-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800"
                                >
                                    Activar 2FA
                                </button>

                            </div>

                        </form>

                    </div>

                @endif

            @endif

        </section>

    </div>


    {{-- Eliminar cuenta --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

        @include('profile.partials.delete-user-form')

    </div>

</div>

@endsection