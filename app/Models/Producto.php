<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id', 
        'nombre', 
        'descripcion', 
        'precio', 
        'stock', 
        'imagen'
    ];

    /**
     * Un producto pertenece a una categoría.
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    // Búsqueda por nombre o descripción
    public function scopeBuscar($query, $termino) 
    {
        return $query->where('nombre', 'LIKE', "%{$termino}%")
                     ->orWhere('descripcion', 'LIKE', "%{$termino}%");
    }

    // Filtro exacto por categoría
    public function scopeDeCategoria($query, $categoriaId) 
    {
        return $query->when($categoriaId, 
            fn($q) => $q->where('categoria_id', $categoriaId)
        );
    }

    // Filtro por rango de precio (mínimo y máximo)
    public function scopeRangoPrecio($query, $min, $max) 
    {
        return $query
            ->when($min, fn($q) => $q->where('precio', '>=', $min))
            ->when($max, fn($q) => $q->where('precio', '<=', $max));
    }
}