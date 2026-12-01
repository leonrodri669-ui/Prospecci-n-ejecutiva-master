<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Empresa;
use App\Models\TipoProyecto;
use App\Models\User;
use App\Services\NotificacionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProyectoController extends Controller
{
    public function index()
    {
        $usuario = request()->user();

        $proyectos = $usuario->proyectosVisiblesQuery()
            ->with(['empresa', 'tipoProyecto', 'consultorFront', 'consultorBack', 'consultoresBack'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('proyectos.index', compact('proyectos'));
    }

    public function create()
    {
        abort_unless(request()->user()->esAdministrador(), 403);

        $empresas = Empresa::where('estatus', 1)->orderBy('nombre')->get();
        $tiposProyecto = TipoProyecto::orderBy('nombre')->get();
        $consultores = User::where('rol', User::ROL_CONSULTOR)->orderBy('name')->get();

        return view('proyectos.create', compact('empresas', 'tiposProyecto', 'consultores'));
    }

    public function store(Request $request, NotificacionService $notificaciones)
    {
        abort_unless($request->user()->esAdministrador(), 403);

        $validated = $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'tipo_proyecto_id' => 'required|exists:tipos_proyecto,id',
            'consultor_front_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('rol', User::ROL_CONSULTOR),
            ],
            'consultores_back' => ['nullable', 'array'],
            'consultores_back.*' => [
                'integer',
                'distinct',
                Rule::exists('users', 'id')->where('rol', User::ROL_CONSULTOR),
            ],
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'complejidad' => 'required|in:baja,media,alta',
            'estado' => 'required|in:planeacion,ejecucion,finalizado,suspendido',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $consultoresBack = collect($validated['consultores_back'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        unset($validated['consultores_back']);

        // Compatibilidad temporal: el Back principal heredado será el primero seleccionado.
        $validated['consultor_back_id'] = $consultoresBack[0] ?? null;

        $proyecto = DB::transaction(function () use ($validated, $consultoresBack) {
            $proyecto = Proyecto::create($validated);
            $proyecto->consultoresBack()->sync($consultoresBack);

            return $proyecto;
        });

        $notificaciones->proyectoCreado($proyecto);

        return redirect()->route('proyectos.show', $proyecto)
            ->with('success', 'Proyecto registrado correctamente.');
    }

    public function show(Proyecto $proyecto)
    {
        abort_unless(request()->user()->puedeVerProyecto($proyecto), 404);

        $proyecto->load(['empresa', 'tipoProyecto', 'consultorFront', 'consultorBack', 'consultoresBack']);

        return view('proyectos.show', compact('proyecto'));
    }

    public function edit(Proyecto $proyecto)
    {
        abort_unless(request()->user()->esAdministrador(), 403);

        $proyecto->load('consultoresBack');
        $empresas = Empresa::orderBy('nombre')->get();
        $tiposProyecto = TipoProyecto::orderBy('nombre')->get();
        $usuarios = User::where('rol', User::ROL_CONSULTOR)->orderBy('name')->get();

        return view('proyectos.edit', compact('proyecto', 'empresas', 'tiposProyecto', 'usuarios'));
    }

    public function update(Request $request, Proyecto $proyecto, NotificacionService $notificaciones)
    {
        abort_unless($request->user()->esAdministrador(), 403);

        $validated = $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'tipo_proyecto_id' => 'required|exists:tipos_proyecto,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'complejidad' => 'required|in:baja,media,alta',
            'estado' => 'required|in:planeacion,ejecucion,finalizado,suspendido',
            'consultor_front_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('rol', User::ROL_CONSULTOR),
            ],
            'consultores_back' => ['nullable', 'array'],
            'consultores_back.*' => [
                'integer',
                'distinct',
                Rule::exists('users', 'id')->where('rol', User::ROL_CONSULTOR),
            ],
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $consultoresBack = collect($validated['consultores_back'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        unset($validated['consultores_back']);
        $validated['consultor_back_id'] = $consultoresBack[0] ?? null;

        DB::transaction(function () use ($proyecto, $validated, $consultoresBack) {
            $proyecto->update($validated);
            $proyecto->consultoresBack()->sync($consultoresBack);
        });

        $notificaciones->proyectoActualizado($proyecto->fresh());

        return redirect()->route('proyectos.show', $proyecto)
            ->with('success', 'Proyecto actualizado correctamente.');
    }

    public function destroy(Request $request, Proyecto $proyecto)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $proyecto->delete();

        return redirect()->route('proyectos.index')->with('success', 'Proyecto eliminado correctamente.');
    }
}
