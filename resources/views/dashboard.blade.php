@extends('layouts.app')

@section('content')

<x-dashboard.section-title title="Dashboard"/>

<p class="text-slate-500 mb-8">
    Bienvenido nuevamente,
    <strong>{{ Auth::user()->name }}</strong>.
    Aquí tienes un resumen general del sistema.
</p>


{{-- ================================================== --}}
{{-- INDICADORES GENERALES --}}
{{-- ================================================== --}}

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

    <x-dashboard.stat-card
        title="Empresas"
        value="{{ $empresas }}"
        color="blue">

        <x-slot:icon>
            <x-icons.building class="w-8 h-8"/>
        </x-slot:icon>

    </x-dashboard.stat-card>


    <x-dashboard.stat-card
        title="Clientes"
        value="{{ $clientes }}"
        color="green">

        <x-slot:icon>
            <x-icons.users class="w-8 h-8"/>
        </x-slot:icon>

    </x-dashboard.stat-card>


    <x-dashboard.stat-card
        title="Proyectos"
        value="{{ $proyectos }}"
        color="orange">

        <x-slot:icon>
            <x-icons.folder class="w-8 h-8"/>
        </x-slot:icon>

    </x-dashboard.stat-card>


    <x-dashboard.stat-card
        title="Actividades"
        value="{{ $actividades }}"
        color="red">

        <x-slot:icon>
            <x-icons.clipboard class="w-8 h-8"/>
        </x-slot:icon>

    </x-dashboard.stat-card>

</div>

<p class="text-xs text-slate-500 mt-3">
    El total incluye actividades manuales y ciclos automáticos.
    Cada ciclo se contabiliza una sola vez, independientemente
    de que tenga tres fases.
</p>


{{-- ================================================== --}}
{{-- ESTADOS DE PROYECTOS Y EVALUACIONES --}}
{{-- ================================================== --}}

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-8">


    {{-- ESTADO DE PROYECTOS --}}

    <x-ui.card>

        <h3 class="text-xl font-bold mb-6">
            Estado de proyectos
        </h3>

        <div class="space-y-3">

            <x-dashboard.activity-card
                title="Planeación"
                value="{{ $proyectosPlaneacion }}"
                color="blue"/>

            <x-dashboard.activity-card
                title="En ejecución"
                value="{{ $proyectosEjecucion }}"
                color="green"/>

            <x-dashboard.activity-card
                title="Finalizados"
                value="{{ $proyectosFinalizados }}"
                color="gray"/>

            <x-dashboard.activity-card
                title="Suspendidos"
                value="{{ $proyectosSuspendidos }}"
                color="red"/>

        </div>

    </x-ui.card>


    {{-- ESTADO DE EVALUACIONES --}}

    <x-ui.card>

        <div class="flex justify-between items-center gap-3 mb-6">

            <h3 class="text-xl font-bold">
                Estado de evaluaciones
            </h3>

            <span class="text-xs text-slate-500">
                {{ $totalCiclos }} ciclos
            </span>

        </div>

        <div class="space-y-3">

            <x-dashboard.activity-card
                title="Planeación"
                value="{{ $ciclosPlaneacion }}"
                color="blue"/>

            <x-dashboard.activity-card
                title="En ejecución"
                value="{{ $ciclosEjecucion }}"
                color="green"/>

            <x-dashboard.activity-card
                title="Finalizados"
                value="{{ $ciclosFinalizados }}"
                color="gray"/>

            <x-dashboard.activity-card
                title="Suspendidos"
                value="{{ $ciclosSuspendidos }}"
                color="red"/>

        </div>

        <p class="text-xs text-slate-500 mt-5">
            Cada evaluación automática se cuenta por ciclo,
            no por el número de fases que contiene.
        </p>

    </x-ui.card>

</div>


{{-- ================================================== --}}
{{-- EVALUACIONES POR TIPO --}}
{{-- ================================================== --}}

<div class="mt-8">

    <x-ui.card>

        <div class="flex justify-between items-center gap-3 mb-6">

            <h3 class="text-xl font-bold">
                Evaluaciones por tipo
            </h3>

            <span class="text-xs text-slate-500">
                Ciclos automáticos y actividades manuales
            </span>

        </div>


        <div class="space-y-3">

            @forelse ($tiposActividad as $tipo)

                <div
                    class="rounded-lg px-4 py-3 flex justify-between items-center gap-4"
                    style="
                        background: {{ $tipo->color
                            ? $tipo->color . '15'
                            : '#f1f5f9' }};
                        border-left: 4px solid {{ $tipo->color ?? '#2563eb' }};
                    "
                >

                    <div class="min-w-0">

                        <div class="font-medium text-slate-800">
                            {{ $tipo->nombre }}
                        </div>

                        <div class="text-xs text-slate-500 mt-1">

                            {{ $tipo->ciclos_automaticos_count }}
                            ciclos automáticos

                            <span class="mx-1">·</span>

                            {{ $tipo->actividades_manuales_count }}
                            actividades manuales

                        </div>

                    </div>

                    <strong class="text-xl text-slate-900">
                        {{ $tipo->total_evaluaciones_count }}
                    </strong>

                </div>

            @empty

                <p class="text-center text-slate-500 py-6">
                    No existen tipos de evaluación registrados.
                </p>

            @endforelse

        </div>

    </x-ui.card>

