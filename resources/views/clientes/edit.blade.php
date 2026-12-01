@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Editar cliente
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Actualiza la información registrada del contacto.
            </p>
        </div>

        <a
            href="{{ route('clientes.show', $cliente) }}"
            class="inline-flex items-center px-4 py-2
                   border border-slate-300
                   bg-white
                   text-slate-700
                   text-sm font-medium
                   rounded-lg
                   hover:bg-slate-50
                   transition"
        >
            ← Volver
        </a>

    </div>


    {{-- Errores de validación --}}
    @if($errors->any())

        <div class="mb-5 rounded-lg border border-red-200
                    bg-red-50 px-4 py-3 text-sm text-red-700">

            <p class="font-semibold mb-2">
                Revisa la información ingresada:
            </p>

            <ul class="list-disc list-inside space-y-1">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    {{-- Formulario --}}
    <form
        action="{{ route('clientes.update', $cliente) }}"
        method="POST"
        class="bg-white rounded-xl border border-slate-200
               shadow-sm overflow-hidden"
    >

        @csrf
        @method('PUT')


        {{-- Encabezado --}}
        <div class="px-6 py-4 border-b border-slate-200">

            <h2 class="text-base font-semibold text-slate-900">
                Información del cliente
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Modifica los datos necesarios y guarda los cambios.
            </p>

        </div>


        {{-- Campos --}}
        <div class="p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                {{-- Empresa --}}
                <div class="md:col-span-2">

                    <label
                        for="empresa_id"
                        class="block text-sm font-medium
                               text-slate-700 mb-1"
                    >
                        Empresa *
                    </label>

                    <select
                        id="empresa_id"
                        name="empresa_id"
                        required
                        class="w-full rounded-lg border border-slate-300
                               px-3 py-2.5
                               text-sm text-slate-700
                               focus:border-blue-500
                               focus:ring-blue-500"
                    >

                        <option value="">
                            Selecciona una empresa
                        </option>

                        @foreach($empresas as $empresa)

                            <option
                                value="{{ $empresa->id }}"
                                {{ old('empresa_id', $cliente->empresa_id) == $empresa->id ? 'selected' : '' }}
                            >
                                {{ $empresa->nombre }}
                            </option>

                        @endforeach

                    </select>

                    @error('empresa_id')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Nombre --}}
                <div>

                    <label
                        for="nombre"
                        class="block text-sm font-medium
                               text-slate-700 mb-1"
                    >
                        Nombre completo *
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="{{ old('nombre', $cliente->nombre) }}"
                        required
                        maxlength="255"
                        class="w-full rounded-lg border border-slate-300
                               px-3 py-2.5
                               text-sm
                               focus:border-blue-500
                               focus:ring-blue-500"
                    >

                    @error('nombre')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Puesto --}}
                <div>

                    <label
                        for="puesto"
                        class="block text-sm font-medium
                               text-slate-700 mb-1"
                    >
                        Puesto
                    </label>

                    <input
                        type="text"
                        id="puesto"
                        name="puesto"
                        value="{{ old('puesto', $cliente->puesto) }}"
                        maxlength="255"
                        placeholder="Ej. Director de TI"
                        class="w-full rounded-lg border border-slate-300
                               px-3 py-2.5
                               text-sm
                               focus:border-blue-500
                               focus:ring-blue-500"
                    >

                    @error('puesto')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Teléfono --}}
                <div>

                    <label
                        for="telefono"
                        class="block text-sm font-medium
                               text-slate-700 mb-1"
                    >
                        Teléfono
                    </label>

                    <input
                        type="text"
                        id="telefono"
                        name="telefono"
                        value="{{ old('telefono', $cliente->telefono) }}"
                        maxlength="30"
                        placeholder="Ej. 55 1234 5678"
                        class="w-full rounded-lg border border-slate-300
                               px-3 py-2.5
                               text-sm
                               focus:border-blue-500
                               focus:ring-blue-500"
                    >

                    @error('telefono')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Correo --}}
                <div>

                    <label
                        for="correo"
                        class="block text-sm font-medium
                               text-slate-700 mb-1"
                    >
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        value="{{ old('correo', $cliente->correo) }}"
                        maxlength="255"
                        placeholder="Ej. contacto@empresa.com"
                        class="w-full rounded-lg border border-slate-300
                               px-3 py-2.5
                               text-sm
                               focus:border-blue-500
                               focus:ring-blue-500"
                    >

                    @error('correo')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- Contacto principal --}}
                <div class="md:col-span-2">

                    <div class="flex items-start gap-3">

                        <input
                            type="checkbox"
                            id="principal"
                            name="principal"
                            value="1"
                            {{ old('principal', $cliente->principal) ? 'checked' : '' }}
                            class="mt-1 h-4 w-4 rounded
                                   border-slate-300
                                   text-blue-600
                                   focus:ring-blue-500"
                        >

                        <div>

                            <label
                                for="principal"
                                class="text-sm font-medium text-slate-700"
                            >
                                Contacto principal
                            </label>

                            <p class="text-xs text-slate-500 mt-1">
                                Marca esta opción si este contacto es el principal
                                de la empresa.
                            </p>

                        </div>

                    </div>

                    @error('principal')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

        </div>


        {{-- Botones --}}
        <div class="flex items-center justify-end gap-3
                    px-6 py-4
                    bg-slate-50
                    border-t border-slate-200">

            <a
                href="{{ route('clientes.show', $cliente) }}"
                class="px-4 py-2
                       border border-slate-300
                       bg-white
                       text-slate-700
                       text-sm font-medium
                       rounded-lg
                       hover:bg-slate-50"
            >
                Cancelar
            </a>

            <button
                type="submit"
                class="px-5 py-2
                       bg-blue-600 hover:bg-blue-700
                       text-white
                       text-sm font-semibold
                       rounded-lg
                       transition"
            >
                Guardar cambios
            </button>

        </div>

    </form>

</div>

@endsection