<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'total', 'estado', 'email_enviado_at'];

    // Un pedido pertenece a un Usuario 
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un pedido tiene muchos artículos (Items) 
    public function items()
    {
        return $this->hasMany(PedidoItem::class);
    }
}