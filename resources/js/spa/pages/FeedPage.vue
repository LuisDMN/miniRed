<script setup>
import { ref, onMounted } from 'vue'
import NewPostForm from '../components/NewPostForm.vue'
import PostCard from '../components/PostCard.vue'

// PÁGINA: la pieza más grande. Junta NewPostForm y varias PostCard (Guía 04).
// En la Guía 07 los datos vendrán del store "feed" en lugar de fetch.

const posts = ref([])
const loading = ref(false)

const headers = {
  Accept: 'application/json',
  'Content-Type': 'application/json',
  'X-CSRF-TOKEN': window.MiniRed.csrfToken,
}

onMounted(async () => {
  loading.value = true
  try {
    const respuesta = await fetch('/api/feed', { headers })
    posts.value = (await respuesta.json()).data
  } finally {
    loading.value = false
  }
})

async function handleCreate(body) {
  const respuesta = await fetch('/api/posts', {
    method: 'POST',
    headers,
    body: JSON.stringify({ body }),
  })
  if (!respuesta.ok) throw new Error('No se pudo publicar')
  posts.value.unshift((await respuesta.json()).data)
}

async function handleLike(post) {
  const respuesta = await fetch(`/api/posts/${post.id}/like`, { method: 'POST', headers })
  const datos = await respuesta.json()
  post.liked_by_me = datos.liked_by_me
  post.likes_count = datos.likes_count
}
</script>

<template>
  <div class="space-y-4">
    <NewPostForm @submit="handleCreate" />

    <p v-if="loading" class="text-center text-sm text-gray-500">Cargando publicaciones…</p>

    <PostCard
      v-for="post in posts"
      :key="post.id"
      :post="post"
      @like="handleLike"
    />
  </div>
</template>