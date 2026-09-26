@extends('layouts.app')
@section('titulo', 'Repartidores')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Repartidores</h4>
    <a href="{{ route('repartidores.create') }}" class="btn btn-success btn-sm">+ Nuevo repartidor</a>
</div>
<table class="table table-striped bg-white">
    <thead><tr><th>Nombre</th><th>Telefono</th><th>Vehiculo</th><th>Disponible</th><th></th></tr></thead>
    <tbody>
        @forelse ($repartidores as $repartidor)
            <tr>
                <td>{{ $repartidor->nombre }}</td>
                <td>{{ $repartidor->telefono }}</td>
                <td>{{ $repartidor->vehiculo }}</td>
                <td>{{ $repartidor->disponible ? 'Si' : 'No' }}</td>
                <td>
                    <a href="{{ route('repartidores.edit', $repartidor) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                    <form action="{{ route('repartidores.destroy', $repartidor) }}" method="POST" class="d-inline" onsubmit="return confirm('Eliminar repartidor?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted">Sin repartidores registrados.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $repartidores->links() }}
@endsection
