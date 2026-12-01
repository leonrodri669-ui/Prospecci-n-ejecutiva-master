@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Detalle del cliente
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Consulta la información registrada del contacto.
            </p>
        </div>

        <a
            href="{{ route('clientes.index') }}"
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


    {{-- Tarjeta principal --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Encabezado --}}
        <div class="px-6 py-5 border-b border-slate-200
                    flex items-center justify-between">

            <div>

                <h2 class="text-lg font-bold text-slate-900">
                    {{ $cliente->nombre }}
                </h2>

                @if($cliente->puesto)

                    <p class="text-sm text-slate-500 mt-1">
                        {{ $cliente->puesto }}
                    </p>

                @endif

            </div>


            {{-- Indicador de contacto principal --}}
            @if($cliente->principal)

                <span class="inline-flex items-center
                             px-3 py-1 rounded-full
                             text-xs font-semibold
                             bg-green-100 text-green-700">
                    Contacto principal
                </span>

            @else

                <span class="inline-flex items-center
                             px-3 py-1 rounded-full
                             text-xs font-medium
                             bg-slate-100 text-slate-600">
                    Contacto secundario
                </span>

            @endif

        </div>


        {{-- Información --}}
        <div class="p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-7">


                {{-- Nombre --}}
                <div>

                    <p class="text-xs font-medium uppercase
                              tracking-wide text-slate-400">
                        Nombre del cliente
                    </p>

                    <p class="mt-1 text-sm text-slate-800">
                        {{ $cliente->nombre }}
                    </p>

                </div>


                {{-- Empresa --}}
                <div>

                    <p class="text-xs font-medium uppercase
                              tracking-wide text-slate-400">
                        Empresa
                    </p>

                    @if($cliente->empresa)

                        <p class="mt-1 text-sm text-slate-800">
                            {{ $cliente->empresa->nombre }}
                        </p>

                    @else

                        <p class="mt-1 text-sm text-slate-400">
                            Sin empresa asignada
                        </p>

                    @endif

                </div>


                {{-- Puesto --}}
                <div>

                    <p class="text-xs font-medium uppercase
                              tracking-wide text-slate-400">
                        Puesto
                    </p>

                    <p class="mt-1 text-sm text-slate-800">
                        {{ $cliente->puesto ?: '—' }}
                    </p>

                </div>


                {{-- Teléfono --}}
                <div>

                    <p class="text-xs font-medium uppercase
                              tracking-wide text-slate-400">
                        Teléfono
                    </p>

                    <p class="mt-1 text-sm text-slate-800">
                        {{ $cliente->telefono ?: '—' }}
                    </p>

                </div>


                {{-- Correo --}}
                <div>

                    <p class="text-xs font-medium uppercase
                              tracking-wide text-slate-400">
                        Correo electrónico
                    </p>

                    @if($cliente->correo)

                        <a
                            href="mailto:{{ $cliente->correo }}"
                            class="mt-1 inline-block text-sm
                                   text-blue-600 hover:text-blue-700"
                        >
                            {{ $cliente->correo }}
                        </a>

                    @else

                        <p class="mt-1 text-sm text-slate-400">
                            —
                        </p>

                    @endif

                </div>


                {{-- Tipo de contacto --}}
                <div>

                    <p class="text-xs font-medium uppercase
                              tracking-wide text-slate-400">
                        Tipo de contacto
                    </p>

                    <p class="mt-1 text-sm text-slate-800">

                        @if($cliente->principal)
                            Contacto principal
                        @else
                            Contacto secundario
                        @endif

                    </p>

                </div>

            </div>

        </div>


        {{-- Información de registro --}}
        <div class="px-6 py-4
                    border-t border-slate-200
                    bg-slate-50">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>

                    <p class="text-xs text-slate-400">
                        Registrado
                    </p>

                    <p class="text-xs text-slate-600 mt-1">
                        {{ $cliente->created_at?->format('d/m/Y H:i') ?? '—' }}
                    </p>

                </div>


                <div>

                    <p class="text-xs text-slate-400">
                        Última actualización
                    </p>

                    <p class="text-xs text-slate-600 mt-1">
                        {{ $cliente->updated_at?->format('d/m/Y H:i') ?? '—' }}
                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- Acciones --}}
    <div class="flex items-center justify-end gap-3 mt-5">

        <a
            href="{{ route('clientes.index') }}"
            class="px-4 py-2
                   border border-slate-300
                   bg-white
                   text-slate-700
                   text-sm font-medium
                   rounded-lg
                   hover:bg-slate-50"
        >
            Volver
        </a>

        <a
            href="{{ route('clientes.edit', $cliente) }}"
            class="px-5 py-2
                   bg-blue-600 hover:bg-blue-700
                   text-white
                   text-sm font-semibold
                   rounded-lg
                   transition"
        >
            Editar cliente
        </a>

    </div>

</div>

@endsection