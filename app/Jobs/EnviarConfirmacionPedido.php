<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable; // <-- ¡Esta es la herramienta que no encontraba!
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Pedido;
use App\Notifications\ConfirmacionPedidoNotification;
use Illuminate\Support\Facades\Log;
use Throwable;

class EnviarConfirmacionPedido implements ShouldQueue {
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;           // Reintentos si falla [cite: 230]
    public int $timeout = 60;        // Segundos máximos [cite: 231]

    public function __construct(public Pedido $pedido) {}

    public function handle(): void {
        // 1. Envía el correo [cite: 234-237]
        $this->pedido->user->notify(new ConfirmacionPedidoNotification($this->pedido));

        // 2. Marca la fecha exacta de envío en la BD [cite: 238-241]
        $this->pedido->update([
            'email_enviado_at' => now()->toDateTimeString()
        ]);
    }

    public function failed(Throwable $e): void {
        Log::error('Fallo envío email pedido ' . $this->pedido->id); // [cite: 243-245]
    }
}