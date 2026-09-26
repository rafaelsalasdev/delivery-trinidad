<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComercioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\RepartidorController;
use Illuminate\Support\Facades\Route;

// Pagina de inicio: muestra los comercios disponibles a cualquier visitante
Route::get('/', [ComercioController::class, 'index'])->name('inicio');

// Autenticacion
Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register']);
    Route::get('/ingresar', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/ingresar', [AuthController::class, 'login']);
});
Route::post('/salir', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Rutas para usuarios autenticados (clientes y admin)
Route::middleware('auth')->group(function () {
    Route::get('/panel', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/comercios/{comercio}', [ComercioController::class, 'show'])->name('comercios.show');
    Route::get('/comercios/{comercio}/pedir', [PedidoController::class, 'create'])->name('pedidos.create');
    Route::post('/comercios/{comercio}/pedir', [PedidoController::class, 'store'])->name('pedidos.store');

    Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])->name('pedidos.show');
    Route::delete('/pedidos/{pedido}', [PedidoController::class, 'destroy'])->name('pedidos.destroy');
});

// Rutas exclusivas del administrador: gestion de comercios, productos y repartidores
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/comercios-admin', [ComercioController::class, 'index'])->name('comercios.index');
    Route::get('/comercios/nuevo', [ComercioController::class, 'create'])->name('comercios.create');
    Route::post('/comercios', [ComercioController::class, 'store'])->name('comercios.store');
    Route::get('/comercios/{comercio}/editar', [ComercioController::class, 'edit'])->name('comercios.edit');
    Route::put('/comercios/{comercio}', [ComercioController::class, 'update'])->name('comercios.update');
    Route::delete('/comercios/{comercio}', [ComercioController::class, 'destroy'])->name('comercios.destroy');

    Route::get('/comercios/{comercio}/productos', [ProductoController::class, 'index'])->name('comercios.productos.index');
    Route::get('/comercios/{comercio}/productos/nuevo', [ProductoController::class, 'create'])->name('comercios.productos.create');
    Route::post('/comercios/{comercio}/productos', [ProductoController::class, 'store'])->name('comercios.productos.store');
    Route::get('/comercios/{comercio}/productos/{producto}/editar', [ProductoController::class, 'edit'])->name('comercios.productos.edit');
    Route::put('/comercios/{comercio}/productos/{producto}', [ProductoController::class, 'update'])->name('comercios.productos.update');
    Route::delete('/comercios/{comercio}/productos/{producto}', [ProductoController::class, 'destroy'])->name('comercios.productos.destroy');

    Route::resource('repartidores', RepartidorController::class)->except(['show']);

    Route::get('/pedidos/{pedido}/editar', [PedidoController::class, 'edit'])->name('pedidos.edit');
    Route::put('/pedidos/{pedido}', [PedidoController::class, 'update'])->name('pedidos.update');
});
