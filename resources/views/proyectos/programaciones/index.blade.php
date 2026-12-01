@extends('layouts.app')

@section('content')

<div style="max-width: 1250px; margin: 0 auto; padding: 20px 5px;">

    {{-- ENCABEZADO --}}
    <div style="
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    ">
        <div>
            <h1 style="margin: 0; font-size: 28px; color: #111827;">
                Programaciones de evaluaciones
            </h1>
            <p style="margin-top: 6px; color: #64748b;">
                Administra las evaluaciones periódicas del proyecto.
            </p>
        </div>

        <a href="{{ route('proyectos.programaciones.create', $proyecto) }}"
           style="
                text-decoration: none;
                color: white;
                background: #2563eb;
                padding: 11px 18px;
                border-radius: 8px;
                font-weight: 500;
           ">
            + Nueva programación
        </a>
    </div>


    {{-- MENSAJES --}}
    @foreach(['success', 'error', 'warning'] as $tipoMensaje)
        @if(session($tipoMensaje))
            <div style="
                background: {{ $tipoMensaje === 'success' ? '#dcfce7' : ($tipoMensaje === 'error' ? '#fee2e2' : '#fef3c7') }};
                color: {{ $tipoMensaje === 'success' ? '#166534' : ($tipoMensaje === 'error' ? '#991b1b' : '#92400e') }};
                padding: 14px;
                border-radius: 8px;
                margin-bottom: 18px;
            ">
                {{ session($tipoMensaje) }}
            </div>
        @endif
    @endforeach

    @if($errors->any())
        <div style="
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 18px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            margin-bottom: 18px;
        ">
            <strong>No se pudo completar la operación:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- INFORMACIÓN DEL PROYECTO --}}
    <div style="
        background: white;
        border: 1px solid #dbe3ec;
        border-radius: 12px;
        padding: 20px 22px;
        margin-bottom: 22px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.04);
    ">
        <div style="font-size: 12px; color: #94a3b8; margin-bottom: 6px;">
            PROYECTO
        </div>

        <h2 style="margin: 0; font-size: 20px; color: #111827;">
            {{ $proyecto->nombre }}
        </h2>

        <div style="
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            margin-top: 12px;
            color: #64748b;
            font-size: 14px;
        ">
            <span>
                Empresa:
                <strong style="color: #334155;">
                    {{ $proyecto->empresa->nombre ?? 'Sin empresa' }}
                </strong>
            </span>

            <span>
                Tipo:
                <strong style="color: #334155;">
                    {{ $proyecto->tipoProyecto->nombre ?? 'Sin tipo' }}
                </strong>
            </span>

            <span>
                Estado:
                <strong style="color: #334155;">
                    {{ ucfirst($proyecto->estado) }}
                </strong>
            </span>
        </div>
    </div>


    {{-- LISTADO DE PROGRAMACIONES --}}
    <div style="
        background: white;
        border: 1px solid #dbe3ec;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0,0,0,0.04);
    ">
        <div style="padding: 22px; border-bottom: 1px solid #e2e8f0;">
            <h2 style="margin: 0; font-size: 20px; color: #111827;">
                Evaluaciones configuradas
            </h2>
            <p style="margin: 6px 0 0; color: #64748b;">
                Consulta, modifica y administra el estado de las programaciones.
            </p>
        </div>

        @if($programaciones->count() > 0)
            <div style="overflow-x: auto;">
                <table style="
                    width: 100%;
                    border-collapse: collapse;
                    min-width: 1120px;
                ">
                    <thead style="background: #f8fafc;">
                        <tr style="color: #475569; font-size: 12px;">
                            <th style="padding: 16px; text-align: left;">EVALUACIÓN</th>
                            <th style="padding: 16px; text-align: left;">PERIODICIDAD</th>
                            <th style="padding: 16px; text-align: left;">INICIO</th>
                            <th style="padding: 16px; text-align: left;">FECHA LÍMITE</th>
                            <th style="padding: 16px; text-align: center;">CICLOS</th>
                            <th style="padding: 16px; text-align: center;">ESTADO</th>
                            <th style="padding: 16px; text-align: center;">ACCIONES</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($programaciones as $programacion)
                            @php
                                $fechaLimite = $programacion->fecha_fin ?? $proyecto->fecha_fin;

                                $colores = [
                                    'mensual' => '#dbeafe',
                                    'trimestral' => '#dcfce7',
                                    'semestral' => '#ede9fe',
                                ];

                                $textoColores = [
                                    'mensual' => '#1d4ed8',
                                    'trimestral' => '#166534',
                                    'semestral' => '#6d28d9',
                                ];

                                $periodicidad = $programacion->periodicidad;
                                $tieneCiclos = (int) $programacion->ciclos_count > 0;
                            @endphp

                            <tr style="border-top: 1px solid #e2e8f0; color: #334155; font-size: 14px;">
                                <td style="padding: 17px;">
                                    <strong>
                                        {{ $programacion->tipoActividad->nombre ?? 'Sin evaluación' }}
                                    </strong>
                                    @if($tieneCiclos)
                                        <div style="margin-top: 5px;">
                                            <span style="
                                                display: inline-block;
                                                padding: 4px 7px;
                                                border-radius: 6px;
                                                background: #f1f5f9;
                                                color: #475569;
                                                font-size: 10px;
                                            ">
                                                HISTORIAL PROTEGIDO
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                <td style="padding: 17px;">
                                    <span style="
                                        padding: 6px 11px;
                                        border-radius: 20px;
                                        font-size: 12px;
                                        background: {{ $colores[$periodicidad] ?? '#e2e8f0' }};
                                        color: {{ $textoColores[$periodicidad] ?? '#334155' }};
                                    ">
                                        {{ ucfirst($periodicidad) }}
                                    </span>
                                </td>

                                <td style="padding: 17px; white-space: nowrap;">
                                    {{ $programacion->fecha_inicio?->format('d/m/Y') ?? '—' }}
                                </td>

                                <td style="padding: 17px; white-space: nowrap;">
                                    {{ $fechaLimite ? $fechaLimite->format('d/m/Y') : 'Sin límite' }}
                                </td>

                                <td style="padding: 17px; text-align: center;">
                                    {{ $programacion->ciclos_count }}
                                </td>

                                <td style="padding: 17px; text-align: center;">
                                    <span style="
                                        padding: 5px 10px;
                                        border-radius: 20px;
                                        font-size: 12px;
                                        background: {{ $programacion->activo ? '#dcfce7' : '#fee2e2' }};
                                        color: {{ $programacion->activo ? '#166534' : '#991b1b' }};
                                    ">
                                        {{ $programacion->activo ? 'Activa' : 'Inactiva' }}
                                    </span>
                                </td>

                                <td style="padding: 14px; text-align: center;">
                                    <div style="
                                        display: flex;
                                        flex-wrap: wrap;
                                        justify-content: center;
                                        align-items: center;
                                        gap: 7px;
                                    ">
                                        @if($programacion->activo)
                                            <a href="{{ route('proyectos.programaciones.preview', [
                                                'proyecto' => $proyecto->id,
                                                'programacion' => $programacion->id,
                                            ]) }}"
                                               style="
                                                    text-decoration: none;
                                                    border: 1px solid #cbd5e1;
                                                    color: #334155;
                                                    padding: 7px 10px;
                                                    border-radius: 7px;
                                                    background: white;
                                                    font-size: 12px;
                                               ">
                                                Ver cronograma
                                            </a>
                                        @else
                                            <span style="
                                                color: #94a3b8;
                                                font-size: 11px;
                                                padding: 7px 5px;
                                            ">
                                                Vista previa no disponible
                                            </span>
                                        @endif

                                        <a href="{{ route('proyectos.programaciones.edit', [
                                            'proyecto' => $proyecto->id,
                                            'programacion' => $programacion->id,
                                        ]) }}"
                                           style="
                                                text-decoration: none;
                                                border: 1px solid #c4b5fd;
                                                color: #6d28d9;
                                                padding: 7px 11px;
                                                border-radius: 7px;
                                                background: #faf5ff;
                                                font-size: 12px;
                                           ">
                                            Editar
                                        </a>

                                        <form
                                            action="{{ route('proyectos.programaciones.estado', [
                                                'proyecto' => $proyecto->id,
                                                'programacion' => $programacion->id,
                                            ]) }}"
                                            method="POST"
                                            style="display: inline;"
                                            onsubmit="return confirm('{{ $programacion->activo ? '¿Desactivar esta programación? Los ciclos y actividades existentes se conservarán.' : '¿Reactivar esta programación? Se comprobará que no exista otra activa para la misma evaluación.' }}');"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="hidden"
                                                name="activo"
                                                value="{{ $programacion->activo ? 0 : 1 }}"
                                            >

                                            <button type="submit" style="
                                                border: 1px solid {{ $programacion->activo ? '#fca5a5' : '#86efac' }};
                                                color: {{ $programacion->activo ? '#b91c1c' : '#166534' }};
                                                background: {{ $programacion->activo ? '#fff' : '#f0fdf4' }};
                                                padding: 7px 11px;
                                                border-radius: 7px;
                                                cursor: pointer;
                                                font-size: 12px;
                                            ">
                                                {{ $programacion->activo ? 'Desactivar' : 'Reactivar' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="padding: 18px;">
                {{ $programaciones->links() }}
            </div>
        @else
            <div style="padding: 60px 20px; text-align: center;">
                <div style="font-size: 42px; margin-bottom: 12px;">📅</div>

                <h3 style="
                    color: #1e293b;
                    margin: 0 0 8px;
                    font-size: 19px;
                ">
                    No hay evaluaciones configuradas
                </h3>

                <p style="color: #64748b; margin-bottom: 22px;">
                    Comienza configurando la primera evaluación de este proyecto.
                </p>

                <a href="{{ route('proyectos.programaciones.create', $proyecto) }}"
                   style="
                        text-decoration: none;
                        color: white;
                        background: #2563eb;
                        padding: 10px 18px;
                        border-radius: 8px;
                   ">
                    + Configurar evaluación
                </a>
            </div>
        @endif
    </div>


    {{-- REGRESAR --}}
    <div style="display: flex; justify-content: flex-end; margin-top: 22px;">
        <a href="{{ route('proyectos.show', $proyecto) }}"
           style="
                text-decoration: none;
                color: #334155;
                border: 1px solid #cbd5e1;
                padding: 10px 18px;
                border-radius: 8px;
                background: white;
           ">
            ← Volver al proyecto
        </a>
    </div>

</div>

@endsection
