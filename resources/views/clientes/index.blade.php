@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Clientes
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Consulta y administra los contactos de las empresas registradas.
            </p>
        </div>

        <a
            href="{{ route('clientes.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2
                   bg-blue-600 hover:bg-blue-700
                   text-white text-sm font-semibold
                   rounded-lg transition"
        >
            <span>＋</span>
            Nuevo cliente
        </a>

    </div>


    {{-- Mensaje de éxito --}}
    @if(session('success'))

        <div class="mb-5 rounded-lg border border-green-200
                    bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- Errores de validación --}}
    @if($errors->any())

        <div class="mb-5 rounded-lg border border-red-200
                    bg-red-50 px-4 py-3 text-sm text-red-700">

            <p class="font-semibold mb-1">
                Se encontraron los siguientes errores:
            </p>

            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    {{-- Tabla --}}
    <div class="bg-white rounded-xl border border-slate-200
                shadow-sm overflow-hidden">

        {{-- Encabezado de tarjeta --}}
        <div class="px-6 py-4 border-b border-slate-200">

            <h2 class="text-base font-semibold text-slate-900">
                Clientes registrados
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Listado de clientes disponibles en el sistema.
            </p>

        </div>


        @if($clientes->count())

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-slate-50 border-b border-slate-200">

                        <tr>

                            <th class="px-6 py-3 text-left
                                       text-xs font-semibold text-slate-500 uppercase">
                                Cliente
                            </th>

                            <th class="px-6 py-3 text-left
                                       text-xs font-semibold text-slate-500 uppercase">
                                Empresa
                            </th>

                            <th class="px-6 py-3 text-left
                                       text-xs font-semibold text-slate-500 uppercase">
                                Puesto
                            </th>

                            <th class="px-6 py-3 text-left
                                       text-xs font-semibold text-slate-500 uppercase">
                                Contacto
                            </th>

                            <th class="px-6 py-3 text-left
                                       text-xs font-semibold text-slate-500 uppercase">
                                Principal
                            </th>

                            <th class="px-6 py-3 text-center
                                       text-xs font-semibold text-slate-500 uppercase">
                                Acciones
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-200">

                        @foreach($clientes as $cliente)

                            <tr class="hover:bg-slate-50 transition">

                                {{-- Cliente --}}
                                <td class="px-6 py-4">

                                    <div class="font-semibold text-slate-900">
                                        {{ $cliente->nombre }}
                                    </div>

                                    @if($cliente->correo)
                                        <div class="text-xs text-slate-500 mt-1">
                                            {{ $cliente->correo }}
                                        </div>
                                    @endif

                                </td>


                                {{-- Empresa --}}
                                <td class="px-6 py-4">

                                    @if($cliente->empresa)

                                        <div class="text-slate-700">
                                            {{ $cliente->empresa->nombre }}
                                        </div>

                                    @else

                                        <span class="text-slate-400">
                                            Sin empresa
                                        </span>

                                    @endif

                                </td>


                                {{-- Puesto --}}
                                <td class="px-6 py-4 text-slate-600">

                                    {{ $cliente->puesto ?: '—' }}

                                </td>


                                {{-- Contacto --}}
                                <td class="px-6 py-4">

                                    @if($cliente->telefono)
                                        <div class="text-slate-700">
                                            {{ $cliente->telefono }}
                                        </div>
                                    @endif

                                    @if($cliente->correo)
                                        <div class="text-xs text-slate-500">
                                            {{ $cliente->correo }}
                                        </div>
                                    @endif

                                    @if(!$cliente->telefono && !$cliente->correo)
                                        <span class="text-slate-400">
                                            —
                                        </span>
                                    @endif

                                </td>


                                {{-- Principal --}}
                                <td class="px-6 py-4">

                                    @if($cliente->principal)

                                        <span class="inline-flex items-center
                                                     px-2.5 py-1 rounded-full
                                                     text-xs font-medium
                                                     bg-green-100 text-green-700">
                                            Principal
                                        </span>

                                    @else

                                        <span class="text-slate-400">
                                            —
                                        </span>

                                    @endif

                                </td>


                                {{-- Acciones --}}
                                <td class="px-6 py-4">

                                    <div class="flex items-center justify-center gap-2">

                                        <a
                                            href="{{ route('clientes.show', $cliente) }}"
                                            class="px-3 py-1.5
                                                   border border-slate-300
                                                   rounded-lg
                                                   text-sm text-slate-700
                                                   hover:bg-slate-50"
                                        >
                                            Ver
                                        </a>

                                        <a
                                            href="{{ route('clientes.edit', $cliente) }}"
                                            class="px-3 py-1.5
                                                   border border-slate-300
                                                   rounded-lg
                                                   text-sm text-slate-700
                                                   hover:bg-slate-50"
                                        >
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
            @if($clientes->hasPages())

                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $clientes->links() }}
                </div>

            @endif


        @else

            {{-- Estado vacío --}}
            <div class="px-6 py-12 text-center">

                <div class="text-slate-400 text-4xl mb-3">
                    —
                </div>

                <h3 class="text-base font-semibold text-slate-800">
                    No hay clientes registrados
                </h3>

                <p class="text-sm text-slate-500 mt-1 mb-5">
                    Comienza registrando el primer cliente del sistema.
                </p>

                <a
                    href="{{ route('clientes.create') }}"
                    class="inline-flex items-center gap-2
                           px-4 py-2
                           bg-blue-600 hover:bg-blue-700
                           text-white text-sm font-semibold
                           rounded-lg"
                >
                    ＋ Nuevo cliente
                </a>

            </div>

        @endif

    </div>

</div>

@endsection