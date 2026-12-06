import { defineStore } from 'pinia'

// defineStore('auth', ...) crea un store con el id 'auth'.
export const useAuthStore = defineStore('auth', {
  // state: una función que devuelve los datos iniciales.
  state: () => ({
    user: window.MiniRed?.user?.data ?? null,
  }),

  getters: {
    // ¿Hay alguien con sesión iniciada?
    isLoggedIn: (state) => state.user !== null,
    // Iniciales para el avatar: "Ada Lovelace" -> "AL"
    initials: (state) =>
      (state.user?.name ?? '?')
        .split(' ')
        .map((p) => p[0])
        .slice(0, 2)
        .join('')
        .toUpperCase(),
  },
})