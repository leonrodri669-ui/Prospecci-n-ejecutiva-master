<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\TipoActividad;
use App\Models\TipoProyecto;
use App\Models\User;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    /** Catálogos limitados al alcance del usuario autenticado. */
    public function formularios(Request $request)
    {
        $usuario = $request->user();
        $proyectosVisibles = $usuario->proyectosVisiblesQuery();
        $empresaIds = (clone $proyectosVisibles)->select('empresa_id')->distinct();

        $empresas = Empresa::query()
            ->when(!$usuario->esAdministrador(), fn ($query) => $query->whereIn('id', $empresaIds))
            ->select('id', 'nombre')->orderBy('nombre')->get();

        $proyectos = $proyectosVisibles
            ->select('id', 'nombre')->orderBy('nombre')->get();

        $usuarios = $usuario->esAdministrador()
            ? User::query()->select('id', 'name', 'rol')->orderBy('name')->get()
            : User::query()->whereKey($usuario->id)->select('id', 'name', 'rol')->get();

        return response()->json([
            'empresas' => $empresas,
            'proyectos' => $proyectos,
            'tipos_proyecto' => TipoProyecto::query()->select('id', 'nombre')->orderBy('nombre')->get(),
            'tipos_actividad' => TipoActividad::query()->select('id', 'nombre')->orderBy('nombre')->get(),
            'usuarios' => $usuarios,
        ], 200);
    }
}
