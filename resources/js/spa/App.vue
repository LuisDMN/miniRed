<script setup>
import { ref } from 'vue'
import UserAvatar from './components/UserAvatar.vue'
import CommentList from './components/CommentList.vue'

// --- Prueba TEMPORAL de la Guía 01 (se reemplaza en la Guía 05) ---

// Interpolación
const nombre = 'Ada'

// Reactividad con ref(): el contador de la guía
const contador = ref(0)
function sumar() {
  contador.value++
}

// El usuario real, inyectado por Laravel en window.MiniRed (Guía 00)
const yo = window.MiniRed.user

// Comentarios de ejemplo (en la Guía 06 vendrán de la API)
const comentarios = ref([
  { id: 1, body: '¡Qué buen post!', created_human: 'hace 2 minutos',
    author: { name: yo.name, avatar_url: yo.avatar_url } },
  { id: 2, body: 'Totalmente de acuerdo.', created_human: 'hace 1 minuto',
    author: { name: 'Fatima Torp', avatar_url: 'https://via.placeholder.com/80?text=F' } },
])
</script>

<template>
  <div class="mx-auto max-w-2xl space-y-6 p-6">
    <!-- Interpolación -->
    <p>Hola, {{ nombre }}</p>

    <!-- El contador: en el template NO se escribe .value -->
    <div>
      <p>Llevas {{ contador }} clics</p>
      <button class="rounded bg-rose-500 px-3 py-1 text-white" @click="sumar">Sumar</button>
    </div>

    <!-- UserAvatar con 3 tamaños -->
    <div class="flex items-center gap-3">
      <UserAvatar :name="yo.name" :src="yo.avatar_url" :size="64" />
      <UserAvatar :name="yo.name" :src="yo.avatar_url" />
      <UserAvatar name="Sin Foto" />
    </div>

    <!-- CommentList con comentarios y vacía -->
    <CommentList :comments="comentarios" />
    <CommentList :comments="[]" />
  </div>
</template>