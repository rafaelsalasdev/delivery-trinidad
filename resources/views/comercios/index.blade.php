@extends('layouts.app')
@section('titulo', 'Comercios')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Comercios en Trinidad</h4>
    @auth
        @if (auth()->user()->esAdmin())
            <a href="{{ route('comercios.create') }}" class="btn btn-success btn-sm">+ Nuevo comercio</a>
        @endif
    @endauth
</div>

<div class="row g-3">
    @forelse ($comercios as $comercio)
        <div class="col-md-4">
            <div class="card p-3 h-100">
                <h5>{{ $comercio->nombre }}</h5>
                <span class="badge bg-success mb-2">{{ $comercio->categoria }}</span>
                <p class="mb-1 text-muted">{{ $comercio->direccion }}</p>
                <p class="mb-1 text-muted">Tel: {{ $comercio->telefono }}</p>
                <p class="mb-2 text-muted">{{ $comercio->productos_count }} productos</p>
                <div class="mt-auto d-flex gap-2">
                    <a href="{{ route('comercios.show', $comercio) }}" class="btn btn-sm btn-outline-success">Ver menu</a>
                    @auth
                        @if (auth()->user()->esAdmin())
                            <a href="{{ route('comercios.productos.index', $comercio) }}" class="btn btn-sm btn-outline-secondary">Productos</a>
                            <a href="{{ route('comercios.edit', $comercio) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Aun no hay comercios registrados.</p>
    @endforelse
</div>
<div class="mt-3">{{ $comercios->links() }}</div>
@endsection
