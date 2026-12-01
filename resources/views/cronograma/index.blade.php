@extends('layouts.app')

@section('content')

<div class="max-w-[1500px] mx-auto px-4 md:px-6 py-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Cronograma general
            </h1>

            <p class="text-slate-500 mt-1">
                Consulta y administra las evaluaciones y actividades de todos los proyectos.
            </p>
        </div>

        <a href="{{ route('actividades.create') }}"
           class="px-4 py-2.5 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition text-center">
            + Nueva actividad
        </a>

    </div>


    {{-- RESUMEN --}}
    @php
        $totalActividades = $actividades->count();

        $ciclosAutomaticos = $actividades
            ->pluck('ciclo_proyecto_id')
            ->filter()
            ->unique()
            ->count();

        $actividadesManuales = $actividades->whereNull('ciclo_proyecto_id')->count();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">
                Actividades del periodo
            </p>

            <p class="text-3xl font-bold text-slate-800 mt-2">
                {{ $totalActividades }}
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">
                Ciclos automáticos
            </p>

            <p class="text-3xl font-bold text-blue-600 mt-2">
                {{ $ciclosAutomaticos }}
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">
                Actividades manuales
            </p>

            <p class="text-3xl font-bold text-emerald-600 mt-2">
                {{ $actividadesManuales }}
            </p>
        </div>

    </div>


    {{-- FILTROS HOMOGÉNEOS --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm mb-6">
        <div class="p-5 border-b border-slate-200">
            <h2 class="text-lg font-semibold text-slate-800">
                Filtros del cronograma
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Selecciona empresa, proyecto, evaluación, tipo de registro y estado.
            </p>
        </div>

        <form method="GET" action="{{ route('cronograma.index') }}" class="p-5">
            <input type="hidden" name="mes" value="{{ $fecha->format('Y-m') }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                {{-- EMPRESA --}}
                <div>
                    <label for="empresa_id" class="block text-sm font-medium text-slate-700 mb-2">
                        Empresa
                    </label>
                    <select name="empresa_id" id="empresa_id"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Todas las empresas</option>
                        @foreach($empresas as $empresa)
                            <option value="{{ $empresa->id }}"
                                {{ ($filtros['empresa_id'] ?? '') == $empresa->id ? 'selected' : '' }}>
                                {{ $empresa->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- PROYECTO --}}
                <div>
                    <label for="proyecto_id" class="block text-sm font-medium text-slate-700 mb-2">
                        Proyecto
                    </label>
                    <select name="proyecto_id" id="proyecto_id"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Todos los proyectos</option>
                        @foreach($proyectos as $proyecto)
                            <option value="{{ $proyecto->id }}"
                                {{ ($filtros['proyecto_id'] ?? '') == $proyecto->id ? 'selected' : '' }}>
                                {{ $proyecto->nombre }} — {{ $proyecto->empresa->nombre ?? 'Sin empresa' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- TIPO DE EVALUACIÓN --}}
                <div>
                    <label for="tipo_actividad_id" class="block text-sm font-medium text-slate-700 mb-2">
                        Tipo de evaluación
                    </label>
                    <select name="tipo_actividad_id" id="tipo_actividad_id"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Todas las evaluaciones</option>
                        @foreach($tiposActividad as $tipo)
                            <option value="{{ $tipo->id }}"
                                {{ ($filtros['tipo_actividad_id'] ?? '') == $tipo->id ? 'selected' : '' }}>
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- TIPO DE REGISTRO --}}
                <div>
                    <label for="tipo_registro" class="block text-sm font-medium text-slate-700 mb-2">
                        Tipo de registro
                    </label>
                    <select name="tipo_registro" id="tipo_registro"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Todos los registros</option>
                        <option value="automaticas" {{ ($filtros['tipo_registro'] ?? '') === 'automaticas' ? 'selected' : '' }}>
                            Ciclos automáticos
                        </option>
                        <option value="manuales" {{ ($filtros['tipo_registro'] ?? '') === 'manuales' ? 'selected' : '' }}>
                            Actividades manuales
                        </option>
                    </select>
                </div>

                {{-- ESTADO --}}
                <div>
                    <label for="estado" class="block text-sm font-medium text-slate-700 mb-2">
                        Estado
                    </label>
                    <select name="estado" id="estado"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Todos los estados</option>

                        <optgroup label="Ciclos automáticos" data-registro="automaticas">
                            @foreach($opcionesEstado['ciclos'] as $opcion)
                                <option value="{{ $opcion['value'] }}"
                                    {{ ($filtros['estado'] ?? '') === $opcion['value'] ? 'selected' : '' }}>
                                    {{ $opcion['label'] }}
                                </option>
                            @endforeach
                        </optgroup>

                        <optgroup label="Actividades manuales" data-registro="manuales">
                            @foreach($opcionesEstado['manuales'] as $opcion)
                                <option value="{{ $opcion['value'] }}"
                                    {{ ($filtros['estado'] ?? '') === $opcion['value'] ? 'selected' : '' }}>
                                    {{ $opcion['label'] }}
                                </option>
                            @endforeach
                        </optgroup>
                    </select>
                    <p class="text-xs text-slate-400 mt-1">
                        Los estados se separan según correspondan a un ciclo o a una actividad manual.
                    </p>
                </div>
            </div>

            {{-- BOTONES --}}
            <div class="flex flex-wrap justify-end gap-3 mt-6">
                <a href="{{ route('cronograma.index', ['mes' => $fecha->format('Y-m')]) }}"
                    class="px-4 py-2.5 border border-slate-300 rounded-lg text-slate-600 hover:bg-slate-50 transition">
                    Limpiar filtros
                </a>
                <button type="submit"
                    class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
                    Aplicar filtros
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tipoRegistro = document.getElementById('tipo_registro');
            const estado = document.getElementById('estado');

            if (!tipoRegistro || !estado) return;

            function sincronizarEstados() {
                const tipoSeleccionado = tipoRegistro.value;

                estado.querySelectorAll('optgroup[data-registro]').forEach(function (grupo) {
                    grupo.hidden = tipoSeleccionado !== '' && grupo.dataset.registro !== tipoSeleccionado;
                });

                const opcionSeleccionada = estado.selectedOptions[0];
                const grupoSeleccionado = opcionSeleccionada?.closest('optgroup[data-registro]');

                if (grupoSeleccionado?.hidden) {
                    estado.value = '';
                }
            }

            tipoRegistro.addEventListener('change', sincronizarEstados);
            sincronizarEstados();
        });
    </script>


    {{-- NAVEGACIÓN DEL MES --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm mb-6">

        <div class="flex items-center justify-between gap-3 p-4 md:p-5">

            {{-- MES ANTERIOR --}}
            <a href="{{ route('cronograma.index', array_merge(
                    $filtros,
                    [
                        'mes' => $fecha->copy()->subMonth()->format('Y-m')
                    ]
                )) }}"
               class="px-3 md:px-4 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 transition">
                ← Anterior
            </a>


            {{-- MES ACTUAL --}}
            <div class="text-center">

                <h2 class="text-lg md:text-2xl font-bold text-slate-800">
                    {{ ucfirst($fecha->translatedFormat('F Y')) }}
                </h2>

                <a href="{{ route('cronograma.index', array_merge(
                    $filtros,
                    ['mes' => now()->format('Y-m')]
                )) }}"
                   class="text-xs text-blue-600 hover:underline">
                    Ir al mes actual
                </a>

            </div>


            {{-- MES SIGUIENTE --}}
            <a href="{{ route('cronograma.index', array_merge(
                    $filtros,
                    [
                        'mes' => $fecha->copy()->addMonth()->format('Y-m')
                    ]
                )) }}"
               class="px-3 md:px-4 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 transition">
                Siguiente →
            </a>

        </div>

    </div>


    {{-- CALENDARIO --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

        {{-- DÍAS DE LA SEMANA --}}
        <div class="grid grid-cols-7 bg-slate-100 border-b border-slate-200">

            @foreach([
                'Lunes',
                'Martes',
                'Miércoles',
                'Jueves',
                'Viernes',
                'Sábado',
                'Domingo'
            ] as $dia)

                <div class="p-2 md:p-3 text-center text-xs md:text-sm font-semibold text-slate-600">
                    {{ $dia }}
                </div>

            @endforeach

        </div>


        {{-- DÍAS --}}
        <div class="grid grid-cols-7">

            @php
                $diaActual = $inicioCalendario->copy();
            @endphp


            @while($diaActual->lte($finCalendario))

                @php

                    $diaCelda = $diaActual->copy();

                    $esMesActual = $diaCelda->month === $fecha->month;

                    $esHoy = $diaCelda->isToday();

                    $actividadesDelDia = $actividades->filter(
                        function ($actividad) use ($diaCelda) {

                            $inicio = $actividad->fecha_inicio
                                ? \Carbon\Carbon::parse($actividad->fecha_inicio)->startOfDay()
                                : null;

                            $fin = $actividad->fecha_fin
                                ? \Carbon\Carbon::parse($actividad->fecha_fin)->endOfDay()
                                : $inicio;

                            if (!$inicio) {
                                return false;
                            }

                            return $inicio->lte($diaCelda->copy()->endOfDay())
                                && $fin->gte($diaCelda->copy()->startOfDay());

                        }
                    );

                @endphp


                {{-- CELDA --}}
                <div class="
                    min-h-[105px] md:min-h-[130px]
                    border-r border-b border-slate-200
                    p-1.5 md:p-2
                    {{ $esMesActual ? 'bg-white' : 'bg-slate-50' }}
                ">

                    {{-- NÚMERO DEL DÍA --}}
                    <div class="flex justify-between items-center mb-2">

                        <span class="
                            text-xs md:text-sm font-semibold
                            {{ $esHoy
                                ? 'bg-blue-600 text-white w-7 h-7 rounded-full flex items-center justify-center'
                                : ($esMesActual ? 'text-slate-700' : 'text-slate-400')
                            }}
                        ">
                            {{ $diaCelda->day }}
                        </span>

                        @if($actividadesDelDia->count() > 0)

                            <span class="text-[10px] text-slate-400">
                                {{ $actividadesDelDia->count() }}
                            </span>

                        @endif

                    </div>


                    {{-- ACTIVIDADES DEL DÍA --}}
                    <div class="space-y-1">

                        @foreach($actividadesDelDia as $actividad)

                            @php
                                // Origen de la actividad.
                                $esAutomatica = !is_null($actividad->ciclo_proyecto_id);

                                // Prioridad para conservar el indicador lateral y el color manual.
                                $prioridad = strtolower(trim($actividad->prioridad ?? ''));

                                $color = $esAutomatica
                                    ? 'bg-violet-50 text-violet-800 border-violet-200 hover:bg-violet-100'
                                    : match($prioridad) {
                                        'alta' => 'bg-red-50 text-red-700 border-red-200 hover:bg-red-100',
                                        'baja' => 'bg-green-50 text-green-700 border-green-200 hover:bg-green-100',
                                        default => 'bg-blue-50 text-blue-700 border-blue-200 hover:bg-blue-100',
                                    };

                                $colorPrioridad = match($prioridad) {
                                    'alta' => 'border-l-red-500',
                                    'baja' => 'border-l-green-500',
                                    default => 'border-l-blue-500',
                                };

                                // Ciclo y programación relacionados.
                                $ciclo = $actividad->ciclo;
                                $programacion = $ciclo?->programacion;

                                $periodicidad = strtolower($programacion?->periodicidad ?? '');

                                $prefijo = match($periodicidad) {
                                    'mensual' => 'M',
                                    'trimestral' => 'Q',
                                    'semestral' => 'S',
                                    default => null,
                                };

                                $etiquetaCiclo = ($prefijo && $ciclo)
                                    ? $prefijo . $ciclo->numero_ciclo
                                    : null;

                                // Nombre y color de la fase.
                                $nombreFase = match($actividad->fase) {
                                    'planeacion' => 'Planeación',
                                    'ejecucion' => 'Ejecución',
                                    'reporteo' => 'Reporteo',
                                    default => null,
                                };

                                $colorFase = match($actividad->fase) {
                                    'planeacion' => 'text-blue-600',
                                    'ejecucion' => 'text-green-600',
                                    'reporteo' => 'text-orange-600',
                                    default => 'text-slate-500',
                                };

                                // Primer día de esta actividad que aparece en la cuadrícula.
                                $inicioActividad = $actividad->fecha_inicio
                                    ? \Carbon\Carbon::parse($actividad->fecha_inicio)->startOfDay()
                                    : null;

                                $primerDiaVisible = $inicioActividad
                                    ? ($inicioActividad->lt($inicioCalendario)
                                        ? $inicioCalendario->copy()->startOfDay()
                                        : $inicioActividad->copy())
                                    : $diaCelda->copy();

                                $mostrarDetalleCompleto = $diaCelda->isSameDay($primerDiaVisible);

                                // Porcentaje individual de la fase o actividad manual.
                                $porcentajeActividad = max(
                                    0,
                                    min(100, (float) ($actividad->porcentaje ?? 0))
                                );

                                $colorBarraIndividual = $esAutomatica
                                    ? match($actividad->fase) {
                                        'planeacion' => 'bg-blue-500',
                                        'ejecucion' => 'bg-green-500',
                                        'reporteo' => 'bg-orange-500',
                                        default => 'bg-violet-500',
                                    }
                                    : match($prioridad) {
                                        'alta' => 'bg-red-500',
                                        'baja' => 'bg-green-500',
                                        default => 'bg-blue-500',
                                    };

                                // Identificar la primera fase de este ciclo que aparece
                                // dentro de la cuadrícula mensual actual. Así el resumen
                                // global se muestra una sola vez por ciclo y por mes.
                                $primeraActividadVisibleCiclo = $ciclo
                                    ? $ciclo->actividades
                                        ->filter(function ($faseCiclo) use ($inicioCalendario, $finCalendario) {
                                            $inicioFase = $faseCiclo->fecha_inicio
                                                ? \Carbon\Carbon::parse($faseCiclo->fecha_inicio)->startOfDay()
                                                : null;

                                            $finFase = $faseCiclo->fecha_fin
                                                ? \Carbon\Carbon::parse($faseCiclo->fecha_fin)->endOfDay()
                                                : $inicioFase;

                                            return $inicioFase
                                                && $inicioFase->lte($finCalendario->copy()->endOfDay())
                                                && $finFase->gte($inicioCalendario->copy()->startOfDay());
                                        })
                                        ->sortBy('fecha_inicio')
                                        ->first()
                                    : null;

                                $esPrimeraActividadVisibleCiclo = $primeraActividadVisibleCiclo
                                    && (int) $primeraActividadVisibleCiclo->id === (int) $actividad->id;

                                $mostrarResumenCiclo = $esAutomatica
                                    && $ciclo
                                    && $mostrarDetalleCompleto
                                    && $esPrimeraActividadVisibleCiclo;

                                $avanceGlobalCiclo = max(
                                    0,
                                    min(100, (float) ($actividad->ciclo_avance_global ?? 0))
                                );

                                $estadoGlobalCiclo = $actividad->ciclo_estado_general ?? 'Pendiente';
                            @endphp

                            <a href="{{ route('actividades.show', $actividad) }}"
                               title="{{ $actividad->nombre }} - {{ $actividad->proyecto->nombre ?? 'Sin proyecto' }}"
                               aria-label="{{ $actividad->nombre }}. {{ $actividad->porcentaje }} por ciento de avance."
                               class="block border border-l-4 rounded-md transition hover:shadow-sm {{ $color }} {{ $colorPrioridad }} {{ $mostrarDetalleCompleto ? 'px-2 py-2' : 'px-1.5 py-1' }}">

                                @if($mostrarDetalleCompleto)

                                    {{-- VISTA COMPLETA: solo el primer día visible de la actividad. --}}
                                    <div class="truncate text-[10px] md:text-xs font-semibold">
                                        {{ $actividad->nombre }}
                                    </div>

                                    <div class="truncate text-[9px] opacity-75 mt-0.5">
                                        {{ $actividad->proyecto->nombre ?? 'Sin proyecto' }}
                                    </div>

                                    @if($esAutomatica)

                                        <div class="mt-1">
                                            <span class="inline-block rounded px-1 py-0.5 bg-violet-100 text-violet-700 text-[8px] font-bold">
                                                AUTOMÁTICA
                                            </span>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-1 mt-1 text-[9px]">
                                            @if($etiquetaCiclo)
                                                <span class="font-bold">{{ $etiquetaCiclo }}</span>
                                            @endif

                                            @if($nombreFase)
                                                <span class="{{ $colorFase }}">{{ $nombreFase }}</span>
                                            @endif
                                        </div>

                                    @endif

                                    {{-- Avance individual. --}}
                                    <div class="mt-1.5">
                                        <div class="flex justify-between items-center text-[9px] opacity-80">
                                            <span>{{ $esAutomatica ? 'Avance de la fase' : 'Avance de la actividad' }}</span>
                                            <strong>{{ number_format($porcentajeActividad, 0) }}%</strong>
                                        </div>

                                        <div class="w-full h-1.5 rounded-full bg-slate-200 overflow-hidden mt-1"
                                             role="progressbar"
                                             aria-label="{{ $esAutomatica ? 'Avance de ' . ($nombreFase ?? 'la fase') : 'Avance de la actividad' }}"
                                             aria-valuenow="{{ $porcentajeActividad }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100">
                                            <div class="h-full rounded-full {{ $colorBarraIndividual }} transition-all"
                                                 style="width: {{ $porcentajeActividad }}%;"></div>
                                        </div>
                                    </div>

                                    {{-- Avance global: se muestra una sola vez por ciclo. --}}
                                    @if($mostrarResumenCiclo)

                                        <div class="mt-2 pt-2 border-t border-violet-200">
                                            <div class="flex justify-between items-center text-[9px] font-semibold text-violet-800">
                                                <span>Avance global {{ $etiquetaCiclo }}</span>
                                                <span>{{ number_format($avanceGlobalCiclo, 1) }}%</span>
                                            </div>

                                            <div class="w-full h-1.5 rounded-full bg-violet-200 overflow-hidden mt-1">
                                                <div class="h-full rounded-full bg-violet-600 transition-all"
                                                     style="width: {{ $avanceGlobalCiclo }}%;"></div>
                                            </div>

                                            <div class="text-[9px] text-violet-700 mt-1">
                                                Ciclo: <strong>{{ $estadoGlobalCiclo }}</strong>
                                            </div>
                                        </div>

                                    @endif

                                @else

                                    {{-- VISTA COMPACTA: días posteriores al primero visible. --}}
                                    <div class="flex items-center justify-between gap-1">
                                        <div class="min-w-0 truncate text-[9px] font-semibold">
                                            @if($esAutomatica && $etiquetaCiclo)
                                                <span>{{ $etiquetaCiclo }}</span>
                                                <span class="{{ $colorFase }}">· {{ $nombreFase }}</span>
                                            @else
                                                {{ $actividad->nombre }}
                                            @endif
                                        </div>

                                        <span class="shrink-0 text-[9px] font-semibold">
                                            {{ number_format($porcentajeActividad, 0) }}%
                                        </span>
                                    </div>

                                    <div class="w-full h-1 rounded-full bg-slate-200 overflow-hidden mt-1">
                                        <div class="h-full rounded-full {{ $colorBarraIndividual }}"
                                             style="width: {{ $porcentajeActividad }}%;"></div>
                                    </div>

                                @endif

                            </a>

                        @endforeach

                    </div>

                </div>


                @php
                    $diaActual->addDay();
                @endphp

            @endwhile

        </div>

    </div>


    {{-- LEYENDA --}}
    <div class="mt-5 bg-white border border-slate-200 rounded-xl p-4 shadow-sm">

        <h3 class="text-sm font-semibold text-slate-700 mb-3">
            Leyenda del cronograma
        </h3>


        <div class="flex flex-wrap gap-5 text-sm text-slate-500 mb-4">

            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded bg-violet-200 border border-violet-400"></span>
                Actividades automáticas
            </div>

            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded bg-blue-100 border border-blue-300"></span>
                Actividades manuales
            </div>

        </div>

        <div class="flex flex-wrap gap-5 text-sm text-slate-500">

            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                Prioridad media
            </div>

            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-red-500"></span>
                Prioridad alta
            </div>

            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-green-500"></span>
                Prioridad baja
            </div>

        </div>


        <div class="flex flex-wrap gap-5 text-sm text-slate-500 mt-4 pt-4 border-t border-slate-100">

            <div>
                <span class="font-bold text-blue-600">M</span>
                Mensual
            </div>

            <div>
                <span class="font-bold text-blue-600">Q</span>
                Trimestral
            </div>

            <div>
                <span class="font-bold text-blue-600">S</span>
                Semestral
            </div>

        </div>


        <div class="flex flex-wrap gap-5 text-sm text-slate-500 mt-4">

            <div>
                <span class="font-semibold text-blue-600">
                    Planeación
                </span>
            </div>

            <div>
                <span class="font-semibold text-green-600">
                    Ejecución
                </span>
            </div>

            <div>
                <span class="font-semibold text-orange-600">
                    Reporteo
                </span>
            </div>

        </div>

    </div>

</div>

@endsection
