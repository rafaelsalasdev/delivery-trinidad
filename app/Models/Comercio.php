<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comercio extends Model
{
    use HasFactory;

    protected $primaryKey = 'idComercio';

    protected $fillable = ['nombre', 'categoria', 'direccion', 'telefono', 'horario'];

    // Comercio Publica Producto (1:N)
    public function productos()
    {
        return $this->hasMany(Producto::class, 'idComercio', 'idComercio');
    }

    // Comercio Recibe Pedido (1:N)
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'idComercio', 'idComercio');
    }
}
