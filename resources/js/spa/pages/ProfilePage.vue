<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '../lib/api'
import UserAvatar from '../components/UserAvatar.vue'
import PostCard from '../components/PostCard.vue'

// Perfil de un usuario: /app/users/:id (Guía 06)
const route = useRoute()

const perfil = ref(null)
const loading = ref(false)
const noExiste = ref(false)

// Fase A: GET /api/users/{id} → { user, posts, followers_count, following_count }
async function load(id) {
  loading.value = true
  noExiste.value = false
  try {
    const { data } = await api.get(`/api/users/${id}`)
    perfil.value = data.data
  } catch {
    perfil.value = null
    noExiste.value = true
  } finally {
    loading.value = false
  }
}

onMounted(() => load(route.params.id))

// Ir de un perfil a otro sin salir de la página: recargar (Guía 03)
watch(() => route.params.id, (nuevoId) => {
  if (route.name === 'profile' && nuevoId) load(nuevoId)
})

async function handleLike(p) {
  const { data } = await api.post(`/api/posts/${p.id}/like`)
  p.liked_by_me = data.liked_by_me
  p.likes_count = data.likes_count
}
</script>

<template>
  <p v-if="loading && !perfil" class="text-center text-sm text-gray-500">Cargando perfil…</p>

  <p v-else-if="noExiste" class="text-center text-gray-600">Este usuario no existe.</p>

  <div v-else-if="perfil" class="space-y-4">
    <section class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
      <UserAvatar :name="perfil.user.name" :src="perfil.user.avatar_url" :size="80" />
      <div>
        <h1 class="text-xl font-black">{{ perfil.user.name }}</h1>
        <p v-if="perfil.user.bio" class="text-gray-600">{{ perfil.user.bio }}</p>
        <p class="mt-1 text-sm text-gray-500">
          {{ perfil.posts.length }} publicaciones ·
          {{ perfil.followers_count }} seguidores ·
          {{ perfil.following_count }} siguiendo
        </p>
      </div>
    </section>

    <p v-if="perfil.posts.length === 0" class="text-center text-gray-500">
      {{ perfil.user.name }} todavía no ha publicado nada.
    </p>

    <PostCard
      v-for="post in perfil.posts"
      :key="post.id"
      :post="post"
      @like="handleLike"
    />
  </div>
</template>