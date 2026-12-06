<script setup>
import { ref, computed } from 'vue'

// PIEZA BÁSICA (presentacional): recibe datos por props y los muestra, nada más.
const props = defineProps({
  name: { type: String, default: '?' },
  src: { type: String, default: null },
  size: { type: Number, default: 40 }, // tamaño en píxeles
})

// Completado por nosotros: si no hay foto o la URL falla, mostramos iniciales.
const fallo = ref(false)
const iniciales = computed(() =>
  props.name
    .split(' ')
    .map((p) => p[0])
    .slice(0, 2)
    .join('')
    .toUpperCase(),
)
</script>

<template>
  <!-- Fragmento real de la Guía 01: atributos enlazados con : -->
  <img
    v-if="src && !fallo"
    :src="src"
    :alt="name"
    :width="size"
    :height="size"
    class="shrink-0 rounded-full object-cover"
    :style="{ width: size + 'px', height: size + 'px' }"
    @error="fallo = true"
  />
  <span
    v-else
    class="inline-flex shrink-0 items-center justify-center rounded-full bg-rose-100 font-bold text-rose-600"
    :style="{ width: size + 'px', height: size + 'px', fontSize: size / 2.5 + 'px' }"
  >
    {{ iniciales }}
  </span>
</template>