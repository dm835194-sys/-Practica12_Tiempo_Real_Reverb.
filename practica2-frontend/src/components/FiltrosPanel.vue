<script setup>
import { ref } from 'vue'

const props = defineProps({
  filtros: Object,
  categorias: Array
})

// Búsqueda con debounce de 300ms [cite: 242]
let timeout = null
const manejarBusqueda = (event) => {
  clearTimeout(timeout)
  timeout = setTimeout(() => {
    props.filtros.busqueda = event.target.value
    props.filtros.pagina = 1 // Regresar a la pág 1 al buscar
  }, 300)
}

// Botón para limpiar todos los filtros [cite: 246]
const limpiarFiltros = () => {
  props.filtros.busqueda = ''
  props.filtros.categoria_id = ''
  props.filtros.precio_min = ''
  props.filtros.precio_max = ''
  props.filtros.pagina = 1
  // Limpiamos también el input visualmente
  document.getElementById('inputBusqueda').value = ''
}
</script>

<template>
  <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 20px;">
    <h3 style="margin-top: 0; margin-bottom: 15px;">🔍 Filtros Avanzados</h3>
    
    <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
      
      <div style="flex: 1; min-width: 200px;">
        <label style="display: block; font-size: 14px; margin-bottom: 5px;">Buscar por nombre</label>
        <input 
          id="inputBusqueda"
          type="text" 
          :value="filtros.busqueda"
          @input="manejarBusqueda"
          placeholder="Ej. Camisa, Router..." 
          style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
        />
      </div>

      <div style="flex: 1; min-width: 150px;">
        <label style="display: block; font-size: 14px; margin-bottom: 5px;">Categoría</label>
        <select v-model="filtros.categoria_id" @change="filtros.pagina = 1" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
          <option value="">Todas</option>
          <option v-for="cat in categorias" :key="cat.id" :value="cat.id">
            {{ cat.nombre }}
          </option>
        </select>
      </div>

      <div style="display: flex; gap: 10px; flex: 1; min-width: 200px;">
        <div style="flex: 1;">
          <label style="display: block; font-size: 14px; margin-bottom: 5px;">Precio Mín.</label>
          <input v-model="filtros.precio_min" type="number" placeholder="$0" @change="filtros.pagina = 1" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" />
        </div>
        <div style="flex: 1;">
          <label style="display: block; font-size: 14px; margin-bottom: 5px;">Precio Máx.</label>
          <input v-model="filtros.precio_max" type="number" placeholder="$1000" @change="filtros.pagina = 1" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" />
        </div>
      </div>

      <div>
        <button @click="limpiarFiltros" style="padding: 9px 15px; background: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
          ✖ Limpiar
        </button>
      </div>

    </div>
  </div>
</template>