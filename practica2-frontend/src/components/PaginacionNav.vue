<script setup>
defineProps({
  meta: {
    type: Object,
    required: true
  }
})

// Declaramos el evento que pide la rúbrica [cite: 234, 238]
defineEmits(['cambio-pagina'])
</script>

<template>
  <div v-if="meta.last_page > 1" style="display: flex; gap: 10px; justify-content: center; align-items: center; margin-top: 30px; padding: 10px;">
    
    <button 
      :disabled="meta.current_page === 1" 
      @click="$emit('cambio-pagina', 1)"
      style="padding: 8px 12px; cursor: pointer; border-radius: 4px; border: 1px solid #ccc;"
    >
      ⏮️ Primera
    </button>

    <button 
      :disabled="meta.current_page === 1" 
      @click="$emit('cambio-pagina', meta.current_page - 1)"
      style="padding: 8px 12px; cursor: pointer; border-radius: 4px; border: 1px solid #ccc;"
    >
      ◀️ Anterior
    </button>

    <span style="font-weight: bold; margin: 0 10px;">
      Página {{ meta.current_page }} de {{ meta.last_page }} </span>

    <button 
      :disabled="meta.current_page === meta.last_page" 
      @click="$emit('cambio-pagina', meta.current_page + 1)"
      style="padding: 8px 12px; cursor: pointer; border-radius: 4px; border: 1px solid #ccc;"
    >
      Siguiente ▶️
    </button>

    <button 
      :disabled="meta.current_page === meta.last_page" 
      @click="$emit('cambio-pagina', meta.last_page)"
      style="padding: 8px 12px; cursor: pointer; border-radius: 4px; border: 1px solid #ccc;"
    >
      Última ⏭️
    </button>

  </div>
</template>