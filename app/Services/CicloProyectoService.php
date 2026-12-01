<?php

namespace App\Services;

use App\Models\Actividad;
use App\Models\CicloProyecto;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use LogicException;

class CicloProyectoService
{
    /**
     * Estados oficiales del ciclo.
     */
    public const ESTADO_PLANEADO = 'planeado';
    public const ESTADO_EJECUCION = 'ejecucion';
    public const ESTADO_SUSPENDIDO = 'suspendido';
    public const ESTADO_FINALIZADO = 'finalizado';

    public function __construct(
        private readonly NotificacionService $notificaciones
    ) {
    }

    /**
     * Actualiza el porcentaje de una fase automática, sincroniza el ciclo
     * y notifica únicamente cuando la fase cruza de menos de 100% a 100%.
     */
    public function actualizarAvance(
        Actividad $actividad,
        int $porcentaje
    ): Actividad {
        if ($actividad->ciclo_proyecto_id === null) {
            throw new LogicException(
                'Esta operación solamente aplica a actividades automáticas.'
            );
        }

        $this->validarPorcentaje($porcentaje);

        $resultado = DB::transaction(function () use (
            $actividad,
            $porcentaje
        ): array {
            // Bloquear el ciclo para evitar modificaciones simultáneas.
            $ciclo = CicloProyecto::query()
                ->whereKey($actividad->ciclo_proyecto_id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validarCicloEditable($ciclo);

            $estadoAnteriorCiclo = $ciclo->estado;

            // Bloquear la actividad que se va a actualizar.
            $actividadBloqueada = Actividad::query()
                ->whereKey($actividad->id)
                ->where('ciclo_proyecto_id', $ciclo->id)
                ->lockForUpdate()
                ->firstOrFail();

            $porcentajeAnterior = (int) $actividadBloqueada->porcentaje;

            // Actualizar exclusivamente porcentaje y estado de la fase.
            $actividadBloqueada->actualizarAvanceAutomatico($porcentaje);

            // Recalcular el estado general del ciclo.
            $this->recalcularEstadoBloqueado($ciclo);

            $actividadActualizada = $actividadBloqueada->fresh([
                'proyecto',
                'tipoActividad',
                'ciclo.programacion',
            ]);

            $cicloActualizado = $ciclo->fresh([
                'proyecto',
                'programacion',
            ]);

            return [
                'actividad' => $actividadActualizada,
                'ciclo' => $cicloActualizado,
                'fase_completada' => (
                    $porcentajeAnterior < 100 && $porcentaje === 100
                ),
                'ciclo_finalizado' => (
                    $estadoAnteriorCiclo !== self::ESTADO_FINALIZADO &&
                    $cicloActualizado->estado === self::ESTADO_FINALIZADO
                ),
            ];
        });

        // Los avisos se guardan después de confirmar la transacción del avance.
        if ($resultado['fase_completada']) {
            $this->notificaciones->faseCompletada($resultado['actividad']);
        }

        if ($resultado['ciclo_finalizado']) {
            $this->notificaciones->cicloFinalizado($resultado['ciclo']);
        }

        return $resultado['actividad'];
    }

    /**
     * Sincroniza el estado de un ciclo existente a partir de sus tres fases.
     */
    public function sincronizarEstado(
        CicloProyecto $ciclo
    ): CicloProyecto {
        $resultado = DB::transaction(function () use ($ciclo): array {
            $cicloBloqueado = CicloProyecto::query()
                ->whereKey($ciclo->id)
                ->lockForUpdate()
                ->firstOrFail();

            // No modificar ciclos suspendidos o finalizados.
            if (in_array($cicloBloqueado->estado, [
                self::ESTADO_SUSPENDIDO,
                self::ESTADO_FINALIZADO,
            ], true)) {
                return [
                    'ciclo' => $cicloBloqueado,
                    'finalizado' => false,
                ];
            }

            $estadoAnterior = $cicloBloqueado->estado;

            $this->recalcularEstadoBloqueado($cicloBloqueado);

            $cicloActualizado = $cicloBloqueado->fresh([
                'proyecto',
                'programacion',
                'actividades.tipoActividad',
            ]);

            return [
                'ciclo' => $cicloActualizado,
                'finalizado' => (
                    $estadoAnterior !== self::ESTADO_FINALIZADO &&
                    $cicloActualizado->estado === self::ESTADO_FINALIZADO
                ),
            ];
        });

        if ($resultado['finalizado']) {
            $this->notificaciones->cicloFinalizado($resultado['ciclo']);
        }

        return $resultado['ciclo'];
    }

    /**
     * Suspende un ciclo sin perder sus avances.
     * Una llamada repetida sobre un ciclo ya suspendido no genera otro aviso.
     */
    public function suspender(
        CicloProyecto $ciclo
    ): CicloProyecto {
        $resultado = DB::transaction(function () use ($ciclo): array {
            $cicloBloqueado = CicloProyecto::query()
                ->whereKey($ciclo->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cicloBloqueado->estado === self::ESTADO_FINALIZADO) {
                throw new LogicException(
                    'No se puede suspender un ciclo finalizado.'
                );
            }

            if ($cicloBloqueado->estado === self::ESTADO_SUSPENDIDO) {
                return [
                    'ciclo' => $cicloBloqueado->loadMissing([
                        'proyecto',
                        'programacion',
                    ]),
                    'notificar' => false,
                ];
            }

            $cicloBloqueado->update([
                'estado' => self::ESTADO_SUSPENDIDO,
            ]);

            return [
                'ciclo' => $cicloBloqueado->fresh([
                    'proyecto',
                    'programacion',
                ]),
                'notificar' => true,
            ];
        });

        if ($resultado['notificar']) {
            $this->notificaciones->cicloSuspendido($resultado['ciclo']);
        }

        return $resultado['ciclo'];
    }

    /**
     * Reanuda un ciclo suspendido y recalcula su estado según sus tres fases.
     */
    public function reanudar(
        CicloProyecto $ciclo
    ): CicloProyecto {
        $resultado = DB::transaction(function () use ($ciclo): array {
            $cicloBloqueado = CicloProyecto::query()
                ->whereKey($ciclo->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cicloBloqueado->estado !== self::ESTADO_SUSPENDIDO) {
                throw new LogicException(
                    'Solamente se pueden reanudar ciclos suspendidos.'
                );
            }

            $this->recalcularEstadoBloqueado($cicloBloqueado);

            $cicloActualizado = $cicloBloqueado->fresh([
                'proyecto',
                'programacion',
                'actividades.tipoActividad',
            ]);

            return [
                'ciclo' => $cicloActualizado,
                'finalizado' => $cicloActualizado->estado === self::ESTADO_FINALIZADO,
            ];
        });

        $this->notificaciones->cicloReanudado($resultado['ciclo']);

        // Caso excepcional: si el ciclo ya tenía las tres fases al 100%
        // mientras estaba suspendido, también se registra su finalización.
        if ($resultado['finalizado']) {
            $this->notificaciones->cicloFinalizado($resultado['ciclo']);
        }

        return $resultado['ciclo'];
    }

    /**
     * Calcula el estado del ciclo a partir de sus tres actividades.
     * Debe ejecutarse dentro de una transacción con el ciclo bloqueado.
     */
    private function recalcularEstadoBloqueado(
        CicloProyecto $ciclo
    ): void {
        // No permitir que un ciclo finalizado retroceda.
        if ($ciclo->estado === self::ESTADO_FINALIZADO) {
            return;
        }

        $actividades = $ciclo->actividades()
            ->lockForUpdate()
            ->get([
                'id',
                'ciclo_proyecto_id',
                'fase',
                'porcentaje',
            ])
            ->keyBy('fase');

        $fasesRequeridas = [
            'planeacion',
            'ejecucion',
            'reporteo',
        ];

        foreach ($fasesRequeridas as $fase) {
            if (!$actividades->has($fase)) {
                $ciclo->update([
                    'estado' => self::ESTADO_PLANEADO,
                ]);

                return;
            }
        }

        $planeacion = (int) $actividades->get('planeacion')->porcentaje;
        $ejecucion = (int) $actividades->get('ejecucion')->porcentaje;
        $reporteo = (int) $actividades->get('reporteo')->porcentaje;

        $todasCompletadas = (
            $planeacion === 100 &&
            $ejecucion === 100 &&
            $reporteo === 100
        );

        if ($todasCompletadas) {
            $nuevoEstado = self::ESTADO_FINALIZADO;
        } elseif ($planeacion === 100) {
            $nuevoEstado = self::ESTADO_EJECUCION;
        } else {
            $nuevoEstado = self::ESTADO_PLANEADO;
        }

        $ciclo->update([
            'estado' => $nuevoEstado,
        ]);
    }

    /**
     * Evita modificar ciclos suspendidos o finalizados.
     */
    private function validarCicloEditable(
        CicloProyecto $ciclo
    ): void {
        if ($ciclo->estado === self::ESTADO_SUSPENDIDO) {
            throw new LogicException(
                'El ciclo está suspendido. Debes reanudarlo antes de actualizar sus fases.'
            );
        }

        if ($ciclo->estado === self::ESTADO_FINALIZADO) {
            throw new LogicException(
                'El ciclo está finalizado y sus avances están protegidos.'
            );
        }
    }

    private function validarPorcentaje(int $porcentaje): void
    {
        if ($porcentaje < 0 || $porcentaje > 100) {
            throw new InvalidArgumentException(
                'El porcentaje debe estar entre 0 y 100.'
            );
        }
    }
}
