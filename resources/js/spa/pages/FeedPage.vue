<script setup>
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import { useFeedStore } from '../stores/feed'
import api from '../lib/api'
import NewPostForm from '../components/NewPostForm.vue'
import PostCard from '../components/PostCard.vue'

const feed = useFeedStore()
// Desestructuramos SIN perder reactividad.
const { posts, loading } = storeToRefs(feed)

// Al entrar a la página: cargamos el feed desde la API.
onMounted(() => {
  feed.load()
  // Guía 08: aquí nos suscribiremos al canal "feed" de Reverb
})

// Al publicar: creamos y mostramos el post de inmediato.
async function handleCreate(body) {
  const post = await feed.create(body)
  feed.prepend(post)
}

// Like: igual que en la Guía 02, ahora con lib/api
async function handleLike(post) {
  const { data } = await api.post(`/api/posts/${post.id}/like`)
  post.liked_by_me = data.liked_by_me
  post.likes_count = data.likes_count
}
</script>

<template>
  <div class="space-y-4">
    <NewPostForm @submit="handleCreate" />

    <p v-if="loading && posts.length === 0" class="text-center text-sm text-gray-500">
      Cargando publicaciones…
    </p>

    <PostCard
      v-for="post in posts"
      :key="post.id"
      :post="post"
      @like="handleLike"
    />
  </div>
</template>