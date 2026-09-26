@extends('layouts.app')
@section('titulo', 'Nuevo pedido')
@section('contenido')
<h4 class="mb-3">Nuevo pedido — {{ $comercio->nombre }}</h4>

<form method="POST" action="{{ route('pedidos.store', $comercio) }}">
    @csrf
    <div class="card p-3 mb-3">
        <label class="form-label">Direccion de entrega</label>
        <input type="text" name="direccion_entrega" class="form-control" value="{{ old('direccion_entrega', auth()->user()->direccion) }}" required>
    </div>

    <div class="card p-3 mb-3">
        <h6>Selecciona productos</h6>
        @forelse ($productos as $producto)
            <div class="row align-items-center border-bottom py-2">
                <div class="col-md-6">
                    <strong>{{ $producto->nombre }}</strong>
                    <div class="text-muted small">{{ $producto->descripcion }}</div>
                </div>
                <div class="col-md-3">Bs. {{ number_format($producto->precio, 2) }}</div>
                <div class="col-md-3">
                    <input type="number" min="0" value="0" name="productos[{{ $producto->idProducto }}]" class="form-control">
                </div>
            </div>
        @empty
            <p class="text-muted">Este comercio no tiene productos disponibles por ahora.</p>
        @endforelse
    </div>

    <div class="card p-3 mb-3">
        <label class="form-label">Metodo de pago</label>
        <select name="metodo_pago" class="form-select" required>
            <option value="efectivo">Efectivo</option>
            <option value="qr">QR</option>
            <option value="transferencia">Transferencia bancaria</option>
        </select>
    </div>

    <button class="btn btn-success">Confirmar pedido</button>
    <a href="{{ route('comercios.show', $comercio) }}" class="btn btn-link">Cancelar</a>
</form>
@endsection
