<script setup>
import { ref } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'
// Importamos VeeValidate y el esquema [cite: 452-453]
import { useForm, useField } from 'vee-validate'
import { userSchema } from '../schemas/userSchema'
import InputField from '../components/InputField.vue'

const auth = useAuthStore()
const router = useRouter()

const cargando = ref(false)

// 1. Configuramos el formulario con tu esquema [cite: 454-456]
const { handleSubmit, errors } = useForm({
  validationSchema: userSchema
})

// 2. Declaramos los campos individualmente para Vue [cite: 457-459]
const { value: name } = useField('name')
const { value: email } = useField('email')
const { value: password } = useField('password')
const { value: password_confirmation } = useField('password_confirmation')

// 3. handleSubmit solo se ejecuta si Yup aprueba todo [cite: 461-462]
const handleRegister = handleSubmit(async (values) => {
  cargando.value = true
  try {
    await auth.register(values)
    router.push('/admin')
  } catch (error) {
    alert('Hubo un error. Verifica que el correo no esté ya registrado.')
  } finally {
    cargando.value = false
  }
})
</script>

<template>
  <div style="max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px;">
    <h2 style="text-align: center;">Crear Cuenta</h2>
    
    <form @submit.prevent="handleRegister">
      
      <InputField 
        label="Nombre Completo:" 
        name="name" 
        v-model="name" 
        :error="errors.name" 
      />
      
      <InputField 
        label="Correo Electrónico:" 
        name="email" 
        v-model="email" 
        :error="errors.email" 
      />
      
      <InputField 
        label="Contraseña:" 
        name="password" 
        v-model="password" 
        :error="errors.password" 
        type="password" 
      />
      
      <InputField 
        label="Confirmar Contraseña:" 
        name="password_confirmation" 
        v-model="password_confirmation" 
        :error="errors.password_confirmation" 
        type="password" 
      />

      <button type="submit" :disabled="cargando" style="width: 100%; padding: 10px; background: #008CBA; color: white; border: none; cursor: pointer; border-radius: 4px; margin-top: 10px;">
        {{ cargando ? 'Registrando...' : 'Registrar' }}
      </button>
      
    </form>
  </div>
</template>