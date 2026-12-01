<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\ProgramacionProyecto;
use App\Models\TipoActividad;
use App\Models\User;
use App\Services\CronogramaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class ProgramacionProyectoController extends Controller
{
    /**
     * Mostrar las programaciones de un proyecto.
     */
    public function index(Proyecto $proyecto)
    {
        $proyecto->load(['empresa', 'tipoProyecto']);

        $programaciones = $proyecto->programaciones()
            ->with('tipoActividad')
            ->withCount('ciclos')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view(
            'proyectos.programaciones.index',
            compact('proyecto', 'programaciones')
        );
    }

    /**
     * Mostrar formulario para configurar una evaluación.
     */
    public function create(Proyecto $proyecto)
    {
        $proyecto->load(['empresa', 'tipoProyecto']);

        $tiposActividad = TipoActividad::orderBy('nombre')->get();

        $periodicidades = [
            'mensual' => 'Mensual',
            'trimestral' => 'Trimestral',
            'semestral' => 'Semestral',
        ];

        $fechaInicioSugerida = $proyecto->fecha_inicio
            ?->format('Y-m-d') ?? now()->toDateString();

        $fechaLimiteProyecto = $proyecto->fecha_fin
            ?->format('Y-m-d');

        return view(
            'proyectos.programaciones.create',
            compact(
                'proyecto',
                'tiposActividad',
                'periodicidades',
                'fechaInicioSugerida',
                'fechaLimiteProyecto'
            )
        );
    }

    /**
     * Registrar una nueva programación.
     */
    public function store(
        Request $request,
        Proyecto $proyecto,
        CronogramaService $cronogramaService
    ) {
        $validated = $request->validate($this->reglasConfiguracion());

        $programacion = DB::transaction(function () use (
            $proyecto,
            $validated,
            $cronogramaService
        ) {
            // Serializar altas de programaciones del mismo proyecto.
            $proyectoBloqueado = Proyecto::query()
                ->whereKey($proyecto->id)
                ->lockForUpdate()
                ->firstOrFail();

            $proyectoBloqueado->load('tipoProyecto');

            $programacionExistente = $proyectoBloqueado
                ->programaciones()
                ->where('tipo_actividad_id', $validated['tipo_actividad_id'])
                ->where('activo', true)
                ->exists();

            if ($programacionExistente) {
                throw ValidationException::withMessages([
                    'tipo_actividad_id' =>
                        'Ya existe una programación activa para esta evaluación en el proyecto.',
                ]);
            }

            $this->validarConfiguracionYPrevisualizacion(
                $validated,
                $proyectoBloqueado,
                $cronogramaService
            );

            $validated['activo'] = true;

            return $proyectoBloqueado
                ->programaciones()
                ->create($validated);
        });

        return redirect()
            ->route('proyectos.programaciones.preview', [
                'proyecto' => $proyecto->id,
                'programacion' => $programacion->id,
            ])
            ->with(
                'success',
                'La programación se registró. Revisa el cronograma antes de generarlo.'
            );
    }

    /**
     * Mostrar formulario de edición de una programación.
     *
     * Si existen ciclos, la configuración histórica se bloquea
     * y solamente se permiten modificar observaciones.
     */
    public function edit(
        Proyecto $proyecto,
        ProgramacionProyecto $programacion
    ) {
        $this->verificarRelacionProyecto($proyecto, $programacion);

        $proyecto->load(['empresa', 'tipoProyecto']);
        $programacion->load('tipoActividad');

        $ciclosCount = $programacion->ciclos()->count();
        $tieneCiclos = $ciclosCount > 0;

        $tiposActividad = TipoActividad::orderBy('nombre')->get();

        $periodicidades = [
            'mensual' => 'Mensual',
            'trimestral' => 'Trimestral',
            'semestral' => 'Semestral',
        ];

        return view(
            'proyectos.programaciones.edit',
            compact(
                'proyecto',
                'programacion',
                'ciclosCount',
                'tieneCiclos',
                'tiposActividad',
                'periodicidades'
            )
        );
    }

    /**
     * Actualizar una programación.
     *
     * Sin ciclos: permite editar toda la configuración.
     * Con ciclos: permite modificar exclusivamente observaciones.
     */
    public function update(
        Request $request,
        Proyecto $proyecto,
        ProgramacionProyecto $programacion,
        CronogramaService $cronogramaService
    ) {
        $this->verificarRelacionProyecto($proyecto, $programacion);

        $mensaje = DB::transaction(function () use (
            $request,
            $proyecto,
            $programacion,
            $cronogramaService
        ) {
            // Mantener el mismo orden de bloqueo que el alta.
            $proyectoBloqueado = Proyecto::query()
                ->whereKey($proyecto->id)
                ->lockForUpdate()
                ->firstOrFail();

            $proyectoBloqueado->load('tipoProyecto');

            $programacionBloqueada = ProgramacionProyecto::query()
                ->whereKey($programacion->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->verificarRelacionProyecto(
                $proyectoBloqueado,
                $programacionBloqueada
            );

            $ciclosCount = $programacionBloqueada->ciclos()->count();

            // Cuando existe historial, no alterar fechas ni periodicidad.
            if ($ciclosCount > 0) {
                $validated = $request->validate([
                    'observaciones' => [
                        'nullable',
                        'string',
                        'max:5000',
                    ],
                ]);

                $programacionBloqueada->update([
                    'observaciones' => $validated['observaciones'] ?? null,
                ]);

                return 'Las observaciones se actualizaron. La configuración histórica permanece protegida.';
            }

            // Sin ciclos, la configuración todavía puede modificarse.
            $validated = $request->validate($this->reglasConfiguracion());

            // Evitar que dos programaciones activas usen la misma evaluación.
            if ($programacionBloqueada->activo) {
                $duplicada = $proyectoBloqueado->programaciones()
                    ->where('tipo_actividad_id', $validated['tipo_actividad_id'])
                    ->where('activo', true)
                    ->where('id', '<>', $programacionBloqueada->id)
                    ->exists();

                if ($duplicada) {
                    throw ValidationException::withMessages([
                        'tipo_actividad_id' =>
                            'Ya existe otra programación activa para esta evaluación en el proyecto.',
                    ]);
                }
            }

            $this->validarConfiguracionYPrevisualizacion(
                $validated,
                $proyectoBloqueado,
                $cronogramaService
            );

            // No se toca el campo activo durante una edición normal.
            $programacionBloqueada->fill($validated);
            $programacionBloqueada->save();

            return 'La programación se actualizó correctamente.';
        });

        return redirect()
            ->route('proyectos.programaciones.index', $proyecto)
            ->with('success', $mensaje);
    }

    /**
     * Activar o desactivar una programación sin eliminar su historial.
     */
    public function actualizarEstado(
        Request $request,
        Proyecto $proyecto,
        ProgramacionProyecto $programacion,
        CronogramaService $cronogramaService
    ) {
        $this->verificarRelacionProyecto($proyecto, $programacion);

        $validated = $request->validate([
            'activo' => [
                'required',
                'boolean',
            ],
        ]);

        $nuevoEstado = (bool) $validated['activo'];

        $mensaje = DB::transaction(function () use (
            $proyecto,
            $programacion,
            $nuevoEstado,
            $cronogramaService
        ) {
            $proyectoBloqueado = Proyecto::query()
                ->whereKey($proyecto->id)
                ->lockForUpdate()
                ->firstOrFail();

            $proyectoBloqueado->load('tipoProyecto');

            $programacionBloqueada = ProgramacionProyecto::query()
                ->whereKey($programacion->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->verificarRelacionProyecto(
                $proyectoBloqueado,
                $programacionBloqueada
            );

            if ($nuevoEstado) {
                $duplicada = $proyectoBloqueado->programaciones()
                    ->where('tipo_actividad_id', $programacionBloqueada->tipo_actividad_id)
                    ->where('activo', true)
                    ->where('id', '<>', $programacionBloqueada->id)
                    ->exists();

                if ($duplicada) {
                    throw ValidationException::withMessages([
                        'activo' =>
                            'No se puede reactivar: ya existe otra programación activa para esta evaluación en el proyecto.',
                    ]);
                }

                // Validar que la configuración siga siendo utilizable.
                $programacionBloqueada->activo = true;
                $programacionBloqueada->setRelation(
                    'proyecto',
                    $proyectoBloqueado
                );
                $programacionBloqueada->setRelation(
                    'tipoActividad',
                    TipoActividad::findOrFail($programacionBloqueada->tipo_actividad_id)
                );

                try {
                    $ciclosPrevistos = $cronogramaService->previsualizar(
                        $programacionBloqueada
                    );
                } catch (InvalidArgumentException $exception) {
                    throw ValidationException::withMessages([
                        'activo' => $exception->getMessage(),
                    ]);
                }

                if (empty($ciclosPrevistos)) {
                    throw ValidationException::withMessages([
                        'activo' =>
                            'No se puede reactivar porque la vigencia no permite generar ningún ciclo completo.',
                    ]);
                }

                $programacionBloqueada->save();

                return 'La programación se activó correctamente. Sus ciclos y avances anteriores se conservaron.';
            }

            $programacionBloqueada->activo = false;
            $programacionBloqueada->save();

            return 'La programación se desactivó. Los ciclos y actividades existentes se conservaron.';
        });

        return redirect()
            ->route('proyectos.programaciones.index', $proyecto)
            ->with('success', $mensaje);
    }

    /**
     * Mostrar previsualización de los ciclos.
     * No guarda ciclos ni actividades.
     */
    public function preview(
        Proyecto $proyecto,
        ProgramacionProyecto $programacion,
        CronogramaService $cronogramaService
    ) {
        $this->verificarRelacionProyecto($proyecto, $programacion);

        $programacion->load([
            'proyecto.tipoProyecto',
            'proyecto.consultorFront',
            'proyecto.consultoresBack',
            'tipoActividad',
        ]);

        try {
            $ciclos = $cronogramaService->previsualizar($programacion);
        } catch (InvalidArgumentException $exception) {
            return redirect()
                ->route('proyectos.programaciones.index', $proyecto)
                ->with('error', $exception->getMessage());
        }

        $fechaLimite = $programacion->fecha_fin
            ?? $proyecto->fecha_fin;

        $ciclosExistentes = $programacion->ciclos()
            ->with('responsable')
            ->get()
            ->keyBy(fn ($ciclo) => $ciclo->anio . ':' . $ciclo->numero_ciclo);

        $responsables = $this->responsablesDisponiblesParaProyecto($proyecto);

        return view(
            'proyectos.programaciones.preview',
            compact(
                'proyecto',
                'programacion',
                'ciclos',
                'fechaLimite',
                'ciclosExistentes',
                'responsables'
            )
        );
    }

    /**
     * Generar y guardar ciclos y actividades.
     */
    public function generate(
        Request $request,
        Proyecto $proyecto,
        ProgramacionProyecto $programacion,
        CronogramaService $cronogramaService
    ) {
        $this->verificarRelacionProyecto($proyecto, $programacion);

        $programacion->load([
            'proyecto.consultorFront',
            'proyecto.consultoresBack',
            'tipoActividad',
        ]);

        try {
            $ciclosPrevistos = $cronogramaService->previsualizar($programacion);
        } catch (InvalidArgumentException $exception) {
            return redirect()
                ->route('proyectos.programaciones.index', $proyecto)
                ->with('error', $exception->getMessage());
        }

        $responsablesRecibidos = $request->input('responsables', []);
        if (!is_array($responsablesRecibidos)) {
            throw ValidationException::withMessages([
                'responsables' => 'La asignación de responsables no tiene un formato válido.',
            ]);
        }

        $ciclosExistentes = $programacion->ciclos()
            ->get(['anio', 'numero_ciclo'])
            ->keyBy(fn ($ciclo) => $ciclo->anio . ':' . $ciclo->numero_ciclo);

        $responsablesPermitidos = $this->responsablesDisponiblesParaProyecto($proyecto)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $responsablesPorCiclo = [];

        foreach ($ciclosPrevistos as $datosCiclo) {
            $clave = $datosCiclo['anio'] . ':' . $datosCiclo['numero_ciclo'];

            // No reasignar ciclos históricos al volver a generar una programación.
            if ($ciclosExistentes->has($clave)) {
                continue;
            }

            $responsableId = data_get(
                $responsablesRecibidos,
                $datosCiclo['anio'] . '.' . $datosCiclo['numero_ciclo']
            );

            if (!$responsableId || !in_array((int) $responsableId, $responsablesPermitidos, true)) {
                throw ValidationException::withMessages([
                    'responsables.' . $datosCiclo['anio'] . '.' . $datosCiclo['numero_ciclo'] =>
                        'Selecciona un responsable válido del equipo del proyecto o un administrador para este ciclo.',
                ]);
            }

            $responsablesPorCiclo[$clave] = (int) $responsableId;
        }

        try {
            $resultado = $cronogramaService->generar(
                $programacion,
                1,
                $responsablesPorCiclo
            );
        } catch (InvalidArgumentException $exception) {
            return redirect()
                ->route('proyectos.programaciones.index', $proyecto)
                ->with('error', $exception->getMessage());
        }

        if ($resultado['ciclos_previstos'] === 0) {
            return redirect()
                ->route('proyectos.programaciones.index', $proyecto)
                ->with(
                    'warning',
                    'No existen ciclos que puedan generarse dentro de la vigencia configurada.'
                );
        }

        return redirect()
            ->route('proyectos.programaciones.index', $proyecto)
            ->with(
                'success',
                "Generación completada: {$resultado['ciclos_creados']} ciclos nuevos, " .
                "{$resultado['ciclos_existentes']} ciclos existentes, " .
                "{$resultado['actividades_creadas']} actividades nuevas y " .
                "{$resultado['actividades_existentes']} actividades conservadas."
            );
    }

    /**
     * Front, Back del proyecto y administradores pueden ser responsables de ciclos.
     */
    private function responsablesDisponiblesParaProyecto(Proyecto $proyecto)
    {
        $proyecto->loadMissing(['consultorFront', 'consultoresBack']);

        $administradores = User::query()
            ->whereIn('rol', [User::ROL_ADMINISTRADOR, User::ROL_ADMINISTRADOR_LEGACY])
            ->orderBy('name')
            ->get();

        return collect([$proyecto->consultorFront])
            ->merge($proyecto->consultoresBack)
            ->merge($administradores)
            ->filter()
            ->unique('id')
            ->sortBy('name')
            ->values();
    }

    /**
     * Reglas comunes para crear o modificar una programación.
     */
    private function reglasConfiguracion(): array
    {
        return [
            'tipo_actividad_id' => [
                'required',
                'integer',
                'exists:tipos_actividad,id',
            ],
            'periodicidad' => [
                'required',
                'in:mensual,trimestral,semestral',
            ],
            'fecha_inicio' => [
                'required',
                'date',
            ],
            'fecha_fin' => [
                'nullable',
                'date',
                'after_or_equal:fecha_inicio',
            ],
            'duracion_planeacion_dias' => [
                'required',
                'integer',
                'min:1',
                'max:365',
            ],
            'duracion_ejecucion_dias' => [
                'required',
                'integer',
                'min:1',
                'max:365',
            ],
            'duracion_reporte_dias' => [
                'required',
                'integer',
                'min:1',
                'max:365',
            ],
            'observaciones' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    /**
     * Validar fechas, duraciones y compatibilidad antes de guardar.
     */
    private function validarConfiguracionYPrevisualizacion(
        array $validated,
        Proyecto $proyecto,
        CronogramaService $cronogramaService
    ): void {
        $fechaInicio = Carbon::parse($validated['fecha_inicio'])->startOfDay();

        if (
            $proyecto->fecha_inicio &&
            $fechaInicio->lt(Carbon::parse($proyecto->fecha_inicio)->startOfDay())
        ) {
            throw ValidationException::withMessages([
                'fecha_inicio' =>
                    'La programación no puede comenzar antes del inicio del proyecto.',
            ]);
        }

        $fechaFinProgramacion = $validated['fecha_fin'] ?? null;

        $fechaLimite = !empty($fechaFinProgramacion)
            ? Carbon::parse($fechaFinProgramacion)->startOfDay()
            : ($proyecto->fecha_fin
                ? Carbon::parse($proyecto->fecha_fin)->startOfDay()
                : null);

        if ($fechaLimite && $fechaInicio->gt($fechaLimite)) {
            throw ValidationException::withMessages([
                'fecha_inicio' =>
                    'La fecha de inicio supera la vigencia permitida.',
            ]);
        }

        $duracionTotal =
            (int) $validated['duracion_planeacion_dias'] +
            (int) $validated['duracion_ejecucion_dias'] +
            (int) $validated['duracion_reporte_dias'];

        $fechaFinPrimeraEvaluacion = $fechaInicio
            ->copy()
            ->addDays($duracionTotal - 1);

        if (
            $fechaLimite &&
            $fechaFinPrimeraEvaluacion->gt($fechaLimite)
        ) {
            throw ValidationException::withMessages([
                'fecha_fin' =>
                    'La vigencia no permite completar las tres fases de la primera evaluación.',
            ]);
        }

        $tipoActividad = TipoActividad::findOrFail(
            $validated['tipo_actividad_id']
        );

        $programacionTemporal = new ProgramacionProyecto($validated);
        $programacionTemporal->activo = true;
        $programacionTemporal->setRelation('proyecto', $proyecto);
        $programacionTemporal->setRelation('tipoActividad', $tipoActividad);

        try {
            $ciclosPrevistos = $cronogramaService->previsualizar(
                $programacionTemporal
            );
        } catch (InvalidArgumentException $exception) {
            throw ValidationException::withMessages([
                'tipo_actividad_id' => $exception->getMessage(),
            ]);
        }

        if (empty($ciclosPrevistos)) {
            throw ValidationException::withMessages([
                'fecha_fin' =>
                    'La vigencia configurada no permite generar ningún ciclo completo.',
            ]);
        }
    }

    /**
     * Evitar consultar o modificar una programación de otro proyecto.
     */
    private function verificarRelacionProyecto(
        Proyecto $proyecto,
        ProgramacionProyecto $programacion
    ): void {
        abort_unless(
            (int) $programacion->proyecto_id === (int) $proyecto->id,
            404
        );
    }
}
