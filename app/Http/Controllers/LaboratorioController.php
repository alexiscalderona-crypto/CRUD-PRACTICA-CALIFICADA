<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Laboratorio;
use Inertia\Inertia;

class LaboratorioController extends Controller
{
    public function index()
    {
        $laboratorios = Laboratorio::withCount('equipos')->get();
        return Inertia::render('laboratorios/Index', [
            'laboratorios' => $laboratorios
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'required|string|max:255',
        ]);

        Laboratorio::create($validated);

        return redirect()->back()->with('message', 'Laboratorio creado con éxito');
    }

    public function update(Request $request, Laboratorio $laboratorio)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'required|string|max:255',
        ]);

        $laboratorio->update($validated);

        return redirect()->back()->with('message', 'Laboratorio actualizado con éxito');
    }

    public function destroy(Laboratorio $laboratorio)
    {
        $laboratorio->delete();

        return redirect()->back()->with('message', 'Laboratorio eliminado con éxito');
    }
}
