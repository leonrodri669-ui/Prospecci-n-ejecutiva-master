<?php

namespace App\Services;

use App\Models\Actividad;
use App\Models\CicloProyecto;
use App\Models\Proyecto;
use App\Models\User;
use App\Notifications\NotificacionSistema;
use Illuminate\Support\Facades\Notification;

/**
 * Centraliza la creación y distribución de notificaciones.
 *
 * Reglas de destinatarios:
 * - Proyecto: Front asignado y administradores.
 * - Actividad manual: responsable de la actividad y administradores.
 * - Ciclo/fase automática: responsable único del ciclo y administradores.
 * - Los Back de un proyecto no reciben avisos generales del proyecto por el
 *   simple hecho de pertenecer al equipo; reciben los avisos de su trabajo asignado.
 */
class NotificacionService
{
    public function proyectoCreado(Proyecto $proyecto): void
    {
        $proyecto->loadMissing('consultorFront');

        $this->enviarAUsuarios([$proyecto->consultor_front_id], [
            'titulo' => 'Nuevo proyecto asignado',
            'mensaje' => sprintf(
                'Se creó el proyecto "%s" y quedaste como responsable Front.',
                $proyecto->nombre
            ),
            'categoria' => 'proyecto',
            'icono' => 'folder-plus',
            'prioridad' => 'normal',
            'url' => '/proyectos/' . $proyecto->id,
            'entidad_tipo' => 'proyecto',
            'entidad_id' => (string) $proyecto->id,
            'metadata' => [
                'proyecto_id' => $proyecto->id,
                'proyecto_nombre' => $proyecto->nombre,
                'consultor_front_id' => $proyecto->consultor_front_id,
            ],
        ]);
    }

    public function proyectoActualizado(Proyecto $proyecto): void
    {
        $proyecto->loadMissing('consultorFront');

        $this->enviarAUsuarios([$proyecto->consultor_front_id], [
            'titulo' => 'Proyecto actualizado',
            'mensaje' => sprintf(
                'Se actualizaron los datos del proyecto "%s".',
                $proyecto->nombre
            ),
            'categoria' => 'proyecto',
            'icono' => 'folder-pen',
            'prioridad' => 'normal',
            'url' => '/proyectos/' . $proyecto->id,
            'entidad_tipo' => 'proyecto',
            'entidad_id' => (string) $proyecto->id,
            'metadata' => [
                'proyecto_id' => $proyecto->id,
                'proyecto_nombre' => $proyecto->nombre,
                'consultor_front_id' => $proyecto->consultor_front_id,
            ],
        ]);
    }

    /** Nueva actividad manual: avisa a su responsable y a los administradores. */
    public function actividadRegistrada(Actividad $actividad): void
    {
        $actividad->loadMissing(['proyecto', 'tipoActividad', 'responsable']);
        $proyecto = $actividad->proyecto;

        if (!$proyecto) {
            return;
        }

        $responsableNombre = $actividad->responsable?->name;
        $mensaje = sprintf(
            'Se registró la actividad "%s" en el proyecto "%s".',
            $actividad->nombre,
            $proyecto->nombre
        );

        if ($responsableNombre) {
            $mensaje .= sprintf(' Responsable: %s.', $responsableNombre);
        }

        $this->enviarAUsuarios([$actividad->responsable_id], [
            'titulo' => 'Nueva actividad registrada',
            'mensaje' => $mensaje,
            'categoria' => 'actividad',
            'icono' => 'clipboard-plus',
            'prioridad' => $this->normalizarPrioridad($actividad->prioridad),
            'url' => '/actividades/' . $actividad->id,
            'entidad_tipo' => 'actividad',
            'entidad_id' => (string) $actividad->id,
            'metadata' => [
                'proyecto_id' => $proyecto->id,
                'proyecto_nombre' => $proyecto->nombre,
                'actividad_id' => $actividad->id,
                'responsable_id' => $actividad->responsable_id,
                'tipo_actividad' => $actividad->tipoActividad?->nombre,
                'estado' => $actividad->estado,
            ],
        ]);
    }

