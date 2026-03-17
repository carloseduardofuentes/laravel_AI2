<?php

namespace App\Http\Controllers;

use App\Models\Cooperante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CooperanteController extends Controller
{
    public function index(): View
    {
        $cooperantes = Cooperante::orderBy('nombre')->paginate(10);
        return view('cooperantes.index', compact('cooperantes'));
    }

    public function create(): View
    {
        return view('cooperantes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:cooperantes,email',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'required|string',
            'activo' => 'boolean',
        ]);

        Cooperante::create($validated);

        return redirect()->route('cooperantes.index')
            ->with('success', 'Cooperante creado exitosamente.');
    }

    public function show(Cooperante $cooperante): View
    {
        return view('cooperantes.show', compact('cooperante'));
    }

    public function edit(Cooperante $cooperante): View
    {
        return view('cooperantes.edit', compact('cooperante'));
    }

    public function update(Request $request, Cooperante $cooperante): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:cooperantes,email,' . $cooperante->id,
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'required|string',
            'activo' => 'boolean',
        ]);

        $cooperante->update($validated);

        return redirect()->route('cooperantes.index')
            ->with('success', 'Cooperante actualizado exitosamente.');
    }

    public function destroy(Cooperante $cooperante): RedirectResponse
    {
        $cooperante->delete();

        return redirect()->route('cooperantes.index')
            ->with('success', 'Cooperante eliminado exitosamente.');
    }
}
