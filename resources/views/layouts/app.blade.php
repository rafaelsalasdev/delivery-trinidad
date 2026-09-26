<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Delivery Trinidad')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f7f6f2; }
        .navbar-brand { font-weight: 600; }
        .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#1d9e75;">
        <div class="container">
            <a class="navbar-brand" href="{{ route('inicio') }}">Delivery Trinidad</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('inicio') }}">Comercios</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('pedidos.index') }}">Mis pedidos</a></li>
                        @if (auth()->user()->esAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('comercios.index') }}">Administrar comercios</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('repartidores.index') }}">Repartidores</a></li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item"><span class="nav-link">{{ auth()->user()->nombre }}</span></li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-light">Salir</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Ingresar</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Registrarme</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if (session('exito'))
            <div class="alert alert-success">{{ session('exito') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </div>
</body>
</html>
