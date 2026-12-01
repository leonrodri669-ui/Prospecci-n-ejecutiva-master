@extends('layouts.app')

@section('content')

<div style="max-width: 1150px; margin: 0 auto; padding: 20px 5px;">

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
                Editar programación
            </h1>
            <p style="margin-top: 6px; color: #64748b;">
                Actualiza la configuración de la evaluación o sus observaciones.
            </p>
        </div>

        <a href="{{ route('proyectos.programaciones.index', $proyecto) }}"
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


    {{-- MENSAJES DE VALIDACIÓN --}}
    @if($errors->any())
        <div style="
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 18px;
        ">
            <strong>Revisa los siguientes datos:</strong>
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

        <div style="display: flex; flex-wrap: wrap; gap: 25px; margin-top: 12px; color: #64748b; font-size: 14px;">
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
                Ciclos generados:
                <strong style="color: #334155;">{{ $ciclosCount }}</strong>
            </span>
        </div>
    </div>


    {{-- AVISO SEGÚN HISTORIAL --}}
    @if($tieneCiclos)
        <div style="
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #9a3412;
            padding: 16px 18px;
            border-radius: 9px;
            margin-bottom: 22px;
        ">
            <strong>Configuración protegida por historial.</strong>
            <p style="margin: 6px 0 0; font-size: 13px;">
                Esta programación ya tiene {{ $ciclosCount }} ciclo(s) generado(s).
                Para conservar las fechas, los porcentajes y el historial, no se pueden
                cambiar el tipo de evaluación, la periodicidad, la vigencia ni las duraciones.
                En esta pantalla solamente puedes modificar las observaciones.
            </p>
        </div>
    @else
        <div style="
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 13px;
        ">
            Esta programación todavía no tiene ciclos. Puedes modificar su configuración.
            Antes de guardar, el sistema comprobará que la combinación y las fechas permitan
            generar al menos un ciclo completo.
        </div>
    @endif


    {{-- FORMULARIO --}}
    <form
        action="{{ route('proyectos.programaciones.update', [
            'proyecto' => $proyecto->id,
            'programacion' => $programacion->id,
        ]) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div style="
            background: white;
            border: 1px solid #dbe3ec;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.04);
        ">
            <div style="padding: 22px; border-bottom: 1px solid #e2e8f0;">
                <h2 style="margin: 0; font-size: 20px; color: #111827;">
                    Información de la evaluación
                </h2>
                <p style="margin: 6px 0 0; color: #64748b;">
                    {{ $tieneCiclos ? 'La configuración histórica es de solo lectura.' : 'Modifica los parámetros de la evaluación.' }}
                </p>
            </div>

            <div style="padding: 25px;">
                @if(!$tieneCiclos)
                    {{-- CONFIGURACIÓN EDITABLE SIN CICLOS --}}
                    <h3 style="margin: 0 0 20px; color: #334155; font-size: 16px;">
                        1. Configuración de evaluación
                    </h3>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 22px;">
                        <div>
                            <label for="tipo_actividad_id" style="display: block; margin-bottom: 8px; color: #334155;">
                                Tipo de evaluación *
                            </label>
                            <select id="tipo_actividad_id" name="tipo_actividad_id" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: white;">
                                @foreach($tiposActividad as $tipo)
                                    <option value="{{ $tipo->id }}" {{ old('tipo_actividad_id', $programacion->tipo_actividad_id) == $tipo->id ? 'selected' : '' }}>
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tipo_actividad_id')
                                <p style="color: #dc2626; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="periodicidad" style="display: block; margin-bottom: 8px; color: #334155;">
                                Periodicidad *
                            </label>
                            <select id="periodicidad" name="periodicidad" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: white;">
                                @foreach($periodicidades as $valor => $nombre)
                                    <option value="{{ $valor }}" {{ old('periodicidad', $programacion->periodicidad) === $valor ? 'selected' : '' }}>
                                        {{ $nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('periodicidad')
                                <p style="color: #dc2626; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div style="margin-top: 32px; padding-top: 25px; border-top: 1px solid #e2e8f0;">
                        <h3 style="margin: 0 0 20px; color: #334155; font-size: 16px;">
                            2. Vigencia de la programación
                        </h3>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 22px;">
                            <div>
                                <label for="fecha_inicio" style="display: block; margin-bottom: 8px; color: #334155;">
                                    Fecha de inicio *
                                </label>
                                <input
                                    type="date"
                                    id="fecha_inicio"
                                    name="fecha_inicio"
                                    value="{{ old('fecha_inicio', $programacion->fecha_inicio?->format('Y-m-d')) }}"
                                    min="{{ $proyecto->fecha_inicio?->format('Y-m-d') }}"
                                    required
                                    style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;"
                                >
                                @error('fecha_inicio')
                                    <p style="color: #dc2626; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="fecha_fin" style="display: block; margin-bottom: 8px; color: #334155;">
                                    Fecha de finalización
                                </label>
                                <input
                                    type="date"
                                    id="fecha_fin"
                                    name="fecha_fin"
                                    value="{{ old('fecha_fin', $programacion->fecha_fin?->format('Y-m-d')) }}"
                                    min="{{ old('fecha_inicio', $programacion->fecha_inicio?->format('Y-m-d')) }}"
                                    style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;"
                                >
                                @error('fecha_fin')
                                    <p style="color: #dc2626; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                                @enderror
                                <p style="font-size: 12px; color: #94a3b8; margin-top: 6px;">
                                    Si queda vacía, se utilizará la fecha de finalización del proyecto.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 32px; padding-top: 25px; border-top: 1px solid #e2e8f0;">
                        <h3 style="margin: 0 0 8px; color: #334155; font-size: 16px;">
                            3. Duración de las fases
                        </h3>
                        <p style="color: #64748b; font-size: 13px; margin: 0 0 20px;">
                            Define cuántos días tendrá cada etapa de evaluación.
                        </p>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 22px;">
                            <div>
                                <label for="duracion_planeacion_dias" style="display: block; margin-bottom: 8px; color: #334155;">
                                    Planeación (días) *
                                </label>
                                <input type="number" id="duracion_planeacion_dias" name="duracion_planeacion_dias" value="{{ old('duracion_planeacion_dias', $programacion->duracion_planeacion_dias) }}" min="1" max="365" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                                @error('duracion_planeacion_dias')
                                    <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="duracion_ejecucion_dias" style="display: block; margin-bottom: 8px; color: #334155;">
                                    Ejecución (días) *
                                </label>
                                <input type="number" id="duracion_ejecucion_dias" name="duracion_ejecucion_dias" value="{{ old('duracion_ejecucion_dias', $programacion->duracion_ejecucion_dias) }}" min="1" max="365" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                                @error('duracion_ejecucion_dias')
                                    <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="duracion_reporte_dias" style="display: block; margin-bottom: 8px; color: #334155;">
                                    Reporteo (días) *
                                </label>
                                <input type="number" id="duracion_reporte_dias" name="duracion_reporte_dias" value="{{ old('duracion_reporte_dias', $programacion->duracion_reporte_dias) }}" min="1" max="365" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                                @error('duracion_reporte_dias')
                                    <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                @else
                    {{-- CONFIGURACIÓN DE SOLO LECTURA CUANDO EXISTE HISTORIAL --}}
                    <h3 style="margin: 0 0 18px; color: #334155; font-size: 16px;">
                        Configuración histórica (solo lectura)
                    </h3>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
                            <div style="font-size: 11px; color: #94a3b8;">EVALUACIÓN</div>
                            <strong>{{ $programacion->tipoActividad->nombre ?? 'Sin evaluación' }}</strong>
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
                            <div style="font-size: 11px; color: #94a3b8;">PERIODICIDAD</div>
                            <strong>{{ ucfirst($programacion->periodicidad) }}</strong>
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
                            <div style="font-size: 11px; color: #94a3b8;">FECHA DE INICIO</div>
                            <strong>{{ $programacion->fecha_inicio?->format('d/m/Y') ?? '—' }}</strong>
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
                            <div style="font-size: 11px; color: #94a3b8;">FECHA DE FIN PROPIA</div>
                            <strong>{{ $programacion->fecha_fin?->format('d/m/Y') ?? 'Usa el límite del proyecto' }}</strong>
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
                            <div style="font-size: 11px; color: #94a3b8;">PLANEACIÓN</div>
                            <strong>{{ $programacion->duracion_planeacion_dias }} días</strong>
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
                            <div style="font-size: 11px; color: #94a3b8;">EJECUCIÓN</div>
                            <strong>{{ $programacion->duracion_ejecucion_dias }} días</strong>
                        </div>
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
                            <div style="font-size: 11px; color: #94a3b8;">REPORTEO</div>
                            <strong>{{ $programacion->duracion_reporte_dias }} días</strong>
                        </div>
                    </div>
                @endif

                {{-- OBSERVACIONES --}}
                <div style="margin-top: 32px; padding-top: 25px; border-top: 1px solid #e2e8f0;">
                    <h3 style="margin: 0 0 15px; color: #334155; font-size: 16px;">
                        {{ $tieneCiclos ? 'Observaciones (editable)' : '4. Observaciones' }}
                    </h3>

                    <textarea
                        name="observaciones"
                        rows="4"
                        maxlength="5000"
                        placeholder="Escribe información adicional sobre esta programación..."
                        style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; resize: vertical;"
                    >{{ old('observaciones', $programacion->observaciones) }}</textarea>

                    @error('observaciones')
                        <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- PIE --}}
            <div style="
                display: flex;
                justify-content: flex-end;
                flex-wrap: wrap;
                gap: 12px;
                padding: 18px 22px;
                border-top: 1px solid #e2e8f0;
                background: #f8fafc;
            ">
                <a href="{{ route('proyectos.programaciones.index', $proyecto) }}"
                   style="text-decoration: none; color: #334155; border: 1px solid #cbd5e1; padding: 11px 20px; border-radius: 8px; background: white;">
                    Cancelar
                </a>

                <button type="submit" style="border: none; color: white; background: #2563eb; padding: 11px 22px; border-radius: 8px; cursor: pointer; font-weight: 500;">
                    {{ $tieneCiclos ? 'Guardar observaciones' : 'Guardar cambios' }}
                </button>
            </div>
        </div>
    </form>
</div>

@endsection
