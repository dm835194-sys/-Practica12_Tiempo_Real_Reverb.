<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Resources\ProductoResource; // <-- Aquí está la nueva importación
use Illuminate\Support\Facades\Storage; // <-- Importación necesaria para borrar imágenes

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) 
    {
        $productos = Producto::with('categoria')
            ->buscar($request->busqueda) // Aplica el scope de búsqueda
            ->deCategoria($request->categoria_id) // Aplica el scope de categoría
            ->rangoPrecio($request->precio_min, $request->precio_max) // Aplica el scope de precio
            ->orderBy($request->get('orden', 'id'), $request->get('dir', 'desc')) // Ordenamiento dinámico
            ->paginate($request->get('por_pagina', 15)); // Pagina de 15 en 15 por defecto

        // Retornamos usando el Resource para mantener el formato de la URL de las imágenes y categorías anidadas
        return ProductoResource::collection($productos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) 
    {
        $this->authorize('create', Producto::class); // Protege la creación

        // 1. Validación de los datos, incluyendo la imagen
        $request->validate([
            'nombre'      => 'required|string',
            'descripcion' => 'required|string',
            'precio'      => 'required|numeric',
            'stock'       => 'required|integer',
            'imagen'      => 'nullable|image|mimes:jpg,png,webp|max:2048', // Máximo 2MB
        ]);

        // 2. Extraemos todos los datos excepto el archivo de imagen
        $data = $request->except('imagen'); 

        // 3. Verificamos si la petición incluye un archivo llamado 'imagen'
        if ($request->hasFile('imagen')) { 
            // Guardamos la imagen en storage/app/public/productos
            $data['imagen'] = $request->file('imagen')->store('productos', 'public'); 
        }

        // 4. Creamos el producto y lo retornamos usando el Resource
        $producto = Producto::create($data);
        return new ProductoResource($producto); 
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $producto = Producto::findOrFail($id);
        return new ProductoResource($producto); // Aplica el mismo filtro
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $this->authorize('update', $producto); // Protege la edición

        $request->validate([
            'nombre'      => 'required|string',
            'descripcion' => 'required|string',
            'precio'      => 'required|numeric',
            'stock'       => 'required|integer',
            'imagen'      => 'nullable|image|mimes:jpg,png,webp|max:2048',
        ]);

        $data = $request->except('imagen');

        // Si el usuario subió una nueva imagen
        if ($request->hasFile('imagen')) {
            // Borramos la imagen anterior si es que tenía una
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            // Guardamos la nueva
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);

        return new ProductoResource($producto);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $producto = Producto::findOrFail($id);
        $this->authorize('delete', $producto); // Protege la eliminación

        $producto->delete();
        return response()->json(null, 204); // 204 No Content
    }
}