<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'
import { useForm, useField } from 'vee-validate'
import { productoSchema } from '../../schemas/productoSchema'
import InputField from '../../components/InputField.vue'
import { useAuthStore } from '../../stores/auth'

const router = useRouter()
const auth = useAuthStore()

// 1. Estado para categorías y manejo de imagen
const categorias = ref([])
const imagen = ref(null)
const preview = ref(null)

// 2. Conectamos VeeValidate con Yup
const { handleSubmit, errors, resetForm } = useForm({
  validationSchema: productoSchema
})

// 3. Declaramos los campos
const { value: nombre } = useField('nombre')
const { value: descripcion } = useField('descripcion')
const { value: precio } = useField('precio')
const { value: stock } = useField('stock')
const { value: categoria_id } = useField('categoria_id')

const erroresServidor = ref({})

// Cargar categorías
onMounted(async () => {
  try {
    const { data } = await axios.get('http://localhost:8000/api/categorias')
    categorias.value = data.data
  } catch (error) {
    console.error('Error al cargar categorías')
  }
})

// Manejo de imagen
const onImageChange = (e) => {
  const file = e.target.files[0]
  if (!file) return
  imagen.value = file
  preview.value = URL.createObjectURL(file)
}

// 4. Función de envío
const onSubmit = handleSubmit(async (values) => {
  const fd = new FormData()
  // Anexamos todos los campos validados
  Object.keys(values).forEach(key => fd.append(key, values[key]))
  if (imagen.value) fd.append('imagen', imagen.value)

  try {
    await axios.post('http://localhost:8000/api/productos', fd, {
      headers: { 
        'Content-Type': 'multipart/form-data',
        Authorization: `Bearer ${auth.token}` 
      }
    })
    resetForm()
    alert('Producto guardado exitosamente')
    router.push('/admin/productos')
  } catch (e) {
    if (e.response?.status === 422) {
      erroresServidor.value = e.response.data.errors
    } else {
      console.error(e)
    }
  }
})
</script>

<template>
  <div style="max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h2>Crear Nuevo Producto</h2>

    <form @submit.prevent="onSubmit" style="display: flex; flex-direction: column; gap: 15px;">
      
      <InputField
        label="Nombre del producto"
        name="nombre"
        v-model="nombre"
        :error="errors.nombre || erroresServidor.nombre?.[0]"
      />

      <div style="margin-bottom: 15px;">
        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Descripción</label>
        <textarea v-model="descripcion" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
        <span style="color: red; font-size: 12px;">{{ errors.descripcion || erroresServidor.descripcion?.[0] }}</span>
      </div>

      <InputField
        label="Precio"
        name="precio"
        v-model="precio"
        :error="errors.precio || erroresServidor.precio?.[0]"
      />

      <InputField
        label="Stock"
        name="stock"
        v-model="stock"
        :error="errors.stock || erroresServidor.stock?.[0]"
      />

      <div style="margin-bottom: 15px;">
        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Categoría</label>
        <select v-model="categoria_id" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
          <option value="">Selecciona una categoría</option>
          <option v-for="cat in categorias" :key="cat.id" :value="cat.id">{{ cat.nombre }}</option>
        </select>
        <span style="color: red; font-size: 12px;">{{ errors.categoria_id || erroresServidor.categoria_id?.[0] }}</span>
      </div>

      <div style="border: 1px dashed #ccc; padding: 15px; border-radius: 4px; text-align: center;">
        <label style="display: block; margin-bottom: 10px; font-weight: bold;">Imagen de Portada</label>
        <input type="file" accept="image/*" @change="onImageChange" />
      </div>

      <div v-if="preview" style="text-align: center;">
        <img :src="preview" style="max-width: 150px; border-radius: 4px; margin-top: 10px;" />
      </div>

      <button type="submit" style="width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
        Guardar Producto
      </button>
    </form>
  </div>
</template>