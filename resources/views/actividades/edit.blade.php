@extends('layouts.app')

@section('content')

<div style="max-width: 1000px; margin: 0 auto; padding: 30px 0;">

    {{-- ENCABEZADO --}}
    <div style="
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    ">
        <div>
            <h1 style="
                margin: 0;
                font-size: 28px;
                color: #0f172a;
            ">
                Editar actividad
            </h1>

            <p style="
                margin-top: 6px;
                color: #64748b;
            ">
                Actualiza la información registrada de la actividad.
            </p>
        </div>

        <a href="{{ route('actividades.show', $actividad) }}"
           style="
                padding: 10px 18px;
                border: 1px solid #cbd5e1;
                border-radius: 7px;
                background: white;
                color: #334155;
                text-decoration: none;
           ">
            ← Volver
        </a>
    </div>


    {{-- FORMULARIO --}}
    <div style="
        background: white;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(15,23,42,.05);
    ">

        {{-- CABECERA DEL FORMULARIO --}}
        <div style="
            padding: 25px;
            border-bottom: 1px solid #dbe3ee;
        ">

            <h2 style="
                margin: 0;
                font-size: 17px;
                color: #0f172a;
            ">
                Información de la actividad
            </h2>

            <p style="
                margin: 8px 0 0;
                color: #64748b;
            ">
                Modifica los datos necesarios y guarda los cambios.
            </p>

        </div>


        {{-- FORM --}}
        <form method="POST"
              action="{{ route('actividades.update', $actividad) }}">

            @csrf
            @method('PUT')

            <div style="padding: 30px;">

                {{-- FILA 1 --}}
                <div style="
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 18px;
                    margin-bottom: 20px;
                ">

                    {{-- PROYECTO --}}
                    <div>

                        <label style="display:block; margin-bottom:8px;">
                            Proyecto *
                        </label>

                        <select name="proyecto_id"
                                required
                                style="
                                    width:100%;
                                    padding:11px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                                ">

                            <option value="">
                                Selecciona un proyecto
                            </option>

                            @foreach($proyectos as $proyecto)

                                <option value="{{ $proyecto->id }}"
                                    {{ old('proyecto_id', $actividad->proyecto_id) == $proyecto->id ? 'selected' : '' }}>

                                    {{ $proyecto->nombre }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- TIPO DE ACTIVIDAD --}}
                    <div>

                        <label style="display:block; margin-bottom:8px;">
                            Tipo de actividad *
                        </label>

                        <select name="tipo_actividad_id"
                                required
                                style="
                                    width:100%;
                                    padding:11px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                                ">

                            <option value="">
                                Selecciona un tipo
                            </option>

                            @foreach($tiposActividad as $tipo)

                                <option value="{{ $tipo->id }}"
                                    {{ old('tipo_actividad_id', $actividad->tipo_actividad_id) == $tipo->id ? 'selected' : '' }}>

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
                                {{ old('responsable_id', $actividad->responsable_id) == $responsable->id ? 'selected' : '' }}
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
                    display:grid;
                    grid-template-columns:1fr 1fr;
                    gap:18px;
                    margin-bottom:20px;
                ">

                    {{-- NOMBRE --}}
                    <div>

                        <label style="display:block; margin-bottom:8px;">
                            Nombre de la actividad *
                        </label>

                        <input type="text"
                               name="nombre"
                               value="{{ old('nombre', $actividad->nombre) }}"
                               required
                               style="
                                    width:100%;
                                    padding:11px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                               ">

                    </div>


                    {{-- PRIORIDAD --}}
                    <div>

                        <label style="display:block; margin-bottom:8px;">
                            Prioridad *
                        </label>

                        <select name="prioridad"
                                required
                                style="
                                    width:100%;
                                    padding:11px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                                ">

                            <option value="Baja"
                                {{ old('prioridad', $actividad->prioridad) == 'Baja' ? 'selected' : '' }}>
                                Baja
                            </option>

                            <option value="Media"
                                {{ old('prioridad', $actividad->prioridad) == 'Media' ? 'selected' : '' }}>
                                Media
                            </option>

                            <option value="Alta"
                                {{ old('prioridad', $actividad->prioridad) == 'Alta' ? 'selected' : '' }}>
                                Alta
                            </option>

                        </select>

                    </div>

                </div>


                {{-- DESCRIPCIÓN --}}
                <div style="margin-bottom:20px;">

                    <label style="display:block; margin-bottom:8px;">
                        Descripción
                    </label>

                    <textarea name="descripcion"
                              rows="4"
                              style="
                                    width:100%;
                                    padding:11px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                                    resize:vertical;
                              ">{{ old('descripcion', $actividad->descripcion) }}</textarea>

                </div>


                {{-- FILA 3 --}}
                <div style="
                    display:grid;
                    grid-template-columns:1fr 1fr;
                    gap:18px;
                    margin-bottom:20px;
                ">

                    {{-- ESTADO --}}
                    <div>

                        <label style="display:block; margin-bottom:8px;">
                            Estado *
                        </label>

                        <select name="estado"
                                required
                                style="
                                    width:100%;
                                    padding:11px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                                ">

                            <option value="Pendiente"
                                {{ old('estado', $actividad->estado) == 'Pendiente' ? 'selected' : '' }}>
                                Pendiente
                            </option>

                            <option value="En progreso"
                                {{ old('estado', $actividad->estado) == 'En progreso' ? 'selected' : '' }}>
                                En progreso
                            </option>

                            <option value="Completado"
                                {{ old('estado', $actividad->estado) == 'Completado' ? 'selected' : '' }}>
                                Completado
                            </option>

                            <option value="Cancelado"
                                {{ old('estado', $actividad->estado) == 'Cancelado' ? 'selected' : '' }}>
                                Cancelado
                            </option>

                        </select>

                    </div>


                    {{-- PORCENTAJE --}}
                    <div>

                        <label style="display:block; margin-bottom:8px;">
                            Avance (%)
                        </label>

                        <input type="number"
                               name="porcentaje"
                               min="0"
                               max="100"
                               value="{{ old('porcentaje', $actividad->porcentaje) }}"
                               style="
                                    width:100%;
                                    padding:11px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                               ">

                    </div>

                </div>


                {{-- FECHAS --}}
                <div style="
                    display:grid;
                    grid-template-columns:1fr 1fr;
                    gap:18px;
                ">

                    {{-- FECHA INICIO --}}
                    <div>

                        <label style="display:block; margin-bottom:8px;">
                            Fecha de inicio
                        </label>

                        <input type="date"
                               name="fecha_inicio"
                               value="{{ old('fecha_inicio', $actividad->fecha_inicio?->format('Y-m-d')) }}"
                               style="
                                    width:100%;
                                    padding:11px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                               ">

                    </div>


                    {{-- FECHA FIN --}}
                    <div>

                        <label style="display:block; margin-bottom:8px;">
                            Fecha de finalización
                        </label>

                        <input type="date"
                               name="fecha_fin"
                               value="{{ old('fecha_fin', $actividad->fecha_fin?->format('Y-m-d')) }}"
                               style="
                                    width:100%;
                                    padding:11px;
                                    border:1px solid #cbd5e1;
                                    border-radius:7px;
                               ">

                    </div>

                </div>

            </div>


            {{-- BOTONES --}}
            <div style="
                padding: 15px 30px;
                background: #f8fafc;
                border-top: 1px solid #dbe3ee;
                display: flex;
                justify-content: flex-end;
                gap: 10px;
            ">

                <a href="{{ route('actividades.show', $actividad) }}"
                   style="
                        padding:10px 18px;
                        border:1px solid #cbd5e1;
                        border-radius:7px;
                        background:white;
                        color:#334155;
                        text-decoration:none;
                   ">
                    Cancelar
                </a>

                <button type="submit"
                        style="
                            padding:10px 18px;
                            border:none;
                            border-radius:7px;
                            background:#2563eb;
                            color:white;
                            cursor:pointer;
                        ">
                    Guardar cambios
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