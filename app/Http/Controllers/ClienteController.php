<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Empresa;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $clientes = $request->user()->clientesVisiblesQuery()
            ->with('empresa')->orderBy('nombre')->paginate(10);
        return view('clientes.index', compact('clientes'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $empresas = Empresa::where('estatus', true)->orderBy('nombre')->get();
        return view('clientes.create', compact('empresas'));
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
        Cliente::create($validated);
        return redirect()->route('clientes.index')->with('success', 'Cliente registrado correctamente.');
    }

    public function show(Request $request, Cliente $cliente)
    {
        abort_unless($request->user()->puedeVerCliente($cliente), 404);
        $cliente->load('empresa');
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Request $request, Cliente $cliente)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $empresas = Empresa::where('estatus', true)->orderBy('nombre')->get();
        return view('clientes.edit', compact('cliente', 'empresas'));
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
        return redirect()->route('clientes.show', $cliente)->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Request $request, Cliente $cliente)
    {
        abort_unless($request->user()->esAdministrador(), 403);
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente.');
    }
}