    /** Notifica una reasignación de actividad al nuevo responsable y a Admin. */
    public function actividadResponsableAsignado(Actividad $actividad): void
    {
        $actividad->loadMissing(['proyecto', 'responsable']);
        $proyecto = $actividad->proyecto;

        if (!$proyecto || !$actividad->responsable_id) {
            return;
        }

        $this->enviarAUsuarios([$actividad->responsable_id], [
            'titulo' => 'Actividad asignada',
            'mensaje' => sprintf(
                'Se te asignó la actividad "%s" del proyecto "%s".',
                $actividad->nombre,
                $proyecto->nombre
            ),
            'categoria' => 'actividad',
            'icono' => 'user-check',
            'prioridad' => $this->normalizarPrioridad($actividad->prioridad),
            'url' => '/actividades/' . $actividad->id,
            'entidad_tipo' => 'actividad',
            'entidad_id' => (string) $actividad->id,
            'metadata' => [
                'proyecto_id' => $proyecto->id,
                'proyecto_nombre' => $proyecto->nombre,
                'actividad_id' => $actividad->id,
                'responsable_id' => $actividad->responsable_id,
            ],
        ]);
    }

    public function actividadCompletada(Actividad $actividad): void
    {
        $actividad->loadMissing(['proyecto', 'responsable']);
        $proyecto = $actividad->proyecto;

        if (!$proyecto) {
            return;
        }

        $this->enviarAUsuarios([$actividad->responsable_id], [
            'titulo' => 'Actividad completada',
            'mensaje' => sprintf(
                'La actividad "%s" del proyecto "%s" se marcó como completada.',
                $actividad->nombre,
                $proyecto->nombre
            ),
            'categoria' => 'actividad',
            'icono' => 'clipboard-check',
            'prioridad' => 'normal',
            'url' => '/actividades/' . $actividad->id,
            'entidad_tipo' => 'actividad',
            'entidad_id' => (string) $actividad->id,
            'metadata' => [
                'proyecto_id' => $proyecto->id,
                'proyecto_nombre' => $proyecto->nombre,
                'actividad_id' => $actividad->id,
                'responsable_id' => $actividad->responsable_id,
            ],
        ]);
    }

    public function actividadCancelada(Actividad $actividad): void
    {
        $actividad->loadMissing(['proyecto', 'responsable']);
        $proyecto = $actividad->proyecto;

        if (!$proyecto) {
            return;
        }

        $this->enviarAUsuarios([$actividad->responsable_id], [
            'titulo' => 'Actividad cancelada',
            'mensaje' => sprintf(
                'La actividad "%s" del proyecto "%s" fue cancelada.',
                $actividad->nombre,
                $proyecto->nombre
            ),
            'categoria' => 'actividad',
            'icono' => 'clipboard-x',
            'prioridad' => 'normal',
            'url' => '/actividades/' . $actividad->id,
            'entidad_tipo' => 'actividad',
            'entidad_id' => (string) $actividad->id,
            'metadata' => [
                'proyecto_id' => $proyecto->id,
                'proyecto_nombre' => $proyecto->nombre,
                'actividad_id' => $actividad->id,
                'responsable_id' => $actividad->responsable_id,
            ],
        ]);
    }

