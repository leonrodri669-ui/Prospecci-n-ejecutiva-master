<?php

namespace App\Http\Controllers;

use App\Models\CicloProyecto;
use App\Models\User;
use App\Services\CicloProyectoService;
use App\Services\NotificacionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use LogicException;

class CicloProyectoController extends Controller
{
    /** Suspender un ciclo afecta sus tres fases; es una operación administrativa. */
    public function suspender(CicloProyecto $ciclo, CicloProyectoService $cicloService): RedirectResponse
    {
        abort_unless(request()->user()->esAdministrador(), 403);

        try {
            $cicloService->suspender($ciclo);
            return back()->with('success', 'El ciclo se suspendió correctamente. Sus avances y fechas se conservaron.');
        } catch (LogicException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function reanudar(CicloProyecto $ciclo, CicloProyectoService $cicloService): RedirectResponse
    {
        abort_unless(request()->user()->esAdministrador(), 403);

        try {
            $cicloActualizado = $cicloService->reanudar($ciclo);
            $mensaje = match ($cicloActualizado->estado) {
                'planeado' => 'El ciclo se reanudó y permanece en Planeación.',
                'ejecucion' => 'El ciclo se reanudó y continúa En ejecución.',
                'finalizado' => 'El ciclo se reanudó y se encuentra Finalizado porque sus tres fases están completas.',
                default => 'El ciclo se reanudó correctamente.',
            };
            return back()->with('success', $mensaje);
        } catch (LogicException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    /**
     * Asigna un único responsable al ciclo y sincroniza las tres fases.
     * No modifica avances, estados, fechas ni observaciones.
     */
    public function actualizarResponsable(
        Request $request,
        CicloProyecto $ciclo,
        NotificacionService $notificaciones
    ): RedirectResponse
    {
        abort_unless($request->user()->esAdministrador(), 403);

        $validated = $request->validate([
            'responsable_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $responsable = User::findOrFail((int) $validated['responsable_id']);
        $proyecto = $ciclo->proyecto()->with('consultoresBack')->firstOrFail();

        $esFront = (int) $proyecto->consultor_front_id === (int) $responsable->id;
        $esBack = $proyecto->consultoresBack->contains(
            fn ($back) => (int) $back->id === (int) $responsable->id
        );

        if (!$responsable->esAdministrador() && (!$responsable->esConsultor() || (!$esFront && !$esBack))) {
            throw ValidationException::withMessages([
                'responsable_id' => 'El responsable debe ser el Front, pertenecer al equipo Back del proyecto o ser administrador.',
            ]);
        }

        $responsableAnteriorId = (int) ($ciclo->responsable_id ?? 0);

        DB::transaction(function () use ($ciclo, $responsable): void {
            $cicloBloqueado = CicloProyecto::query()
                ->whereKey($ciclo->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cicloBloqueado->update([
                'responsable_id' => $responsable->id,
            ]);

            $cicloBloqueado->actividades()->update([
                'responsable_id' => $responsable->id,
            ]);
        });

        if ($responsableAnteriorId !== (int) $responsable->id) {
            $notificaciones->cicloResponsableAsignado($ciclo->fresh([
                'proyecto',
                'programacion',
                'responsable',
            ]));
        }

        return back()->with(
            'success',
            'El responsable del ciclo se actualizó y se asignó a Planeación, Ejecución y Reporteo.'
        );
    }
}
