@extends('layouts.app')

@section('content')

<div class="py-8">

    <div class="max-w-7xl mx-auto px-6">

        {{-- Encabezado --}}
        <div class="flex items-center justify-between mb-6">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Nuevo proyecto
                </h1>

                <p class="text-sm text-gray-600 mt-1">
                    Registra un nuevo proyecto en el sistema.
                </p>
            </div>

            <a
                href="{{ route('proyectos.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-lg
                       text-sm text-gray-700 hover:bg-gray-50"
            >
                ← Volver
            </a>

        </div>


        {{-- Errores --}}
        @if ($errors->any())

            <div class="mb-6 rounded-lg border border-red-200
                        bg-red-50 px-4 py-3">

                <p class="font-semibold text-red-700 mb-2">
                    Hay errores en el formulario:
                </p>

                <ul class="list-disc list-inside text-sm text-red-600">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Formulario --}}
        <form
            method="POST"
            action="{{ route('proyectos.store') }}"
        >

            @csrf


            <div class="bg-white rounded-xl border border-gray-200
                        shadow-sm overflow-hidden">


                {{-- Información principal --}}
                <div class="px-6 py-5 border-b border-gray-200">

                    <h2 class="text-lg font-semibold text-gray-900">
                        Información del proyecto
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Completa la información principal del proyecto.
                    </p>

                </div>


                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                        {{-- Empresa --}}
                        <div>

                            <label
                                for="empresa_id"
                                class="block text-sm font-medium
                                       text-gray-700 mb-2"
                            >
                                Empresa *
                            </label>

                            <select
                                name="empresa_id"
                                id="empresa_id"
                                required
                                class="w-full rounded-lg border-gray-300
                                       focus:border-blue-500
                                       focus:ring-blue-500"
                            >

                                <option value="">
                                    Selecciona una empresa
                                </option>

                                @foreach($empresas as $empresa)

                                    <option
                                        value="{{ $empresa->id }}"
                                        {{ old('empresa_id') == $empresa->id ? 'selected' : '' }}
                                    >
                                        {{ $empresa->nombre }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- Tipo de proyecto --}}
                        <div>

                            <label
                                for="tipo_proyecto_id"
                                class="block text-sm font-medium
                                       text-gray-700 mb-2"
                            >
                                Tipo de proyecto *
                            </label>

                            <select
                                name="tipo_proyecto_id"
                                id="tipo_proyecto_id"
                                required
                                class="w-full rounded-lg border-gray-300
                                       focus:border-blue-500
                                       focus:ring-blue-500"
                            >

                                <option value="">
                                    Selecciona un tipo
                                </option>

                                @foreach($tiposProyecto as $tipo)

                                    <option
                                        value="{{ $tipo->id }}"
                                        {{ old('tipo_proyecto_id') == $tipo->id ? 'selected' : '' }}
                                    >
                                        {{ $tipo->nombre }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- Nombre --}}
                        <div class="md:col-span-2">

                            <label
                                for="nombre"
                                class="block text-sm font-medium
                                       text-gray-700 mb-2"
                            >
                                Nombre del proyecto *
                            </label>

                            <input
                                type="text"
                                name="nombre"
                                id="nombre"
                                value="{{ old('nombre') }}"
                                required
                                maxlength="255"
                                placeholder="Ej. Auditoría de seguridad PCI DSS"
                                class="w-full rounded-lg border-gray-300
                                       focus:border-blue-500
                                       focus:ring-blue-500"
                            >

                        </div>


                        {{-- Descripción --}}
                        <div class="md:col-span-2">

                            <label
                                for="descripcion"
                                class="block text-sm font-medium
                                       text-gray-700 mb-2"
                            >
                                Descripción
                            </label>

                            <textarea
                                name="descripcion"
                                id="descripcion"
                                rows="4"
                                placeholder="Describe brevemente el objetivo del proyecto..."
                                class="w-full rounded-lg border-gray-300
                                       focus:border-blue-500
                                       focus:ring-blue-500"
                            >{{ old('descripcion') }}</textarea>

                        </div>


                        {{-- Complejidad --}}
                        <div>

                            <label
                                for="complejidad"
                                class="block text-sm font-medium
                                       text-gray-700 mb-2"
                            >
                                Complejidad *
                            </label>

                            <select
                                name="complejidad"
                                id="complejidad"
                                required
                                class="w-full rounded-lg border-gray-300
                                       focus:border-blue-500
                                       focus:ring-blue-500"
                            >

                                <option value="">
                                    Selecciona una complejidad
                                </option>

                                <option
                                    value="baja"
                                    {{ old('complejidad') == 'baja' ? 'selected' : '' }}
                                >
                                    Baja
                                </option>

                                <option
                                    value="media"
                                    {{ old('complejidad') == 'media' ? 'selected' : '' }}
                                >
                                    Media
                                </option>

                                <option
                                    value="alta"
                                    {{ old('complejidad') == 'alta' ? 'selected' : '' }}
                                >
                                    Alta
                                </option>

                            </select>

                        </div>


                        {{-- Estado --}}
                        <div>

                            <label
                                for="estado"
                                class="block text-sm font-medium
                                       text-gray-700 mb-2"
                            >
                                Estado *
                            </label>

                            <select
                                name="estado"
                                id="estado"
                                required
                                class="w-full rounded-lg border-gray-300
                                       focus:border-blue-500
                                       focus:ring-blue-500"
                            >

                                <option
                                    value="planeacion"
                                    {{ old('estado', 'planeacion') == 'planeacion' ? 'selected' : '' }}
                                >
                                    Planeación
                                </option>

                                <option
                                    value="ejecucion"
                                    {{ old('estado') == 'ejecucion' ? 'selected' : '' }}
                                >
                                    En ejecución
                                </option>

                                <option
                                    value="finalizado"
                                    {{ old('estado') == 'finalizado' ? 'selected' : '' }}
                                >
                                    Finalizado
                                </option>

                                <option
                                    value="suspendido"
                                    {{ old('estado') == 'suspendido' ? 'selected' : '' }}
                                >
                                    Suspendido
                                </option>

                            </select>

                        </div>


                        {{-- Consultor Front --}}
                        <div>

                            <label
                                for="consultor_front_id"
                                class="block text-sm font-medium
                                       text-gray-700 mb-2"
                            >
                                Consultor Front
                            </label>

                            <select
                                name="consultor_front_id"
                                id="consultor_front_id"
                                class="w-full rounded-lg border-gray-300
                                       focus:border-blue-500
                                       focus:ring-blue-500"
                            >

                                <option value="">
                                    Selecciona un consultor
                                </option>

                                @foreach($consultores as $consultor)

                                    <option
                                        value="{{ $consultor->id }}"
                                        {{ old('consultor_front_id') == $consultor->id ? 'selected' : '' }}
                                    >
                                        {{ $consultor->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>
                        {{-- Equipo técnico Back: se permiten varios consultores --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Equipo técnico Back
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 rounded-lg border border-gray-200 p-4">
                                @forelse($consultores as $consultor)
                                    <label class="flex items-center gap-3 rounded-lg bg-gray-50 px-3 py-2">
                                        <input
                                            type="checkbox"
                                            name="consultores_back[]"
                                            value="{{ $consultor->id }}"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                            {{ in_array($consultor->id, old('consultores_back', [])) ? 'checked' : '' }}
                                        >
                                        <span class="text-sm text-gray-700">{{ $consultor->name }}</span>
                                    </label>
                                @empty
                                    <p class="text-sm text-gray-500">No hay consultores disponibles.</p>
                                @endforelse
                            </div>
                            <p class="mt-2 text-xs text-gray-500">
                                Selecciona uno o varios consultores que podrán recibir asignaciones técnicas en este proyecto.
                            </p>
                        </div>


                        {{-- Fecha inicio --}}
                        <div>

                            <label
                                for="fecha_inicio"
                                class="block text-sm font-medium
                                       text-gray-700 mb-2"
                            >
                                Fecha de inicio
                            </label>

                            <input
                                type="date"
                                name="fecha_inicio"
                                id="fecha_inicio"
                                value="{{ old('fecha_inicio') }}"
                                class="w-full rounded-lg border-gray-300
                                       focus:border-blue-500
                                       focus:ring-blue-500"
                            >

                        </div>


                        {{-- Fecha fin --}}
                        <div>

                            <label
                                for="fecha_fin"
                                class="block text-sm font-medium
                                       text-gray-700 mb-2"
                            >
                                Fecha de finalización
                            </label>

                            <input
                                type="date"
                                name="fecha_fin"
                                id="fecha_fin"
                                value="{{ old('fecha_fin') }}"
                                class="w-full rounded-lg border-gray-300
                                       focus:border-blue-500
                                       focus:ring-blue-500"
                            >

                        </div>

                    </div>

                </div>


                {{-- Botones --}}
                <div class="px-6 py-4 bg-gray-50 border-t
                            border-gray-200 flex justify-end gap-3">

                    <a
                        href="{{ route('proyectos.index') }}"
                        class="px-4 py-2 border border-gray-300
                               rounded-lg text-sm text-gray-700
                               hover:bg-white"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2 bg-blue-600 text-white
                               text-sm font-semibold rounded-lg
                               hover:bg-blue-700"
                    >
                        Guardar proyecto
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection