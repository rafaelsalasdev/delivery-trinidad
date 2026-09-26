@extends('layouts.app')
@section('titulo', 'Editar repartidor')
@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h4 class="mb-3">Editar repartidor</h4>
            <form method="POST" action="{{ route('repartidores.update', $repartidor) }}">
                @csrf
                @method('PUT')
                @include('repartidores._form')
                <button class="btn btn-success">Actualizar</button>
            </form>
        </div>
    </div>
</div>
@endsection
