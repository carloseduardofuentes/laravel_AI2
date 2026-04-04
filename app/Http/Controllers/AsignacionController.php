<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\Cooperante;
use App\Models\Proyecto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AsignacionController extends Controller
{
    public function index(): View
    {
        $asignaciones = Asignacion::with(['cooperante', 'proyecto'])
            ->orderBy('fecha_asignacion', 'desc')
            ->paginate(10);
        return view('asignaciones.index', compact('asignaciones'));
    }

    public function create(): View
    {
        $cooperantes = Cooperante::where('activo', true)->orderBy('nombre')->get();
        $proyectos = Proyecto::where('activo', true)->orderBy('nombre')->get();
        return view('asignaciones.create', compact('cooperantes', 'proyectos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cooperante_id' => 'required|exists:cooperantes,id',
            'proyecto_id' => 'required|exists:proyectos,id',
            'fecha_asignacion' => 'required|date',
            'monto' => 'required|numeric|min:0',
            'notas' => 'nullable|string',
        ]);

        Asignacion::create($validated);

        return redirect()->route('asignaciones.index')
            ->with('success', 'Asignación creada exitosamente.');
    }

    public function show(Asignacion $asignacion): View
    {
        $asignacion->load(['cooperante', 'proyecto']);
        return view('asignaciones.show', compact('asignacion'));
    }

    public function edit(Asignacion $asignacion): View
    {
        $cooperantes = Cooperante::where('activo', true)->orderBy('nombre')->get();
        $proyectos = Proyecto::where('activo', true)->orderBy('nombre')->get();
        return view('asignaciones.edit', compact('asignacion', 'cooperantes', 'proyectos'));
    }

    public function update(Request $request, Asignacion $asignacion): RedirectResponse
    {
        $validated = $request->validate([
            'cooperante_id' => 'required|exists:cooperantes,id',
            'proyecto_id' => 'required|exists:proyectos,id',
            'fecha_asignacion' => 'required|date',
            'monto' => 'required|numeric|min:0',
            'notas' => 'nullable|string',
        ]);

        $asignacion->update($validated);

        return redirect()->route('asignaciones.index')
            ->with('success', 'Asignación actualizada exitosamente.');
    }

    public function destroy(Asignacion $asignacion): RedirectResponse
    {
        $asignacion->delete();

        return redirect()->route('asignaciones.index')
            ->with('success', 'Asignación eliminada exitosamente.');
    }

    public function reporte(): View
    {
        $cooperantes = Cooperante::where('activo', true)->orderBy('nombre')->get();
        $cooperante = null;
        $asignaciones = collect();
        $total = 0;
        return view('asignaciones.reporte', compact('cooperantes', 'cooperante', 'asignaciones', 'total'));
    }

    public function reportePorCooperante(Request $request): View
    {
        $cooperanteId = $request->get('cooperante_id');
        
        $cooperantes = Cooperante::where('activo', true)->orderBy('nombre')->get();
        $cooperante = null;
        $asignaciones = collect();
        $total = 0;

        if ($cooperanteId) {
            $cooperante = Cooperante::find($cooperanteId);
            if ($cooperante) {
                $asignaciones = Asignacion::with('proyecto')
                    ->where('cooperante_id', $cooperanteId)
                    ->orderBy('fecha_asignacion', 'desc')
                    ->get();
                $total = $asignaciones->sum('monto');
            }
        }

        return view('asignaciones.reporte', compact('cooperantes', 'cooperante', 'asignaciones', 'total'));
    }
}
