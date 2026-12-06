// router/index.js — se importan ambas de vue-router
import { createRouter, createWebHistory } from 'vue-router'
import DefaultLayout from '../layouts/DefaultLayout.vue'
import FeedPage from '../pages/FeedPage.vue'
import PostPage from '../pages/PostPage.vue'
import ProfilePage from '../pages/ProfilePage.vue'
import NotFoundPage from '../pages/NotFoundPage.vue'

// router/index.js — cada ruta asocia un path con un componente
const routes = [
  // La raíz muestra el feed
  { path: '/', name: 'feed', component: FeedPage,
    meta: { layout: DefaultLayout } },
  // :id es dinámico (cambia por cada post)
  { path: '/posts/:id', name: 'post', component: PostPage,
    meta: { layout: DefaultLayout } },
  // perfil de un usuario, también con :id
  { path: '/users/:id', name: 'profile', component: ProfilePage,
    meta: { layout: DefaultLayout } },
  // router/index.js — última ruta: atrapa lo no encontrado
  {
    path: '/:pathMatch(.*)*',
    name: 'notFound',
    component: NotFoundPage,
    meta: { layout: DefaultLayout },
  },
]

const router = createRouter({
  // createWebHistory('/app') → URLs limpias: /app, /app/posts/1
  history: createWebHistory('/app'),
  routes,
  // al cambiar de página, subir el scroll hasta arriba
  scrollBehavior: () => ({ top: 0 }),
})

export default router