<script setup>
// Componente raíz. Temporal: en la Guía 05 tendrá el layout dinámico
// y en la Guía 06 el <RouterView /> en lugar de FeedPage fija.
import FeedPage from './pages/FeedPage.vue'
</script>

<template>
  <div class="mx-auto max-w-2xl px-4 py-6">
    <FeedPage />
  </div>
</template>