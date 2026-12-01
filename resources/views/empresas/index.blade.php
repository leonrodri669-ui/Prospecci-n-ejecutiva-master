@extends('layouts.app')

@section('content')

    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Empresas
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Gestión de empresas registradas en el sistema.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Encabezado --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

                <div>
                    <h1 class="text-2xl font-bold text-slate-800">
                        Empresas
                    </h1>

                    <p class="text-sm text-slate-500 mt-1">
                        Consulta y administra las empresas registradas.
                    </p>
                </div>

                <a href="{{ route('empresas.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5
                          bg-blue-600 hover:bg-blue-700
                          text-white text-sm font-semibold
                          rounded-lg shadow-sm transition">

                    <x-icons.building class="w-5 h-5" />

                    Nueva empresa
                </a>

            </div>


            {{-- Mensaje de éxito --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif


            {{-- Tabla --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="px-6 py-5 border-b border-slate-200">
                    <h2 class="text-lg font-semibold text-slate-800">
                        Empresas registradas
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Listado de empresas disponibles en el sistema.
                    </p>
                </div>


                @if ($empresas->count())

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-slate-200">

                            <thead class="bg-slate-50">

                                <tr>

                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                        Empresa
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                        Giro
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                        Ubicación
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                        Contacto
                                    </th>

                                    <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                        Estado
                                    </th>

                                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                        Acciones
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="bg-white divide-y divide-slate-200">

                                @foreach ($empresas as $empresa)

                                    <tr class="hover:bg-slate-50 transition">

                                        {{-- Empresa --}}
                                        <td class="px-6 py-4">

                                            <div class="font-semibold text-slate-800">
                                                {{ $empresa->nombre }}
                                            </div>

                                            @if ($empresa->correo)
                                                <div class="text-sm text-slate-500">
                                                    {{ $empresa->correo }}
                                                </div>
                                            @endif

                                        </td>


                                        {{-- Giro --}}
                                        <td class="px-6 py-4 text-sm text-slate-600">
                                            {{ $empresa->giro }}
                                        </td>


                                        {{-- Ubicación --}}
                                        <td class="px-6 py-4">

                                            <div class="text-sm text-slate-700">
                                                {{ $empresa->ciudad }}
                                            </div>

                                            <div class="text-xs text-slate-500">
                                                {{ $empresa->estado }}, {{ $empresa->pais }}
                                            </div>

                                        </td>


                                        {{-- Contacto --}}
                                        <td class="px-6 py-4">

                                            <div class="text-sm text-slate-700">
                                                {{ $empresa->telefono }}
                                            </div>

                                            <div class="text-xs text-slate-500">
                                                {{ $empresa->correo }}
                                            </div>

                                        </td>


                                        {{-- Estado --}}
                                        <td class="px-6 py-4 text-center">

                                            @if ($empresa->estatus)

                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full
                                                             text-xs font-semibold
                                                             bg-green-100 text-green-700">
                                                    Activa
                                                </span>

                                            @else

                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full
                                                             text-xs font-semibold
                                                             bg-red-100 text-red-700">
                                                    Inactiva
                                                </span>

                                            @endif

                                        </td>


                                        {{-- Acciones --}}
                                        <td class="px-6 py-4">

                                            <div class="flex items-center justify-end gap-2">

                                                <a href="{{ route('empresas.show', $empresa) }}"
                                                   class="px-3 py-1.5 text-sm font-medium
                                                          text-slate-600 hover:text-blue-600
                                                          border border-slate-200
                                                          rounded-lg hover:bg-slate-50 transition">
                                                    Ver
                                                </a>

                                                <a href="{{ route('empresas.edit', $empresa) }}"
                                                   class="px-3 py-1.5 text-sm font-medium
                                                          text-blue-600 hover:text-blue-700
                                                          border border-blue-200
                                                          rounded-lg hover:bg-blue-50 transition">
                                                    Editar
                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>


                    {{-- Paginación --}}
                    <div class="px-6 py-4 border-t border-slate-200">
                        {{ $empresas->links() }}
                    </div>


                @else

                    {{-- Estado vacío --}}
                    <div class="px-6 py-16 text-center">

                        <div class="flex justify-center mb-4">
                            <div class="w-14 h-14 rounded-full bg-blue-50
                                        flex items-center justify-center">

                                <x-icons.building class="w-7 h-7 text-blue-600" />

                            </div>
                        </div>

                        <h3 class="text-lg font-semibold text-slate-800">
                            No hay empresas registradas
                        </h3>

                        <p class="text-sm text-slate-500 mt-2">
                            Comienza registrando la primera empresa del sistema.
                        </p>

                        <a href="{{ route('empresas.create') }}"
                           class="inline-flex items-center gap-2 mt-5
                                  px-4 py-2.5
                                  bg-blue-600 hover:bg-blue-700
                                  text-white text-sm font-semibold
                                  rounded-lg transition">

                            Nueva empresa

                        </a>

                    </div>

                @endif

            </div>

        </div>
    </div>

@endsection