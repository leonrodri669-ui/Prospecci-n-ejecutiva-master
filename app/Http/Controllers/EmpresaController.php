<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();
        $empresas = $usuario->empresasVisiblesQuery()->orderBy('nombre')->paginate(10);

        if (!$usuario->esAdministrador()) {
            $empresas->getCollection()->each(function ($empresa) use ($usuario) {
                if (!$usuario->puedeVerContactosEmpresa((int) $empresa->id)) {
                    $empresa->setAttribute('direccion', null);
                    $empresa->setAttribute('telefono', null);
                    $empresa->setAttribute('correo', null);
                    $empresa->setAttribute('observaciones', null);
                }
            });
        }

        return view('empresas.index', compact('empresas'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        return view('empresas.create');
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->esAdministrador(), 403);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'giro' => ['required', 'string', 'max:255'],
            'direccion' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:30'],
            'correo' => ['required', 'email', 'max:255'],
            'ciudad' => ['required', 'string', 'max:255'],
            'estado' => ['required', 'string', 'max:255'],
            'pais' => ['required', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string'],
            'estatus' => ['required', 'boolean'],
        ]);

        Empresa::create($validated);
        return redirect()->route('empresas.index')->with('success', 'Empresa registrada correctamente.');
    }

    public function show(Request $request, string $id)
    {
        $usuario = $request->user();
        $empresa = $usuario->empresasVisiblesQuery()->findOrFail($id);

        if (!$usuario->puedeVerContactosEmpresa((int) $empresa->id)) {
            $empresa->setAttribute('direccion', null);
            $empresa->setAttribute('telefono', null);
            $empresa->setAttribute('correo', null);
            $empresa->setAttribute('observaciones', null);
        }

        return view('empresas.show', compact('empresa'));
    }

    public function edit(Request $request, string $id)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $empresa = Empresa::findOrFail($id);
        return view('empresas.edit', compact('empresa'));
    }

    public function update(Request $request, string $id)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $empresa = Empresa::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'giro' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'correo' => 'nullable|email|max:255',
            'ciudad' => 'nullable|string|max:100',
            'estado' => 'nullable|string|max:100',
            'pais' => 'nullable|string|max:100',
            'observaciones' => 'nullable|string',
            'estatus' => 'boolean',
        ]);

        $validated['estatus'] = $request->boolean('estatus');
        $empresa->update($validated);

        return redirect()->route('empresas.show', $empresa)->with('success', 'Empresa actualizada correctamente.');
    }

    public function destroy(Request $request, Empresa $empresa)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $empresa->update(['estatus' => false]);
        return redirect()->route('empresas.index')->with('success', 'Empresa desactivada correctamente.');
    }
}
