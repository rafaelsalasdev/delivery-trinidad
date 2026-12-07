<?php

namespace Database\Seeders;

use App\Models\Comercio;
use App\Models\DetallePedido;
use App\Models\Pago;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Repartidor;
use App\Models\User;
use Illuminate\Database\Seeder;

class PedidoSeeder extends Seeder
{
    public function run(): void
    {
        $cliente = User::where('email', 'cliente@deliverytrinidad.com')->first();
        $burger = Comercio::where('nombre', 'TriniBurger')->first();
        $batido = Comercio::where('nombre', 'TriniBatidos')->first();
        $repartidor = Repartidor::where('nombre', 'like', 'Carlos%')->first();

        if (!$cliente || !$burger || !$batido) {
            return;
        }

        $hamburguesa = Producto::where('nombre', 'Hamburguesa clasica')->first();
        $papas = Producto::where('nombre', 'Papas fritas')->first();
        $refresco = Producto::where('nombre', 'Refresco 500ml')->first();
        $batidoAsai = Producto::where('nombre', 'Batido de asai')->first();

        // Pedido pendiente
        $p1 = Pedido::create([
            'idCliente' => $cliente->idCliente,
            'idComercio' => $burger->idComercio,
            'estado' => 'pendiente',
            'total' => 45.00,
            'direccion_entrega' => 'Barrio Central, calle 3, Trinidad',
        ]);
        DetallePedido::insert([
            ['idPedido' => $p1->idPedido, 'idProducto' => $hamburguesa->idProducto, 'cantidad' => 1, 'subtotal' => 25.00, 'created_at' => now(), 'updated_at' => now()],
            ['idPedido' => $p1->idPedido, 'idProducto' => $papas->idProducto, 'cantidad' => 1, 'subtotal' => 12.00, 'created_at' => now(), 'updated_at' => now()],
            ['idPedido' => $p1->idPedido, 'idProducto' => $refresco->idProducto, 'cantidad' => 1, 'subtotal' => 8.00, 'created_at' => now(), 'updated_at' => now()],
        ]);
        Pago::create(['idPedido' => $p1->idPedido, 'metodo' => 'efectivo', 'monto' => 45.00, 'estado' => 'pendiente']);

        // Pedido en camino, con repartidor asignado
        $p2 = Pedido::create([
            'idCliente' => $cliente->idCliente,
            'idComercio' => $burger->idComercio,
            'idRepartidor' => $repartidor?->idRepartidor,
            'estado' => 'en_camino',
            'total' => 66.00,
            'direccion_entrega' => 'Av. 6 de Agosto, edificio Los Tajibos',
        ]);
        DetallePedido::insert([
            ['idPedido' => $p2->idPedido, 'idProducto' => $hamburguesa->idProducto, 'cantidad' => 2, 'subtotal' => 50.00, 'created_at' => now(), 'updated_at' => now()],
            ['idPedido' => $p2->idPedido, 'idProducto' => $refresco->idProducto, 'cantidad' => 2, 'subtotal' => 16.00, 'created_at' => now(), 'updated_at' => now()],
        ]);
        Pago::create(['idPedido' => $p2->idPedido, 'metodo' => 'qr', 'monto' => 66.00, 'estado' => 'pagado']);

        // Pedido entregado
        $p3 = Pedido::create([
            'idCliente' => $cliente->idCliente,
            'idComercio' => $batido->idComercio,
            'estado' => 'entregado',
            'total' => 36.00,
            'direccion_entrega' => 'Plaza Ballivian, Trinidad',
        ]);
        DetallePedido::insert([
            ['idPedido' => $p3->idPedido, 'idProducto' => $batidoAsai->idProducto, 'cantidad' => 2, 'subtotal' => 36.00, 'created_at' => now(), 'updated_at' => now()],
        ]);
        Pago::create(['idPedido' => $p3->idPedido, 'metodo' => 'transferencia', 'monto' => 36.00, 'estado' => 'pagado']);
    }
}
