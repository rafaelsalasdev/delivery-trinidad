@extends('layouts.app')
@section('titulo', 'Mi panel')
@section('contenido')

@if (auth()->user()->esAdmin())
    <h4 class="mb-3">Panel de administracion</h4>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 text-center"><h2>{{ $totalComercios }}</h2><span class="text-muted">Comercios</span></div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 text-center"><h2>{{ $totalPedidos }}</h2><span class="text-muted">Pedidos</span></div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 text-center"><h2>{{ $totalRepartidores }}</h2><span class="text-muted">Repartidores</span></div>
        </div>
    </div>
    <h5>Pedidos recientes</h5>
    <table class="table table-striped bg-white">
        <thead><tr><th>#</th><th>Cliente</th><th>Comercio</th><th>Estado</th><th>Total</th><th></th></tr></thead>
        <tbody>
            @foreach ($pedidosRecientes as $pedido)
                <tr>
                    <td>{{ $pedido->idPedido }}</td>
                    <td>{{ $pedido->cliente->nombre }}</td>
                    <td>{{ $pedido->comercio->nombre }}</td>
                    <td><span class="badge bg-secondary">{{ $pedido->estado }}</span></td>
                    <td>Bs. {{ number_format($pedido->total, 2) }}</td>
                    <td><a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-sm btn-outline-success">Ver</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <h4 class="mb-3">Mis pedidos</h4>
    @forelse ($misPedidos as $pedido)
        <div class="card p-3 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $pedido->comercio->nombre }}</strong> — {{ $pedido->fecha->format('d/m/Y H:i') }}
                    <br><span class="badge bg-secondary">{{ $pedido->estado }}</span>
                </div>
                <div class="text-end">
                    <div>Bs. {{ number_format($pedido->total, 2) }}</div>
                    <a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-sm btn-outline-success mt-1">Ver detalle</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Aun no has hecho ningun pedido. <a href="{{ route('inicio') }}">Explora los comercios</a>.</p>
    @endforelse
@endif
@endsection
