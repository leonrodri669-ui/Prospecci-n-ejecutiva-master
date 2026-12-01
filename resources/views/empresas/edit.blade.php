@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Encabezado --}}
    <div class="flex items-center justify-between">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Editar empresa
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Actualiza la información registrada de la empresa.
            </p>
        </div>

        <a
            href="{{ route('empresas.show', $empresa) }}"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-300
                   bg-white px-4 py-2 text-sm font-medium text-slate-700
                   hover:bg-slate-50 transition"
        >
            ← Volver
        </a>

    </div>


    {{-- Formulario --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- Encabezado del formulario --}}
        <div class="border-b border-slate-200 px-6 py-5">

            <h2 class="text-lg font-semibold text-slate-900">
                Información de la empresa
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Modifica los datos necesarios y guarda los cambios.
            </p>

        </div>


        <form
            action="{{ route('empresas.update', $empresa) }}"
            method="POST"
        >

            @csrf
            @method('PUT')


            <div class="px-6 py-6">

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


                    {{-- Nombre --}}
                    <div>

                        <label
                            for="nombre"
                            class="block text-sm font-medium text-slate-700"
                        >
                            Nombre de la empresa
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre', $empresa->nombre) }}"
                            required
                            class="mt-2 block w-full rounded-lg border border-slate-300
                                   px-4 py-2.5 text-sm text-slate-900
                                   focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('nombre')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Giro --}}
                    <div>

                        <label
                            for="giro"
                            class="block text-sm font-medium text-slate-700"
                        >
                            Giro
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="giro"
                            name="giro"
                            value="{{ old('giro', $empresa->giro) }}"
                            required
                            class="mt-2 block w-full rounded-lg border border-slate-300
                                   px-4 py-2.5 text-sm text-slate-900
                                   focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('giro')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Dirección --}}
                    <div class="md:col-span-2">

                        <label
                            for="direccion"
                            class="block text-sm font-medium text-slate-700"
                        >
                            Dirección
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="direccion"
                            name="direccion"
                            value="{{ old('direccion', $empresa->direccion) }}"
                            required
                            class="mt-2 block w-full rounded-lg border border-slate-300
                                   px-4 py-2.5 text-sm text-slate-900
                                   focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('direccion')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Teléfono --}}
                    <div>

                        <label
                            for="telefono"
                            class="block text-sm font-medium text-slate-700"
                        >
                            Teléfono
                        </label>

                        <input
                            type="text"
                            id="telefono"
                            name="telefono"
                            value="{{ old('telefono', $empresa->telefono) }}"
                            class="mt-2 block w-full rounded-lg border border-slate-300
                                   px-4 py-2.5 text-sm text-slate-900
                                   focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('telefono')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Correo --}}
                    <div>

                        <label
                            for="correo"
                            class="block text-sm font-medium text-slate-700"
                        >
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            id="correo"
                            name="correo"
                            value="{{ old('correo', $empresa->correo) }}"
                            class="mt-2 block w-full rounded-lg border border-slate-300
                                   px-4 py-2.5 text-sm text-slate-900
                                   focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('correo')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Ciudad --}}
                    <div>

                        <label
                            for="ciudad"
                            class="block text-sm font-medium text-slate-700"
                        >
                            Ciudad
                        </label>

                        <input
                            type="text"
                            id="ciudad"
                            name="ciudad"
                            value="{{ old('ciudad', $empresa->ciudad) }}"
                            class="mt-2 block w-full rounded-lg border border-slate-300
                                   px-4 py-2.5 text-sm text-slate-900
                                   focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('ciudad')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Estado --}}
                    <div>

                        <label
                            for="estado"
                            class="block text-sm font-medium text-slate-700"
                        >
                            Estado
                        </label>

                        <input
                            type="text"
                            id="estado"
                            name="estado"
                            value="{{ old('estado', $empresa->estado) }}"
                            class="mt-2 block w-full rounded-lg border border-slate-300
                                   px-4 py-2.5 text-sm text-slate-900
                                   focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('estado')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- País --}}
                    <div>

                        <label
                            for="pais"
                            class="block text-sm font-medium text-slate-700"
                        >
                            País
                        </label>

                        <input
                            type="text"
                            id="pais"
                            name="pais"
                            value="{{ old('pais', $empresa->pais) }}"
                            class="mt-2 block w-full rounded-lg border border-slate-300
                                   px-4 py-2.5 text-sm text-slate-900
                                   focus:border-blue-500 focus:ring-blue-500"
                        >

                        @error('pais')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Observaciones --}}
                    <div class="md:col-span-2">

                        <label
                            for="observaciones"
                            class="block text-sm font-medium text-slate-700"
                        >
                            Observaciones
                        </label>

                        <textarea
                            id="observaciones"
                            name="observaciones"
                            rows="4"
                            class="mt-2 block w-full rounded-lg border border-slate-300
                                   px-4 py-3 text-sm text-slate-900
                                   focus:border-blue-500 focus:ring-blue-500"
                        >{{ old('observaciones', $empresa->observaciones) }}</textarea>

                        @error('observaciones')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Estatus --}}
                    <div class="md:col-span-2">

                        <label class="inline-flex items-center gap-3">

                            <input
                                type="checkbox"
                                name="estatus"
                                value="1"
                                {{ old('estatus', $empresa->estatus) ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-slate-300
                                       text-blue-600 focus:ring-blue-500"
                            >

                            <span class="text-sm font-medium text-slate-700">
                                Empresa activa
                            </span>

                        </label>

                        <p class="mt-1 text-xs text-slate-500">
                            Las empresas inactivas no se considerarán disponibles
                            para las operaciones normales del sistema.
                        </p>

                        @error('estatus')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>

            </div>


            {{-- Acciones --}}
            <div class="flex items-center justify-end gap-3 border-t border-slate-200
                        bg-slate-50 px-6 py-4">

                <a
                    href="{{ route('empresas.show', $empresa) }}"
                    class="rounded-lg border border-slate-300 bg-white
                           px-5 py-2.5 text-sm font-medium text-slate-700
                           hover:bg-slate-50 transition"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm
                           font-semibold text-white
                           hover:bg-blue-700 transition"
                >
                    Guardar cambios
                </button>

            </div>

        </form>

    </div>

</div>

@endsection