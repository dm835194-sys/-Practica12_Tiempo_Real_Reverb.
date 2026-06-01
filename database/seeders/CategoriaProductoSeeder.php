<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Support\Str;

class CategoriaProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = ['Electrónica', 'Ropa', 'Hogar', 'Deportes']; // [cite: 250]
        
        foreach ($categorias as $nombre) {
            $cat = Categoria::create([ // [cite: 252]
                'nombre' => $nombre,
                'slug'   => Str::slug($nombre), // [cite: 254]
            ]);
            
            // Crea 5 productos falsos por cada categoría usando el Factory de Laravel [cite: 256]
            Producto::factory(5)->create(['categoria_id' => $cat->id]); 
        }
    }
}