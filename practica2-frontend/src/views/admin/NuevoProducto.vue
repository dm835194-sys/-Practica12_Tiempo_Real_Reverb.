<script setup>
import { ref, reactive, onMounted } from 'vue'
import axios from 'axios'
import { useAuthStore } from '../../stores/auth'

const auth = useAuthStore()

const categorias = ref([]) // Variable para guardar las opciones

// Estado del formulario actualizado con categoria_id
const form = reactive({ categoria_id: '', nombre: '', precio: '', descripcion: '', stock: '' })
const imagen = ref(null) 
const preview = ref(null) 

const loading = ref(false) 
const mensaje = ref({ texto: '', tipo: '' }) 

// Función para mostrar mensajes que se cierran solos
const mostrarMensaje = (texto, tipo) => {
  mensaje.value = { texto, tipo }
  setTimeout(() => { mensaje.value = { texto: '', tipo: '' } }, 3000)
}

// Carga las categorías al entrar a la vista
onMounted(async () => {
  try {
    const { data } = await axios.get('http://localhost:8000/api/categorias')
    categorias.value = data.data
  } catch (error) {
    console.error('Error al cargar categorías')
  }
})

// Genera la vista previa de la imagen al seleccionarla
const onImageChange = (e) => {
  const file = e.target.files[0]
  if (!file) return
  imagen.value = file
  preview.value = URL.createObjectURL(file)
}

const guardar = async () => {
  // Validación en el frontend antes de enviar 
  if (!form.nombre || !form.precio || !form.descripcion || !form.stock) {
    mostrarMensaje('Por favor, completa todos los campos de texto obligatorios.', 'error')
    return
  }

  loading.value = true 

  // Preparamos el FormData con los datos, la imagen y la categoría
  const fd = new FormData()
  fd.append('categoria_id', form.categoria_id)
  fd.append('nombre', form.nombre)
  fd.append('precio', form.precio)
  fd.append('descripcion', form.descripcion)
  fd.append('stock', form.stock)
  if (imagen.value) fd.append('imagen', imagen.value)

  try {
    // Enviamos la petición con el header multipart y el token 
    await axios.post('http://localhost:8000/api/productos', fd, {
      headers: { 
        'Content-Type': 'multipart/form-data',
        Authorization: `Bearer ${auth.token}`
      }
    })
    
    mostrarMensaje('¡Producto guardado exitosamente!', 'exito')
    
    // Limpiamos el formulario
    form.categoria_id = ''; form.nombre = ''; form.precio = ''; form.descripcion = ''; form.stock = '';
    imagen.value = null; preview.value = null;
    document.getElementById('fileInput').value = ''; 
    
  } catch (error) {
    console.error(error)
    mostrarMensaje('Error al guardar el producto.', 'error')
  } finally {
    loading.value = false 
  }
}
</script>

<template>
  <div style="max-width: 600px; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h2>Agregar Nuevo Producto</h2>

    <div v-if="mensaje.texto" :style="{ padding: '10px', marginBottom: '15px', borderRadius: '4px', color: 'white', background: mensaje.tipo === 'error' ? '#ff4d4d' : '#28a745' }">
      {{ mensaje.texto }}
    </div>

    <form @submit.prevent="guardar" style="display: flex; flex-direction: column; gap: 15px;">
      
      <select v-model="form.categoria_id" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        <option value="">Sin categoría</option> 
        <option v-for="cat in categorias" :key="cat.id" :value="cat.id"> {{ cat.nombre }} </option>
      </select>

      <input v-model="form.nombre" placeholder="Nombre del producto" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;" />
      <textarea v-model="form.descripcion" placeholder="Descripción" rows="3" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
      
      <div style="display: flex; gap: 10px;">
        <input v-model="form.precio" type="number" step="0.01" placeholder="Precio ($)" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px; flex: 1;" />
        <input v-model="form.stock" type="number" placeholder="Stock" style="padding: 10px; border: 1px solid #ccc; border-radius: 4px; flex: 1;" />
      </div>

      <div style="border: 1px dashed #ccc; padding: 15px; border-radius: 4px; text-align: center;">
        <label style="display: block; margin-bottom: 10px; font-weight: bold;">Imagen de Portada</label>
        <input type="file" id="fileInput" accept="image/png, image/jpeg, image/webp" @change="onImageChange" />
      </div>

      <div v-if="preview" style="text-align: center; margin-top: 10px;">
        <p style="margin: 0 0 5px 0; font-size: 0.9em; color: #666;">Vista previa:</p>
        <img :src="preview" alt="Preview" style="max-width: 200px; border-radius: 8px; border: 1px solid #ddd;" />
      </div>

      <button type="submit" :disabled="loading" style="padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 10px;">
        <span v-if="loading">⏳ Subiendo datos e imagen...</span>
        <span v-else>💾 Guardar producto</span>
      </button>

    </form>
  </div>
</template>