<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import axios from 'axios'

const props = defineProps(['pedidoId'])
const emailListo = ref(false)
let intervalo = null

onMounted(() => {
  intervalo = setInterval(async () => {
    // Asegúrate de tener una ruta GET /api/pedidos/{id} en tu backend que devuelva el pedido
    const { data } = await axios.get(`http://localhost:8000/api/pedidos/${props.pedidoId}`)
    emailListo.value = !!data.email_enviado_at

    if (emailListo.value) {
        clearInterval(intervalo) // Detenemos las consultas
    }
  }, 3000)
})

onUnmounted(() => clearInterval(intervalo))
</script>

<template>
  <div style="padding: 20px; border-radius: 8px; text-align: center; border: 1px solid #ccc;">
    <div v-if="!emailListo" style="color: #f39c12; font-weight: bold;">
      ⏳ Procesando tu pedido y enviando correo...
    </div>
    <div v-else style="color: #28a745; font-weight: bold;">
      ✅ ¡Pedido confirmado! Revisa tu bandeja de entrada en Mailtrap.
    </div>
  </div>
</template>