<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $primaryKey = 'idProducto';

    protected $fillable = ['idComercio', 'nombre', 'descripcion', 'precio', 'disponible'];

    protected function casts(): array
    {
        return ['disponible' => 'boolean', 'precio' => 'decimal:2'];
    }

    // Producto pertenece a Comercio
    public function comercio()
    {
        return $this->belongsTo(Comercio::class, 'idComercio', 'idComercio');
    }

    // Producto incluido en Detalle_Pedido (N:M con Pedido)
    public function detalles()
    {
        return $this->hasMany(DetallePedido::class, 'idProducto', 'idProducto');
    }
}
