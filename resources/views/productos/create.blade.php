@extends('layouts.app')
@section('titulo', 'Nuevo producto')
@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h4 class="mb-3">Nuevo producto — {{ $comercio->nombre }}</h4>
            <form method="POST" action="{{ route('comercios.productos.store', $comercio) }}">
                @csrf
                @include('productos._form')
                <button class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
