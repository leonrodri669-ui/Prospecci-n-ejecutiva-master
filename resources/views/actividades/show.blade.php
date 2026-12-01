@extends('layouts.app')

@section('content')

<div style="max-width: 1100px; margin: 0 auto; padding: 30px 0;">

    {{-- ENCABEZADO --}}
    <div style="
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 25px;
    ">
        <div>
            <h1 style="
                margin: 0;
                font-size: 28px;
                color: #0f172a;
            ">
                Detalle de la actividad
            </h1>

            <p style="
                margin-top: 6px;
                color: #64748b;
            ">
                Consulta la información registrada de la actividad.
            </p>
        </div>

        <a href="{{ route('actividades.index') }}"
           style="
                padding: 10px 16px;
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                background: white;
                color: #0f172a;
                text-decoration: none;
           ">
            ← Volver
        </a>
    </div>


    {{-- TARJETA PRINCIPAL --}}
    <div style="
        background: white;
        border: 1px solid #dbe3ee;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0,0,0,0.04);
    ">

        {{-- CABECERA --}}
        <div style="
            padding: 22px;
            border-bottom: 1px solid #dbe3ee;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        ">

            <div>
                <h2 style="
                    margin: 0;
                    font-size: 20px;
                    color: #0f172a;
                ">
                    {{ $actividad->nombre }}
                </h2>

                <p style="
                    margin: 6px 0 0;
                    color: #64748b;
                ">
                    {{ $actividad->tipoActividad->nombre ?? 'Sin tipo' }}
                </p>
            </div>


            {{-- ESTADO --}}
            <span style="
                padding: 7px 13px;
                border-radius: 20px;
                font-size: 12px;
                background:
                    {{ $actividad->estado === 'Finalizado'
                        ? '#dcfce7'
                        : ($actividad->estado === 'Suspendido'
                            ? '#fee2e2'
                            : '#dbeafe') }};
                color:
                    {{ $actividad->estado === 'Finalizado'
                        ? '#166534'
                        : ($actividad->estado === 'Suspendido'
                            ? '#991b1b'
                            : '#1d4ed8') }};
            ">
                {{ $actividad->estado }}
            </span>

        </div>


        {{-- INFORMACIÓN --}}
        <div style="padding: 28px;">

            <div style="
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 28px 60px;
            ">

                {{-- PROYECTO --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 6px;
                    ">
                        PROYECTO
                    </div>

                    <div style="color: #1e293b;">
                        {{ $actividad->proyecto->nombre ?? 'Sin proyecto' }}
                    </div>
                </div>


                {{-- TIPO --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 6px;
                    ">
                        TIPO DE ACTIVIDAD
                    </div>

                    <div style="color: #1e293b;">
                        {{ $actividad->tipoActividad->nombre ?? 'Sin tipo' }}
                    </div>
                </div>


                {{-- RESPONSABLE --}}
                <div>
                    <div style="font-size:12px;color:#94a3b8;margin-bottom:6px;">
                        RESPONSABLE
                    </div>
                    <div style="color:#1e293b;">
                        {{ $actividad->responsable?->name ?? 'Pendiente de asignación' }}
                    </div>
                </div>


                {{-- PRIORIDAD --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 6px;
                    ">
                        PRIORIDAD
                    </div>

                    <div style="color: #1e293b;">
                        {{ $actividad->prioridad }}
                    </div>
                </div>


                {{-- ESTADO --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 6px;
                    ">
                        ESTADO
                    </div>

                    <div style="color: #1e293b;">
                        {{ $actividad->estado }}
                    </div>
                </div>


                {{-- AVANCE --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 8px;
                    ">
                        AVANCE
                    </div>

                    <div style="
                        display: flex;
                        align-items: center;
                        gap: 12px;
                    ">

                        <div style="
                            flex: 1;
                            max-width: 250px;
                            height: 8px;
                            background: #e2e8f0;
                            border-radius: 10px;
                            overflow: hidden;
                        ">
                            <div style="
                                width: {{ $actividad->porcentaje ?? 0 }}%;
                                height: 100%;
                                background: #2563eb;
                                border-radius: 10px;
                            "></div>
                        </div>

                        <span style="
                            font-size: 14px;
                            color: #475569;
                        ">
                            {{ $actividad->porcentaje ?? 0 }}%
                        </span>

                    </div>
                </div>


                {{-- FECHA INICIO --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 6px;
                    ">
                        FECHA DE INICIO
                    </div>

                    <div style="color: #1e293b;">
                        {{ $actividad->fecha_inicio
                            ? $actividad->fecha_inicio->format('d/m/Y')
                            : 'No definida' }}
                    </div>
                </div>


                {{-- FECHA FINAL --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 6px;
                    ">
                        FECHA DE FINALIZACIÓN
                    </div>

                    <div style="color: #1e293b;">
                        {{ $actividad->fecha_fin
                            ? $actividad->fecha_fin->format('d/m/Y')
                            : 'No definida' }}
                    </div>
                </div>

            </div>


            {{-- SEPARADOR --}}
            <div style="
                margin: 28px 0 22px;
                border-top: 1px solid #dbe3ee;
            "></div>


            {{-- DESCRIPCIÓN --}}
            <div>

                <div style="
                    font-size: 12px;
                    color: #94a3b8;
                    margin-bottom: 8px;
                ">
                    DESCRIPCIÓN
                </div>

                <div style="
                    padding: 18px;
                    background: #f8fafc;
                    border-radius: 8px;
                    color: #334155;
                    line-height: 1.6;
                ">
                    {{ $actividad->descripcion ?: 'Sin descripción registrada.' }}
                </div>

            </div>

        </div>


        {{-- FECHAS DE REGISTRO --}}
        <div style="
            padding: 16px 22px;
            background: #f8fafc;
            border-top: 1px solid #dbe3ee;
            display: flex;
            justify-content: space-between;
            color: #64748b;
            font-size: 12px;
        ">

            <div>
                Registrada:
                {{ $actividad->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}
            </div>

            <div>
                Última actualización:
                {{ $actividad->updated_at?->format('d/m/Y H:i') ?? 'No disponible' }}
            </div>

        </div>

    </div>


    {{-- BOTONES --}}
    <div style="
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    ">

        {{-- VOLVER --}}
        <a href="{{ route('actividades.index') }}"
        style="
                padding: 10px 18px;
                border: 1px solid #cbd5e1;
                border-radius: 7px;
                background: white;
                color: #334155;
                text-decoration: none;
        ">
            Volver
        </a>

        {{-- EDITAR SOLAMENTE ACTIVIDADES MANUALES --}}
        @if(is_null($actividad->ciclo_proyecto_id))

            <a href="{{ route('actividades.edit', $actividad) }}"
            style="
                    padding: 10px 18px;
                    border-radius: 7px;
                    background: #2563eb;
                    color: white;
                    text-decoration: none;
            ">
                Editar actividad
            </a>

        @else

            <span style="
                padding: 10px 18px;
                border-radius: 7px;
                background: #ede9fe;
                color: #6d28d9;
                font-size: 13px;
                font-weight: 600;
            ">
                Actividad automática
            </span>

        @endif

    </div>

</div>

@endsection