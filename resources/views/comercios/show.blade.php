@extends('layouts.app')
@section('titulo', $comercio->nombre)
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">{{ $comercio->nombre }}</h4>
        <span class="text-muted">{{ $comercio->categoria }} — {{ $comercio->direccion }}</span>
    </div>
    @auth
        <a href="{{ route('pedidos.create', $comercio) }}" class="btn btn-success">Hacer pedido</a>
    @else
        <a href="{{ route('login') }}" class="btn btn-success">Ingresa para pedir</a>
    @endauth
</div>

<div class="row g-3">
    @forelse ($comercio->productos as $producto)
        <div class="col-md-4">
            <div class="card p-3 h-100">
                <h6>{{ $producto->nombre }}</h6>
                <p class="text-muted small">{{ $producto->descripcion }}</p>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                    <strong>Bs. {{ number_format($producto->precio, 2) }}</strong>
                    @unless ($producto->disponible)
                        <span class="badge bg-secondary">Agotado</span>
                    @endunless
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Este comercio aun no tiene productos publicados.</p>
    @endforelse
</div>
@endsection
