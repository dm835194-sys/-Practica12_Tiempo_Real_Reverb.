<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Producto;

class ProductoTest extends TestCase 
{
    use RefreshDatabase;

    // Helper para iniciar sesión como administrador rápidamente [cite: 309-311]
    private function actingAsAdmin() 
    {
        $admin = User::factory()->create(['rol' => 'admin']);
        return $this->actingAs($admin, 'sanctum');
    }

    public function test_puede_listar_productos(): void 
    {
        // Creamos 5 productos falsos [cite: 314]
        Producto::factory(5)->create();
        
        // El admin pide la lista y verificamos que le lleguen 5 [cite: 315-318]
        $this->actingAsAdmin()
             ->getJson('/api/productos')
             ->assertOk()
             ->assertJsonCount(5, 'data');
    }

    public function test_puede_crear_producto(): void 
    {
        // El admin envía un nuevo producto [cite: 320-326]
        $this->actingAsAdmin()
             ->postJson('/api/productos', [
                 'nombre' => 'Laptop Dell',
                 'precio' => 1299.99,
                 'stock'  => 10,
             ])
             ->assertCreated() // Código 201 [cite: 327]
             ->assertJsonPath('data.nombre', 'Laptop Dell'); // [cite: 328]

        // Verificamos que se guardó en la base de datos [cite: 329-330]
        $this->assertDatabaseHas('productos', ['nombre' => 'Laptop Dell']);
    }

    public function test_cliente_no_puede_eliminar(): void 
    {
        // Creamos un cliente y un producto [cite: 332-334]
        $cliente  = User::factory()->create(['rol' => 'cliente']);
        $producto = Producto::factory()->create();

        // El cliente intenta eliminarlo y verificamos que reciba 403 (Forbidden) [cite: 335-337]
        $this->actingAs($cliente, 'sanctum')
             ->deleteJson("/api/productos/{$producto->id}")
             ->assertForbidden();
    }
}