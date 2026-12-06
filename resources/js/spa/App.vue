<script setup>
import { ref, onMounted } from 'vue'
import NewPostForm from './components/NewPostForm.vue'
import PostCard from './components/PostCard.vue'

// --- Prueba TEMPORAL de las Guías 02 y 03 (se reemplaza en la Guía 05) ---

const posts = ref([])

// Cabeceras comunes para hablar con la API (en la Guía 07 lo hará lib/api.js)
const headers = {
  Accept: 'application/json',
  'Content-Type': 'application/json',
  'X-CSRF-TOKEN': window.MiniRed.csrfToken,
}

onMounted(async () => {
  const respuesta = await fetch('/api/feed', { headers })
  const json = await respuesta.json()
  posts.value = json.data.slice(0, 5)
})

// Guía 03: NewPostForm emite submit con el texto. Mismo nombre que en la Guía 07.
async function handleCreate(body) {
  const respuesta = await fetch('/api/posts', {
    method: 'POST',
    headers,
    body: JSON.stringify({ body }),
  })
  if (!respuesta.ok) throw new Error('No se pudo publicar')

  const json = await respuesta.json()
  posts.value.unshift(json.data) // el post nuevo aparece ARRIBA (en la Guía 07: feed.prepend)
}

// Guía 02: like contra la API
async function handleLike(post) {
  const respuesta = await fetch(`/api/posts/${post.id}/like`, { method: 'POST', headers })
  const datos = await respuesta.json()
  post.liked_by_me = datos.liked_by_me
  post.likes_count = datos.likes_count
}
</script>

<template>
  <div class="mx-auto max-w-2xl space-y-4 p-6">
    <h1 class="text-2xl font-black">Mini<span class="text-rose-500">Red</span></h1>

    <NewPostForm @submit="handleCreate" />

    <PostCard
      v-for="post in posts"
      :key="post.id"
      :post="post"
      @like="handleLike"
    />
  </div>
</template>