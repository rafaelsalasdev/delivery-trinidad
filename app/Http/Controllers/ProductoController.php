<?php

namespace App\Http\Controllers;

use App\Models\Comercio;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Comercio $comercio)
    {
        $productos = $comercio->productos()->orderBy('nombre')->paginate(10);

        return view('productos.index', compact('comercio', 'productos'));
    }

    public function create(Comercio $comercio)
    {
        return view('productos.create', compact('comercio'));
    }

    public function store(Request $request, Comercio $comercio)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'disponible' => 'nullable|boolean',
        ]);

        $datos['idComercio'] = $comercio->idComercio;
        $datos['disponible'] = $request->boolean('disponible', true);

        Producto::create($datos);

        return redirect()->route('comercios.productos.index', $comercio)->with('exito', 'Producto agregado correctamente.');
    }

    public function edit(Comercio $comercio, Producto $producto)
    {
        return view('productos.edit', compact('comercio', 'producto'));
    }

    public function update(Request $request, Comercio $comercio, Producto $producto)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'disponible' => 'nullable|boolean',
        ]);

        $datos['disponible'] = $request->boolean('disponible', true);

        $producto->update($datos);

        return redirect()->route('comercios.productos.index', $comercio)->with('exito', 'Producto actualizado.');
    }

    public function destroy(Comercio $comercio, Producto $producto)
    {
        $producto->delete();

        return redirect()->route('comercios.productos.index', $comercio)->with('exito', 'Producto eliminado.');
    }
}
