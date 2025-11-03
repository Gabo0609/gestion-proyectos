<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use App\Services\UfService; 

class ProyectoController extends Controller
{
    
    public function index()
    {
        
        $proyectos = Proyecto::all();

        
        $ufService = new UfService();

        
        $valorUf = $ufService->obtenerUf();

        
        return view('proyectos.index', compact('proyectos', 'valorUf'));
    }

    
    public function create()
    {
        return view('proyectos.create');
    }

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'nullable|date',
            'estado' => 'nullable|string|max:255',
            'responsable' => 'nullable|string|max:255',
            'monto' => 'nullable|numeric',
        ]);

        Proyecto::create($validated);

        return redirect()->route('proyectos.index')->with('success', 'Proyecto creado correctamente.');
    }

    
    public function show(Proyecto $proyecto)
    {
        return view('proyectos.show', compact('proyecto'));
    }

    
    public function edit(Proyecto $proyecto)
    {
        return view('proyectos.edit', compact('proyecto'));
    }

    
    public function update(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'nullable|date',
            'estado' => 'nullable|string|max:255',
            'responsable' => 'nullable|string|max:255',
            'monto' => 'nullable|numeric',
        ]);

        $proyecto->update($validated);

        return redirect()->route('proyectos.index')->with('success', 'Proyecto actualizado correctamente.');
    }

    
     
     
    public function destroy(Proyecto $proyecto)
    {
        $proyecto->delete();

        return redirect()->route('proyectos.index')->with('success', 'Proyecto eliminado correctamente.');
    }
}
