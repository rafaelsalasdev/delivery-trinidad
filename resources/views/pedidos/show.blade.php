@extends('layouts.app')
@section('titulo', 'Pedido #'.$pedido->idPedido)
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Pedido #{{ $pedido->idPedido }}</h4>
    @if (auth()->user()->esAdmin())
        <a href="{{ route('pedidos.edit', $pedido) }}" class="btn btn-sm btn-outline-secondary">Actualizar estado</a>
    @endif
</div>

<div class="card p-3 mb-3">
    <div class="row">
        <div class="col-md-6">
            <p><strong>Comercio:</strong> {{ $pedido->comercio->nombre }}</p>
            <p><strong>Cliente:</strong> {{ $pedido->cliente->nombre }}</p>
            <p><strong>Direccion de entrega:</strong> {{ $pedido->direccion_entrega }}</p>
        </div>
        <div class="col-md-6">
            <p><strong>Estado:</strong> <span class="badge bg-secondary">{{ $pedido->estado }}</span></p>
            <p><strong>Repartidor:</strong> {{ $pedido->repartidor->nombre ?? 'Aun no asignado' }}</p>
            <p><strong>Fecha:</strong> {{ $pedido->fecha->format('d/m/Y H:i') }}</p>
        </div>
    </div>
</div>

<div class="card p-3 mb-3">
    <h6>Productos</h6>
    <table class="table">
        <thead><tr><th>Producto</th><th>Cantidad</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach ($pedido->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->producto->nombre }}</td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>Bs. {{ number_format($detalle->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr><th colspan="2" class="text-end">Total</th><th>Bs. {{ number_format($pedido->total, 2) }}</th></tr>
        </tfoot>
    </table>
</div>

@if ($pedido->pago)
<div class="card p-3 mb-3">
    <h6>Pago</h6>
    <p class="mb-1">Metodo: {{ ucfirst($pedido->pago->metodo) }}</p>
    <p class="mb-0">Estado: <span class="badge bg-secondary">{{ $pedido->pago->estado }}</span></p>
</div>
@endif

@if (! auth()->user()->esAdmin() && $pedido->estado === 'pendiente')
    <form method="POST" action="{{ route('pedidos.destroy', $pedido) }}" onsubmit="return confirm('Cancelar este pedido?');">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger btn-sm">Cancelar pedido</button>
    </form>
@endif
@endsection
