import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth' // Asegúrate de que la ruta sea correcta

const routes = [
  { path: '/', component: () => import('../views/HomeView.vue') },
  { path: '/catalogo', component: () => import('../views/CatalogoView.vue') },
  { path: '/carrito', name: 'carrito', component: () => import('../views/CartView.vue') }, 
  { path: '/pedido-exitoso', component: () => import('../views/PedidoExitoso.vue') }, 
  { 
    path: '/catalogo/:id', 
    component: () => import('../views/ProductoDetalle.vue'),
    props: true  // Pasa el :id como prop al componente
  },
  { path: '/login', name: 'login', component: () => import('../views/LoginView.vue') },
  { path: '/register', name: 'register', component: () => import('../views/RegisterView.vue') },
  {
    path: '/admin',
    component: () => import('../layouts/AdminLayout.vue'),
    meta: { requiresAuth: true }, // Protege esta ruta y sus hijas
    children: [
      { path: '', component: () => import('../views/admin/Dashboard.vue') },
      { path: 'productos', component: () => import('../views/admin/Productos.vue') },
      { path: 'nuevo', component: () => import('../views/admin/NuevoProducto.vue') },
      // REVISA ESTA LÍNEA: Sin "/" al principio de 'productos/:id/editar'
      { path: 'productos/:id/editar', component: () => import('../views/admin/EditarProducto.vue'), props: true }
    ]
  },
  { 
    path: '/:pathMatch(.*)*', 
    name: 'NotFound',
    component: () => import('../views/NotFound.vue') 
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

// Guard global de navegación actualizado con protección de roles
router.beforeEach(async (to, from, next) => {
  const auth = useAuthStore()
  
  if (auth.token && !auth.user) {
    await auth.fetchUser()
  }

  // Si intentan entrar a cualquier ruta de /admin
  if (to.path.startsWith('/admin')) {
    if (!auth.isAuthenticated) {
      return next({ path: '/login', query: { redirect: to.fullPath } })
    }
    // Si NO es admin Y TAMPOCO es editor, lo rebotamos
    if (auth.user?.rol !== 'admin' && auth.user?.rol !== 'editor') {
      alert('Acceso denegado: Área exclusiva para administradores y editores.')
      return next('/')
    }
  }

  next() // Si todo está bien, permitimos que la navegación continúe
})

export default router