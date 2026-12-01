<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();
        $empresas = $usuario->empresasVisiblesQuery()->orderBy('nombre')->get();

        if (!$usuario->esAdministrador()) {
            $empresas->each(function ($empresa) use ($usuario) {
                if (!$usuario->puedeVerContactosEmpresa((int) $empresa->id)) {
                    $empresa->makeHidden(['direccion', 'telefono', 'correo', 'observaciones']);
                }
            });
        }

        return response()->json(['message' => 'Empresas obtenidas correctamente.', 'empresas' => $empresas]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'giro' => ['required', 'string', 'max:255'],
            'direccion' => ['required', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'correo' => ['nullable', 'email', 'max:255'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', 'string', 'max:100'],
            'pais' => ['nullable', 'string', 'max:100'],
            'observaciones' => ['nullable', 'string'],
            'estatus' => ['boolean'],
        ]);
        $empresa = Empresa::create($validated);
        return response()->json(['message' => 'Empresa creada correctamente.', 'empresa' => $empresa], 201);
    }

    public function show(Request $request, Empresa $empresa)
    {
        abort_unless($request->user()->puedeVerEmpresa($empresa), 404);
        if (!$request->user()->puedeVerContactosEmpresa((int) $empresa->id)) {
            $empresa->makeHidden(['direccion', 'telefono', 'correo', 'observaciones']);
        }
        return response()->json(['message' => 'Empresa obtenida correctamente.', 'empresa' => $empresa]);
    }

    public function update(Request $request, Empresa $empresa)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'giro' => ['required', 'string', 'max:255'],
            'direccion' => ['required', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'correo' => ['nullable', 'email', 'max:255'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', 'string', 'max:100'],
            'pais' => ['nullable', 'string', 'max:100'],
            'observaciones' => ['nullable', 'string'],
            'estatus' => ['boolean'],
        ]);
        $empresa->update($validated);
        return response()->json(['message' => 'Empresa actualizada correctamente.', 'empresa' => $empresa->fresh()]);
    }

    public function destroy(Request $request, Empresa $empresa)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $empresa->update(['estatus' => false]);
        return response()->json(['message' => 'Empresa desactivada correctamente.', 'empresa' => $empresa->fresh()]);
    }
}
