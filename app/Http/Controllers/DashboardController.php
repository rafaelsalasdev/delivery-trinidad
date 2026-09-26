<?php

namespace App\Http\Controllers;

use App\Models\Comercio;
use App\Models\Pedido;
use App\Models\Repartidor;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        if ($usuario->esAdmin()) {
            return view('dashboard', [
                'totalComercios' => Comercio::count(),
                'totalPedidos' => Pedido::count(),
                'totalRepartidores' => Repartidor::count(),
                'pedidosRecientes' => Pedido::with(['cliente', 'comercio'])->latest('idPedido')->take(8)->get(),
            ]);
        }

        return view('dashboard', [
            'misPedidos' => $usuario->pedidos()->with('comercio')->latest('idPedido')->get(),
        ]);
    }
}
