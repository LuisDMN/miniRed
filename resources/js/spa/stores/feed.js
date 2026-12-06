import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../lib/api'

export const useFeedStore = defineStore('feed', () => {
  const posts = ref([])      // state: lista de posts
  const loading = ref(false) // state: ¿estamos cargando?

  // action: trae los posts desde la API.
  async function load() {
    loading.value = true
    try {
      const { data } = await api.get('/api/feed')
      posts.value = data.data   // guardamos en el state
    } finally {
      loading.value = false
    }
  }

  // action (completada): crea un post en el servidor y lo devuelve.
  async function create(body) {
    const { data } = await api.post('/api/posts', { body })
    return data.data
  }

  // Agrega un post AL INICIO del feed, sin repetirlo.
  function prepend(post) {
    if (!posts.value.some((p) => p.id === post.id)) {
      posts.value.unshift(post)
    }
  }

  // Exponemos state y actions al resto de la app.
  return { posts, loading, load, create, prepend }
})