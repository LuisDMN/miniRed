import Echo from 'laravel-echo'
import Pusher from 'pusher-js'

// Reverb usa el protocolo Pusher, por eso Echo necesita pusher-js.
window.Pusher = Pusher

const echo = new Echo({
  broadcaster: 'reverb',
  key: import.meta.env.VITE_REVERB_APP_KEY,
  wsHost: import.meta.env.VITE_REVERB_HOST,
  wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
  forceTLS: import.meta.env.VITE_REVERB_SCHEME === 'https',
})

export default echo