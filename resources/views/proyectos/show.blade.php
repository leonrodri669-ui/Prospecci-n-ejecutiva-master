@extends('layouts.app')

@section('content')

<div style="max-width: 1150px; margin: 0 auto; padding: 35px 25px;">

    {{-- ENCABEZADO --}}
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px;">

        <div>
            <h1 style="margin: 0; font-size: 28px; color: #111827;">
                Detalle del proyecto
            </h1>

            <p style="margin-top: 6px; color: #64748b;">
                Consulta la información registrada del proyecto.
            </p>
        </div>

        <a href="{{ route('proyectos.index') }}"
           style="
                text-decoration: none;
                color: #1e293b;
                border: 1px solid #cbd5e1;
                padding: 9px 18px;
                border-radius: 8px;
                background: white;
           ">
            ← Volver
        </a>

    </div>


    {{-- TARJETA PRINCIPAL --}}
    <div style="
        background: white;
        border: 1px solid #dbe3ec;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0,0,0,0.04);
    ">

        {{-- CABECERA DE LA TARJETA --}}
        <div style="
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px;
            border-bottom: 1px solid #e2e8f0;
        ">

            <div>
                <h2 style="
                    margin: 0;
                    font-size: 21px;
                    color: #111827;
                ">
                    {{ $proyecto->nombre }}
                </h2>

                <p style="
                    margin: 6px 0 0;
                    color: #64748b;
                ">
                    {{ $proyecto->tipoProyecto->nombre ?? 'Sin tipo de proyecto' }}
                </p>
            </div>


            {{-- ESTADO --}}
            <span style="
                padding: 6px 13px;
                border-radius: 20px;
                font-size: 13px;
                background: #dbeafe;
                color: #1d4ed8;
            ">
                {{ ucfirst($proyecto->estado) }}
            </span>

        </div>


        {{-- INFORMACIÓN --}}
        <div style="padding: 25px;">

            <div style="
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 28px 60px;
            ">

                {{-- EMPRESA --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 6px;
                    ">
                        EMPRESA
                    </div>

                    <div style="color: #1e293b;">
                        {{ $proyecto->empresa->nombre ?? 'Sin empresa' }}
                    </div>
                </div>


                {{-- TIPO --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 6px;
                    ">
                        TIPO DE PROYECTO
                    </div>

                    <div style="color: #1e293b;">
                        {{ $proyecto->tipoProyecto->nombre ?? 'Sin tipo' }}
                    </div>
                </div>


                {{-- COMPLEJIDAD --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 6px;
                    ">
                        COMPLEJIDAD
                    </div>

                    <div style="color: #1e293b;">
                        {{ ucfirst($proyecto->complejidad) }}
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
                        {{ ucfirst($proyecto->estado) }}
                    </div>
                </div>


                {{-- CONSULTOR FRONT --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 6px;
                    ">
                        CONSULTOR FRONT
                    </div>

                    <div style="color: #1e293b;">
                        {{ $proyecto->consultorFront?->name ?? 'No asignado' }}
                    </div>
                </div>
                {{-- EQUIPO TÉCNICO BACK --}}
                <div>
                    <div style="font-size:12px;color:#94a3b8;margin-bottom:6px;">
                        EQUIPO TÉCNICO BACK
                    </div>
                    <div style="color:#1e293b;">
                        @forelse($proyecto->consultoresBack as $back)
                            <div style="margin-bottom:5px;">{{ $back->name }}</div>
                        @empty
                            No asignado
                        @endforelse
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
                        {{ $proyecto->fecha_inicio
                            ? \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y')
                            : 'No definida' }}
                    </div>
                </div>


                {{-- FECHA FIN --}}
                <div>
                    <div style="
                        font-size: 12px;
                        color: #94a3b8;
                        margin-bottom: 6px;
                    ">
                        FECHA DE FINALIZACIÓN
                    </div>

                    <div style="color: #1e293b;">
                        {{ $proyecto->fecha_fin
                            ? \Carbon\Carbon::parse($proyecto->fecha_fin)->format('d/m/Y')
                            : 'No definida' }}
                    </div>
                </div>

            </div>


            {{-- DESCRIPCIÓN --}}
            <div style="
                margin-top: 30px;
                padding-top: 22px;
                border-top: 1px solid #e2e8f0;
            ">

                <div style="
                    font-size: 12px;
                    color: #94a3b8;
                    margin-bottom: 10px;
                ">
                    DESCRIPCIÓN
                </div>

                <div style="
                    background: #f8fafc;
                    padding: 18px;
                    border-radius: 8px;
                    color: #334155;
                ">
                    {{ $proyecto->descripcion ?? 'Sin descripción.' }}
                </div>

            </div>

        </div>


        {{-- PIE DE TARJETA --}}
        <div style="
            display: grid;
            grid-template-columns: 1fr 1fr;
            padding: 18px 22px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
        ">

            <div>
                Registrado:
                {{ $proyecto->created_at
                    ? $proyecto->created_at->format('d/m/Y H:i')
                    : '—' }}
            </div>

            <div style="text-align: right;">
                Última actualización:
                {{ $proyecto->updated_at
                    ? $proyecto->updated_at->format('d/m/Y H:i')
                    : '—' }}
            </div>

        </div>

    </div>


    {{-- BOTONES --}}
    <div style="
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 22px;
    ">

        <a href="{{ route('proyectos.index') }}"
           style="
                text-decoration: none;
                color: #1e293b;
                border: 1px solid #cbd5e1;
                padding: 10px 18px;
                border-radius: 8px;
                background: white;
           ">
            Volver
        </a>


        <a href="{{ route('proyectos.programaciones.index', $proyecto) }}"
        style="
                text-decoration: none;
                color: white;
                background: #0f766e;
                padding: 10px 18px;
                border-radius: 8px;
        ">
            Administrar evaluaciones
        </a>


        <a href="{{ route('proyectos.edit', $proyecto) }}"
           style="
                text-decoration: none;
                color: white;
                background: #2563eb;
                padding: 10px 18px;
                border-radius: 8px;
           ">
            Editar proyecto
        </a>

    </div>

</div>

@endsection