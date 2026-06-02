<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useAuthStore } from '../../stores/auth'

const productos = ref([])
const auth = useAuthStore()

// Función para cargar los productos desde Laravel
const cargarProductos = async () => {
  try {
    const res = await axios.get('http://localhost:8000/api/productos')
    // Dependiendo de cómo lo devuelva el Resource, tomamos los datos
    productos.value = res.data.data || res.data
  } catch (error) {
    console.error('Error al cargar productos:', error)
  }
}

// Función para eliminar un producto (CRUD Completo)
const eliminarProducto = async (id) => {
  if (confirm('¿Estás seguro de que deseas eliminar este producto?')) {
    try {
      await axios.delete(`http://localhost:8000/api/productos/${id}`, {
        headers: { Authorization: `Bearer ${auth.token}` }
      })
      cargarProductos() // Recargamos la tabla para que desaparezca
    } catch (error) {
      console.error('Error al eliminar:', error)
      alert('Hubo un error al eliminar el producto.')
    }
  }
}

// Cuando la vista cargue, mandamos a pedir los productos
onMounted(() => {
  cargarProductos()
})
</script>

<template>
  <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <div>
        <h2 style="margin: 0;">Gestión de Productos</h2>
        <span style="font-size: 0.9em; color: #666; font-weight: bold;">Rol actual: {{ auth.user?.rol }}</span>
      </div>
      <router-link v-can="'crear'" to="/admin/nuevo" style="padding: 10px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">+ Nuevo Producto</router-link>
    </div>

    <table style="width: 100%; border-collapse: collapse; text-align: left;">
      <thead>
        <tr style="background: #f8f9fa; border-bottom: 2px solid #ddd;">
          <th style="padding: 12px;">ID</th>
          <th style="padding: 12px;">Imagen</th>
          <th style="padding: 12px;">Nombre</th>
          <th style="padding: 12px;">Precio</th>
          <th style="padding: 12px;">Stock</th>
          <th style="padding: 12px;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="producto in productos" :key="producto.id" style="border-bottom: 1px solid #eee;">
          <td style="padding: 12px; font-weight: bold;">{{ producto.id }}</td>
          <td style="padding: 12px;">
            <img :src="producto.imagen_url || 'https://via.placeholder.com/50?text=IMG'" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;" />
          </td>
          <td style="padding: 12px;">{{ producto.nombre }}</td>
          <td style="padding: 12px;">${{ producto.precio }}</td>
          <td style="padding: 12px;">{{ producto.stock }}</td>
          <td style="padding: 12px;">
            
            <router-link 
              v-can="'editar'"
              :to="`/admin/productos/${producto.id}/editar`" 
              style="padding: 6px 12px; background: #ffc107; color: black; text-decoration: none; border-radius: 4px; margin-right: 10px; font-weight: bold; display: inline-block;"
            >
              ✏️ Editar
            </router-link>
            
            <button v-can="'eliminar'" @click="eliminarProducto(producto.id)" style="padding: 6px 12px; background: #dc3545; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">🗑️ Eliminar</button>
          </td>
        </tr>
        
        <tr v-if="productos.length === 0">
          <td colspan="6" style="padding: 30px; text-align: center; color: #666; font-style: italic;">
            No hay productos registrados aún.
          </td>
        </tr>
      </tbody>
    </table>

  </div>
</template>