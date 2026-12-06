<script setup>
import NavBar from '../components/NavBar.vue'
// LAYOUT: plantilla que se repite (barra superior + contenedor centrado).
// Las páginas se pintan dentro del <slot />.
// Así no repetimos la barra de navegación en cada página.
</script>

<template>
  <div class="min-h-full">
    <NavBar />                               <!-- barra fija arriba -->
    <main class="mx-auto max-w-2xl px-4 py-6">
      <slot />                               <!-- aquí entra la página -->
    </main>
  </div>
</template>