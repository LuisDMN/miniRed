import axios from 'axios'

// Cliente HTTP de MiniRed (carpeta lib/: "utilidades y conexiones externas", Guía 04).
// Misma sesión por cookie del login: no hacen falta tokens aparte (Guía 06).
const api = axios.create({
  headers: {
    Accept: 'application/json',               // que Laravel responda JSON (errores 422, 401...)
    'X-Requested-With': 'XMLHttpRequest',
    'X-CSRF-TOKEN': window.MiniRed.csrfToken, // token inyectado en spa.blade.php (Guía 00)
  },
})

export default api