<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importante agregar esto

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'slug', 'descripcion'];

    // Una categoría tiene muchos productos [cite: 177-179]
    public function productos(): HasMany 
    {
        return $this->hasMany(Producto::class);
    }
}