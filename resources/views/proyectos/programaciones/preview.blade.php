@extends('layouts.app')

@section('content')

<div style="max-width: 1300px; margin: 0 auto; padding: 20px 5px;">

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
                Previsualización del cronograma
            </h1>

            <p style="margin-top: 6px; color: #64748b;">
                Revisa las fechas y actividades antes de generar el cronograma.
            </p>
        </div>

        <a href="{{ route('proyectos.programaciones.index', $proyecto) }}"
           style="
                text-decoration: none;
                color: #334155;
                border: 1px solid #cbd5e1;
                padding: 10px 18px;
                border-radius: 8px;
                background: white;
           ">
            ← Volver
        </a>

    </div>


    {{-- MENSAJES --}}
    @if(session('success'))
        <div style="
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 18px;
        ">
            {{ session('success') }}
        </div>
    @endif


    {{-- INFORMACIÓN DEL PROYECTO --}}
    <div style="
        background: white;
        border: 1px solid #dbe3ec;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.04);
    ">

        <div style="
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 7px;
        ">
            PROYECTO
        </div>

        <h2 style="
            margin: 0;
            font-size: 21px;
            color: #111827;
        ">
            {{ $proyecto->nombre }}
        </h2>

        <div style="
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            margin-top: 13px;
            color: #64748b;
            font-size: 14px;
        ">

            <span>
                Empresa:
                <strong>
                    {{ $proyecto->empresa->nombre ?? 'Sin empresa' }}
                </strong>
            </span>

            <span>
                Tipo:
                <strong>
                    {{ $proyecto->tipoProyecto->nombre ?? 'Sin tipo' }}
                </strong>
            </span>

            <span>
                Evaluación:
                <strong>
                    {{ $programacion->tipoActividad->nombre }}
                </strong>
            </span>

        </div>

    </div>


    {{-- RESUMEN DE PROGRAMACIÓN --}}
    <div style="
        background: white;
        border: 1px solid #dbe3ec;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.04);
    ">

        <h2 style="
            margin: 0 0 20px;
            color: #111827;
            font-size: 19px;
        ">
            Resumen de programación
        </h2>

        <div style="
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 20px;
        ">

            {{-- PERIODICIDAD --}}
            <div>
                <div style="font-size: 12px; color: #94a3b8;">
                    PERIODICIDAD
                </div>

                <div style="
                    margin-top: 7px;
                    color: #1d4ed8;
                    font-weight: 600;
                ">
                    {{ ucfirst($programacion->periodicidad) }}
                </div>
            </div>


            {{-- FECHA INICIO --}}
            <div>
                <div style="font-size: 12px; color: #94a3b8;">
                    FECHA DE INICIO
                </div>

                <div style="margin-top: 7px; color: #334155;">
                    {{ $programacion->fecha_inicio->format('d/m/Y') }}
                </div>
            </div>


            {{-- FECHA LÍMITE --}}
            <div>
                <div style="font-size: 12px; color: #94a3b8;">
                    FECHA LÍMITE
                </div>

                <div style="margin-top: 7px; color: #334155;">
                    {{ $fechaLimite
                        ? \Carbon\Carbon::parse($fechaLimite)->format('d/m/Y')
                        : 'Sin límite definido' }}
                </div>
            </div>


            {{-- CANTIDAD DE CICLOS --}}
            <div>
                <div style="font-size: 12px; color: #94a3b8;">
                    CICLOS PREVISTOS
                </div>

                <div style="
                    margin-top: 7px;
                    font-size: 23px;
                    font-weight: 600;
                    color: #2563eb;
                ">
                    {{ count($ciclos) }}
                </div>
            </div>

        </div>


        {{-- DURACIÓN DE FASES --}}
        <div style="
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            padding-top: 18px;
            margin-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 13px;
        ">

            <span>
                Planeación:
                <strong style="color: #334155;">
                    {{ $programacion->duracion_planeacion_dias }} días
                </strong>
            </span>

            <span>
                Ejecución:
                <strong style="color: #334155;">
                    {{ $programacion->duracion_ejecucion_dias }} días
                </strong>
            </span>

            <span>
                Reporteo:
                <strong style="color: #334155;">
                    {{ $programacion->duracion_reporte_dias }} días
                </strong>
            </span>

        </div>

    </div>


    {{-- CRONOGRAMA --}}
    <div style="
        background: white;
        border: 1px solid #dbe3ec;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0,0,0,0.04);
    ">

        <div style="
            padding: 22px;
            border-bottom: 1px solid #e2e8f0;
        ">

            <h2 style="
                margin: 0;
                color: #111827;
                font-size: 20px;
            ">
                Ciclos y actividades previstas
            </h2>

            <p style="margin: 6px 0 0; color: #64748b;">
                Revisa las tres fases que se crearán para cada ciclo.
            </p>

        </div>


        @if(count($ciclos) > 0)

            <div style="padding: 22px;">

                @foreach($ciclos as $ciclo)

                    <div style="
                        border: 1px solid #dbe3ec;
                        border-radius: 10px;
                        margin-bottom: 22px;
                        overflow: hidden;
                    ">

                        {{-- CABECERA DEL CICLO --}}
                        <div style="
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            flex-wrap: wrap;
                            gap: 10px;
                            padding: 16px 20px;
                            background: #f8fafc;
                            border-bottom: 1px solid #e2e8f0;
                        ">

                            <div>

                                <h3 style="
                                    margin: 0;
                                    font-size: 18px;
                                    color: #1e293b;
                                ">
                                    {{ $ciclo['etiqueta'] }}
                                </h3>

                                <span style="
                                    font-size: 12px;
                                    color: #94a3b8;
                                ">
                                    Año operativo: {{ $ciclo['anio'] }}
                                </span>

                            </div>

                            <span style="
                                padding: 6px 11px;
                                border-radius: 20px;
                                background: #dbeafe;
                                color: #1d4ed8;
                                font-size: 12px;
                            ">
                                3 actividades previstas
                            </span>

                        </div>


                        {{-- FASES --}}
                        <div style="
                            display: grid;
                            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
                            gap: 15px;
                            padding: 18px;
                        ">


                            {{-- PLANEACIÓN --}}
                            <div style="
                                background: #eff6ff;
                                border: 1px solid #bfdbfe;
                                border-radius: 9px;
                                padding: 16px;
                            ">

                                <div style="
                                    font-size: 12px;
                                    color: #1d4ed8;
                                    font-weight: 600;
                                    margin-bottom: 10px;
                                ">
                                    01 · PLANEACIÓN
                                </div>

                                <div style="
                                    font-size: 14px;
                                    color: #1e293b;
                                    font-weight: 600;
                                ">
                                    {{ $ciclo['fecha_planeacion_inicio'] }}
                                </div>

                                <div style="
                                    font-size: 13px;
                                    color: #64748b;
                                    margin-top: 4px;
                                ">
                                    hasta
                                </div>

                                <div style="
                                    font-size: 14px;
                                    color: #1e293b;
                                    font-weight: 600;
                                ">
                                    {{ $ciclo['fecha_planeacion_fin'] }}
                                </div>

                                <div style="
                                    margin-top: 12px;
                                    font-size: 12px;
                                    color: #1d4ed8;
                                ">
                                    {{ $programacion->duracion_planeacion_dias }} días
                                </div>

                            </div>


                            {{-- EJECUCIÓN --}}
                            <div style="
                                background: #f0fdf4;
                                border: 1px solid #bbf7d0;
                                border-radius: 9px;
                                padding: 16px;
                            ">

                                <div style="
                                    font-size: 12px;
                                    color: #15803d;
                                    font-weight: 600;
                                    margin-bottom: 10px;
                                ">
                                    02 · EJECUCIÓN
                                </div>

                                <div style="
                                    font-size: 14px;
                                    color: #1e293b;
                                    font-weight: 600;
                                ">
                                    {{ $ciclo['fecha_ejecucion_inicio_programada'] }}
                                </div>

                                <div style="
                                    font-size: 13px;
                                    color: #64748b;
                                    margin-top: 4px;
                                ">
                                    hasta
                                </div>

                                <div style="
                                    font-size: 14px;
                                    color: #1e293b;
                                    font-weight: 600;
                                ">
                                    {{ $ciclo['fecha_ejecucion_fin_programada'] }}
                                </div>

                                <div style="
                                    margin-top: 12px;
                                    font-size: 12px;
                                    color: #15803d;
                                ">
                                    {{ $programacion->duracion_ejecucion_dias }} días
                                </div>

                            </div>


                            {{-- REPORTEO --}}
                            <div style="
                                background: #fff7ed;
                                border: 1px solid #fed7aa;
                                border-radius: 9px;
                                padding: 16px;
                            ">

                                <div style="
                                    font-size: 12px;
                                    color: #c2410c;
                                    font-weight: 600;
                                    margin-bottom: 10px;
                                ">
                                    03 · REPORTEO
                                </div>

                                <div style="
                                    font-size: 14px;
                                    color: #1e293b;
                                    font-weight: 600;
                                ">
                                    {{ $ciclo['fecha_reporte_inicio'] }}
                                </div>

                                <div style="
                                    font-size: 13px;
                                    color: #64748b;
                                    margin-top: 4px;
                                ">
                                    hasta
                                </div>

                                <div style="
                                    font-size: 14px;
                                    color: #1e293b;
                                    font-weight: 600;
                                ">
                                    {{ $ciclo['fecha_reporte_fin'] }}
                                </div>

                                <div style="
                                    margin-top: 12px;
                                    font-size: 12px;
                                    color: #c2410c;
                                ">
                                    {{ $programacion->duracion_reporte_dias }} días
                                </div>

                            </div>

                        </div>

                        {{-- RESPONSABLE DEL CICLO --}}
                        @php
                            $claveCiclo = $ciclo['anio'] . ':' . $ciclo['numero_ciclo'];
                            $cicloExistente = $ciclosExistentes->get($claveCiclo);
                        @endphp
                        <div style="padding:16px 18px;background:#faf9ff;border-top:1px solid #e2e8f0;">
                            <label for="responsable_ciclo_{{ $ciclo['anio'] }}_{{ $ciclo['numero_ciclo'] }}" style="display:block;font-size:13px;font-weight:600;color:#334155;margin-bottom:8px;">
                                Responsable de {{ $ciclo['etiqueta'] }}
                            </label>

                            @if($cicloExistente)
                                <div style="font-size:14px;color:#334155;">
                                    {{ $cicloExistente->responsable?->name ?? 'Pendiente de asignación' }}
                                    <span style="font-size:12px;color:#64748b;">· Ciclo ya generado. Para cambiarlo, utiliza la asignación del ciclo en Actividades.</span>
                                </div>
                            @else
                                <select
                                    id="responsable_ciclo_{{ $ciclo['anio'] }}_{{ $ciclo['numero_ciclo'] }}"
                                    name="responsables[{{ $ciclo['anio'] }}][{{ $ciclo['numero_ciclo'] }}]"
                                    form="generar-cronograma"
                                    required
                                    style="width:100%;max-width:520px;padding:11px;border:1px solid #cbd5e1;border-radius:8px;background:white;"
                                >
                                    <option value="">Selecciona el responsable del ciclo</option>
                                    @foreach($responsables as $responsable)
                                        <option value="{{ $responsable->id }}" {{ (string) old('responsables.' . $ciclo['anio'] . '.' . $ciclo['numero_ciclo']) === (string) $responsable->id ? 'selected' : '' }}>
                                            {{ $responsable->name }}{{ $responsable->esAdministrador() ? ' — Administrador' : ' — Pentester / ASV' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('responsables.' . $ciclo['anio'] . '.' . $ciclo['numero_ciclo'])
                                    <p style="margin:6px 0 0;color:#dc2626;font-size:12px;">{{ $message }}</p>
                                @enderror
                                <p style="margin:7px 0 0;color:#64748b;font-size:12px;">El responsable se asignará automáticamente a las tres actividades del ciclo.</p>
                            @endif
                        </div>

                    </div>

                @endforeach

            </div>


            {{-- AVISO --}}
            <div style="
                margin: 0 22px 22px;
                background: #eff6ff;
                border: 1px solid #bfdbfe;
                color: #1e40af;
                border-radius: 8px;
                padding: 16px;
                font-size: 13px;
            ">

                <strong>Importante:</strong>

                La siguiente acción guardará los ciclos y sus actividades
                en la base de datos. Las actividades manuales existentes
                no serán eliminadas ni sobrescritas.

            </div>


            {{-- CONFIRMAR GENERACIÓN --}}
            <div style="
                display: flex;
                justify-content: flex-end;
                flex-wrap: wrap;
                gap: 12px;
                padding: 18px 22px;
                background: #f8fafc;
                border-top: 1px solid #e2e8f0;
            ">

                <a href="{{ route('proyectos.programaciones.index', $proyecto) }}"
                   style="
                        text-decoration: none;
                        color: #334155;
                        border: 1px solid #cbd5e1;
                        background: white;
                        padding: 11px 19px;
                        border-radius: 8px;
                   ">
                    Cancelar
                </a>


                <form
                    id="generar-cronograma"
                    action="{{ route(
                        'proyectos.programaciones.generate',
                        [
                            'proyecto' => $proyecto->id,
                            'programacion' => $programacion->id
                        ]
                    ) }}"
                    method="POST"
                    onsubmit="return confirm('¿Confirmas la generación de los ciclos y sus actividades con los responsables seleccionados?');"
                >

                    @csrf

                    <button type="submit"
                            style="
                                border: none;
                                color: white;
                                background: #2563eb;
                                padding: 12px 22px;
                                border-radius: 8px;
                                cursor: pointer;
                                font-weight: 600;
                            ">
                        Confirmar y generar cronograma
                    </button>

                </form>

            </div>

        @else

            {{-- SIN CICLOS --}}
            <div style="
                padding: 55px 20px;
                text-align: center;
            ">

                <div style="font-size: 42px; margin-bottom: 12px;">
                    📅
                </div>

                <h3 style="
                    color: #1e293b;
                    font-size: 19px;
                    margin: 0 0 8px;
                ">
                    No hay ciclos dentro de la vigencia
                </h3>

                <p style="
                    color: #64748b;
                    margin-bottom: 20px;
                ">
                    Revisa las fechas y la duración configurada para esta evaluación.
                </p>

                <a href="{{ route('proyectos.programaciones.index', $proyecto) }}"
                   style="
                        display: inline-block;
                        text-decoration: none;
                        background: #2563eb;
                        color: white;
                        padding: 10px 18px;
                        border-radius: 8px;
                   ">
                    Volver a programaciones
                </a>

            </div>

        @endif

    </div>

</div>

@endsection
