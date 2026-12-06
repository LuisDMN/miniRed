// Punto de entrada de la SPA de MiniRed (Guía 00).
import { createApp } from 'vue'
import App from './App.vue'
import router from './router'

createApp(App)
  .use(router) // habilita RouterLink, RouterView, useRoute...
  // Guía 07: aquí irá .use(createPinia())
  .mount('#app')