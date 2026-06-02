// src/stores/auth.js
import { defineStore } from 'pinia'
import axios from 'axios'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
    // Agrega esta nueva línea para los permisos iniciales:
    permisos: { crear: false, editar: false, eliminar: false }
  }),
  getters: {
    isAuthenticated: (state) => !!state.token,
  },
  actions: {
    async register(data) {
      const response = await axios.post('http://localhost:8000/api/register', data)
      this.token = response.data.token
      this.user = response.data.user
      // Guardamos los permisos con validación
      this.permisos = response.data.user?.permisos || response.data.permisos || { crear: false, editar: false, eliminar: false }
      localStorage.setItem('token', response.data.token)
    },
    async login(credentials) {
      const response = await axios.post('http://localhost:8000/api/login', credentials)
      this.token = response.data.token
      this.user = response.data.user
      // Guardamos los permisos con validación
      this.permisos = response.data.user?.permisos || response.data.permisos || { crear: false, editar: false, eliminar: false }
      localStorage.setItem('token', response.data.token)
    },
    async logout() {
      try {
        await axios.post('http://localhost:8000/api/logout', {}, {
          headers: { Authorization: `Bearer ${this.token}` }
        })
      } catch (error) {
        console.error("Error al cerrar sesión", error)
      } finally {
        this.token = null
        this.user = null
        // Limpiamos los permisos al salir
        this.permisos = { crear: false, editar: false, eliminar: false }
        localStorage.removeItem('token')
      }
    },
    async fetchUser() {
      try {
        // Aquí consumimos el endpoint que ahora devuelve el rol y los permisos
        const response = await axios.get('http://localhost:8000/api/me')
        this.user = response.data
        // Guardamos los permisos que nos envía Laravel con su valor por defecto de seguridad
        this.permisos = response.data.permisos || { crear: false, editar: false, eliminar: false }
      } catch (error) {
        // Si el token ya expiró o es inválido, limpiamos la sesión
        this.token = null
        this.user = null
        this.permisos = { crear: false, editar: false, eliminar: false }
        localStorage.removeItem('token')
      }
    }
  }
})