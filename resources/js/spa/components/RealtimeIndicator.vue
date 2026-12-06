<script setup>
import { ref, onMounted } from 'vue'
import echo from '../lib/echo'

const state = ref('connecting')

onMounted(() => {
  const conn = echo.connector?.pusher?.connection
  if (!conn) return
  state.value = conn.state
  // Cada cambio de estado actualiza el ref -> el "semáforo" se repinta solo.
  conn.bind('state_change', (s) => { state.value = s.current })
})
</script>

<template>
  <span
    class="inline-flex items-center gap-1.5 text-xs font-medium"
    :class="state === 'connected' ? 'text-emerald-600' : 'text-gray-400'"
  >
    <span
      class="h-2 w-2 rounded-full"
      :class="state === 'connected' ? 'bg-emerald-500' : 'animate-pulse bg-amber-400'"
    ></span>
    {{ state === 'connected' ? 'En vivo' : 'Conectando…' }}
  </span>
</template>