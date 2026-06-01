<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Usamos Faker para generar nombres, textos y números aleatorios
            'nombre'      => fake()->words(3, true),
            'descripcion' => fake()->sentence(),
            'precio'      => fake()->randomFloat(2, 100, 5000), // Precio entre $100 y $5000
            'stock'       => fake()->numberBetween(5, 50),
            // La imagen la dejamos nula por ahora, o si prefieres un placeholder por defecto
            'imagen'      => null, 
        ];
    }
}