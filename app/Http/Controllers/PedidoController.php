<?php

namespace App\Http\Controllers;

use App\Models\Comercio;
use App\Models\DetallePedido;
use App\Models\Pago;
use App\Models\Pedido;
use App\Models\Repartidor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        $pedidos = $usuario->esAdmin()
            ? Pedido::with(['cliente', 'comercio', 'repartidor'])->latest('idPedido')->paginate(10)
            : $usuario->pedidos()->with(['comercio', 'repartidor'])->latest('idPedido')->paginate(10);

        return view('pedidos.index', compact('pedidos'));
    }

    // Formulario de nuevo pedido: elegir comercio y productos disponibles
    public function create(Comercio $comercio)
    {
        $productos = $comercio->productos()->where('disponible', true)->orderBy('nombre')->get();

        return view('pedidos.create', compact('comercio', 'productos'));
    }

    // Registra el Pedido, su Detalle_Pedido (N:M con Producto) y el Pago asociado (1:1)
    public function store(Request $request, Comercio $comercio)
    {
        $datos = $request->validate([
            'direccion_entrega' => 'required|string|max:255',
            'metodo_pago' => 'required|in:efectivo,qr,transferencia',
            'productos' => 'required|array|min:1',
            'productos.*' => 'nullable|integer|min:0',
        ]);

        $items = array_filter($datos['productos'], fn ($cantidad) => (int) $cantidad > 0);

        if (empty($items)) {
            return back()->withErrors(['productos' => 'Selecciona al menos un producto con cantidad mayor a 0.']);
        }

        $pedido = DB::transaction(function () use ($items, $datos, $comercio) {
            $pedido = Pedido::create([
                'idCliente' => Auth::id(),
                'idComercio' => $comercio->idComercio,
                'direccion_entrega' => $datos['direccion_entrega'],
                'estado' => 'pendiente',
                'fecha' => now(),
                'total' => 0,
            ]);

            $total = 0;

            foreach ($items as $idProducto => $cantidad) {
                $producto = $comercio->productos()->findOrFail($idProducto);
                $subtotal = $producto->precio * $cantidad;
                $total += $subtotal;

                DetallePedido::create([
                    'idPedido' => $pedido->idPedido,
                    'idProducto' => $producto->idProducto,
                    'cantidad' => $cantidad,
                    'subtotal' => $subtotal,
                ]);
            }

            $pedido->update(['total' => $total]);

            Pago::create([
                'idPedido' => $pedido->idPedido,
                'metodo' => $datos['metodo_pago'],
                'monto' => $total,
                'fecha' => now(),
                'estado' => 'pendiente',
            ]);

            return $pedido;
        });

        return redirect()->route('pedidos.show', $pedido)->with('exito', 'Pedido realizado correctamente.');
    }

    public function show(Pedido $pedido)
    {
        $usuario = Auth::user();

        if (! $usuario->esAdmin() && $pedido->idCliente !== $usuario->idCliente) {
            abort(403);
        }

        $pedido->load(['cliente', 'comercio', 'repartidor', 'pago', 'detalles.producto']);

        return view('pedidos.show', compact('pedido'));
    }

    // Solo administrador: asignar repartidor y actualizar estado del pedido
    public function edit(Pedido $pedido)
    {
        $repartidores = Repartidor::where('disponible', true)->orWhere('idRepartidor', $pedido->idRepartidor)->orderBy('nombre')->get();

        return view('pedidos.edit', compact('pedido', 'repartidores'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $datos = $request->validate([
            'estado' => 'required|in:pendiente,confirmado,en_camino,entregado,cancelado',
            'idRepartidor' => 'nullable|exists:repartidores,idRepartidor',
        ]);

        $pedido->update($datos);

        if ($datos['estado'] === 'entregado' && $pedido->pago) {
            $pedido->pago->update(['estado' => 'pagado']);
        }

        return redirect()->route('pedidos.show', $pedido)->with('exito', 'Pedido actualizado.');
    }

    public function destroy(Pedido $pedido)
    {
        $usuario = Auth::user();

        if (! $usuario->esAdmin() && $pedido->idCliente !== $usuario->idCliente) {
            abort(403);
        }

        $pedido->update(['estado' => 'cancelado']);

        return redirect()->route('pedidos.index')->with('exito', 'Pedido cancelado.');
    }
}
