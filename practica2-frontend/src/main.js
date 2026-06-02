import { createApp } from 'vue'
import { createPinia } from 'pinia'

import App from './App.vue'
import router from './router'
// 1. Importa tu nueva directiva
import { vCan } from './directives/can' 

const app = createApp(App)

// 2. Regístrala ANTES de montar la aplicación
app.directive('can', vCan)

app.use(createPinia())
app.use(router)

app.mount('#app')