@extends('layouts.app')

@section('content')


    <div class="max-w-5xl mx-auto">

        {{-- Encabezado --}}
        <div class="mb-8">
            <div class="flex items-center justify-between">

                <div>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Nueva empresa
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        Registra una nueva empresa en el sistema.
                    </p>
                </div>

                <a href="{{ route('empresas.index') }}"
                   class="inline-flex items-center px-4 py-2 text-sm font-medium
                          text-slate-700 bg-white border border-slate-300
                          rounded-lg hover:bg-slate-50 transition">

                    ← Volver
                </a>

            </div>
        </div>


        {{-- Mensajes de validación --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">

                <div class="font-semibold text-red-800 mb-2">
                    Revisa los siguientes errores:
                </div>

                <ul class="list-disc list-inside text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif


        {{-- Formulario --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">

            <div class="px-6 py-5 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">
                    Información de la empresa
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Completa la información principal de la empresa.
                </p>
            </div>


            <form method="POST"
                  action="{{ route('empresas.store') }}"
                  class="p-6">

                @csrf


                {{-- Nombre + Giro --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label for="nombre"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Nombre de la empresa *
                        </label>

                        <input
                            id="nombre"
                            name="nombre"
                            type="text"
                            value="{{ old('nombre') }}"
                            required
                            class="w-full rounded-lg border-slate-300
                                   focus:border-blue-600 focus:ring-blue-600"
                            placeholder="Ej. Empresa de Tecnología S.A. de C.V."
                        >

                        @error('nombre')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    <div>
                        <label for="giro"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Giro *
                        </label>

                        <input
                            id="giro"
                            name="giro"
                            type="text"
                            value="{{ old('giro') }}"
                            required
                            class="w-full rounded-lg border-slate-300
                                   focus:border-blue-600 focus:ring-blue-600"
                            placeholder="Ej. Tecnología"
                        >

                        @error('giro')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                </div>


                {{-- Dirección --}}
                <div class="mt-6">

                    <label for="direccion"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Dirección *
                    </label>

                    <input
                        id="direccion"
                        name="direccion"
                        type="text"
                        value="{{ old('direccion') }}"
                        required
                        class="w-full rounded-lg border-slate-300
                               focus:border-blue-600 focus:ring-blue-600"
                        placeholder="Calle, número, colonia..."
                    >

                    @error('direccion')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Teléfono + Correo --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

                    <div>

                        <label for="telefono"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Teléfono *
                        </label>

                        <input
                            id="telefono"
                            name="telefono"
                            type="text"
                            value="{{ old('telefono') }}"
                            required
                            class="w-full rounded-lg border-slate-300
                                focus:border-blue-600 focus:ring-blue-600"
                            placeholder="55 1234 5678"
                        >

                        @error('telefono')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <div>

                        <label for="correo"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Correo electrónico *
                        </label>

                        <input
                            id="correo"
                            name="correo"
                            type="email"
                            value="{{ old('correo') }}"
                            required
                            class="w-full rounded-lg border-slate-300
                                focus:border-blue-600 focus:ring-blue-600"
                            placeholder="contacto@empresa.com"
                        >

                        @error('correo')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>


                {{-- Ciudad + Estado + País --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">

                    <div>

                        <label for="ciudad"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Ciudad *
                        </label>

                        <input
                            id="ciudad"
                            name="ciudad"
                            type="text"
                            value="{{ old('ciudad') }}"
                            required
                            class="w-full rounded-lg border-slate-300
                                focus:border-blue-600 focus:ring-blue-600"
                            placeholder="Pachuca"
                        >

                    </div>


                    <div>

                        <label for="estado"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Estado *
                        </label>

                        <input
                            id="estado"
                            name="estado"
                            type="text"
                            value="{{ old('estado') }}"
                            required
                            class="w-full rounded-lg border-slate-300
                                focus:border-blue-600 focus:ring-blue-600"
                            placeholder="Hidalgo"
                        >

                    </div>


                    <div>

                        <label for="pais"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            País *
                        </label>

                        <input
                            id="pais"
                            name="pais"
                            type="text"
                            value="{{ old('pais', 'México') }}"
                            required
                            class="w-full rounded-lg border-slate-300
                                focus:border-blue-600 focus:ring-blue-600"
                            placeholder="México"
                        >

                    </div>

                </div>


                {{-- Observaciones --}}
                <div class="mt-6">

                    <label for="observaciones"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Observaciones
                    </label>

                    <textarea
                        id="observaciones"
                        name="observaciones"
                        rows="4"
                        class="w-full rounded-lg border-slate-300
                               focus:border-blue-600 focus:ring-blue-600"
                        placeholder="Información adicional de la empresa..."
                    >{{ old('observaciones') }}</textarea>

                </div>


                {{-- Estatus --}}
                <div class="mt-6">

                    <label class="flex items-center gap-3">

                        <input type="hidden" name="estatus" value="0">

                        <input
                            type="checkbox"
                            name="estatus"
                            value="1"
                            {{ old('estatus', true) ? 'checked' : '' }}
                            class="rounded border-slate-300 text-blue-600
                                   focus:ring-blue-600"
                        >

                        <span class="text-sm text-slate-700">
                            Empresa activa
                        </span>

                    </label>

                </div>


                {{-- Botones --}}
                <div class="flex items-center justify-end gap-3
                            mt-8 pt-6 border-t border-slate-200">

                    <a href="{{ route('empresas.index') }}"
                       class="px-5 py-2.5 text-sm font-medium
                              text-slate-700 bg-white border border-slate-300
                              rounded-lg hover:bg-slate-50 transition">
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2.5 text-sm font-semibold
                               text-white bg-blue-600 rounded-lg
                               hover:bg-blue-700 transition shadow-sm">

                        Guardar empresa

                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection