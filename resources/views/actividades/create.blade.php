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
                Nueva actividad
            </h1>

            <p style="
                margin-top: 6px;
                color: #64748b;
            ">
                Registra una nueva actividad en el sistema.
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


    {{-- TARJETA --}}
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
        ">
            <h2 style="
                margin: 0;
                font-size: 18px;
                color: #0f172a;
            ">
                Información de la actividad
            </h2>

            <p style="
                margin: 6px 0 0;
                color: #64748b;
            ">
                Completa la información principal de la actividad.
            </p>
        </div>


        {{-- FORMULARIO --}}
        <form action="{{ route('actividades.store') }}" method="POST">

            @csrf

            <div style="padding: 28px;">

                {{-- FILA 1 --}}
                <div style="
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 20px;
                    margin-bottom: 22px;
                ">

                    {{-- PROYECTO --}}
                    <div>
                        <label style="
                            display: block;
                            margin-bottom: 8px;
                            color: #0f172a;
                            font-size: 14px;
                        ">
                            Proyecto *
                        </label>

                        <select name="proyecto_id"
                                required
                                style="
                                    width: 100%;
                                    padding: 11px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 7px;
                                    background: white;
                                ">

                            <option value="">
                                Selecciona un proyecto
                            </option>

                            @foreach($proyectos as $proyecto)
                                <option value="{{ $proyecto->id }}"
                                    {{ old('proyecto_id') == $proyecto->id ? 'selected' : '' }}>
                                    {{ $proyecto->nombre }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    {{-- TIPO DE ACTIVIDAD --}}
                    <div>
                        <label style="
                            display: block;
                            margin-bottom: 8px;
                            color: #0f172a;
                            font-size: 14px;
                        ">
                            Tipo de actividad *
                        </label>

                        <select name="tipo_actividad_id"
                                required
                                style="
                                    width: 100%;
                                    padding: 11px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 7px;
                                    background: white;
                                ">

                            <option value="">
                                Selecciona un tipo
                            </option>

                            @foreach($tiposActividad as $tipo)
                                <option value="{{ $tipo->id }}"
                                    {{ old('tipo_actividad_id') == $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>


                {{-- RESPONSABLE DE LA ACTIVIDAD --}}
                <div style="margin-bottom:22px;">
                    <label style="display:block;margin-bottom:8px;color:#0f172a;font-size:14px;">
                        Responsable de la actividad *
                    </label>
                    <select
                        name="responsable_id"
                        id="responsable_id"
                        required
                        data-responsable-select
                        style="width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:7px;background:white;"
                    >
                        <option value="">Selecciona un responsable</option>
                        @foreach($responsables as $responsable)
                            @php
                                $proyectosDelResponsable = $responsable->proyectosComoFront->pluck('id')
                                    ->merge($responsable->proyectosComoBack->pluck('id'))
                                    ->unique()
                                    ->values()
                                    ->implode(',');
                            @endphp
                            <option
                                value="{{ $responsable->id }}"
                                data-projects="{{ $proyectosDelResponsable }}"
                                data-admin="{{ $responsable->esAdministrador() ? '1' : '0' }}"
                                {{ old('responsable_id') == $responsable->id ? 'selected' : '' }}
                            >
                                {{ $responsable->name }} — {{ $responsable->esAdministrador() ? 'Administrador' : 'Pentester / ASV' }}
                            </option>
                        @endforeach
                    </select>
                    <p style="margin-top:7px;font-size:12px;color:#64748b;">
                        El Front y los Back asignados al proyecto pueden recibir actividades. Un administrador también puede ser responsable.
                    </p>
                    @error('responsable_id')
                        <p style="margin-top:5px;color:#dc2626;font-size:12px;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- FILA 2 --}}
                <div style="
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 20px;
                    margin-bottom: 22px;
                ">

                    {{-- NOMBRE --}}
                    <div>
                        <label style="
                            display: block;
                            margin-bottom: 8px;
                            color: #0f172a;
                            font-size: 14px;
                        ">
                            Nombre de la actividad *
                        </label>

                        <input type="text"
                               name="nombre"
                               value="{{ old('nombre') }}"
                               placeholder="Ej. Escaneo de vulnerabilidades"
                               required
                               style="
                                    width: 100%;
                                    padding: 11px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 7px;
                               ">
                    </div>


                    {{-- PRIORIDAD --}}
                    <div>
                        <label style="
                            display: block;
                            margin-bottom: 8px;
                            color: #0f172a;
                            font-size: 14px;
                        ">
                            Prioridad *
                        </label>

                        <select name="prioridad"
                                required
                                style="
                                    width: 100%;
                                    padding: 11px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 7px;
                                    background: white;
                                ">

                            <option value="">Selecciona una prioridad</option>

                            <option value="Baja" {{ old('prioridad') == 'Baja' ? 'selected' : '' }}>
                                Baja
                            </option>

                            <option value="Media" {{ old('prioridad', 'Media') == 'Media' ? 'selected' : '' }}>
                                Media
                            </option>

                            <option value="Alta" {{ old('prioridad') == 'Alta' ? 'selected' : '' }}>
                                Alta
                            </option>

                            <option value="Crítica" {{ old('prioridad') == 'Crítica' ? 'selected' : '' }}>
                                Crítica
                            </option>

                        </select>
                    </div>

                </div>


                {{-- DESCRIPCIÓN --}}
                <div style="margin-bottom: 22px;">

                    <label style="
                        display: block;
                        margin-bottom: 8px;
                        color: #0f172a;
                        font-size: 14px;
                    ">
                        Descripción
                    </label>

                    <textarea name="descripcion"
                              rows="4"
                              placeholder="Describe la actividad..."
                              style="
                                width: 100%;
                                padding: 11px;
                                border: 1px solid #cbd5e1;
                                border-radius: 7px;
                                resize: vertical;
                              ">{{ old('descripcion') }}</textarea>

                </div>


                {{-- FILA 3 --}}
                <div style="
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 20px;
                    margin-bottom: 22px;
                ">

                    {{-- ESTADO --}}
                    <div>
                        <label style="
                            display: block;
                            margin-bottom: 8px;
                            color: #0f172a;
                            font-size: 14px;
                        ">
                            Estado *
                        </label>

                        <select name="estado"
                                required
                                style="
                                    width: 100%;
                                    padding: 11px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 7px;
                                    background: white;
                                ">

                            <option value="Pendiente"
                                {{ old('estado', 'Pendiente') == 'Pendiente' ? 'selected' : '' }}>
                                Pendiente
                            </option>

                            <option value="En ejecución"
                                {{ old('estado') == 'En ejecución' ? 'selected' : '' }}>
                                En ejecución
                            </option>

                            <option value="Finalizado"
                                {{ old('estado') == 'Finalizado' ? 'selected' : '' }}>
                                Finalizado
                            </option>

                            <option value="Suspendido"
                                {{ old('estado') == 'Suspendido' ? 'selected' : '' }}>
                                Suspendido
                            </option>

                        </select>
                    </div>


                    {{-- AVANCE --}}
                    <div>
                        <label style="
                            display: block;
                            margin-bottom: 8px;
                            color: #0f172a;
                            font-size: 14px;
                        ">
                            Avance (%)
                        </label>

                        <input type="number"
                               name="porcentaje"
                               value="{{ old('porcentaje', 0) }}"
                               min="0"
                               max="100"
                               style="
                                    width: 100%;
                                    padding: 11px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 7px;
                               ">

                    </div>

                </div>


                {{-- FECHAS --}}
                <div style="
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 20px;
                ">

                    {{-- FECHA INICIO --}}
                    <div>

                        <label style="
                            display: block;
                            margin-bottom: 8px;
                            color: #0f172a;
                            font-size: 14px;
                        ">
                            Fecha de inicio
                        </label>

                        <input type="date"
                               name="fecha_inicio"
                               value="{{ old('fecha_inicio') }}"
                               style="
                                    width: 100%;
                                    padding: 11px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 7px;
                               ">

                    </div>


                    {{-- FECHA FIN --}}
                    <div>

                        <label style="
                            display: block;
                            margin-bottom: 8px;
                            color: #0f172a;
                            font-size: 14px;
                        ">
                            Fecha de finalización
                        </label>

                        <input type="date"
                               name="fecha_fin"
                               value="{{ old('fecha_fin') }}"
                               style="
                                    width: 100%;
                                    padding: 11px;
                                    border: 1px solid #cbd5e1;
                                    border-radius: 7px;
                               ">

                    </div>

                </div>

            </div>


            {{-- BOTONES --}}
            <div style="
                display: flex;
                justify-content: flex-end;
                gap: 10px;
                padding: 16px 28px;
                background: #f8fafc;
                border-top: 1px solid #dbe3ee;
            ">

                <a href="{{ route('actividades.index') }}"
                   style="
                        padding: 10px 18px;
                        border: 1px solid #cbd5e1;
                        border-radius: 7px;
                        background: white;
                        color: #334155;
                        text-decoration: none;
                   ">
                    Cancelar
                </a>

                <button type="submit"
                        style="
                            padding: 10px 20px;
                            border: none;
                            border-radius: 7px;
                            background: #2563eb;
                            color: white;
                            cursor: pointer;
                        ">
                    Guardar actividad
                </button>

            </div>

        </form>

    </div>

</div>


<script>
(function () {
    const projectSelect = document.querySelector('[name="proyecto_id"]');
    const responsibleSelect = document.querySelector('[data-responsable-select]');
    if (!projectSelect || !responsibleSelect) return;

    function filterResponsibleOptions() {
        const projectId = String(projectSelect.value || '');
        let selectedStillAllowed = false;

        Array.from(responsibleSelect.options).forEach((option) => {
            if (!option.value) {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const isAdmin = option.dataset.admin === '1';
            const assignedProjects = (option.dataset.projects || '').split(',').filter(Boolean);
            const allowed = isAdmin || (projectId !== '' && assignedProjects.includes(projectId));
            option.hidden = !allowed;
            option.disabled = !allowed;

            if (option.selected && allowed) selectedStillAllowed = true;
        });

        if (responsibleSelect.value && !selectedStillAllowed) {
            responsibleSelect.value = '';
        }
    }

    projectSelect.addEventListener('change', filterResponsibleOptions);
    filterResponsibleOptions();
})();
</script>

@endsection