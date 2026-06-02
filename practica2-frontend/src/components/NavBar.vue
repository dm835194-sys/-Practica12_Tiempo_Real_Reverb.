<script setup>
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'
import CartIcon from './CartIcon.vue' // <-- Aquí está la nueva importación

const auth = useAuthStore()
const router = useRouter()

const handleLogout = async () => {
  await auth.logout()
  router.push('/login')
}
</script>

<template>
  <nav style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #333; color: white;">
    <div>
      <router-link to="/" style="color: white; margin-right: 15px; text-decoration: none; font-weight: bold;">Inicio (Tienda)</router-link>
      
      <router-link v-if="auth.isAuthenticated && (auth.user?.rol === 'admin' || auth.user?.rol === 'editor')" to="/admin/productos" style="color: #4CAF50; text-decoration: none; font-weight: bold;">Panel Admin</router-link>
    </div>
    
    <div style="display: flex; align-items: center;">
      <CartIcon /> 
      
      <div v-if="auth.isAuthenticated" style="margin-left: 15px;">
        <span style="margin-right: 15px;">👤 {{ auth.user?.name }}</span>
        <button @click="handleLogout" style="background: #ff4d4d; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px;">Cerrar Sesión</button>
      </div>
      <div v-else style="margin-left: 15px;">
        <router-link to="/login" style="color: white; margin-right: 15px; text-decoration: none;">Iniciar Sesión</router-link>
        <router-link to="/register" style="color: white; text-decoration: none;">Registrarse</router-link>
      </div>
    </div>
  </nav>
</template>