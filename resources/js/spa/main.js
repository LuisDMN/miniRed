import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'

createApp(App)
  .use(createPinia()) // habilita los stores en toda la app
  .use(router)
  .mount('#app')