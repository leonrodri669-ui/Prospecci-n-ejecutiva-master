<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Services\NotificacionService;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    public function index(Request $request)
    {
        $proyectos = $request->user()->proyectosVisiblesQuery()
            ->with(['empresa', 'tipoProyecto', 'consultorFront', 'consultorBack', 'consultoresBack'])
            ->orderByDesc('created_at')
            ->get();

        if (!$request->user()->esAdministrador()) {
            $proyectos->each(function ($proyecto) use ($request) {
                $esFront = (int) $proyecto->consultor_front_id === (int) $request->user()->id;
                if (!$esFront && $proyecto->empresa) {
                    $proyecto->empresa->makeHidden(['direccion', 'telefono', 'correo', 'observaciones']);
                }
            });
        }

        return response()->json([
            'message' => 'Proyectos obtenidos correctamente.',
            'proyectos' => $proyectos,
        ], 200);
    }

    public function store(Request $request, NotificacionService $notificaciones)
    {
        abort_unless($request->user()->esAdministrador(), 403, 'Solo el administrador puede crear proyectos.');

        $validated = $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'tipo_proyecto_id' => 'required|exists:tipos_proyecto,id',
            'consultor_front_id' => 'nullable|exists:users,id',
            'consultor_back_id' => 'nullable|exists:users,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'complejidad' => 'required|in:baja,media,alta',
            'estado' => 'required|in:planeacion,ejecucion,finalizado,suspendido',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $proyecto = Proyecto::create($validated);
        $proyecto->load(['empresa', 'tipoProyecto', 'consultorFront', 'consultorBack', 'consultoresBack']);
        $notificaciones->proyectoCreado($proyecto);

        return response()->json(['message' => 'Proyecto creado correctamente.', 'proyecto' => $proyecto], 201);
    }

    public function show(Request $request, Proyecto $proyecto)
    {
        abort_unless($request->user()->puedeVerProyecto($proyecto), 404);

        $proyecto->load(['empresa', 'tipoProyecto', 'consultorFront', 'consultorBack', 'consultoresBack']);
        $esFront = (int) $proyecto->consultor_front_id === (int) $request->user()->id;
        if (!$request->user()->esAdministrador() && !$esFront && $proyecto->empresa) {
            $proyecto->empresa->makeHidden(['direccion', 'telefono', 'correo', 'observaciones']);
        }

        return response()->json(['message' => 'Proyecto obtenido correctamente.', 'proyecto' => $proyecto], 200);
    }

    public function update(Request $request, Proyecto $proyecto, NotificacionService $notificaciones)
    {
        abort_unless($request->user()->esAdministrador(), 403, 'Solo el administrador puede modificar proyectos.');

        $validated = $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'tipo_proyecto_id' => 'required|exists:tipos_proyecto,id',
            'consultor_front_id' => 'nullable|exists:users,id',
            'consultor_back_id' => 'nullable|exists:users,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'complejidad' => 'required|in:baja,media,alta',
            'estado' => 'required|in:planeacion,ejecucion,finalizado,suspendido',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $proyecto->update($validated);
        $proyecto->load(['empresa', 'tipoProyecto', 'consultorFront', 'consultorBack', 'consultoresBack']);
        $notificaciones->proyectoActualizado($proyecto);

        return response()->json(['message' => 'Proyecto actualizado correctamente.', 'proyecto' => $proyecto], 200);
    }

    public function destroy(Request $request, Proyecto $proyecto)
    {
        abort_unless($request->user()->esAdministrador(), 403, 'Solo el administrador puede eliminar proyectos.');
        $proyecto->delete();

        return response()->json(['message' => 'Proyecto eliminado correctamente.'], 200);
    }
}
