<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $primaryKey = 'idPago';

    protected $fillable = ['idPedido', 'metodo', 'monto', 'fecha', 'estado'];

    protected function casts(): array
    {
        return ['fecha' => 'datetime', 'monto' => 'decimal:2'];
    }

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'idPedido', 'idPedido');
    }
}
