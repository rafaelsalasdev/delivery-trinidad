<?php

namespace App\Http\Controllers;

use App\Models\Repartidor;
use Illuminate\Http\Request;

class RepartidorController extends Controller
{
    public function index()
    {
        $repartidores = Repartidor::orderBy('nombre')->paginate(10);

        return view('repartidores.index', compact('repartidores'));
    }

    public function create()
    {
        return view('repartidores.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'telefono' => 'required|string|max:20',
            'vehiculo' => 'nullable|string|max:40',
        ]);

        $datos['disponible'] = true;

        Repartidor::create($datos);

        return redirect()->route('repartidores.index')->with('exito', 'Repartidor registrado.');
    }

    public function edit(Repartidor $repartidore)
    {
        return view('repartidores.edit', ['repartidor' => $repartidore]);
    }

    public function update(Request $request, Repartidor $repartidore)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'telefono' => 'required|string|max:20',
            'vehiculo' => 'nullable|string|max:40',
            'disponible' => 'nullable|boolean',
        ]);

        $datos['disponible'] = $request->boolean('disponible');

        $repartidore->update($datos);

        return redirect()->route('repartidores.index')->with('exito', 'Repartidor actualizado.');
    }

    public function destroy(Repartidor $repartidore)
    {
        $repartidore->delete();

        return redirect()->route('repartidores.index')->with('exito', 'Repartidor eliminado.');
    }
}
