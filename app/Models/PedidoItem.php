<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PedidoItem extends Model
{
    use HasFactory;

    protected $fillable = ['pedido_id', 'producto_id', 'cantidad', 'precio_unitario'];

    // Cada item pertenece a un pedido padre [cite: 353]
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    // Cada item está asociado a un producto [cite: 354]
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}