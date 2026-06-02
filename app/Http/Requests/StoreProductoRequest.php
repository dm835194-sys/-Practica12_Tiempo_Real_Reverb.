<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
{
    // 1. Autorización: Aquí le decimos que sí permita la petición (la seguridad de roles ya la tenemos en la Policy de la práctica anterior) [cite: 393-395]
    public function authorize(): bool 
    {
        return true; 
    }

    // 2. Reglas de Validación: Qué debe cumplir cada campo [cite: 396-405]
    public function rules(): array 
    {
        return [
            'nombre'       => 'required|string|min:3|max:100',
            'descripcion'  => 'nullable|string|max:500',
            'precio'       => 'required|numeric|min:0.01|max:99999',
            'stock'        => 'required|integer|min:0',
            'categoria_id' => 'nullable|exists:categorias,id',
            'imagen'       => 'nullable|image|mimes:jpg,png,webp|max:2048',
        ];
    }

    // 3. Mensajes Personalizados: Para que el usuario entienda el error en su idioma [cite: 406-417]
    public function messages(): array 
    {
        return [
            'nombre.required'     => 'El nombre del producto es obligatorio.',
            'nombre.min'          => 'El nombre debe tener al menos :min caracteres.',
            'nombre.max'          => 'El nombre no puede superar los :max caracteres.',
            'precio.required'     => 'Debes indicar un precio.',
            'precio.numeric'      => 'El precio debe ser un valor numérico.',
            'precio.min'          => 'El precio debe ser mayor a cero.',
            'stock.required'      => 'Debes indicar la cantidad en stock.',
            'stock.integer'       => 'El stock debe ser un número entero.',
            'stock.min'           => 'El stock no puede ser negativo.',
            'categoria_id.exists' => 'La categoría seleccionada no es válida.',
            'imagen.image'        => 'El archivo debe ser una imagen válida.',
            'imagen.mimes'        => 'La imagen debe ser formato JPG, PNG o WEBP.',
            'imagen.max'          => 'La imagen es muy pesada, máximo 2 MB.',
        ];
    }
}