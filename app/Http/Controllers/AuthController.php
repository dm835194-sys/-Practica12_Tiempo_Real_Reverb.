<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate; // <-- ¡Importante agregar esta línea!

class AuthController extends Controller
{
    // Valida y crea el usuario, retorna token
    public function register(Request $request) {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json(['token' => $token, 'user' => $user], 201);
    }

    // Verifica credenciales y retorna token
    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Retorna 401 con mensaje si las credenciales son incorrectas 
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Credenciales incorrectas. Verifica tu correo o contraseña.'
            ], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'rol'      => $user->rol,
                // Agrega este bloque a tu respuesta de login
                'permisos' => [
                    'crear'    => Gate::allows('crear-producto'),
                    'editar'   => Gate::allows('editar-producto'),
                    'eliminar' => Gate::allows('eliminar-producto'),
                ],
            ]
        ], 200);
    }

    // Elimina el token actual
    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Cierre de sesión exitoso'], 200);
    }

    // Retorna el usuario autenticado con sus roles y permisos
    public function me(Request $request) {
        $user = $request->user();
        
        return response()->json([
            'id'       => $user->id,
            'name'     => $user->name,
            'email'    => $user->email,
            'rol'      => $user->rol, // Enviamos el rol
            'permisos' => [
                'crear'    => Gate::allows('crear-producto'), // Evaluamos los gates
                'editar'   => Gate::allows('editar-producto'), //
                'eliminar' => Gate::allows('eliminar-producto'), //
            ],
        ]);
    }
}