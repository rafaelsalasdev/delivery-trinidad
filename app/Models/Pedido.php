<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $primaryKey = 'idPedido';

    protected $fillable = [
        'idCliente', 'idComercio', 'idRepartidor', 'fecha', 'estado', 'total', 'direccion_entrega',
    ];

    protected function casts(): array
    {
        return ['fecha' => 'datetime', 'total' => 'decimal:2'];
    }

    // Pedido realizado por Cliente
    public function cliente()
    {
        return $this->belongsTo(User::class, 'idCliente', 'idCliente');
    }

    // Pedido recibido por Comercio
    public function comercio()
    {
        return $this->belongsTo(Comercio::class, 'idComercio', 'idComercio');
    }

    // Pedido entregado por Repartidor (opcional)
    public function repartidor()
    {
        return $this->belongsTo(Repartidor::class, 'idRepartidor', 'idRepartidor');
    }

    // Pedido Contiene Detalle_Pedido (N:M con Producto)
    public function detalles()
    {
        return $this->hasMany(DetallePedido::class, 'idPedido', 'idPedido');
    }

    // Pedido Tiene Pago (1:1)
    public function pago()
    {
        return $this->hasOne(Pago::class, 'idPedido', 'idPedido');
    }
}
