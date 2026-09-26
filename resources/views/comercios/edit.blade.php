@extends('layouts.app')
@section('titulo', 'Editar comercio')
@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card p-4">
            <h4 class="mb-3">Editar comercio</h4>
            <form method="POST" action="{{ route('comercios.update', $comercio) }}">
                @csrf
                @method('PUT')
                @include('comercios._form')
                <button class="btn btn-success">Actualizar</button>
            </form>
            <form method="POST" action="{{ route('comercios.destroy', $comercio) }}" class="mt-2" onsubmit="return confirm('Eliminar este comercio?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger btn-sm">Eliminar comercio</button>
            </form>
        </div>
    </div>
</div>
@endsection
