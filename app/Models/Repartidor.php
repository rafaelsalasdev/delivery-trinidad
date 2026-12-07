<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repartidor extends Model
{
    use HasFactory;

    protected $table = 'repartidores';

    protected $primaryKey = 'idRepartidor';

    protected $fillable = ['nombre', 'telefono', 'vehiculo', 'disponible'];

    protected function casts(): array
    {
        return ['disponible' => 'boolean'];
    }

    // Repartidor Entrega Pedido (0,1:N)
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'idRepartidor', 'idRepartidor');
    }
}
