<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Equipo;
use App\Models\Laboratorio;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with('laboratorio')->get();
        $laboratorios = Laboratorio::all();
        
        return Inertia::render('equipos/Index', [
            'equipos' => $equipos,
            'laboratorios' => $laboratorios
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'laboratorio_id' => 'required|exists:laboratorios,id',
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:255|unique:equipos,codigo',
            'estado' => 'required|string|in:Disponible,En Mantenimiento,Fuera de Servicio',
            'imagen' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('equipos', 'public');
            $validated['imagen'] = $path;
        }

        Equipo::create($validated);

        return redirect()->back()->with('message', 'Equipo creado con éxito');
    }

    public function update(Request $request, Equipo $equipo)
    {
        $validated = $request->validate([
            'laboratorio_id' => 'required|exists:laboratorios,id',
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:255|unique:equipos,codigo,' . $equipo->id,
            'estado' => 'required|string|in:Disponible,En Mantenimiento,Fuera de Servicio',
            'imagen' => 'nullable', // can be an image file or a string path (if not changed)
        ]);

        // If it's a file upload, update the image
        if ($request->hasFile('imagen')) {
            $request->validate([
                'imagen' => 'image|max:2048'
            ]);
            
            if ($equipo->imagen) {
                Storage::disk('public')->delete($equipo->imagen);
            }
            $path = $request->file('imagen')->store('equipos', 'public');
            $validated['imagen'] = $path;
        } else {
            // Keep the old image if not uploading a new one, remove the field from validated if it is null (in Inertia, files that are not updated might be sent as null or empty, let's keep current value if not a file and not explicitly removed)
            if ($request->input('imagen') === null && $equipo->imagen) {
                // If they explicitly cleared the image
                Storage::disk('public')->delete($equipo->imagen);
                $validated['imagen'] = null;
            } else {
                unset($validated['imagen']);
            }
        }

        $equipo->update($validated);

        return redirect()->back()->with('message', 'Equipo actualizado con éxito');
    }

    public function destroy(Equipo $equipo)
    {
        if ($equipo->imagen) {
            Storage::disk('public')->delete($equipo->imagen);
        }
        
        $equipo->delete();

        return redirect()->back()->with('message', 'Equipo eliminado con éxito');
    }
}
