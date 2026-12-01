<?php

namespace App\Services;

use App\Models\ProgramacionProyecto;
use Carbon\Carbon;
use InvalidArgumentException;
use App\Models\CicloProyecto;
use Illuminate\Support\Facades\DB;

class CronogramaService
{
    public function __construct(
        private readonly NotificacionService $notificaciones
    ) {
    }

    /**
     * Genera una previsualización de los ciclos
     * correspondientes a un año operativo.
     *
     * No guarda información en la base de datos.
     */
    public function previsualizar(
        ProgramacionProyecto $programacion,
        int $anioOperativo = 1
    ): array {

        $programacion->loadMissing([
            'proyecto.tipoProyecto',
            'tipoActividad',
        ]);

        // Validar programación
        if (!$programacion->activo) {
            throw new InvalidArgumentException(
                'La programación se encuentra inactiva.'
            );
        }

        if (!$programacion->proyecto) {
            throw new InvalidArgumentException(
                'La programación no tiene un proyecto asociado.'
            );
        }

        if (!$programacion->tipoActividad) {
            throw new InvalidArgumentException(
                'La programación no tiene un tipo de actividad.'
            );
        }

        // Comprobar que la combinación de proyecto y evaluación
        // corresponda a un servicio reconocido.
        $this->determinarTipoServicio($programacion);

        if (!$programacion->fecha_inicio) {
            throw new InvalidArgumentException(
                'La programación necesita una fecha de inicio.'
            );
        }

        if ($anioOperativo < 1) {
            throw new InvalidArgumentException(
                'El año operativo debe ser mayor o igual a 1.'
            );
        }

        // Obtener periodicidad
        $periodicidad = strtolower(
            $programacion->periodicidad
        );

        // Determinar cantidad de ciclos
        $ciclosPorAnio = match ($periodicidad) {
            'mensual' => 12,
            'trimestral' => 4,
            'semestral' => 2,
            default => throw new InvalidArgumentException(
                'Periodicidad no válida.'
            ),
        };

        // Intervalo entre evaluaciones
        $mesesPorIntervalo = match ($periodicidad) {
            'mensual' => 1,
            'trimestral' => 3,
            'semestral' => 6,
        };

        // Duraciones de las fases
        $diasPlaneacion = (int)
            $programacion->duracion_planeacion_dias;

        $diasEjecucion = (int)
            $programacion->duracion_ejecucion_dias;

        $diasReporte = (int)
            $programacion->duracion_reporte_dias;

        if (
            $diasPlaneacion < 1 ||
            $diasEjecucion < 1 ||
            $diasReporte < 1
        ) {
            throw new InvalidArgumentException(
                'Las duraciones de las fases deben ser mayores que cero.'
            );
        }

        // Fecha inicial de planeación
        $fechaInicio = Carbon::parse(
            $programacion->fecha_inicio
        )->startOfDay();


        /*
        |--------------------------------------------------------------------------
        | Validar fecha inicial del proyecto
        |--------------------------------------------------------------------------
        */

        $fechaInicioProyecto = $programacion->proyecto->fecha_inicio;

        if (
            $fechaInicioProyecto &&
            $fechaInicio->lt(
                Carbon::parse($fechaInicioProyecto)->startOfDay()
            )
        ) {
            throw new InvalidArgumentException(
                'La programación no puede comenzar antes de la fecha inicial del proyecto.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Fecha límite de la programación
        |--------------------------------------------------------------------------
        |
        | 1. Prioridad: fecha_fin de la programación.
        | 2. Alternativa: fecha_fin del proyecto.
        | 3. Si ambas son NULL, no existe límite.
        */

        $fechaLimiteOrigen = $programacion->fecha_fin
            ?? $programacion->proyecto->fecha_fin;

        $fechaLimite = $fechaLimiteOrigen
            ? Carbon::parse($fechaLimiteOrigen)->startOfDay()
            : null;

        if (
            $fechaLimite &&
            $fechaLimite->lt($fechaInicio)
        ) {
            throw new InvalidArgumentException(
                'La fecha límite no puede ser anterior al inicio de la programación.'
            );
        }

        // Primera ejecución después de planeación
        $primeraEjecucion = $fechaInicio
            ->copy()
            ->addDays($diasPlaneacion);

        /*
        |--------------------------------------------------------------------------
        | Identificar ASV PCI DSS
        |--------------------------------------------------------------------------
        */

        $nombreProyecto = mb_strtolower(
            trim(
                $programacion->proyecto
                    ->tipoProyecto?->nombre ?? ''
            )
        );

        $nombreActividad = mb_strtolower(
            trim($programacion->tipoActividad->nombre)
        );

        $esASV = (
            $nombreProyecto === 'pci dss' &&
            $nombreActividad === 'escaneo externo' &&
            $periodicidad === 'trimestral'
        );

        /*
        |--------------------------------------------------------------------------
        | Calcular año operativo
        |--------------------------------------------------------------------------
        */

        $indiceInicial = (
            ($anioOperativo - 1) * $ciclosPorAnio
        );

        // Año que identifica al conjunto de ciclos.
        $anioBase = $primeraEjecucion->year
            + ($anioOperativo - 1);

        $ciclos = [];

        /*
        |--------------------------------------------------------------------------
        | Generación de ciclos
        |--------------------------------------------------------------------------
        */

        for ($i = 0; $i < $ciclosPorAnio; $i++) {

            $indice = $indiceInicial + $i;

            // Inicio programado de ejecución
            if ($esASV) {

                // ASV: intervalo exacto de 90 días
                $fechaEjecucion = $primeraEjecucion
                    ->copy()
                    ->addDays(90 * $indice);

            } else {

                // Mensual, trimestral general y semestral
                $fechaEjecucion = $primeraEjecucion
                    ->copy()
                    ->addMonthsNoOverflow(
                        $mesesPorIntervalo * $indice
                    );
            }

            // Planeación
            $fechaPlaneacionInicio = $fechaEjecucion
                ->copy()
                ->subDays($diasPlaneacion);

            $fechaPlaneacionFin = $fechaEjecucion
                ->copy()
                ->subDay();

            // Ejecución
            $fechaEjecucionFin = $fechaEjecucion
                ->copy()
                ->addDays($diasEjecucion - 1);

            // Reporteo
            $fechaReporteInicio = $fechaEjecucionFin
                ->copy()
                ->addDay();

            $fechaReporteFin = $fechaReporteInicio
                ->copy()
                ->addDays($diasReporte - 1);

            /*
            |--------------------------------------------------------------------------
            | Validar vigencia
            |--------------------------------------------------------------------------
            |
            | No generar ciclos cuyo reporteo termine
            | después de la fecha límite.
            */

            if (
                $fechaLimite &&
                $fechaReporteFin->gt($fechaLimite)
            ) {
                break;
            }

            // Número del ciclo
            $numeroCiclo = $i + 1;

            // Etiqueta visual
            $prefijo = match ($periodicidad) {
                'mensual' => 'M',
                'trimestral' => 'Q',
                'semestral' => 'S',
            };

            $ciclos[] = [
                'anio' => $anioBase,

                'numero_ciclo' => $numeroCiclo,

                'etiqueta' => $prefijo . $numeroCiclo,

                'fecha_planeacion_inicio' =>
                    $fechaPlaneacionInicio->toDateString(),

                'fecha_planeacion_fin' =>
                    $fechaPlaneacionFin->toDateString(),

                'fecha_ejecucion_inicio_programada' =>
                    $fechaEjecucion->toDateString(),

                'fecha_ejecucion_fin_programada' =>
                    $fechaEjecucionFin->toDateString(),

                'fecha_reporte_inicio' =>
                    $fechaReporteInicio->toDateString(),

                'fecha_reporte_fin' =>
                    $fechaReporteFin->toDateString(),
            ];
        }

        return $ciclos;
    }




    /**
     * Genera y guarda los ciclos y sus actividades.
     *
     * Protege los ciclos existentes y conserva los avances
     * de las actividades que ya fueron creadas.
     */
    public function generar(
        ProgramacionProyecto $programacion,
        int $anioOperativo = 1,
        array $responsablesPorCiclo = []
    ): array {

        if (!$programacion->exists || !$programacion->id) {
            throw new InvalidArgumentException(
                'Primero debes guardar la programación.'
            );
        }

        $programacionId = $programacion->id;

        $resultado = DB::transaction(function () use (
            $programacionId,
            $anioOperativo,
            $responsablesPorCiclo
        ) {

            /*
            |--------------------------------------------------------------------------
            | 1. Bloquear la programación
            |--------------------------------------------------------------------------
            |
            | Evita que dos solicitudes generen simultáneamente
            | los mismos ciclos de una programación.
            */

            $programacion = ProgramacionProyecto::query()
                ->whereKey($programacionId)
                ->lockForUpdate()
                ->firstOrFail();

            $programacion->load([
                'proyecto.tipoProyecto',
                'tipoActividad',
            ]);

            /*
            |--------------------------------------------------------------------------
            | 2. Calcular ciclos
            |--------------------------------------------------------------------------
            */

            $ciclosPrevistos = $this->previsualizar(
                $programacion,
                $anioOperativo
            );

            $tipoServicio = $this->determinarTipoServicio(
                $programacion
            );

            $ciclosCreados = 0;
            $ciclosExistentes = 0;
            $ciclosNuevosConResponsable = [];

            $actividadesCreadas = 0;
            $actividadesExistentes = 0;

            $resultado = [];

            /*
            |--------------------------------------------------------------------------
            | 3. Procesar ciclos
            |--------------------------------------------------------------------------
            */

            foreach ($ciclosPrevistos as $datos) {

                $identificadorCiclo = [
                    'programacion_proyecto_id' => $programacion->id,
                    'anio' => $datos['anio'],
                    'numero_ciclo' => $datos['numero_ciclo'],
                ];

                /*
                |--------------------------------------------------------------------------
                | Buscar ciclo existente
                |--------------------------------------------------------------------------
                */

                $ciclo = CicloProyecto::query()
                    ->where($identificadorCiclo)
                    ->lockForUpdate()
                    ->first();

                /*
                |--------------------------------------------------------------------------
                | Crear ciclo si no existe
                |--------------------------------------------------------------------------
                */

                if (!$ciclo) {

                    $claveResponsable = $datos['anio'] . ':' . $datos['numero_ciclo'];
                    $responsableId = $responsablesPorCiclo[$claveResponsable] ?? null;

                    $ciclo = CicloProyecto::create([
                        'programacion_proyecto_id' => $programacion->id,

                        'responsable_id' => $responsableId,

                        'proyecto_id' => $programacion->proyecto_id,

                        'tipo_servicio' => $tipoServicio,

                        'numero_ciclo' => $datos['numero_ciclo'],

                        'anio' => $datos['anio'],

                        'fecha_ejecucion_inicio_programada' =>
                            $datos['fecha_ejecucion_inicio_programada'],

                        'fecha_ejecucion_inicio_real' => null,

                        'estado' => 'planeado',

                        'observaciones' => null,
                    ]);

                    $ciclosCreados++;

                    if ($ciclo->responsable_id) {
                        $ciclosNuevosConResponsable[] = $ciclo->id;
                    }

                } else {

                    /*
                    |--------------------------------------------------------------------------
                    | Comprobar consistencia
                    |--------------------------------------------------------------------------
                    |
                    | No modificar un ciclo existente si la
                    | programación cambió sus fechas o clasificación.
                    */

                    $fechaExistente = $ciclo->fecha_ejecucion_inicio_programada
                        ? Carbon::parse(
                            $ciclo->fecha_ejecucion_inicio_programada
                        )->toDateString()
                        : null;

                    $fechaEsperada = $datos[
                        'fecha_ejecucion_inicio_programada'
                    ];

                    $cicloInconsistente =
                        (int) $ciclo->proyecto_id !==
                            (int) $programacion->proyecto_id ||

                        $ciclo->tipo_servicio !== $tipoServicio ||

                        $fechaExistente !== $fechaEsperada;

                    if ($cicloInconsistente) {

                        throw new InvalidArgumentException(
                            'El ciclo ' . $datos['etiqueta'] .
                            ' ya existe, pero sus datos no coinciden ' .
                            'con la programación actual. Revisa el ciclo ' .
                            'antes de volver a generar.'
                        );
                    }

                    $ciclosExistentes++;
                }

                /*
                |--------------------------------------------------------------------------
                | 4. Definir las tres fases
                |--------------------------------------------------------------------------
                */

                $fases = [

                    'planeacion' => [

                        'nombre' => 'Planeación',

                        'descripcion' =>
                            'Preparación y coordinación de la evaluación.',

                        'fecha_inicio' =>
                            $datos['fecha_planeacion_inicio'],

                        'fecha_fin' =>
                            $datos['fecha_planeacion_fin'],

                    ],

                    'ejecucion' => [

                        'nombre' => 'Ejecución',

                        'descripcion' =>
                            'Realización de la evaluación de seguridad.',

                        'fecha_inicio' =>
                            $datos['fecha_ejecucion_inicio_programada'],

                        'fecha_fin' =>
                            $datos['fecha_ejecucion_fin_programada'],

                    ],

                    'reporteo' => [

                        'nombre' => 'Reporteo',

                        'descripcion' =>
                            'Análisis de resultados y elaboración del reporte.',

                        'fecha_inicio' =>
                            $datos['fecha_reporte_inicio'],

                        'fecha_fin' =>
                            $datos['fecha_reporte_fin'],

                    ],

                ];

                $actividadesDelCiclo = 0;

                /*
                |--------------------------------------------------------------------------
                | 5. Crear actividades sin sobrescribir existentes
                |--------------------------------------------------------------------------
                */

                foreach ($fases as $fase => $informacion) {

                    $actividad = $ciclo->actividades()
                        ->where('fase', $fase)
                        ->lockForUpdate()
                        ->first();

                    if ($actividad) {

                        // Conservar fechas, estado, porcentaje
                        // y cualquier modificación del consultor.

                        $actividadesExistentes++;

                        continue;
                    }

                    $ciclo->actividades()->create([

                        'proyecto_id' => $programacion->proyecto_id,

                        'ciclo_proyecto_id' => $ciclo->id,

                        'responsable_id' => $ciclo->responsable_id,

                        'tipo_actividad_id' =>
                            $programacion->tipo_actividad_id,

                        'fase' => $fase,

                        'nombre' =>
                            $datos['etiqueta'] . ' - ' .
                            $informacion['nombre'],

                        'descripcion' =>
                            $informacion['descripcion'],

                        'prioridad' => 'Media',

                        'estado' => 'Pendiente',

                        'porcentaje' => 0,

                        'fecha_inicio' =>
                            $informacion['fecha_inicio'],

                        'fecha_fin' =>
                            $informacion['fecha_fin'],

                    ]);

                    $actividadesCreadas++;
                    $actividadesDelCiclo++;

                }

                /*
                |--------------------------------------------------------------------------
                | 6. Resumen del ciclo
                |--------------------------------------------------------------------------
                */

                $resultado[] = [

                    'ciclo_id' => $ciclo->id,

                    'etiqueta' => $datos['etiqueta'],

                    'anio' => $datos['anio'],

                    'actividades_creadas' => $actividadesDelCiclo,

                ];

            }

            /*
            |--------------------------------------------------------------------------
            | 7. Resumen general
            |--------------------------------------------------------------------------
            */

            return [

                'programacion_id' => $programacion->id,

                'ciclos_previstos' => count($ciclosPrevistos),

                'ciclos_creados' => $ciclosCreados,

                'ciclos_existentes' => $ciclosExistentes,

                'actividades_creadas' => $actividadesCreadas,

                'actividades_existentes' => $actividadesExistentes,

                'ciclos' => $resultado,
                '_ciclos_nuevos_con_responsable' => $ciclosNuevosConResponsable,

            ];

        });

        // Enviar avisos después de confirmar la transacción de generación.
        foreach ($resultado['_ciclos_nuevos_con_responsable'] as $cicloId) {
            $ciclo = CicloProyecto::query()
                ->with(['proyecto', 'programacion', 'responsable'])
                ->find($cicloId);

            if ($ciclo) {
                $this->notificaciones->cicloResponsableAsignado($ciclo);
            }
        }

        unset($resultado['_ciclos_nuevos_con_responsable']);

        return $resultado;
    }


    /**
     * Determina la clasificación del servicio.
     */
    private function determinarTipoServicio(
        ProgramacionProyecto $programacion
    ): string {

        $tipoProyecto = mb_strtolower(
            trim($programacion->proyecto->tipoProyecto->nombre ?? '')
        );

        $tipoActividad = mb_strtolower(
            trim($programacion->tipoActividad->nombre ?? '')
        );

        if ($tipoProyecto === 'iso 27001') {
            return 'iso27001';
        }

        if ($tipoProyecto === 'pci dss') {

            if ($tipoActividad === 'escaneo externo') {
                return 'asv';
            }

            if (str_contains($tipoActividad, 'pentest')) {
                return 'pentest';
            }

            if (str_contains($tipoActividad, 'escaneo')) {
                return 'escaneo';
            }
        }

        throw new InvalidArgumentException(
            'No se pudo determinar el tipo de servicio.'
        );
    }

    /**
     * Construye la etiqueta visual del ciclo.
     */
    private function obtenerEtiqueta(
        string $periodicidad,
        int $numeroCiclo
    ): string {

        $prefijo = match (strtolower($periodicidad)) {
            'mensual' => 'M',
            'trimestral' => 'Q',
            'semestral' => 'S',
            default => throw new InvalidArgumentException(
                'Periodicidad no válida.'
            ),
        };

        return $prefijo . $numeroCiclo;
    }

}
