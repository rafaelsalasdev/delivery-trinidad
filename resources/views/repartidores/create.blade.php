@extends('layouts.app')
@section('titulo', 'Nuevo repartidor')
@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h4 class="mb-3">Registrar repartidor</h4>
            <form method="POST" action="{{ route('repartidores.store') }}">
                @csrf
                @include('repartidores._form')
                <button class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
