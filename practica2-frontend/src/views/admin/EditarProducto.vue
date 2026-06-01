<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'
import { useAuthStore } from '../../stores/auth'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()

const categorias = ref([]) // Variable para guardar las opciones

// Agregamos categoria_id al reactive form
const form = reactive({ categoria_id: '', nombre: '', precio: '', descripcion: '', stock: '' })
const imagen = ref(null)
const preview = ref(null)
const loading = ref(false)
const mensaje = ref({ texto: '', tipo: '' })

// Cargar los datos actuales del producto y las categorías al entrar a la vista
onMounted(async () => {
  try {
    // 1. Cargamos las categorías
    const resCat = await axios.get('http://localhost:8000/api/categorias')
    categorias.value = resCat.data.data

    // 2. Cargamos el producto actual
    const { data } = await axios.get(`http://localhost:8000/api/productos/${route.params.id}`)
    
    // Llenamos el formulario con los datos de la base de datos
    // Si el backend devuelve la categoría anidada, tomamos su ID, si no, lo dejamos vacío
    form.categoria_id = data.data.categoria ? data.data.categoria.id : '' 
    form.nombre = data.data.nombre
    form.precio = data.data.precio
    form.descripcion = data.data.descripcion
    form.stock = data.data.stock
    
    if (data.data.imagen_url) {
      preview.value = data.data.imagen_url // Mostramos la foto actual si tiene
    }
  } catch (error) {
    console.error('Error al cargar datos', error)
  }
})

const onImageChange = (e) => {
  const file = e.target.files[0]
  if (!file) return
  imagen.value = file
  preview.value = URL.createObjectURL(file)
}

const actualizar = async () => {
  loading.value = true

  const fd = new FormData()
  fd.append('categoria_id', form.categoria_id) // Agregamos el campo al FormData
  fd.append('nombre', form.nombre)
  fd.append('precio', form.precio)
  fd.append('descripcion', form.descripcion)
  fd.append('stock', form.stock)
  
  if (imagen.value) {
    fd.append('imagen', imagen.value)
  }
  
  // EL TRUCO: Le decimos a Laravel que en realidad es un PUT
  fd.append('_method', 'PUT') 

  try {
    await axios.post(`http://localhost:8000/api/productos/${route.params.id}`, fd, {
      headers: { 
        'Content-Type': 'multipart/form-data',
        Authorization: `Bearer ${auth.token}`
      }
    })
    
    mensaje.value = { texto: '¡Producto actualizado correctamente!', tipo: 'exito' }
    setTimeout(() => { router.push('/admin/productos') }, 1500) // Regresa a la tabla tras éxito
    
  } catch (error) {
    console.error(error)
    mensaje.value = { texto: 'Error al actualizar.', tipo: 'error' }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div style="max-width: 600px; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h2>Editar Producto</h2>

    <div v-if="mensaje.texto" :style="{ padding: '10px', marginBottom: '15px', borderRadius: '4px', color: 'white', background: mensaje.tipo === 'error' ? '#ff4d4d' : '#28a745' }">
      {{ mensaje.texto }}
    </div>

    <form @submit.prevent="actualizar" style="display: flex; flex-direction: column; gap: 15px;">
      
      <select v-model="form.categoria_id" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        <option value="">Sin categoría</option> 
        <option v-for="cat in categorias" :key="cat.id" :value="cat.id"> {{ cat.nombre }} </option>
      </select>

      <input v-model="form.nombre" placeholder="Nombre" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;" />
      <textarea v-model="form.descripcion" placeholder="Descripción" rows="3" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
      
      <div style="display: flex; gap: 10px;">
        <input v-model="form.precio" type="number" step="0.01" placeholder="Precio ($)" style="padding: 10px; border: 1px solid #ccc; flex: 1;" />
        <input v-model="form.stock" type="number" placeholder="Stock" style="padding: 10px; border: 1px solid #ccc; flex: 1;" />
      </div>

      <div style="border: 1px dashed #ccc; padding: 15px; text-align: center;">
        <label style="display: block; margin-bottom: 10px;">Cambiar Imagen (opcional)</label>
        <input type="file" accept="image/png, image/jpeg, image/webp" @change="onImageChange" />
      </div>

      <div v-if="preview" style="text-align: center;">
        <p style="margin: 0 0 5px 0; font-size: 0.9em; color: #666;">Vista previa:</p>
        <img :src="preview" style="max-width: 200px; border-radius: 8px; border: 1px solid #ddd;" />
      </div>

      <button type="submit" :disabled="loading" style="padding: 12px; background: #ffc107; color: black; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
        <span v-if="loading">⏳ Actualizando...</span>
        <span v-else>💾 Guardar Cambios</span>
      </button>
    </form>
  </div>
</template>