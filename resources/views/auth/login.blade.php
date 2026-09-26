@extends('layouts.app')
@section('titulo', 'Ingresar')
@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4">
            <h4 class="mb-3">Ingresar</h4>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Correo electronico</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contrasena</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="recordar" class="form-check-input" id="recordar">
                    <label class="form-check-label" for="recordar">Recordarme</label>
                </div>
                <button type="submit" class="btn btn-success w-100">Ingresar</button>
            </form>
            <p class="mt-3 mb-0">Aun no tienes cuenta? <a href="{{ route('register') }}">Registrate aqui</a></p>
        </div>
    </div>
</div>
@endsection
