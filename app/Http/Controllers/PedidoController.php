<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use App\Jobs\EnviarConfirmacionPedido; // <-- ¡Esta es la línea que falta!
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        // Validación adaptada para asegurar que los datos correctos lleguen al request
        $request->validate([
            'items' => 'required|array',
            'items.*.producto_id' => 'required|exists:productos,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio' => 'required|numeric'
        ]);

        // Usamos una transacción para asegurar que todo se guarde bien
        $pedido = DB::transaction(function () use ($request) {
            $p = Pedido::create([
                'user_id' => auth()->id(),
                'total'   => collect($request->items)->sum(fn($i) => $i['precio'] * $i['cantidad']),
            ]);
            
            foreach ($request->items as $item) {
                // Aquí hacemos la conexión manual entre lo que manda Vue y lo que pide la BD
                $p->items()->create([
                    'producto_id'     => $item['producto_id'],
                    'cantidad'        => $item['cantidad'],
                    'precio_unitario' => $item['precio'] // <-- ¡Esta es la línea mágica que faltaba!
                ]);
                
                // Descontamos el stock
                Producto::find($item['producto_id'])->decrement('stock', $item['cantidad']);
            }
            
            return $p;
        });

        // ¡La Magia! Despachamos el Job en segundo plano con 5 segundos de retraso para hacer la prueba
        EnviarConfirmacionPedido::dispatch($pedido)->delay(now()->addSeconds(5));

        // Respondemos Inmediatamente
        return response()->json(['pedido_id' => $pedido->id], 201);
    }

    public function show(Pedido $pedido) 
    {
        // Solo devolvemos los datos del pedido para que Vue sepa si ya tiene el email_enviado_at
        return response()->json($pedido);
    }
}