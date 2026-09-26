@extends('layouts.app')
@section('titulo', 'Pedidos')
@section('contenido')
<h4 class="mb-3">{{ auth()->user()->esAdmin() ? 'Todos los pedidos' : 'Mis pedidos' }}</h4>

<table class="table table-striped bg-white">
    <thead>
        <tr>
            <th>#</th>
            @if (auth()->user()->esAdmin())<th>Cliente</th>@endif
            <th>Comercio</th><th>Estado</th><th>Repartidor</th><th>Total</th><th></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($pedidos as $pedido)
            <tr>
                <td>{{ $pedido->idPedido }}</td>
                @if (auth()->user()->esAdmin())<td>{{ $pedido->cliente->nombre }}</td>@endif
                <td>{{ $pedido->comercio->nombre }}</td>
                <td><span class="badge bg-secondary">{{ $pedido->estado }}</span></td>
                <td>{{ $pedido->repartidor->nombre ?? '—' }}</td>
                <td>Bs. {{ number_format($pedido->total, 2) }}</td>
                <td><a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-sm btn-outline-success">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-muted">No hay pedidos registrados.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $pedidos->links() }}
@endsection
