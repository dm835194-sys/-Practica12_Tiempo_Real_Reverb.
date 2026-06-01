<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'nombre'      => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio'      => $this->precio,
            'stock'       => $this->stock,
            // Genera la ruta pública completa si la imagen existe
            'imagen_url'  => $this->imagen ? asset('storage/' . $this->imagen) : null,
            // Agregamos la categoría anidada 
            'categoria'   => new CategoriaResource($this->whenLoaded('categoria')),
            'created_at'  => $this->created_at,
        ];
    }
}