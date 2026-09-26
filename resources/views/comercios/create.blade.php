@extends('layouts.app')
@section('titulo', 'Nuevo comercio')
@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card p-4">
            <h4 class="mb-3">Registrar comercio</h4>
            <form method="POST" action="{{ route('comercios.store') }}">
                @csrf
                @include('comercios._form')
                <button class="btn btn-success">Guardar</button>
            </form>
        </div>
    </div>
</div>
@endsection
