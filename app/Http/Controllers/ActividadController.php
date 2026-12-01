<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Proyecto;
use App\Models\TipoActividad;
use App\Models\CicloProyecto;
use App\Models\User;
use App\Services\CicloProyectoService;
use App\Services\NotificacionService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use LogicException;

class ActividadController extends Controller
{
    /** Administrador: todos los ciclos/fases y actividades. Consultor: solo asignados. */
    public function index()
    {
        $usuario = request()->user();

        $ciclos = $usuario->ciclosVisiblesQuery()
            ->with([
                'proyecto.consultorFront',
                'proyecto.consultoresBack',
                'programacion.tipoActividad',
                'responsable',
                'actividades' => function ($query) use ($usuario) {
                    if (!$usuario->esAdministrador()) {
                        $query->where('responsable_id', $usuario->id);
                    }

                    $query->with(['tipoActividad', 'responsable'])
                        ->orderByRaw("FIELD(fase, 'planeacion', 'ejecucion', 'reporteo')");
                },
            ])
            ->orderBy('fecha_ejecucion_inicio_programada')
            ->get();

        $actividades = $usuario->actividadesVisiblesQuery()
            ->with(['proyecto', 'tipoActividad', 'responsable'])
            ->whereNull('ciclo_proyecto_id')
            ->orderBy('fecha_inicio')
            ->get();

        $administradores = User::query()
            ->whereIn('rol', [User::ROL_ADMINISTRADOR, User::ROL_ADMINISTRADOR_LEGACY])
            ->orderBy('name')
            ->get();

        return view('actividades.index', compact('ciclos', 'actividades', 'administradores'));
    }

    public function create()
    {
        abort_unless(request()->user()->esAdministrador(), 403);

        $proyectos = Proyecto::orderBy('nombre')->get();
        $tiposActividad = TipoActividad::orderBy('nombre')->get();
        $responsables = $this->usuariosAsignables();

        return view('actividades.create', compact('proyectos', 'tiposActividad', 'responsables'));
    }

    public function store(Request $request, NotificacionService $notificaciones)
    {
        abort_unless($request->user()->esAdministrador(), 403);

        $validated = $request->validate([
            'proyecto_id' => 'required|exists:proyectos,id',
            'tipo_actividad_id' => 'required|exists:tipos_actividad,id',
            'responsable_id' => 'required|integer|exists:users,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'prioridad' => 'required|string|max:50',
            'estado' => 'required|string|max:50',
            'porcentaje' => 'nullable|integer|min:0|max:100',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $this->validarResponsableParaProyecto((int) $validated['responsable_id'], (int) $validated['proyecto_id']);

        $actividad = Actividad::create($validated);
        $notificaciones->actividadRegistrada($actividad);

        return redirect()->route('actividades.index')
            ->with('success', 'Actividad registrada correctamente.');
    }

    public function show(Actividad $actividad)
    {
        abort_unless(request()->user()->puedeVerActividad($actividad), 404);

        $actividad->load(['proyecto', 'tipoActividad', 'ciclo', 'responsable']);

        return view('actividades.show', compact('actividad'));
    }

    public function edit(Actividad $actividad)
    {
        abort_unless(request()->user()->esAdministrador(), 403);
        abort_if($actividad->ciclo_proyecto_id !== null, 403,
            'Las actividades automáticas no pueden editarse desde el formulario general.');

        $proyectos = Proyecto::orderBy('nombre')->get();
        $tiposActividad = TipoActividad::orderBy('nombre')->get();
        $responsables = $this->usuariosAsignables();

        return view('actividades.edit', compact('actividad', 'proyectos', 'tiposActividad', 'responsables'));
    }

    public function update(Request $request, Actividad $actividad, NotificacionService $notificaciones)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        abort_if($actividad->ciclo_proyecto_id !== null, 403,
            'Las actividades automáticas solo permiten actualizar su porcentaje de avance.');

        $validated = $request->validate([
            'proyecto_id' => 'required|exists:proyectos,id',
            'tipo_actividad_id' => 'required|exists:tipos_actividad,id',
            'responsable_id' => 'required|integer|exists:users,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'prioridad' => 'required|in:Baja,Media,Alta',
            'estado' => 'required|in:Pendiente,En progreso,Completado,Cancelado',
            'porcentaje' => 'nullable|integer|min:0|max:100',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $this->validarResponsableParaProyecto((int) $validated['responsable_id'], (int) $validated['proyecto_id']);

        $estadoAnterior = $actividad->estado;
        $responsableAnteriorId = (int) ($actividad->responsable_id ?? 0);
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

        return redirect()->route('actividades.show', $actividad)
            ->with('success', 'Actividad actualizada correctamente.');
    }

    public function destroy(Actividad $actividad)
    {
        abort_unless(request()->user()->esAdministrador(), 403);
        abort_if($actividad->ciclo_proyecto_id !== null, 403,
            'No puedes eliminar una actividad que pertenece a un ciclo automático.');

        $actividad->delete();

        return redirect()->route('actividades.index')
            ->with('success', 'Actividad eliminada correctamente.');
    }

    /** Usuarios globales (Admin) y consultores asignados a uno o más proyectos. */
    private function usuariosAsignables()
    {
        return User::query()
            ->whereIn('rol', [User::ROL_ADMINISTRADOR, User::ROL_ADMINISTRADOR_LEGACY, User::ROL_CONSULTOR])
            ->with(['proyectosComoFront:id,consultor_front_id', 'proyectosComoBack:id'])
            ->orderBy('name')
            ->get();
    }

    /** El responsable debe ser Admin o formar parte del equipo del proyecto. */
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
        abort_if($actividad->ciclo_proyecto_id === null, 404);
        abort_unless($request->user()->puedeVerActividad($actividad), 404);

        $validated = $request->validate([
            'porcentaje' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        try {
            $cicloService->actualizarAvance($actividad, (int) $validated['porcentaje']);
        } catch (LogicException | InvalidArgumentException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()->route('actividades.index')->with(
            'success',
            'El avance de la fase y el estado del ciclo se actualizaron correctamente.'
        );
    }
}
