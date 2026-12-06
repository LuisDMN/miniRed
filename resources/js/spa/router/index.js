// router/index.js — se importan ambas de vue-router
import { createRouter, createWebHistory } from 'vue-router'
import DefaultLayout from '../layouts/DefaultLayout.vue'
import FeedPage from '../pages/FeedPage.vue'

const routes = [
  // meta.layout indica qué plantilla envuelve a esta página
  { path: '/', name: 'feed', component: FeedPage,
    meta: { layout: DefaultLayout } },
  // Guía 06: aquí se agregan /posts/:id, /users/:id y la 404
]

const router = createRouter({
  // createWebHistory('/app') → URLs limpias: /app, /app/posts/1
  history: createWebHistory('/app'),
  routes,
  // al cambiar de página, subir el scroll hasta arriba
  scrollBehavior: () => ({ top: 0 }),
})

export default router