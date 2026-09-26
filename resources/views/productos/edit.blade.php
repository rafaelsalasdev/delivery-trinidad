@extends('layouts.app')
@section('titulo', 'Editar producto')
@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h4 class="mb-3">Editar producto</h4>
            <form method="POST" action="{{ route('comercios.productos.update', [$comercio, $producto]) }}">
                @csrf
                @method('PUT')
                @include('productos._form')
                <button class="btn btn-success">Actualizar</button>
            </form>
        </div>
    </div>
</div>
@endsection
