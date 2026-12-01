@extends('layouts.app')

@section('content')

<style>
    .activity-page {
        max-width: 1250px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .activity-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .05);
        margin-bottom: 24px;
    }

    .activity-section-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .cycle-card {
        background: white;
        border: 1px solid #ddd6fe;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 18px;
    }

    .cycle-card.is-suspended {
        border-color: #fecaca;
    }

    .cycle-card.is-finished {
        border-color: #bbf7d0;
    }

    .cycle-header {
        background: #f5f3ff;
        border-bottom: 1px solid #ddd6fe;
        padding: 18px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .cycle-card.is-suspended .cycle-header {
        background: #fef2f2;
        border-color: #fecaca;
    }

    .cycle-card.is-finished .cycle-header {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .cycle-badges {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .phase-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        padding: 18px;
    }

    .phase-card {
        border: 1px solid #ddd6fe;
        border-radius: 10px;
        padding: 16px;
        background: #faf9ff;
        min-width: 0;
    }

    .is-suspended .phase-card {
        background: #fffafa;
        border-color: #fecaca;
    }

    .is-finished .phase-card {
        background: #f7fef9;
        border-color: #bbf7d0;
    }

    .phase-name {
        font-weight: 700;
        color: #5b21b6;
        margin-bottom: 12px;
        font-size: 15px;
    }

    .phase-meta {
        color: #64748b;
        font-size: 13px;
        margin-top: 7px;
    }

    .phase-progress {
        height: 8px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
        margin-top: 9px;
    }

    .phase-progress-bar {
        height: 100%;
        background: #8b5cf6;
        border-radius: 999px;
        transition: width .3s ease;
    }

    .is-suspended .phase-progress-bar {
        background: #ef4444;
    }

    .phase-form {
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid #ddd6fe;
    }

    .phase-form label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #5b21b6;
        margin-bottom: 8px;
    }

    .phase-form-controls {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .phase-form input {
        width: 85px;
        padding: 9px;
        border: 1px solid #c4b5fd;
        border-radius: 7px;
        outline: none;
        font-size: 14px;
    }

    .phase-form input:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 2px rgba(124, 58, 237, .12);
    }

    .phase-form button {
        background: #7c3aed;
        color: white;
        border: none;
        padding: 9px 13px;
        border-radius: 7px;
        cursor: pointer;
        font-weight: 600;
        transition: background .2s ease;
    }

    .phase-form button:hover {
        background: #6d28d9;
    }

    .cycle-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 0 18px 18px;
    }

    .cycle-actions-text {
        color: #64748b;
        font-size: 13px;
    }

    .cycle-action-form {
        display: inline-block;
    }

    .cycle-action-button {
        border: 1px solid;
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s ease;
    }

    .suspend-button {
        color: #b91c1c;
        background: #fff;
        border-color: #fca5a5;
    }

    .suspend-button:hover {
        background: #fef2f2;
    }

    .resume-button {
        color: #15803d;
        background: #fff;
        border-color: #86efac;
    }

    .resume-button:hover {
        background: #f0fdf4;
    }

    .protected-message {
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        color: #64748b;
        font-size: 12px;
        margin-top: 14px;
    }

    .automatic-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 999px;
        background: #ede9fe;
        color: #6d28d9;
        font-size: 12px;
        font-weight: 700;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .manual-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .manual-table th {
        background: #f8fafc;
        color: #475569;
        text-align: left;
        padding: 12px 16px;
        white-space: nowrap;
    }

    .manual-table td {
        padding: 16px;
        border-top: 1px solid #e2e8f0;
    }

    .manual-table tr:hover {
        background: #fafafa;
    }

    .manual-button {
        display: inline-block;
        padding: 7px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        color: #334155;
        text-decoration: none;
        margin-right: 4px;
        background: white;
    }

    .manual-button:hover {
        background: #f8fafc;
    }

    .delete-button {
        padding: 8px 14px;
        border: 1px solid #fca5a5;
        border-radius: 7px;
        background: white;
        color: #dc2626;
        cursor: pointer;
    }

    .delete-button:hover {
        background: #fef2f2;
    }

    .message {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .message-success {
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #15803d;
    }

    .message-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
    }

    .message-warning {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
    }

    @media (max-width: 850px) {
        .phase-grid {
            grid-template-columns: 1fr;
        }

        .activity-page {
            padding: 24px 12px;
        }

        .manual-table {
            min-width: 950px;
        }

        .cycle-actions {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>


<div class="activity-page">

    {{-- ENCABEZADO --}}
    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:15px;
        margin-bottom:28px;
    ">

        <div>
            <h1 style="
                margin:0;
                font-size:28px;
                color:#0f172a;
            ">
                Actividades
            </h1>

            <p style="margin-top:6px;color:#64748b;">
                Consulta y administra los ciclos y actividades registrados.
            </p>
        </div>

        <a href="{{ route('actividades.create') }}"
           style="
                background:#2563eb;
                color:white;
                padding:10px 18px;
                border-radius:8px;
                text-decoration:none;
                font-weight:600;
           ">
            + Nueva actividad manual
        </a>

    </div>


    {{-- MENSAJES --}}
    @foreach(['success', 'error', 'warning'] as $tipoMensaje)

        @if(session($tipoMensaje))

            <div class="message message-{{ $tipoMensaje }}">
                {{ session($tipoMensaje) }}
            </div>

        @endif

    @endforeach


    {{-- ERRORES DE VALIDACIÓN --}}
    @if($errors->any())

        <div class="message message-error">
            <strong>No se pudo actualizar la información:</strong>

            <ul style="margin:8px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

    @endif


    {{-- ================================================== --}}
    {{-- CICLOS AUTOMÁTICOS --}}
    {{-- ================================================== --}}

    <div class="activity-card">

        <div class="activity-section-header">

            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                flex-wrap:wrap;
                gap:10px;
            ">

                <div>
                    <h2 style="
                        margin:0;
                        font-size:19px;
                        color:#0f172a;
                    ">
                        Evaluaciones programadas
                    </h2>

                    <p style="
                        margin:6px 0 0;
                        font-size:14px;
                        color:#64748b;
                    ">
                        Cada ciclo contiene sus tres fases de evaluación.
                    </p>
                </div>

                <span class="automatic-badge">
                    GENERACIÓN AUTOMÁTICA
                </span>

            </div>

        </div>


        <div style="padding:20px;">

            @forelse($ciclos as $ciclo)

                @php

                    /*
                    |--------------------------------------------------------------------------
                    | Identificación del ciclo
                    |--------------------------------------------------------------------------
                    */

                    $periodicidad = strtolower(
                        $ciclo->programacion?->periodicidad ?? ''
                    );

                    $prefijoCiclo = match($periodicidad) {
                        'mensual' => 'M',
                        'trimestral' => 'Q',
                        'semestral' => 'S',
                        default => 'C',
                    };

                    $etiquetaCiclo = $prefijoCiclo .
                        $ciclo->numero_ciclo;


                    /*
                    |--------------------------------------------------------------------------
                    | Fases del ciclo
                    |--------------------------------------------------------------------------
                    */

                    $fases = [
                        [
                            'nombre' => 'Planeación',
                            'clave' => 'planeacion',
                        ],
                        [
                            'nombre' => 'Ejecución',
                            'clave' => 'ejecucion',
                        ],
                        [
                            'nombre' => 'Reporteo',
                            'clave' => 'reporteo',
                        ],
                    ];


                    /*
                    |--------------------------------------------------------------------------
                    | Duraciones configuradas
                    |--------------------------------------------------------------------------
                    */

                    $duracionesFases = [
                        'planeacion' => max(
                            1,
                            (int) ($ciclo->programacion?->duracion_planeacion_dias ?? 1)
                        ),

                        'ejecucion' => max(
                            1,
                            (int) ($ciclo->programacion?->duracion_ejecucion_dias ?? 1)
                        ),

                        'reporteo' => max(
                            1,
                            (int) ($ciclo->programacion?->duracion_reporte_dias ?? 1)
                        ),
                    ];


                    /*
                    |--------------------------------------------------------------------------
                    | Calcular avance global ponderado
                    |--------------------------------------------------------------------------
                    */

                    $avancePonderado = 0;

                    $fasesRegistradas = 0;

                    $fasesCompletadas = 0;

                    foreach ($duracionesFases as $clave => $duracion) {

                        $actividadFase = $ciclo->actividades->firstWhere(
                            'fase',
                            $clave
                        );

                        if ($actividadFase) {

                            $fasesRegistradas++;

                            $porcentajeFase = max(
                                0,
                                min(100, (int) $actividadFase->porcentaje)
                            );

                            $avancePonderado +=
                                $porcentajeFase * $duracion;

                            if ($porcentajeFase === 100) {
                                $fasesCompletadas++;
                            }
                        }
                    }

                    $duracionTotal = array_sum($duracionesFases);

                    $avanceGlobal = $duracionTotal > 0
                        ? round($avancePonderado / $duracionTotal, 1)
                        : 0;

                    $avanceGlobalTexto = rtrim(
                        rtrim(number_format($avanceGlobal, 1, '.', ''), '0'),
                        '.'
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | Leer estado REAL del ciclo desde la base de datos
                    |--------------------------------------------------------------------------
                    |
                    | Ya no se calcula el estado usando los porcentajes.
                    | El estado proviene de ciclos_proyecto.estado.
                    |--------------------------------------------------------------------------
                    */

                    $estadoCiclo = $ciclo->estado;

                    $configuracionEstado = match ($estadoCiclo) {

                        'planeado' => [
                            'texto' => 'Planeación',
                            'fondo' => '#dbeafe',
                            'color' => '#1d4ed8',
                        ],

                        'ejecucion' => [
                            'texto' => 'En ejecución',
                            'fondo' => '#dcfce7',
                            'color' => '#15803d',
                        ],

                        'suspendido' => [
                            'texto' => 'Suspendido',
                            'fondo' => '#fee2e2',
                            'color' => '#b91c1c',
                        ],

                        'finalizado' => [
                            'texto' => 'Finalizado',
                            'fondo' => '#e2e8f0',
                            'color' => '#334155',
                        ],

                        default => [
                            'texto' => ucfirst(
                                str_replace('_', ' ', $estadoCiclo ?? 'Sin estado')
                            ),
                            'fondo' => '#f1f5f9',
                            'color' => '#475569',
                        ],

                    };


                    /*
                    |--------------------------------------------------------------------------
                    | Protección del ciclo
                    |--------------------------------------------------------------------------
                    */

                    $cicloSuspendido = $estadoCiclo === 'suspendido';

                    $cicloFinalizado = $estadoCiclo === 'finalizado';

                    $cicloPuedeEditarAvance = !in_array(
                        $estadoCiclo,
                        ['suspendido', 'finalizado'],
                        true
                    );

                    $claseTarjetaCiclo = $cicloSuspendido
                        ? 'is-suspended'
                        : ($cicloFinalizado ? 'is-finished' : '');

                @endphp


                <div class="cycle-card {{ $claseTarjetaCiclo }}">

                    {{-- ENCABEZADO DEL CICLO --}}
                    <div class="cycle-header">

                        <div>

                            <h3 style="
                                margin:0;
                                font-size:20px;
                                color:#5b21b6;
                            ">
                                {{ $etiquetaCiclo }}

                                <span style="
                                    font-size:13px;
                                    color:#64748b;
                                    font-weight:400;
                                ">
                                    · Ciclo de evaluación
                                </span>
                            </h3>

                            <p style="
                                margin:6px 0 0;
                                color:#64748b;
                                font-size:13px;
                            ">
                                {{ $ciclo->proyecto->nombre ?? 'Sin proyecto' }}
                            </p>

                            <p style="
                                margin:4px 0 0;
                                color:#64748b;
                                font-size:13px;
                            ">
                                Evaluación:

                                <strong>
                                    {{ $ciclo->programacion?->tipoActividad?->nombre ?? 'Sin evaluación' }}
                                </strong>

                                · Año operativo: {{ $ciclo->anio }}
                            </p>

                        </div>


                        <div class="cycle-badges">

                            <span class="automatic-badge">
                                AUTOMÁTICO
                            </span>

                            <span
                                class="status-badge"
                                style="
                                    background:{{ $configuracionEstado['fondo'] }};
                                    color:{{ $configuracionEstado['color'] }};
                                "
                            >
                                {{ $configuracionEstado['texto'] }}
                            </span>

                        </div>

                    </div>


                    {{-- ================================================== --}}
                    {{-- RESUMEN GLOBAL DEL CICLO --}}
                    {{-- ================================================== --}}

                    <div style="padding:16px 20px 0;">

                        <div style="
                            display:flex;
                            justify-content:space-between;
                            align-items:center;
                            flex-wrap:wrap;
                            gap:10px;
                            margin-bottom:10px;
                        ">

                            <div>

                                <span style="
                                    font-size:13px;
                                    color:#64748b;
                                ">
                                    Avance general del ciclo
                                </span>

                                <div style="
                                    font-size:23px;
                                    font-weight:700;
                                    color:#5b21b6;
                                    margin-top:3px;
                                ">
                                    {{ $avanceGlobalTexto }}%
                                </div>

                            </div>

                            <span style="
                                color:#64748b;
                                font-size:12px;
                            ">
                                {{ $fasesCompletadas }} de 3 fases completadas
                            </span>

                        </div>


                        {{-- BARRA GLOBAL --}}
                        <div style="
                            width:100%;
                            height:10px;
                            background:#e2e8f0;
                            border-radius:999px;
                            overflow:hidden;
                        ">

                            <div style="
                                width:{{ $avanceGlobal }}%;
                                height:100%;
                                background:{{ $cicloSuspendido ? '#ef4444' : ($cicloFinalizado ? '#16a34a' : '#8b5cf6') }};
                                border-radius:999px;
                                transition:width .3s ease;
                            "></div>

                        </div>

                    </div>


                    {{-- ================================================== --}}
                    {{-- ACCIONES DEL CICLO --}}
                    {{-- ================================================== --}}

                    <div class="cycle-actions">

                        <div class="cycle-actions-text">

                            @if($cicloSuspendido)

                                Este ciclo está suspendido. Sus avances y fechas están protegidos.

                            @elseif($cicloFinalizado)

                                Las tres fases están completadas. El ciclo está protegido.

                            @else

                                Puedes actualizar el avance de cada una de las tres fases.

                            @endif

                        </div>


                        <div>

                            @if($cicloSuspendido)

                                {{-- REANUDAR --}}
                                <form
                                    action="{{ route('ciclos.reanudar', $ciclo) }}"
                                    method="POST"
                                    class="cycle-action-form"
                                    onsubmit="return confirm('¿Deseas reanudar este ciclo de evaluación?');"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="cycle-action-button resume-button"
                                    >
                                        Reanudar ciclo
                                    </button>

                                </form>


                            @elseif(!$cicloFinalizado)

                                {{-- SUSPENDER --}}
                                <form
                                    action="{{ route('ciclos.suspender', $ciclo) }}"
                                    method="POST"
                                    class="cycle-action-form"
                                    onsubmit="return confirm('¿Deseas suspender este ciclo? Se conservarán sus avances y fechas.');"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="cycle-action-button suspend-button"
                                    >
                                        Suspender ciclo
                                    </button>

                                </form>


                            @else

                                <span class="automatic-badge">
                                    CICLO FINALIZADO
                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- ================================================== --}}
                    {{-- RESPONSABLE ÚNICO DEL CICLO --}}
                    {{-- ================================================== --}}

                    @php
                        $responsablesCiclo = collect([$ciclo->proyecto?->consultorFront])
                            ->merge($ciclo->proyecto?->consultoresBack ?? collect())
                            ->merge($administradores)
                            ->filter()
                            ->unique('id')
                            ->sortBy('name')
                            ->values();
                    @endphp

                    <div style="margin:0 18px 18px;padding:16px 18px;border:1px solid #ddd6fe;border-radius:10px;background:#faf9ff;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
                        <div>
                            <div style="font-size:12px;color:#64748b;">RESPONSABLE DEL CICLO</div>
                            <strong style="display:block;margin-top:5px;color:#1e293b;">
                                {{ $ciclo->responsable?->name ?? 'Pendiente de asignación' }}
                            </strong>
                            <div style="font-size:12px;color:#64748b;margin-top:4px;">
                                Este responsable se aplica a Planeación, Ejecución y Reporteo.
                            </div>
                        </div>

                        @if(auth()->user()->esAdministrador())
                            <form action="{{ route('ciclos.responsable.update', $ciclo) }}" method="POST" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                @csrf
                                @method('PATCH')
                                <select name="responsable_id" required style="min-width:220px;padding:10px;border:1px solid #c4b5fd;border-radius:7px;background:white;">
                                    <option value="">Selecciona un responsable</option>
                                    @foreach($responsablesCiclo as $responsableCiclo)
                                        <option value="{{ $responsableCiclo->id }}" {{ (int) $ciclo->responsable_id === (int) $responsableCiclo->id ? 'selected' : '' }}>
                                            {{ $responsableCiclo->name }}{{ $responsableCiclo->esAdministrador() ? ' — Admin' : ' — Pentester / ASV' }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" style="padding:10px 14px;border:0;border-radius:7px;background:#6d28d9;color:white;cursor:pointer;">
                                    Asignar a las tres fases
                                </button>
                            </form>
                        @endif
                    </div>

                    {{-- ================================================== --}}
                    {{-- TRES FASES DEL CICLO --}}
                    {{-- ================================================== --}}

                    <div class="phase-grid">

                        @foreach($fases as $fase)

                            @php

                                $actividadFase = $ciclo->actividades
                                    ->firstWhere('fase', $fase['clave']);

                                $avanceFase = max(
                                    0,
                                    min(100, (int) ($actividadFase?->porcentaje ?? 0))
                                );

                            @endphp


                            <div class="phase-card">

                                <div class="phase-name">
                                    {{ $fase['nombre'] }}
                                </div>


                                @if($actividadFase)

                                    {{-- PORCENTAJE --}}
                                    <div style="
                                        display:flex;
                                        justify-content:space-between;
                                        align-items:center;
                                        gap:8px;
                                    ">

                                        <span style="
                                            color:#64748b;
                                            font-size:13px;
                                        ">
                                            Avance
                                        </span>

                                        <strong style="
                                            color:{{ $cicloSuspendido ? '#dc2626' : ($cicloFinalizado ? '#15803d' : '#6d28d9') }};
                                            font-size:16px;
                                        ">
                                            {{ $avanceFase }}%
                                        </strong>

                                    </div>


                                    {{-- BARRA DE PROGRESO --}}
                                    <div class="phase-progress">

                                        <div
                                            class="phase-progress-bar"
                                            style="
                                                width:{{ $avanceFase }}%;
                                                background:{{ $cicloSuspendido ? '#ef4444' : ($cicloFinalizado ? '#16a34a' : '#8b5cf6') }};
                                            "
                                        ></div>

                                    </div>


                                    {{-- FECHAS --}}
                                    <div class="phase-meta">
                                        Inicio:
                                        {{ $actividadFase->fecha_inicio?->format('d/m/Y') ?? '—' }}
                                    </div>

                                    <div class="phase-meta">
                                        Fin:
                                        {{ $actividadFase->fecha_fin?->format('d/m/Y') ?? '—' }}
                                    </div>


                                    {{-- ESTADO DE LA FASE --}}
                                    <div class="phase-meta">
                                        Estado:

                                        <strong>
                                            {{ $actividadFase->estado }}
                                        </strong>
                                    </div>


                                    {{-- FORMULARIO DE AVANCE --}}
                                    @if($cicloPuedeEditarAvance)

                                        <form
                                            action="{{ route('actividades.avance.update', $actividadFase) }}"
                                            method="POST"
                                            class="phase-form"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <label for="porcentaje_{{ $actividadFase->id }}">
                                                Actualizar avance
                                            </label>

                                            <div class="phase-form-controls">

                                                <input
                                                    type="number"
                                                    id="porcentaje_{{ $actividadFase->id }}"
                                                    name="porcentaje"
                                                    min="0"
                                                    max="100"
                                                    step="1"
                                                    value="{{ $avanceFase }}"
                                                    required
                                                >

                                                <span style="
                                                    color:#64748b;
                                                    font-size:13px;
                                                ">
                                                    %
                                                </span>

                                                <button type="submit">
                                                    Guardar
                                                </button>

                                            </div>

                                        </form>

                                    @else

                                        <div class="protected-message">

                                            @if($cicloSuspendido)

                                                Actualización bloqueada mientras el ciclo esté suspendido.

                                            @else

                                                Fase protegida: el ciclo ya fue finalizado.

                                            @endif

                                        </div>

                                    @endif


                                @else

                                    <p style="
                                        color:#dc2626;
                                        font-size:13px;
                                    ">
                                        Esta fase no tiene una actividad registrada.
                                    </p>

                                @endif

                            </div>

                        @endforeach

                    </div>

                </div>


            @empty

                <div style="
                    padding:35px;
                    text-align:center;
                    color:#64748b;
                ">
                    Todavía no existen ciclos de evaluación generados.
                </div>

            @endforelse

        </div>

    </div>



    {{-- ================================================== --}}
    {{-- ACTIVIDADES MANUALES --}}
    {{-- ================================================== --}}

    <div class="activity-card">

        <div class="activity-section-header">

            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                flex-wrap:wrap;
                gap:10px;
            ">

                <div>

                    <h2 style="
                        margin:0;
                        font-size:19px;
                        color:#0f172a;
                    ">
                        Actividades manuales
                    </h2>

                    <p style="
                        margin:6px 0 0;
                        color:#64748b;
                        font-size:14px;
                    ">
                        Actividades creadas individualmente y administradas por el usuario.
                    </p>

                </div>

                <span class="status-badge" style="
                    background:#dbeafe;
                    color:#1d4ed8;
                ">
                    {{ $actividades->count() }} registradas
                </span>

            </div>

        </div>


        <div style="overflow-x:auto;">

            <table class="manual-table">

                <thead>

                    <tr>
                        <th>ACTIVIDAD</th>
                        <th>PROYECTO</th>
                        <th>TIPO</th>
                        <th>RESPONSABLE</th>
                        <th>PRIORIDAD</th>
                        <th>ESTADO</th>
                        <th>AVANCE</th>
                        <th>INICIO</th>
                        <th>FIN</th>
                        <th style="text-align:center;">
                            ACCIONES
                        </th>
                    </tr>

                </thead>


                <tbody>

                    @forelse($actividades as $actividad)

                        <tr>

                            {{-- ACTIVIDAD --}}
                            <td>

                                <strong style="color:#0f172a;">
                                    {{ $actividad->nombre }}
                                </strong>

                                @if($actividad->descripcion)

                                    <div style="
                                        margin-top:4px;
                                        color:#64748b;
                                        font-size:13px;
                                    ">
                                        {{ $actividad->descripcion }}
                                    </div>

                                @endif

                            </td>


                            {{-- PROYECTO --}}
                            <td>
                                {{ $actividad->proyecto->nombre ?? 'Sin proyecto' }}
                            </td>


                            {{-- TIPO --}}
                            <td>

                                <span style="
                                    background:{{ $actividad->tipoActividad->color ?? '#e2e8f0' }};
                                    color:#0f172a;
                                    padding:5px 9px;
                                    border-radius:999px;
                                    font-size:12px;
                                    font-weight:600;
                                ">
                                    {{ $actividad->tipoActividad->nombre ?? 'Sin tipo' }}
                                </span>

                            </td>


                            {{-- RESPONSABLE --}}
                            <td>{{ $actividad->responsable?->name ?? 'Sin asignar' }}</td>


                            {{-- PRIORIDAD --}}
                            <td>
                                {{ $actividad->prioridad }}
                            </td>


                            {{-- ESTADO --}}
                            <td>

                                <span class="status-badge">
                                    {{ $actividad->estado }}
                                </span>

                            </td>


                            {{-- AVANCE --}}
                            <td style="min-width:120px;">

                                <div style="
                                    font-size:12px;
                                    color:#64748b;
                                    margin-bottom:5px;
                                ">
                                    {{ $actividad->porcentaje }}%
                                </div>

                                <div style="
                                    width:100%;
                                    height:6px;
                                    background:#e2e8f0;
                                    border-radius:999px;
                                    overflow:hidden;
                                ">

                                    <div style="
                                        width:{{ $actividad->porcentaje }}%;
                                        height:100%;
                                        background:#2563eb;
                                    "></div>

                                </div>

                            </td>


                            {{-- FECHAS --}}
                            <td style="white-space:nowrap;">
                                {{ $actividad->fecha_inicio?->format('d/m/Y') ?? '—' }}
                            </td>

                            <td style="white-space:nowrap;">
                                {{ $actividad->fecha_fin?->format('d/m/Y') ?? '—' }}
                            </td>


                            {{-- ACCIONES MANUALES --}}
                            <td style="
                                white-space:nowrap;
                                text-align:center;
                            ">

                                <a
                                    class="manual-button"
                                    href="{{ route('actividades.show', $actividad) }}"
                                >
                                    Ver
                                </a>

                                <a
                                    class="manual-button"
                                    href="{{ route('actividades.edit', $actividad) }}"
                                >
                                    Editar
                                </a>

                                <form
                                    action="{{ route('actividades.destroy', $actividad) }}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('¿Estás seguro de eliminar esta actividad?');"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="delete-button"
                                    >
                                        Eliminar
                                    </button>

                                </form>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="10" style="
                                padding:35px;
                                text-align:center;
                                color:#64748b;
                            ">
                                No hay actividades manuales registradas.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
