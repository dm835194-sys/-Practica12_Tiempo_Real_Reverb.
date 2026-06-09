<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import echo from '@/plugins/echo' // [cite: 427]

const pedidosNuevos = ref([])
const alertasStock  = ref([])

onMounted(() => {
  // Nos conectamos al canal privado [cite: 430-431]
  echo.private('admin-panel')
    
    // Escuchamos el evento del nuevo pedido [cite: 432]
    .listen('NuevoPedidoRecibido', (e) => {
      pedidosNuevos.value.unshift(e)
      // Lo ocultamos automáticamente después de 10 segundos [cite: 434-435]
      setTimeout(() => pedidosNuevos.value.pop(), 10000)
    })

    // Escuchamos el evento de stock bajo [cite: 437]
    .listen('StockBajoAlerta', (e) => {
      alertasStock.value.unshift(e)
    })
})

// Nos desconectamos limpiamente al salir de la vista [cite: 441]
onUnmounted(() => echo.leave('admin-panel'))
</script>

<template>
  <div style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
    <TransitionGroup name='toast'>
      <div v-for='p in pedidosNuevos' :key='p.id' style="background-color: #28a745; color: white; padding: 15px; margin-bottom: 10px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        🛒 ¡Nuevo pedido #{{ p.id }} de {{ p.cliente }}! — Total: ${{ p.total }}
      </div>
    </TransitionGroup>

    <TransitionGroup name='toast'>
      <div v-for='a in alertasStock' :key='a.producto_id' style="background-color: #dc3545; color: white; padding: 15px; margin-bottom: 10px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        ⚠️ ¡Alerta de Stock! {{ a.nombre }} solo tiene {{ a.stock_actual }} unidades.
      </div>
    </TransitionGroup>
  </div>
</template>

<style scoped>
.toast-enter-active, .toast-leave-active { transition: all 0.5s ease; }
.toast-enter-from, .toast-leave-to { opacity: 0; transform: translateX(30px); }
</style>