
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
                Nueva programación
            </h1>

            <p style="margin-top: 6px; color: #64748b;">
                Configura una evaluación periódica para el proyecto.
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


    {{-- INFORMACIÓN DEL PROYECTO --}}
    <div style="
        background: white;
        border: 1px solid #dbe3ec;
        border-radius: 12px;
        padding: 20px 22px;
        margin-bottom: 22px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.04);
    ">

        <div style="
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 6px;
        ">
            PROYECTO
        </div>

        <h2 style="
            margin: 0;
            font-size: 20px;
            color: #111827;
        ">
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
                Inicio:
                <strong style="color: #334155;">
                    {{ $proyecto->fecha_inicio
                        ? $proyecto->fecha_inicio->format('d/m/Y')
                        : 'No definido' }}
                </strong>
            </span>

            <span>
                Finalización:
                <strong style="color: #334155;">
                    {{ $proyecto->fecha_fin
                        ? $proyecto->fecha_fin->format('d/m/Y')
                        : 'Sin límite definido' }}
                </strong>
            </span>

        </div>

    </div>


    {{-- FORMULARIO --}}
    <form
        action="{{ route('proyectos.programaciones.store', $proyecto) }}"
        method="POST"
    >

        @csrf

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
                    font-size: 20px;
                    color: #111827;
                ">
                    Información de la evaluación
                </h2>

                <p style="margin: 6px 0 0; color: #64748b;">
                    Define el servicio, su periodicidad y las fechas correspondientes.
                </p>

            </div>


            {{-- CONTENIDO --}}
            <div style="padding: 25px;">

                {{-- INFORMACIÓN DE LA EVALUACIÓN --}}
                <h3 style="
                    margin: 0 0 20px;
                    color: #334155;
                    font-size: 16px;
                ">
                    1. Configuración de evaluación
                </h3>

                <div style="
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
                    gap: 22px;
                ">

                    {{-- TIPO DE ACTIVIDAD --}}
                    <div>

                        <label for="tipo_actividad_id"
                               style="display: block; margin-bottom: 8px; color: #334155;">
                            Tipo de evaluación *
                        </label>

                        <select
                            id="tipo_actividad_id"
                            name="tipo_actividad_id"
                            required
                            style="
                                width: 100%;
                                padding: 12px;
                                border: 1px solid #cbd5e1;
                                border-radius: 8px;
                                background: white;
                            "
                        >

                            <option value="">
                                Selecciona una evaluación
                            </option>

                            @foreach($tiposActividad as $tipo)
                                <option
                                    value="{{ $tipo->id }}"
                                    {{ old('tipo_actividad_id') == $tipo->id ? 'selected' : '' }}
                                >
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach

                        </select>

                        @error('tipo_actividad_id')
                            <p style="color: #dc2626; font-size: 13px; margin-top: 6px;">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- PERIODICIDAD --}}
                    <div>

                        <label for="periodicidad"
                               style="display: block; margin-bottom: 8px; color: #334155;">
                            Periodicidad *
                        </label>

                        <select
                            id="periodicidad"
                            name="periodicidad"
                            required
                            style="
                                width: 100%;
                                padding: 12px;
                                border: 1px solid #cbd5e1;
                                border-radius: 8px;
                                background: white;
                            "
                        >

                            <option value="">
                                Selecciona una periodicidad
                            </option>

                            @foreach($periodicidades as $valor => $nombre)
                                <option
                                    value="{{ $valor }}"
                                    {{ old('periodicidad') == $valor ? 'selected' : '' }}
                                >
                                    {{ $nombre }}
                                </option>
                            @endforeach

                        </select>

                        @error('periodicidad')
                            <p style="color: #dc2626; font-size: 13px; margin-top: 6px;">
                                {{ $message }}
                            </p>
                        @enderror

                        <p style="font-size: 12px; color: #94a3b8; margin-top: 6px;">
                            Puedes seleccionar mensual, trimestral o semestral.
                        </p>

                    </div>

                </div>


                {{-- FECHAS --}}
                <div style="
                    margin-top: 32px;
                    padding-top: 25px;
                    border-top: 1px solid #e2e8f0;
                ">

                    <h3 style="
                        margin: 0 0 20px;
                        color: #334155;
                        font-size: 16px;
                    ">
                        2. Vigencia de la programación
                    </h3>

                    <div style="
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
                        gap: 22px;
                    ">

                        {{-- FECHA INICIO --}}
                        <div>

                            <label for="fecha_inicio"
                                   style="display: block; margin-bottom: 8px; color: #334155;">
                                Fecha de inicio *
                            </label>

                            <input
                                type="date"
                                id="fecha_inicio"
                                name="fecha_inicio"
                                value="{{ old('fecha_inicio', $fechaInicioSugerida) }}"
                                min="{{ $proyecto->fecha_inicio?->format('Y-m-d') }}"
                                required
                                style="
                                    width: 100%;
                                    padding: 12px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 8px;
                                "
                            >

                            @error('fecha_inicio')
                                <p style="color: #dc2626; font-size: 13px; margin-top: 6px;">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- FECHA FIN --}}
                        <div>

                            <label for="fecha_fin"
                                   style="display: block; margin-bottom: 8px; color: #334155;">
                                Fecha de finalización
                            </label>

                            <input
                                type="date"
                                id="fecha_fin"
                                name="fecha_fin"
                                value="{{ old('fecha_fin') }}"
                                min="{{ old('fecha_inicio', $fechaInicioSugerida) }}"
                                style="
                                    width: 100%;
                                    padding: 12px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 8px;
                                "
                            >

                            @error('fecha_fin')
                                <p style="color: #dc2626; font-size: 13px; margin-top: 6px;">
                                    {{ $message }}
                                </p>
                            @enderror

                            <p style="font-size: 12px; color: #94a3b8; margin-top: 6px;">
                                Opcional. Si se deja vacía, se utilizará la fecha de finalización del proyecto.
                            </p>

                        </div>

                    </div>


                    {{-- AVISO DE VIGENCIA --}}
                    <div style="
                        margin-top: 20px;
                        padding: 14px 16px;
                        background: #eff6ff;
                        border: 1px solid #bfdbfe;
                        border-radius: 8px;
                        color: #1e40af;
                        font-size: 13px;
                    ">

                        <strong>Importante:</strong>

                        La generación de ciclos respetará la fecha límite de esta programación o, si no se establece, la fecha de finalización del proyecto.

                    </div>

                </div>


                {{-- DURACIÓN DE FASES --}}
                <div style="
                    margin-top: 32px;
                    padding-top: 25px;
                    border-top: 1px solid #e2e8f0;
                ">

                    <h3 style="
                        margin: 0 0 8px;
                        color: #334155;
                        font-size: 16px;
                    ">
                        3. Duración de las fases
                    </h3>

                    <p style="
                        color: #64748b;
                        font-size: 13px;
                        margin: 0 0 20px;
                    ">
                        Define cuántos días tendrá cada etapa de evaluación.
                    </p>


                    <div style="
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                        gap: 22px;
                    ">

                        {{-- PLANEACIÓN --}}
                        <div>

                            <label for="duracion_planeacion_dias"
                                   style="display: block; margin-bottom: 8px; color: #334155;">
                                Planeación (días) *
                            </label>

                            <input
                                type="number"
                                id="duracion_planeacion_dias"
                                name="duracion_planeacion_dias"
                                value="{{ old('duracion_planeacion_dias', 7) }}"
                                min="1"
                                max="365"
                                required
                                style="
                                    width: 100%;
                                    padding: 12px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 8px;
                                "
                            >

                            @error('duracion_planeacion_dias')
                                <p style="color: #dc2626; font-size: 13px;">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- EJECUCIÓN --}}
                        <div>

                            <label for="duracion_ejecucion_dias"
                                   style="display: block; margin-bottom: 8px; color: #334155;">
                                Ejecución (días) *
                            </label>

                            <input
                                type="number"
                                id="duracion_ejecucion_dias"
                                name="duracion_ejecucion_dias"
                                value="{{ old('duracion_ejecucion_dias', 7) }}"
                                min="1"
                                max="365"
                                required
                                style="
                                    width: 100%;
                                    padding: 12px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 8px;
                                "
                            >

                            @error('duracion_ejecucion_dias')
                                <p style="color: #dc2626; font-size: 13px;">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- REPORTEO --}}
                        <div>

                            <label for="duracion_reporte_dias"
                                   style="display: block; margin-bottom: 8px; color: #334155;">
                                Reporteo (días) *
                            </label>

                            <input
                                type="number"
                                id="duracion_reporte_dias"
                                name="duracion_reporte_dias"
                                value="{{ old('duracion_reporte_dias', 7) }}"
                                min="1"
                                max="365"
                                required
                                style="
                                    width: 100%;
                                    padding: 12px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 8px;
                                "
                            >

                            @error('duracion_reporte_dias')
                                <p style="color: #dc2626; font-size: 13px;">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>


                    {{-- RESUMEN DE DURACIÓN --}}
                    <div style="
                        margin-top: 18px;
                        padding: 15px;
                        background: #f8fafc;
                        border: 1px solid #e2e8f0;
                        border-radius: 8px;
                    ">

                        <div style="font-size: 13px; color: #64748b;">
                            Duración total de cada evaluación
                        </div>

                        <div id="duracionTotal" style="
                            font-size: 22px;
                            font-weight: 600;
                            color: #1e293b;
                            margin-top: 5px;
                        ">
                            21 días
                        </div>

                        <p style="
                            font-size: 12px;
                            color: #94a3b8;
                            margin: 5px 0 0;
                        ">
                            Suma de planeación, ejecución y reporteo.
                        </p>

                    </div>

                </div>


                {{-- OBSERVACIONES --}}
                <div style="
                    margin-top: 32px;
                    padding-top: 25px;
                    border-top: 1px solid #e2e8f0;
                ">

                    <h3 style="
                        margin: 0 0 15px;
                        color: #334155;
                        font-size: 16px;
                    ">
                        4. Observaciones
                    </h3>

                    <textarea
                        name="observaciones"
                        rows="4"
                        maxlength="5000"
                        placeholder="Escribe información adicional sobre esta programación..."
                        style="
                            width: 100%;
                            padding: 12px;
                            border: 1px solid #cbd5e1;
                            border-radius: 8px;
                            resize: vertical;
                        "
                    >{{ old('observaciones') }}</textarea>

                    @error('observaciones')
                        <p style="color: #dc2626; font-size: 13px;">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>


            {{-- PIE DEL FORMULARIO --}}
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
                   style="
                        text-decoration: none;
                        color: #334155;
                        border: 1px solid #cbd5e1;
                        padding: 11px 20px;
                        border-radius: 8px;
                        background: white;
                   ">
                    Cancelar
                </a>

                <button type="submit"
                        style="
                            border: none;
                            color: white;
                            background: #2563eb;
                            padding: 11px 22px;
                            border-radius: 8px;
                            cursor: pointer;
                            font-weight: 500;
                        ">
                    Guardar programación
                </button>

            </div>

        </div>

    </form>

</div>


{{-- ACTUALIZAR DURACIÓN TOTAL --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const planeacion = document.getElementById(
        'duracion_planeacion_dias'
    );

    const ejecucion = document.getElementById(
        'duracion_ejecucion_dias'
    );

    const reporteo = document.getElementById(
        'duracion_reporte_dias'
    );

    const resultado = document.getElementById(
        'duracionTotal'
    );

    function actualizarDuracion() {

        const total =
            (parseInt(planeacion.value) || 0) +
            (parseInt(ejecucion.value) || 0) +
            (parseInt(reporteo.value) || 0);

        resultado.textContent = total + ' días';
    }

    planeacion.addEventListener('input', actualizarDuracion);
    ejecucion.addEventListener('input', actualizarDuracion);
    reporteo.addEventListener('input', actualizarDuracion);

    actualizarDuracion();

});
</script>

@endsection