    public function faseCompletada(Actividad $actividad): void
    {
        $actividad->loadMissing(['proyecto', 'ciclo.programacion', 'ciclo.responsable']);
        $proyecto = $actividad->proyecto;
        $ciclo = $actividad->ciclo;

        if (!$proyecto || !$ciclo) {
            return;
        }

        $fase = match ($actividad->fase) {
            'planeacion' => 'Planeación',
            'ejecucion' => 'Ejecución',
            'reporteo' => 'Reporteo',
            default => ucfirst((string) $actividad->fase),
        };

        $etiquetaCiclo = $this->etiquetaCiclo($ciclo);
        $responsableId = $ciclo->responsable_id ?: $actividad->responsable_id;

        $this->enviarAUsuarios([$responsableId], [
            'titulo' => 'Fase completada',
            'mensaje' => sprintf(
                'La fase de %s del ciclo %s del proyecto "%s" llegó al 100%%.',
                $fase,
                $etiquetaCiclo,
                $proyecto->nombre
            ),
            'categoria' => 'ciclo',
            'icono' => 'check-circle',
            'prioridad' => 'normal',
            'url' => '/actividades',
            'entidad_tipo' => 'actividad',
            'entidad_id' => (string) $actividad->id,
            'metadata' => [
                'proyecto_id' => $proyecto->id,
                'proyecto_nombre' => $proyecto->nombre,
                'ciclo_id' => $ciclo->id,
                'ciclo_etiqueta' => $etiquetaCiclo,
                'actividad_id' => $actividad->id,
                'fase' => $actividad->fase,
                'porcentaje' => 100,
                'responsable_id' => $responsableId,
            ],
        ]);
    }

    /** Avisa al responsable del ciclo cuando se le asigna una evaluación nueva o existente. */
    public function cicloResponsableAsignado(CicloProyecto $ciclo): void
    {
        $ciclo->loadMissing(['proyecto', 'programacion', 'responsable']);
        $proyecto = $ciclo->proyecto;

        if (!$proyecto || !$ciclo->responsable_id) {
            return;
        }

        $etiquetaCiclo = $this->etiquetaCiclo($ciclo);

        $this->enviarAUsuarios([$ciclo->responsable_id], [
            'titulo' => 'Ciclo asignado',
            'mensaje' => sprintf(
                'Se te asignó el ciclo %s del proyecto "%s". Eres responsable de Planeación, Ejecución y Reporteo.',
                $etiquetaCiclo,
                $proyecto->nombre
            ),
            'categoria' => 'ciclo',
            'icono' => 'calendar-check',
            'prioridad' => 'normal',
            'url' => '/actividades',
            'entidad_tipo' => 'ciclo',
            'entidad_id' => (string) $ciclo->id,
            'metadata' => [
                'proyecto_id' => $proyecto->id,
                'proyecto_nombre' => $proyecto->nombre,
                'ciclo_id' => $ciclo->id,
                'ciclo_etiqueta' => $etiquetaCiclo,
                'responsable_id' => $ciclo->responsable_id,
            ],
        ]);
    }

    public function cicloSuspendido(CicloProyecto $ciclo): void
    {
        $ciclo->loadMissing(['proyecto', 'programacion', 'responsable']);
        $proyecto = $ciclo->proyecto;

        if (!$proyecto) {
            return;
        }

        $etiquetaCiclo = $this->etiquetaCiclo($ciclo);

        $this->enviarAUsuarios([$ciclo->responsable_id], [
            'titulo' => 'Ciclo suspendido',
            'mensaje' => sprintf(
                'Se suspendió el ciclo %s del proyecto "%s". Los avances se conservaron.',
                $etiquetaCiclo,
                $proyecto->nombre
            ),
            'categoria' => 'ciclo',
            'icono' => 'pause-circle',
            'prioridad' => 'normal',
            'url' => '/actividades',
            'entidad_tipo' => 'ciclo',
            'entidad_id' => (string) $ciclo->id,
            'metadata' => [
                'proyecto_id' => $proyecto->id,
                'proyecto_nombre' => $proyecto->nombre,
                'ciclo_id' => $ciclo->id,
                'ciclo_etiqueta' => $etiquetaCiclo,
                'estado' => $ciclo->estado,
                'responsable_id' => $ciclo->responsable_id,
            ],
        ]);
    }

