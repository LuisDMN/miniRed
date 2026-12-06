<script setup>
import { ref, onMounted } from 'vue'
import PostCard from './components/PostCard.vue'

// --- Prueba TEMPORAL de la Guía 02 (se reemplaza en la Guía 05) ---
// Este componente hace de "página": es quien llama al servidor.

const posts = ref([])

// Al montarse, pedimos el feed a la API (Fase A). onMounted se ve en la Guía 03.
onMounted(async () => {
  const respuesta = await fetch('/api/feed', {
    headers: { Accept: 'application/json' },
  })
  const json = await respuesta.json()
  posts.value = json.data.slice(0, 5) // solo 5 para la prueba
})

// PostCard emitió 'like' con el post: aquí sí llamamos al servidor.
async function handleLike(post) {
  const respuesta = await fetch(`/api/posts/${post.id}/like`, {
    method: 'POST',
    headers: {
      Accept: 'application/json',
      'X-CSRF-TOKEN': window.MiniRed.csrfToken, // token de la Guía 00
    },
  })
  const datos = await respuesta.json()

  // El PADRE actualiza el dato; PostCard y LikeButton se repintan solos.
  post.liked_by_me = datos.liked_by_me
  post.likes_count = datos.likes_count
}
</script>

<template>
  <div class="mx-auto max-w-2xl space-y-4 p-6">
    <h1 class="text-2xl font-black">Mini<span class="text-rose-500">Red</span></h1>

    <PostCard
      v-for="post in posts"
      :key="post.id"
      :post="post"
      @like="handleLike"
    />
  </div>
</template>