<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase 
{
    // Esto reinicia la base de datos temporal antes de cada prueba [cite: 285]
    use RefreshDatabase;

    public function test_usuario_puede_registrarse(): void 
    {
        // Simulamos que enviamos un POST al registro [cite: 287-292]
        $response = $this->postJson('/api/register', [
            'name'                  => 'Juan López',
            'email'                 => 'juan@test.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        // Verificamos que nos devuelva 201 (Creado) y la estructura correcta [cite: 293-294]
        $response->assertStatus(201)
                 ->assertJsonStructure(['token', 'user']);
                 
        // Verificamos que el usuario realmente se guardó en la base de datos [cite: 295]
        $this->assertDatabaseHas('users', ['email' => 'juan@test.com']);
    }

    public function test_login_con_credenciales_incorrectas(): void 
    {
        // Simulamos un login con datos falsos [cite: 297-301]
        $response = $this->postJson('/api/login', [
            'email'    => 'noexiste@test.com',
            'password' => 'wrongpass',
        ]);
        
        // Verificamos que nos rebote con un 401 (No autorizado) [cite: 302]
        $response->assertStatus(401);
    }
}