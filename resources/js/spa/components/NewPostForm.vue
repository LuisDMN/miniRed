<script setup>
// Importamos solo las herramientas que vamos a usar.
import { ref, computed } from 'vue'

// El padre escribe @submit="handleCreate". Al declararlo como prop "onSubmit",
// Vue nos entrega esa función y podemos ESPERAR (await) a que termine.
const props = defineProps({
  onSubmit: { type: Function, required: true },
})

// ref('') crea una variable reactiva con valor inicial "" (cadena vacía).
const body = ref('')
const sending = ref(false)

// remaining depende de body: cambia body -> remaining se recalcula solo.
const remaining = computed(() => 500 - body.value.length)

// canSend depende de body Y de sending.
const canSend = computed(() => body.value.trim().length > 0 && !sending.value)

async function enviar() {
  if (!canSend.value) return
  sending.value = true             // botón: "Publicando…"
  try {
    await props.onSubmit(body.value.trim())
    body.value = ''                // al enviar, limpiamos: el textarea se vacía solo
  } finally {
    sending.value = false          // pase lo que pase, el botón vuelve a "Publicar"
  }
}
</script>

<template>
  <form class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-100" @submit.prevent="enviar">
    <!-- v-model conecta el <textarea> con la variable body en AMBOS sentidos -->
    <textarea
      v-model="body"
      maxlength="500"
      rows="3"
      placeholder="¿Qué estás pensando?"
      class="w-full resize-none rounded-xl border border-gray-200 p-3 focus:border-rose-400 focus:outline-none"
    ></textarea>

    <div class="mt-2 flex items-center justify-between">
      <!-- remaining se recalcula al escribir; aquí NO se usa .value -->
      <span class="text-xs text-gray-500">{{ remaining }} caracteres</span>

      <button
        type="submit"
        :disabled="!canSend"
        class="rounded-full bg-rose-500 px-4 py-1.5 font-semibold text-white disabled:cursor-not-allowed disabled:opacity-40"
      >
        {{ sending ? 'Publicando…' : 'Publicar' }}
      </button>
    </div>
  </form>
</template>