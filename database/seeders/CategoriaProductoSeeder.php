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
        $categorias = ['Electrónica', 'Ropa', 'Hogar', 'Deportes'];
        
        foreach ($categorias as $nombre) {
            // firstOrCreate evita los duplicados. Si ya existe, solo lo selecciona.
            $cat = Categoria::firstOrCreate(
                ['slug'   => Str::slug($nombre)], // Condición de búsqueda
                ['nombre' => $nombre]             // Datos a guardar si no existe
            );
            
            // Generamos los 15 productos nuevos
            Producto::factory(15)->create(['categoria_id' => $cat->id]); 
        }
    }
}