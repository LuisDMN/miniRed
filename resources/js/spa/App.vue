<script setup>
import { computed } from 'vue'
import { useRoute, RouterView } from 'vue-router'
// Elige el layout según la ruta actual (route.meta.layout)
const route = useRoute()
const layout = computed(() => route.meta.layout ?? 'div')
</script>

<template>
  <component :is="layout">   <!-- dibuja el layout elegido -->
    <RouterView />           <!-- la página entra en el slot -->
  </component>
</template>