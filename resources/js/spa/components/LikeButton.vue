<script setup>
defineProps({
  liked: { type: Boolean, default: false },
  count: { type: Number, default: 0 },
})

// Declara los eventos que este componente puede emitir.
const emit = defineEmits(['toggle'])
</script>

<template>
  <button
    type="button"
    class="inline-flex items-center gap-1 rounded-full px-3 py-1 transition"
    :class="liked ? 'bg-rose-50 text-rose-600' : 'text-gray-600 hover:bg-gray-100'"
    @click="emit('toggle')"
  >
    <span>{{ liked ? '♥' : '♡' }}</span>
    <span>{{ count }}</span>
  </button>
</template>