    public function cicloReanudado(CicloProyecto $ciclo): void
    {
        $ciclo->loadMissing(['proyecto', 'programacion', 'responsable']);
        $proyecto = $ciclo->proyecto;

        if (!$proyecto) {
            return;
        }

        $etiquetaCiclo = $this->etiquetaCiclo($ciclo);

        $this->enviarAUsuarios([$ciclo->responsable_id], [
            'titulo' => 'Ciclo reanudado',
            'mensaje' => sprintf(
                'Se reanudó el ciclo %s del proyecto "%s".',
                $etiquetaCiclo,
                $proyecto->nombre
            ),
            'categoria' => 'ciclo',
            'icono' => 'play-circle',
            'prioridad' => 'normal',
            'url' => '/actividades',
            'entidad_tipo' => 'ciclo',
            'entidad_id' => (string) $ciclo->id,
            'metadata' => [
                'proyecto_id' => $proyecto->id,
                'proyecto_nombre' => $proyecto->nombre,
                'ciclo_id' => $ciclo->id,
                'ciclo_etiqueta' => $etiquetaCiclo,
                'estado' => $ciclo->estado,
                'responsable_id' => $ciclo->responsable_id,
            ],
        ]);
    }

    public function cicloFinalizado(CicloProyecto $ciclo): void
    {
        $ciclo->loadMissing(['proyecto', 'programacion', 'responsable']);
        $proyecto = $ciclo->proyecto;

        if (!$proyecto) {
            return;
        }

        $etiquetaCiclo = $this->etiquetaCiclo($ciclo);

        $this->enviarAUsuarios([$ciclo->responsable_id], [
            'titulo' => 'Evaluación completada',
            'mensaje' => sprintf(
                'Se completó la evaluación %s del proyecto "%s". Las tres fases llegaron al 100%%.',
                $etiquetaCiclo,
                $proyecto->nombre
            ),
            'categoria' => 'ciclo',
            'icono' => 'award',
            'prioridad' => 'alta',
            'url' => '/actividades',
            'entidad_tipo' => 'ciclo',
            'entidad_id' => (string) $ciclo->id,
            'metadata' => [
                'proyecto_id' => $proyecto->id,
                'proyecto_nombre' => $proyecto->nombre,
                'ciclo_id' => $ciclo->id,
                'ciclo_etiqueta' => $etiquetaCiclo,
                'estado' => $ciclo->estado,
                'responsable_id' => $ciclo->responsable_id,
            ],
        ]);
    }

    /**
     * En todos los eventos de trabajo, el responsable recibe el aviso y Admin
     * mantiene visibilidad global. Los IDs se deduplican para no enviar avisos repetidos.
     *
     * @param array<int, int|string|null> $usuarioIds
     */
    private function enviarAUsuarios(array $usuarioIds, array $datos): void
    {
        $administradores = User::query()
            ->where('rol', User::ROL_ADMINISTRADOR)
            ->pluck('id');

        $ids = collect($usuarioIds)
            ->filter(fn ($id) => $id !== null && $id !== '')
            ->map(fn ($id) => (int) $id)
            ->merge($administradores)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return;
        }

        $destinatarios = User::query()->whereIn('id', $ids)->get();

        if ($destinatarios->isEmpty()) {
            return;
        }

        try {
            Notification::send($destinatarios, new NotificacionSistema($datos));
        } catch (\Throwable $exception) {
            // Una falla de notificación no debe revertir la operación de negocio.
            report($exception);
        }
    }

    private function etiquetaCiclo(CicloProyecto $ciclo): string
    {
        $periodicidad = strtolower((string) $ciclo->programacion?->periodicidad);

        $prefijo = match ($periodicidad) {
            'mensual' => 'M',
            'trimestral' => 'Q',
            'semestral' => 'S',
            default => match ($ciclo->tipo_servicio) {
                'asv' => 'Q',
                'pentest', 'iso27001' => 'S',
                default => 'C',
            },
        };

        return $prefijo . $ciclo->numero_ciclo . ' (' . $ciclo->anio . ')';
    }

    private function normalizarPrioridad(?string $prioridad): string
    {
        return match (strtolower((string) $prioridad)) {
            'alta' => 'alta',
            'baja' => 'baja',
            default => 'normal',
        };
    }
}
