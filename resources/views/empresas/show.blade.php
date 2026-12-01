@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Encabezado --}}
    <div class="flex items-center justify-between">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Detalle de empresa
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Consulta la información registrada de la empresa.
            </p>
        </div>

        <a
            href="{{ route('empresas.index') }}"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-300
                   bg-white px-4 py-2 text-sm font-medium text-slate-700
                   hover:bg-slate-50 transition"
        >
            ← Volver
        </a>

    </div>


    {{-- Información principal --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- Cabecera --}}
        <div class="border-b border-slate-200 px-6 py-5">

            <div class="flex items-start justify-between gap-4">

                <div>

                    <h2 class="text-xl font-bold text-slate-900">
                        {{ $empresa->nombre }}
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        {{ $empresa->giro }}
                    </p>

                </div>

                {{-- Estado --}}
                @if($empresa->estatus)

                    <span class="inline-flex items-center rounded-full
                                 bg-green-100 px-3 py-1 text-xs font-semibold
                                 text-green-700">

                        Activa

                    </span>

                @else

                    <span class="inline-flex items-center rounded-full
                                 bg-red-100 px-3 py-1 text-xs font-semibold
                                 text-red-700">

                        Inactiva

                    </span>

                @endif

            </div>

        </div>


        {{-- Datos --}}
        <div class="px-6 py-6">

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


                {{-- Nombre --}}
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Nombre de la empresa
                    </p>

                    <p class="mt-1 text-sm text-slate-800">
                        {{ $empresa->nombre }}
                    </p>
                </div>


                {{-- Giro --}}
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Giro
                    </p>

                    <p class="mt-1 text-sm text-slate-800">
                        {{ $empresa->giro }}
                    </p>
                </div>


                {{-- Dirección --}}
                <div class="md:col-span-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Dirección
                    </p>

                    <p class="mt-1 text-sm text-slate-800">
                        {{ $empresa->direccion }}
                    </p>
                </div>


                {{-- Teléfono --}}
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Teléfono
                    </p>

                    <p class="mt-1 text-sm text-slate-800">
                        {{ $empresa->telefono ?: 'No registrado' }}
                    </p>
                </div>


                {{-- Correo --}}
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Correo electrónico
                    </p>

                    <p class="mt-1 text-sm text-slate-800">
                        {{ $empresa->correo ?: 'No registrado' }}
                    </p>
                </div>


                {{-- Ciudad --}}
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Ciudad
                    </p>

                    <p class="mt-1 text-sm text-slate-800">
                        {{ $empresa->ciudad ?: 'No registrada' }}
                    </p>
                </div>


                {{-- Estado --}}
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Estado
                    </p>

                    <p class="mt-1 text-sm text-slate-800">
                        {{ $empresa->estado ?: 'No registrado' }}
                    </p>
                </div>


                {{-- País --}}
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        País
                    </p>

                    <p class="mt-1 text-sm text-slate-800">
                        {{ $empresa->pais ?: 'No registrado' }}
                    </p>
                </div>

            </div>

        </div>


        {{-- Observaciones --}}
        <div class="border-t border-slate-200 px-6 py-6">

            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                Observaciones
            </p>

            <div class="mt-2 rounded-lg bg-slate-50 p-4">

                <p class="text-sm leading-6 text-slate-700">

                    {{ $empresa->observaciones ?: 'No hay observaciones registradas.' }}

                </p>

            </div>

        </div>


        {{-- Información del sistema --}}
        <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">

            <div class="grid grid-cols-1 gap-4 text-xs text-slate-500 md:grid-cols-2">

                <div>
                    <span class="font-semibold">
                        Registrada:
                    </span>

                    {{ $empresa->created_at?->format('d/m/Y H:i') }}
                </div>

                <div class="md:text-right">

                    <span class="font-semibold">
                        Última actualización:
                    </span>

                    {{ $empresa->updated_at?->format('d/m/Y H:i') }}

                </div>

            </div>

        </div>

    </div>


    {{-- Acciones --}}
    <div class="flex items-center justify-end gap-3">

        <a
            href="{{ route('empresas.index') }}"
            class="rounded-lg border border-slate-300 bg-white
                   px-4 py-2 text-sm font-medium text-slate-700
                   hover:bg-slate-50 transition"
        >
            Volver
        </a>

        <a
            href="{{ route('empresas.edit', $empresa) }}"
            class="rounded-lg bg-blue-600 px-4 py-2 text-sm
                   font-semibold text-white hover:bg-blue-700 transition"
        >
            Editar empresa
        </a>

    </div>

</div>

@endsection