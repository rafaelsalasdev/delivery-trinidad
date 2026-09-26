@extends('layouts.app')
@section('titulo', 'Productos de '.$comercio->nombre)
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Productos — {{ $comercio->nombre }}</h4>
    <a href="{{ route('comercios.productos.create', $comercio) }}" class="btn btn-success btn-sm">+ Nuevo producto</a>
</div>

<table class="table table-striped bg-white">
    <thead><tr><th>Nombre</th><th>Precio</th><th>Disponible</th><th></th></tr></thead>
    <tbody>
        @forelse ($productos as $producto)
            <tr>
                <td>{{ $producto->nombre }}</td>
                <td>Bs. {{ number_format($producto->precio, 2) }}</td>
                <td>{{ $producto->disponible ? 'Si' : 'No' }}</td>
                <td>
                    <a href="{{ route('comercios.productos.edit', [$comercio, $producto]) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                    <form action="{{ route('comercios.productos.destroy', [$comercio, $producto]) }}" method="POST" class="d-inline" onsubmit="return confirm('Eliminar producto?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted">Sin productos registrados.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $productos->links() }}
<a href="{{ route('comercios.index') }}" class="btn btn-link">Volver a comercios</a>
@endsection
