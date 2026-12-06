<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '../lib/api'
import PostCard from '../components/PostCard.vue'
import CommentList from '../components/CommentList.vue'

// PostPage.vue — leer el :id de la URL
const route = useRoute()

const post = ref(null)
const loading = ref(false)
const noExiste = ref(false)
const newComment = ref('')
const sending = ref(false)

// Pide a Laravel el post y sus comentarios (Fase A: GET /api/posts/{id})
async function load(id) {
  loading.value = true
  noExiste.value = false
  try {
    const { data } = await api.get(`/api/posts/${id}`)
    post.value = data.data
  } catch {
    post.value = null
    noExiste.value = true // 404 de Laravel: el post no existe
  } finally {
    loading.value = false
  }
}

// route.params.id contiene el número del post (/app/posts/5 → id = "5")
onMounted(() => load(route.params.id))

// Guía 03: si el id cambia sin salir de la página, recargamos
watch(() => route.params.id, (nuevoId) => {
  if (route.name === 'post' && nuevoId) load(nuevoId)
})

async function handleLike(p) {
  const { data } = await api.post(`/api/posts/${p.id}/like`)
  p.liked_by_me = data.liked_by_me
  p.likes_count = data.likes_count
}

// v-model con newComment (Guía 03) + POST /api/posts/{id}/comments (Fase A)
async function comentar() {
  const texto = newComment.value.trim()
  if (!texto || sending.value) return
  sending.value = true
  try {
    const { data } = await api.post(`/api/posts/${post.value.id}/comments`, { body: texto })
    post.value.comments.unshift(data.data)
    post.value.comments_count++
    newComment.value = '' // el input se vacía solo
  } finally {
    sending.value = false
  }
}
</script>

<template>
  <p v-if="loading && !post" class="text-center text-sm text-gray-500">Cargando publicación…</p>

  <p v-else-if="noExiste" class="text-center text-gray-600">Esta publicación no existe.</p>

  <div v-else-if="post" class="space-y-4">
    <PostCard :post="post" @like="handleLike" />

    <section class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-100">
      <h2 class="mb-3 font-semibold">Comentarios</h2>

      <form class="mb-3 flex gap-2" @submit.prevent="comentar">
        <input
          v-model="newComment"
          maxlength="300"
          placeholder="Escribe un comentario..."
          class="flex-1 rounded-full border border-gray-200 px-4 py-2 focus:border-rose-400 focus:outline-none"
        />
        <button
          type="submit"
          :disabled="!newComment.trim() || sending"
          class="rounded-full bg-rose-500 px-4 font-semibold text-white disabled:opacity-40"
        >
          Comentar
        </button>
      </form>

      <CommentList :comments="post.comments" />
    </section>
  </div>
</template>