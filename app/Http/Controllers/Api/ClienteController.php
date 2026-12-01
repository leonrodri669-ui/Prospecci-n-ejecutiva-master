<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $clientes = $request->user()->clientesVisiblesQuery()
            ->with('empresa')->orderBy('nombre')->get();
        return response()->json(['message' => 'Clientes obtenidos correctamente.', 'clientes' => $clientes], 200);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $validated = $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'nombre' => 'required|string|max:255',
            'puesto' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:30',
            'correo' => 'nullable|email|max:255',
            'principal' => 'nullable|boolean',
        ]);
        $validated['principal'] = $request->boolean('principal');
        $cliente = Cliente::create($validated);
        $cliente->load('empresa');
        return response()->json(['message' => 'Cliente creado correctamente.', 'cliente' => $cliente], 201);
    }

    public function show(Request $request, Cliente $cliente)
    {
        abort_unless($request->user()->puedeVerCliente($cliente), 404);
        $cliente->load('empresa');
        return response()->json(['message' => 'Cliente obtenido correctamente.', 'cliente' => $cliente], 200);
    }

    public function update(Request $request, Cliente $cliente)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $validated = $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
            'nombre' => 'required|string|max:255',
            'puesto' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:30',
            'correo' => 'nullable|email|max:255',
            'principal' => 'nullable|boolean',
        ]);
        $validated['principal'] = $request->boolean('principal');
        $cliente->update($validated);
        $cliente->load('empresa');
        return response()->json(['message' => 'Cliente actualizado correctamente.', 'cliente' => $cliente], 200);
    }

    public function destroy(Request $request, Cliente $cliente)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $cliente->delete();
        return response()->json(['message' => 'Cliente eliminado correctamente.'], 200);
    }
}
