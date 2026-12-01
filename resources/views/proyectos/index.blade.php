@extends('layouts.app')

@section('content')

<div class="py-8">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Encabezado --}}
        <div class="flex items-center justify-between mb-6">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Proyectos
                </h1>

                <p class="text-sm text-gray-600 mt-1">
                    Consulta y administra los proyectos registrados.
                </p>
            </div>

            <a
                href="{{ route('proyectos.create') }}"
                class="inline-flex items-center px-4 py-2 bg-blue-600
                       text-white text-sm font-semibold rounded-lg
                       hover:bg-blue-700"
            >
                + Nuevo proyecto
            </a>

        </div>


        {{-- Mensaje de éxito --}}
        @if(session('success'))

            <div class="mb-6 rounded-lg border border-green-200
                        bg-green-50 px-4 py-3 text-sm text-green-700">

                {{ session('success') }}

            </div>

        @endif


        {{-- Tabla --}}
        <div class="bg-white rounded-xl border border-gray-200
                    shadow-sm overflow-hidden">

            {{-- Cabecera --}}
            <div class="px-6 py-4 border-b border-gray-200">

                <h2 class="text-lg font-semibold text-gray-900">
                    Proyectos registrados
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Listado de proyectos disponibles en el sistema.
                </p>

            </div>


            {{-- Tabla --}}
            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50 border-b border-gray-200">

                        <tr>

                            <th class="px-6 py-3 text-left font-medium
                                       text-gray-600">
                                PROYECTO
                            </th>

                            <th class="px-6 py-3 text-left font-medium
                                       text-gray-600">
                                EMPRESA
                            </th>

                            <th class="px-6 py-3 text-left font-medium
                                       text-gray-600">
                                TIPO
                            </th>

                            <th class="px-6 py-3 text-left font-medium
                                       text-gray-600">
                                ESTADO
                            </th>

                            <th class="px-6 py-3 text-left font-medium
                                       text-gray-600">
                                INICIO
                            </th>

                            <th class="px-6 py-3 text-left font-medium
                                       text-gray-600">
                                FIN
                            </th>

                            <th class="px-6 py-3 text-left font-medium
                                       text-gray-600">
                                ACCIONES
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-200">

                        @forelse($proyectos as $proyecto)

                            <tr class="hover:bg-gray-50">

                                {{-- Proyecto --}}
                                <td class="px-6 py-4">

                                    <div class="font-semibold text-gray-900">
                                        {{ $proyecto->nombre }}
                                    </div>

                                    @if($proyecto->descripcion)

                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ Str::limit($proyecto->descripcion, 60) }}
                                        </div>

                                    @endif

                                </td>


                                {{-- Empresa --}}
                                <td class="px-6 py-4 text-gray-700">

                                    {{ $proyecto->empresa->nombre ?? 'Sin empresa' }}

                                </td>


                                {{-- Tipo --}}
                                <td class="px-6 py-4">

                                    @if($proyecto->tipoProyecto)

                                        <span class="inline-flex items-center
                                                     px-2.5 py-1 rounded-full
                                                     text-xs font-medium
                                                     bg-blue-100 text-blue-700">

                                            {{ $proyecto->tipoProyecto->nombre }}

                                        </span>

                                    @else

                                        <span class="text-gray-400">
                                            Sin tipo
                                        </span>

                                    @endif

                                </td>


                                {{-- Estado --}}
                                <td class="px-6 py-4">

                                    @if($proyecto->estado === 'planeacion')

                                        <span class="inline-flex items-center
                                                     px-2.5 py-1 rounded-full
                                                     text-xs font-medium
                                                     bg-blue-100 text-blue-700">

                                            Planeación

                                        </span>

                                    @elseif($proyecto->estado === 'ejecucion')

                                        <span class="inline-flex items-center
                                                     px-2.5 py-1 rounded-full
                                                     text-xs font-medium
                                                     bg-green-100 text-green-700">

                                            En ejecución

                                        </span>

                                    @elseif($proyecto->estado === 'finalizado')

                                        <span class="inline-flex items-center
                                                     px-2.5 py-1 rounded-full
                                                     text-xs font-medium
                                                     bg-gray-100 text-gray-700">

                                            Finalizado

                                        </span>

                                    @elseif($proyecto->estado === 'suspendido')

                                        <span class="inline-flex items-center
                                                     px-2.5 py-1 rounded-full
                                                     text-xs font-medium
                                                     bg-red-100 text-red-700">

                                            Suspendido

                                        </span>

                                    @else

                                        <span class="text-gray-400">
                                            {{ $proyecto->estado }}
                                        </span>

                                    @endif

                                </td>


                                {{-- Fecha inicio --}}
                                <td class="px-6 py-4 text-gray-700">

                                    @if($proyecto->fecha_inicio)

                                        {{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') }}

                                    @else

                                        <span class="text-gray-400">
                                            —
                                        </span>

                                    @endif

                                </td>


                                {{-- Fecha fin --}}
                                <td class="px-6 py-4 text-gray-700">

                                    @if($proyecto->fecha_fin)

                                        {{ \Carbon\Carbon::parse($proyecto->fecha_fin)->format('d/m/Y') }}

                                    @else

                                        <span class="text-gray-400">
                                            —
                                        </span>

                                    @endif

                                </td>


                                {{-- Acciones --}}
                                <td style="white-space: nowrap;">

                                    {{-- VER --}}
                                    <a href="{{ route('proyectos.show', $proyecto) }}"
                                    style="
                                            display: inline-block;
                                            padding: 7px 12px;
                                            border: 1px solid #cbd5e1;
                                            border-radius: 8px;
                                            color: #1e293b;
                                            text-decoration: none;
                                            margin-right: 4px;
                                    ">
                                        Ver
                                    </a>

                                    {{-- EDITAR --}}
                                    <a href="{{ route('proyectos.edit', $proyecto) }}"
                                    style="
                                            display: inline-block;
                                            padding: 7px 12px;
                                            border: 1px solid #cbd5e1;
                                            border-radius: 8px;
                                            color: #1e293b;
                                            text-decoration: none;
                                            margin-right: 4px;
                                    ">
                                        Editar
                                    </a>

                                    {{-- ELIMINAR --}}
                                    <form action="{{ route('proyectos.destroy', $proyecto) }}"
                                        method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('¿Estás seguro de eliminar este proyecto?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                style="
                                                    padding: 7px 12px;
                                                    border: 1px solid #fecaca;
                                                    border-radius: 8px;
                                                    background: white;
                                                    color: #dc2626;
                                                    cursor: pointer;
                                                ">
                                            Eliminar
                                        </button>
                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="7"
                                    class="px-6 py-12 text-center"
                                >

                                    <div class="text-gray-500">

                                        <p class="text-base font-medium">
                                            No hay proyectos registrados.
                                        </p>

                                        <p class="text-sm mt-1">
                                            Registra el primer proyecto
                                            utilizando el botón
                                            "Nuevo proyecto".
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Paginación --}}
            @if($proyectos->hasPages())

                <div class="px-6 py-4 border-t border-gray-200">

                    {{ $proyectos->links() }}

                </div>

            @endif

        </div>

    </div>
</div>

@endsection