</div>


{{-- ================================================== --}}
{{-- ACTIVIDAD RECIENTE Y RESUMEN SEMANAL --}}
{{-- ================================================== --}}

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-8">


    {{-- ACTIVIDAD RECIENTE AGRUPADA --}}

    <x-ui.card>

        <div class="flex justify-between items-center mb-6">

            <div>
                <h3 class="text-xl font-bold text-slate-800">
                    Actividad reciente
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Últimos movimientos registrados
                </p>
            </div>

            <span class="text-slate-400">
                <x-icons.clock class="w-5 h-5"/>
            </span>

        </div>


        <div class="space-y-5">

            @forelse ($actividadesRecientes as $elemento)

                @php

                    $esCiclo = $elemento['tipo'] === 'ciclo';

                    $estadoClases = match ($elemento['estado']) {

                        'planeado', 'Pendiente' =>
                            'bg-blue-50 text-blue-700',

                        'ejecucion', 'En progreso' =>
                            'bg-emerald-50 text-emerald-700',

                        'suspendido', 'Cancelado' =>
                            'bg-red-50 text-red-700',

                        'finalizado', 'Completado' =>
                            'bg-slate-100 text-slate-700',

                        default =>
                            'bg-amber-50 text-amber-700',

                    };

                    $avance = max(
                        0,
                        min(100, (float) $elemento['avance'])
                    );

                @endphp


                <div class="flex gap-3 items-start">

                    {{-- INDICADOR --}}
                    <div class="pt-2">

                        <span
                            class="block w-2.5 h-2.5 rounded-full"
                            style="
                                background: {{ $esCiclo
                                    ? '#8b5cf6'
                                    : '#f59e0b' }};
                            "
                        ></span>

                    </div>


                    {{-- INFORMACIÓN --}}
                    <div class="flex-1 min-w-0">

                        <div class="flex justify-between items-start gap-3 flex-wrap">

                            <div class="min-w-0">

                                <h4 class="font-medium text-slate-800 break-words">
                                    {{ $elemento['titulo'] }}
                                </h4>

                                <p class="text-sm text-slate-500 mt-1">
                                    {{ $elemento['proyecto'] }}
                                </p>

                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $esCiclo
                                        ? 'Evaluación automática'
                                        : 'Actividad manual · ' . $elemento['tipo_actividad'] }}
                                </p>

                            </div>


                            <div class="flex flex-col items-end gap-2">

                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-medium {{ $estadoClases }}"
                                >
                                    {{ $elemento['estado_texto'] }}
                                </span>

                                <span class="text-xs text-slate-400 whitespace-nowrap">
                                    {{ $elemento['fecha']?->format('d/m/Y') ?? 'Sin fecha' }}
                                </span>

                            </div>

                        </div>


                        {{-- DETALLE DE CICLO --}}
                        @if ($esCiclo)

                            <div class="mt-3">

                                <div class="flex justify-between text-xs mb-2">

                                    <span class="text-slate-500">
                                        {{ $elemento['fases_completadas'] }}
                                        de
                                        {{ $elemento['total_fases'] }}
                                        fases completadas
                                    </span>

                                    <strong class="text-violet-700">
                                        {{ number_format($avance, $avance == (int) $avance ? 0 : 1) }}%
                                    </strong>

                                </div>


                                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">

                                    <div
                                        class="h-full rounded-full"
                                        style="
                                            width: {{ $avance }}%;
                                            background: #8b5cf6;
                                        "
                                    ></div>

                                </div>

                                <p class="text-xs text-slate-400 mt-2">
                                    Planeación · Ejecución · Reporteo
                                </p>

                            </div>

                        @else

                            {{-- DETALLE DE ACTIVIDAD MANUAL --}}
                            <div class="mt-3">

                                <div class="flex justify-between text-xs mb-2">

                                    <span class="text-slate-500">
                                        Avance de la actividad
                                    </span>

                                    <strong class="text-slate-700">
                                        {{ $avance }}%
                                    </strong>

                                </div>

                                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">

                                    <div
                                        class="h-full rounded-full"
                                        style="
                                            width: {{ $avance }}%;
                                            background: #2563eb;
                                        "
                                    ></div>

                                </div>

                            </div>

                        @endif

                    </div>

                </div>


            @empty

                <div class="text-center py-8 text-slate-500">

                    <p>No hay actividad reciente registrada.</p>

                </div>

            @endforelse

        </div>

    </x-ui.card>


    {{-- RESUMEN SEMANAL --}}

    <x-dashboard.project-table
        title="Resumen semanal"
        :resumen="$resumenSemanal"
    />

</div>


{{-- ================================================== --}}
{{-- ACCESOS RÁPIDOS --}}
{{-- ================================================== --}}

<div class="mt-8">

    <x-dashboard.quick-actions />

</div>

@endsection
