<script setup>
import { RouterLink } from 'vue-router'
import UserAvatar from './UserAvatar.vue'
import { useAuthStore } from '../stores/auth'
import RealtimeIndicator from './RealtimeIndicator.vue'

// Barra superior de MiniRed. Vive en DefaultLayout, así que aparece en todas las páginas.
// En la Guía 07 el usuario vendrá del store "auth" (auth.user).


// "Quién soy" viene del store auth (Guía 07), ya no de window directamente.
const auth = useAuthStore()
const csrfToken = window.MiniRed.csrfToken
</script>

<template>
  <header class="sticky top-0 z-10 border-b border-gray-100 bg-white/90 backdrop-blur">
    <nav class="mx-auto flex max-w-2xl items-center justify-between px-4 py-3">
      <!-- NavBar.vue — navegar sin recargar -->
      <RouterLink to="/" class="text-lg font-black">
        Mini<span class="text-rose-500">Red</span>
      </RouterLink>

      <div class="flex items-center gap-4">
                <RealtimeIndicator />

       
        <!-- el destino puede construirse con datos -->
        <RouterLink :to="`/users/${auth.user.id}`">
          <UserAvatar :name="auth.user.name" :src="auth.user.avatar_url" :size="32" />
        </RouterLink>

        <!-- Logout: el POST /logout de la Guía 05 del backend (con @csrf → _token) -->
        <form method="POST" action="/logout">
          <input type="hidden" name="_token" :value="csrfToken" />
          <button type="submit" class="text-sm text-gray-500 hover:text-rose-500">Salir</button>
        </form>
      </div>
    </nav>
  </header>
</template>