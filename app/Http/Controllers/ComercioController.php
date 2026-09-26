<?php

namespace App\Http\Controllers;

use App\Models\Comercio;
use Illuminate\Http\Request;

class ComercioController extends Controller
{
    public function index()
    {
        $comercios = Comercio::withCount('productos')->orderBy('nombre')->paginate(10);

        return view('comercios.index', compact('comercios'));
    }

    public function create()
    {
        return view('comercios.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'categoria' => 'required|string|max:60',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'horario' => 'nullable|string|max:60',
        ]);

        Comercio::create($datos);

        return redirect()->route('comercios.index')->with('exito', 'Comercio registrado correctamente.');
    }

    public function show(Comercio $comercio)
    {
        $comercio->load('productos');

        return view('comercios.show', compact('comercio'));
    }

    public function edit(Comercio $comercio)
    {
        return view('comercios.edit', compact('comercio'));
    }

    public function update(Request $request, Comercio $comercio)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'categoria' => 'required|string|max:60',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'horario' => 'nullable|string|max:60',
        ]);

        $comercio->update($datos);

        return redirect()->route('comercios.index')->with('exito', 'Comercio actualizado correctamente.');
    }

    public function destroy(Comercio $comercio)
    {
        $comercio->delete();

        return redirect()->route('comercios.index')->with('exito', 'Comercio eliminado.');
    }
}
