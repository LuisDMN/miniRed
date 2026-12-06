<script setup>
import { onMounted, onUnmounted } from 'vue'
import echo from '../lib/echo'
import { storeToRefs } from 'pinia'
import { useFeedStore } from '../stores/feed'
import api from '../lib/api'
import NewPostForm from '../components/NewPostForm.vue'
import PostCard from '../components/PostCard.vue'

const feed = useFeedStore()
// Desestructuramos SIN perder reactividad.
const { posts, loading } = storeToRefs(feed)


// Al entrar: cargar el feed y suscribirse al canal "feed".
onMounted(() => {
  feed.load()
  echo.channel('feed')
    // El punto indica que usamos un broadcastAs() personalizado.
    .listen('.PostCreated', (e) => {
      feed.prepend(e.post) // llega un post de OTRO usuario y aparece solo
    })
})

// Al salir de la página: abandonar el canal.
onUnmounted(() => echo.leave('feed'))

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