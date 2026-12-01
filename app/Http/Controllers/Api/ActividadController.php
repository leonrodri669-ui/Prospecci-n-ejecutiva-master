<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\Proyecto;
use App\Models\User;
use App\Services\CicloProyectoService;
use App\Services\NotificacionService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use LogicException;

class ActividadController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();

        $actividades = $usuario->actividadesVisiblesQuery()
            ->with([
                'proyecto.empresa',
                'proyecto.consultorFront',
                'proyecto.consultorBack',
                'proyecto.consultoresBack',
                'tipoActividad',
                'responsable',
                'ciclo.programacion.tipoActividad',
            ])
            ->orderBy('fecha_inicio')
            ->orderBy('id')
            ->get();

        if (!$usuario->esAdministrador()) {
            $actividades->each(function ($actividad) use ($usuario) {
                $proyecto = $actividad->proyecto;
                $esFront = $proyecto && (int) $proyecto->consultor_front_id === (int) $usuario->id;
                if (!$esFront && $proyecto?->empresa) {
                    $proyecto->empresa->makeHidden(['direccion', 'telefono', 'correo', 'observaciones']);
                }
            });
        }

        return response()->json([
            'message' => 'Actividades obtenidas correctamente.',
            'actividades' => $actividades,
        ], 200);
    }

    public function store(Request $request, NotificacionService $notificaciones)
    {
        abort_unless($request->user()->esAdministrador(), 403, 'Solo el administrador puede crear y asignar actividades.');

        $validated = $request->validate([
            'proyecto_id' => 'required|exists:proyectos,id',
            'tipo_actividad_id' => 'required|exists:tipos_actividad,id',
            'responsable_id' => 'nullable|integer|exists:users,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'prioridad' => 'required|in:Baja,Media,Alta',
            'estado' => 'required|in:Pendiente,En progreso,Completado,Cancelado',
            'porcentaje' => 'nullable|integer|min:0|max:100',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        if (!empty($validated['responsable_id'])) {
            $this->validarResponsableParaProyecto((int) $validated['responsable_id'], (int) $validated['proyecto_id']);
        }

        $actividad = Actividad::create($validated);
        $notificaciones->actividadRegistrada($actividad);
        $actividad->load(['proyecto.empresa', 'tipoActividad', 'responsable']);

        return response()->json([
            'message' => 'Actividad manual creada correctamente.',
            'actividad' => $actividad,
        ], 201);
    }

    public function show(Request $request, Actividad $actividad)
    {
        abort_unless($request->user()->puedeVerActividad($actividad), 404);

        $actividad->load([
            'proyecto.empresa',
            'proyecto.consultorFront',
            'proyecto.consultorBack',
            'proyecto.consultoresBack',
            'tipoActividad',
            'responsable',
            'ciclo.programacion.tipoActividad',
        ]);

        $proyecto = $actividad->proyecto;
        $esFront = $proyecto && (int) $proyecto->consultor_front_id === (int) $request->user()->id;
        if (!$request->user()->esAdministrador() && !$esFront && $proyecto?->empresa) {
            $proyecto->empresa->makeHidden(['direccion', 'telefono', 'correo', 'observaciones']);
        }

        return response()->json([
            'message' => 'Actividad obtenida correctamente.',
            'actividad' => $actividad,
        ], 200);
    }

    public function update(Request $request, Actividad $actividad, NotificacionService $notificaciones)
    {
        if ($actividad->ciclo_proyecto_id !== null) {
            return response()->json([
                'message' => 'Esta actividad pertenece a un ciclo automático. Solo puedes actualizar su porcentaje de avance.',
            ], 403);
        }

        $usuario = $request->user();
        abort_unless($usuario->puedeVerActividad($actividad), 404);

        if ($usuario->esAdministrador()) {
            $validated = $request->validate([
                'proyecto_id' => 'required|exists:proyectos,id',
                'tipo_actividad_id' => 'required|exists:tipos_actividad,id',
                'responsable_id' => 'sometimes|required|integer|exists:users,id',
                'nombre' => 'required|string|max:255',
                'descripcion' => 'nullable|string',
                'prioridad' => 'required|in:Baja,Media,Alta',
                'estado' => 'required|in:Pendiente,En progreso,Completado,Cancelado',
                'porcentaje' => 'nullable|integer|min:0|max:100',
                'fecha_inicio' => 'nullable|date',
                'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            ]);
        } else {
            // El responsable puede actualizar avance/estado, no reasignar ni
            // alterar proyecto, descripción, fechas o datos maestros.
            $validated = $request->validate([
                'estado' => 'sometimes|required|in:Pendiente,En progreso,Completado,Cancelado',
                'porcentaje' => 'sometimes|required|integer|min:0|max:100',
            ]);

            abort_if(empty($validated), 422, 'Indica un estado o porcentaje para actualizar.');
        }

        $estadoAnterior = $actividad->estado;
        $responsableAnteriorId = (int) ($actividad->responsable_id ?? 0);

        if (array_key_exists('responsable_id', $validated) && $validated['responsable_id'] !== null) {
            $this->validarResponsableParaProyecto((int) $validated['responsable_id'], (int) $validated['proyecto_id']);
        }

        $actividad->update($validated);

        if ($responsableAnteriorId !== (int) ($actividad->responsable_id ?? 0)) {
            $notificaciones->actividadResponsableAsignado($actividad);
        }

        if ($estadoAnterior !== 'Completado' && $actividad->estado === 'Completado') {
            $notificaciones->actividadCompletada($actividad);
        }

        if ($estadoAnterior !== 'Cancelado' && $actividad->estado === 'Cancelado') {
            $notificaciones->actividadCancelada($actividad);
        }

        $actividad->load(['proyecto.empresa', 'tipoActividad', 'responsable']);

        return response()->json([
            'message' => 'Actividad actualizada correctamente.',
            'actividad' => $actividad,
        ], 200);
    }

    public function destroy(Request $request, Actividad $actividad)
    {
        abort_unless($request->user()->esAdministrador(), 403);

        if ($actividad->ciclo_proyecto_id !== null) {
            return response()->json([
                'message' => 'No puedes eliminar una actividad que pertenece a un ciclo automático.',
            ], 403);
        }

        $actividad->delete();

        return response()->json(['message' => 'Actividad eliminada correctamente.'], 200);
    }

    /** Valida que un responsable consultor pertenezca al proyecto; Admin puede asignarse globalmente. */
    private function validarResponsableParaProyecto(int $usuarioId, int $proyectoId): void
    {
        $responsable = User::findOrFail($usuarioId);
        $proyecto = Proyecto::with('consultoresBack')->findOrFail($proyectoId);

        if ($responsable->esAdministrador()) {
            return;
        }

        $esFront = (int) $proyecto->consultor_front_id === $usuarioId;
        $esBack = $proyecto->consultoresBack->contains(
            fn ($back) => (int) $back->id === $usuarioId
        );

        if (!$responsable->esConsultor() || (!$esFront && !$esBack)) {
            throw ValidationException::withMessages([
                'responsable_id' => 'El responsable debe ser el Front o pertenecer al equipo Back del proyecto seleccionado. Los administradores también pueden ser responsables.',
            ]);
        }
    }

    public function actualizarAvance(
        Request $request,
        Actividad $actividad,
        CicloProyectoService $cicloService
    ) {
        if ($actividad->ciclo_proyecto_id === null) {
            return response()->json([
                'message' => 'Esta operación solamente aplica a actividades automáticas.',
            ], 422);
        }

        abort_unless($request->user()->puedeVerActividad($actividad), 404);

        $validated = $request->validate([
            'porcentaje' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        try {
            $actividadActualizada = $cicloService->actualizarAvance(
                $actividad,
                (int) $validated['porcentaje']
            );
        } catch (LogicException $exception) {
            return response()->json(['message' => $exception->getMessage()], 409);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        $actividadActualizada->load([
            'proyecto.empresa',
            'tipoActividad',
            'responsable',
            'ciclo.programacion.tipoActividad',
        ]);

        return response()->json([
            'message' => 'El avance de la fase y el estado del ciclo se actualizaron correctamente.',
            'actividad' => $actividadActualizada,
            'ciclo' => $actividadActualizada->ciclo,
        ], 200);
    }
}
