@extends('layouts.app')
@section('titulo', 'Actualizar pedido #'.$pedido->idPedido)
@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h4 class="mb-3">Actualizar pedido #{{ $pedido->idPedido }}</h4>
            <form method="POST" action="{{ route('pedidos.update', $pedido) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        @foreach (['pendiente','confirmado','en_camino','entregado','cancelado'] as $estado)
                            <option value="{{ $estado }}" {{ $pedido->estado === $estado ? 'selected' : '' }}>{{ $estado }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Repartidor asignado</label>
                    <select name="idRepartidor" class="form-select">
                        <option value="">Sin asignar</option>
                        @foreach ($repartidores as $repartidor)
                            <option value="{{ $repartidor->idRepartidor }}" {{ $pedido->idRepartidor == $repartidor->idRepartidor ? 'selected' : '' }}>{{ $repartidor->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
