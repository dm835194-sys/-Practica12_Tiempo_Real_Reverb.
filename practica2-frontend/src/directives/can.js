import { useAuthStore } from '../stores/auth'

export const vCan = {
  mounted(el, binding) {
    const auth = useAuthStore()
    const permiso = binding.value

    // Si el usuario NO tiene este permiso específico en Pinia, ocultamos el elemento HTML del DOM
    if (!auth.permisos[permiso]) {
      el.style.display = 'none'
    }
  }
}