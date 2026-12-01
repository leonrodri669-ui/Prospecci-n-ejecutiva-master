<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CicloProyecto;
use App\Services\CicloProyectoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use LogicException;

class CicloProyectoController extends Controller
{
    /** Suspender/reanudar cambia el estado global del ciclo; solo Admin. */
    public function suspender(Request $request, CicloProyecto $ciclo, CicloProyectoService $cicloService): JsonResponse
    {
        abort_unless($request->user()->esAdministrador(), 403, 'Solo el administrador puede suspender ciclos.');

        try {
            $cicloActualizado = $cicloService->suspender($ciclo);
            $cicloActualizado->load(['proyecto', 'programacion.tipoActividad', 'actividades.tipoActividad']);

            return response()->json([
                'message' => 'El ciclo se suspendió correctamente. Los avances y fechas se conservaron.',
                'ciclo' => $cicloActualizado,
            ], 200);
        } catch (LogicException $exception) {
            return response()->json(['message' => $exception->getMessage()], 409);
        }
    }

    public function reanudar(Request $request, CicloProyecto $ciclo, CicloProyectoService $cicloService): JsonResponse
    {
        abort_unless($request->user()->esAdministrador(), 403, 'Solo el administrador puede reanudar ciclos.');

        try {
            $cicloActualizado = $cicloService->reanudar($ciclo);
            $cicloActualizado->load(['proyecto', 'programacion.tipoActividad', 'actividades.tipoActividad']);
            $mensaje = match ($cicloActualizado->estado) {
                'planeado' => 'El ciclo se reanudó y permanece en Planeación.',
                'ejecucion' => 'El ciclo se reanudó y continúa En ejecución.',
                'finalizado' => 'El ciclo se reanudó y está Finalizado.',
                default => 'El ciclo se reanudó correctamente.',
            };

            return response()->json(['message' => $mensaje, 'ciclo' => $cicloActualizado], 200);
        } catch (LogicException $exception) {
            return response()->json(['message' => $exception->getMessage()], 409);
        }
    }
}
