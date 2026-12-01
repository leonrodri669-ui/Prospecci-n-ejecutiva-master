@extends('layouts.app')

@section('content')

<div style="max-width: 1150px; margin: 0 auto; padding: 35px 25px;">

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
                color: #111827;
            ">
                Editar proyecto
            </h1>

            <p style="
                margin-top: 6px;
                color: #64748b;
            ">
                Actualiza la información registrada del proyecto.
            </p>
        </div>

        <a href="{{ route('proyectos.show', $proyecto) }}"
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


    {{-- FORMULARIO --}}
    <form action="{{ route('proyectos.update', $proyecto) }}" method="POST">

        @csrf
        @method('PUT')

        <div style="
            background: white;
            border: 1px solid #dbe3ec;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.04);
        ">

            {{-- CABECERA --}}
            <div style="
                padding: 22px;
                border-bottom: 1px solid #e2e8f0;
            ">

                <h2 style="
                    margin: 0;
                    font-size: 18px;
                    color: #111827;
                ">
                    Información del proyecto
                </h2>

                <p style="
                    margin: 6px 0 0;
                    color: #64748b;
                ">
                    Modifica los datos necesarios y guarda los cambios.
                </p>

            </div>


            {{-- CAMPOS --}}
            <div style="padding: 25px;">

                <div style="
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 22px;
                ">

                    {{-- EMPRESA --}}
                    <div>
                        <label style="display:block; margin-bottom:8px;">
                            Empresa *
                        </label>

                        <select name="empresa_id"
                                required
                                style="
                                    width:100%;
                                    padding:10px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                                    background:white;
                                ">

                            <option value="">
                                Selecciona una empresa
                            </option>

                            @foreach($empresas as $empresa)

                                <option value="{{ $empresa->id }}"
                                    {{ old('empresa_id', $proyecto->empresa_id) == $empresa->id ? 'selected' : '' }}>

                                    {{ $empresa->nombre }}

                                </option>

                            @endforeach

                        </select>

                        @error('empresa_id')
                            <div style="color:#dc2626; font-size:13px; margin-top:5px;">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- TIPO DE PROYECTO --}}
                    <div>
                        <label style="display:block; margin-bottom:8px;">
                            Tipo de proyecto *
                        </label>

                        <select name="tipo_proyecto_id"
                                required
                                style="
                                    width:100%;
                                    padding:10px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                                    background:white;
                                ">

                            <option value="">
                                Selecciona un tipo
                            </option>

                            @foreach($tiposProyecto as $tipo)

                                <option value="{{ $tipo->id }}"
                                    {{ old('tipo_proyecto_id', $proyecto->tipo_proyecto_id) == $tipo->id ? 'selected' : '' }}>

                                    {{ $tipo->nombre }}

                                </option>

                            @endforeach

                        </select>

                        @error('tipo_proyecto_id')
                            <div style="color:#dc2626; font-size:13px; margin-top:5px;">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- NOMBRE --}}
                    <div>
                        <label style="display:block; margin-bottom:8px;">
                            Nombre del proyecto *
                        </label>

                        <input type="text"
                               name="nombre"
                               value="{{ old('nombre', $proyecto->nombre) }}"
                               required
                               style="
                                    width:100%;
                                    padding:10px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                               ">

                        @error('nombre')
                            <div style="color:#dc2626; font-size:13px; margin-top:5px;">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- DESCRIPCIÓN --}}
                    <div>
                        <label style="display:block; margin-bottom:8px;">
                            Descripción
                        </label>

                        <textarea name="descripcion"
                                  rows="3"
                                  style="
                                    width:100%;
                                    padding:10px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                                    resize:vertical;
                                  ">{{ old('descripcion', $proyecto->descripcion) }}</textarea>

                    </div>


                    {{-- COMPLEJIDAD --}}
                    <div>
                        <label style="display:block; margin-bottom:8px;">
                            Complejidad *
                        </label>

                        <select name="complejidad"
                                required
                                style="
                                    width:100%;
                                    padding:10px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                                    background:white;
                                ">

                            <option value="">Selecciona una complejidad</option>

                            <option value="baja"
                                {{ old('complejidad', $proyecto->complejidad) == 'baja' ? 'selected' : '' }}>
                                Baja
                            </option>

                            <option value="media"
                                {{ old('complejidad', $proyecto->complejidad) == 'media' ? 'selected' : '' }}>
                                Media
                            </option>

                            <option value="alta"
                                {{ old('complejidad', $proyecto->complejidad) == 'alta' ? 'selected' : '' }}>
                                Alta
                            </option>

                        </select>

                    </div>


                    {{-- ESTADO --}}
                    <div>
                        <label style="display:block; margin-bottom:8px;">
                            Estado *
                        </label>

                        <select name="estado"
                                required
                                style="
                                    width:100%;
                                    padding:10px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                                    background:white;
                                ">

                            <option value="planeacion"
                                {{ old('estado', $proyecto->estado) == 'planeacion' ? 'selected' : '' }}>
                                Planeación
                            </option>

                            <option value="en_ejecucion"
                                {{ old('estado', $proyecto->estado) == 'en_ejecucion' ? 'selected' : '' }}>
                                En ejecución
                            </option>

                            <option value="finalizado"
                                {{ old('estado', $proyecto->estado) == 'finalizado' ? 'selected' : '' }}>
                                Finalizado
                            </option>

                            <option value="suspendido"
                                {{ old('estado', $proyecto->estado) == 'suspendido' ? 'selected' : '' }}>
                                Suspendido
                            </option>

                        </select>

                    </div>


                    {{-- CONSULTOR FRONT --}}
                    <div>
                        <label for="consultor_front_id" style="
                            display: block;
                            font-size: 14px;
                            color: #0f172a;
                            margin-bottom: 8px;
                        ">
                            Consultor Front
                        </label>

                        <select
                            name="consultor_front_id"
                            id="consultor_front_id"
                            style="
                                width: 100%;
                                height: 42px;
                                padding: 0 12px;
                                border: 1px solid #cbd5e1;
                                border-radius: 6px;
                                background-color: white;
                                color: #1e293b;
                                font-size: 14px;
                            "
                        >
                            <option value="">Selecciona un consultor</option>

                            @foreach($usuarios as $usuario)
                                <option
                                    value="{{ $usuario->id }}"
                                    {{ old('consultor_front_id', $proyecto->consultor_front_id) == $usuario->id ? 'selected' : '' }}
                                >
                                    {{ $usuario->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    {{-- EQUIPO TÉCNICO BACK --}}
                    <div style="grid-column: 1 / -1;">
                        <label style="display:block;font-size:14px;color:#0f172a;margin-bottom:8px;">
                            Equipo técnico Back
                        </label>
                        @php
                            $backSeleccionados = collect(old('consultores_back', $proyecto->consultoresBack->pluck('id')->all()))
                                ->map(fn ($id) => (int) $id)->all();
                        @endphp
                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:10px;border:1px solid #e2e8f0;border-radius:8px;padding:14px;">
                            @forelse($usuarios as $usuario)
                                <label style="display:flex;align-items:center;gap:10px;padding:8px;background:#f8fafc;border-radius:7px;">
                                    <input
                                        type="checkbox"
                                        name="consultores_back[]"
                                        value="{{ $usuario->id }}"
                                        {{ in_array((int) $usuario->id, $backSeleccionados, true) ? 'checked' : '' }}
                                    >
                                    <span style="font-size:14px;color:#334155;">{{ $usuario->name }}</span>
                                </label>
                            @empty
                                <p style="font-size:13px;color:#64748b;">No hay consultores disponibles.</p>
                            @endforelse
                        </div>
                        <p style="font-size:12px;color:#64748b;margin-top:7px;">
                            Puedes seleccionar varios integrantes del equipo técnico.
                        </p>
                    </div>


                    {{-- FECHA DE INICIO --}}
                    <div>
                        <label for="fecha_inicio" style="
                            display: block;
                            font-size: 14px;
                            color: #0f172a;
                            margin-bottom: 8px;
                        ">
                            Fecha de inicio
                        </label>

                        <input
                            type="date"
                            name="fecha_inicio"
                            id="fecha_inicio"
                            value="{{ old('fecha_inicio', $proyecto->fecha_inicio ? \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('Y-m-d') : '') }}"
                            style="
                                width: 100%;
                                height: 42px;
                                padding: 0 12px;
                                border: 1px solid #cbd5e1;
                                border-radius: 6px;
                                background-color: white;
                                color: #1e293b;
                                font-size: 14px;
                                box-sizing: border-box;
                            "
                        >
                    </div>


                    {{-- FECHA DE FINALIZACIÓN --}}
                    <div>
                        <label for="fecha_fin" style="
                            display: block;
                            font-size: 14px;
                            color: #0f172a;
                            margin-bottom: 8px;
                        ">
                            Fecha de finalización
                        </label>

                        <input
                            type="date"
                            name="fecha_fin"
                            id="fecha_fin"
                            value="{{ old('fecha_fin', $proyecto->fecha_fin ? \Carbon\Carbon::parse($proyecto->fecha_fin)->format('Y-m-d') : '') }}"
                            style="
                                width: 100%;
                                height: 42px;
                                padding: 0 12px;
                                border: 1px solid #cbd5e1;
                                border-radius: 6px;
                                background-color: white;
                                color: #1e293b;
                                font-size: 14px;
                                box-sizing: border-box;
                            "
                        >
                    </div>

                </div>

            </div>


            {{-- BOTONES --}}
            <div style="
                display:flex;
                justify-content:flex-end;
                gap:12px;
                padding:18px 25px;
                border-top:1px solid #e2e8f0;
                background:#f8fafc;
            ">

                <a href="{{ route('proyectos.show', $proyecto) }}"
                   style="
                        text-decoration:none;
                        color:#1e293b;
                        border:1px solid #cbd5e1;
                        padding:10px 18px;
                        border-radius:8px;
                        background:white;
                   ">
                    Cancelar
                </a>

                <button type="submit"
                        style="
                            border:none;
                            color:white;
                            background:#2563eb;
                            padding:10px 20px;
                            border-radius:8px;
                            cursor:pointer;
                        ">
                    Guardar cambios
                </button>

            </div>

        </div>

    </form>

</div>

@endsection