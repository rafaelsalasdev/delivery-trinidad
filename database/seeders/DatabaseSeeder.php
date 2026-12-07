<?php

namespace Database\Seeders;

use App\Models\Comercio;
use App\Models\Producto;
use App\Models\Repartidor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario administrador
        $admin = User::create([
            'nombre' => 'Administrador',
            'email' => 'admin@deliverytrinidad.com',
            'password' => Hash::make('admin1234'),
            'telefono' => '77712345',
            'direccion' => 'Trinidad, Beni',
            'role' => 'admin',
        ]);

        // Cliente de prueba
        User::create([
            'nombre' => 'Palomudo Salas',
            'email' => 'cliente@deliverytrinidad.com',
            'password' => Hash::make('cliente1234'),
            'telefono' => '77798765',
            'direccion' => 'Barrio Central, Trinidad',
            'role' => 'cliente',
        ]);

        // Repartidores
        $repartidor1 = Repartidor::create(['nombre' => 'Carlos Pérez', 'telefono' => '76611122', 'vehiculo' => 'Moto', 'disponible' => true]);
        Repartidor::create(['nombre' => 'Ana Justiniano', 'telefono' => '76633344', 'vehiculo' => 'Bicicleta', 'disponible' => true]);

        // Comercios y productos
        $burger = Comercio::create([
            'nombre' => 'TriniBurger',
            'categoria' => 'Comida rapida',
            'direccion' => 'Av. 6 de Agosto, Trinidad',
            'telefono' => '77711111',
            'horario' => 'Lun-Dom 11:00-22:00',
        ]);

        Producto::insert([
            ['idComercio' => $burger->idComercio, 'nombre' => 'Hamburguesa clasica', 'descripcion' => 'Carne, queso, lechuga y tomate', 'precio' => 25.00, 'disponible' => true, 'created_at' => now(), 'updated_at' => now()],
            ['idComercio' => $burger->idComercio, 'nombre' => 'Papas fritas', 'descripcion' => 'Porcion grande', 'precio' => 12.00, 'disponible' => true, 'created_at' => now(), 'updated_at' => now()],
            ['idComercio' => $burger->idComercio, 'nombre' => 'Refresco 500ml', 'descripcion' => null, 'precio' => 8.00, 'disponible' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $batido = Comercio::create([
            'nombre' => 'TriniBatidos',
            'categoria' => 'Batidos y jugos',
            'direccion' => 'Plaza Ballivian, Trinidad',
            'telefono' => '77722222',
            'horario' => 'Lun-Sab 08:00-20:00',
        ]);

        Producto::insert([
            ['idComercio' => $batido->idComercio, 'nombre' => 'Batido de asai', 'descripcion' => 'Con platano y miel', 'precio' => 18.00, 'disponible' => true, 'created_at' => now(), 'updated_at' => now()],
            ['idComercio' => $batido->idComercio, 'nombre' => 'Jugo de copoazu', 'descripcion' => null, 'precio' => 10.00, 'disponible' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->call(PedidoSeeder::class);
    }
}
