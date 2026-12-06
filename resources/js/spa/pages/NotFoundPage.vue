<script setup>
// navegar desde el código (no por un clic en RouterLink)
import { useRouter } from 'vue-router'

const router = useRouter()
</script>

<template>
  <div class="py-16 text-center">
    <p class="text-6xl font-black text-rose-500">404</p>
    <p class="mt-2 text-gray-600">Esta página no existe en MiniRed.</p>
    <button
      class="mt-6 rounded-full bg-rose-500 px-5 py-2 font-semibold text-white"
      @click="router.push('/')"
    >
      Volver al feed
    </button>
  </div>
</template>