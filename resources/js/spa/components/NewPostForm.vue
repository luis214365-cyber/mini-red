<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  create: { type: Function, required: true },
})

const body = ref('')
const image = ref(null)
const fileInput = ref(null)
const sending = ref(false)
const error = ref('')

const remaining = computed(() => 500 - body.value.length)
const canSend = computed(() => body.value.trim().length > 0 && !sending.value)

async function send() {
  if (!canSend.value) return
  sending.value = true
  error.value = ''
  const data = new FormData()
  data.append('body', body.value)
  if (image.value) data.append('image', image.value)
  try {
    await props.create(data)
    body.value = ''
    image.value = null
    fileInput.value.value = ''
  } catch (e) {
    error.value = e.response?.data?.message ?? 'No se pudo publicar. Inténtalo otra vez.'
  } finally {
    sending.value = false
  }
}
</script>

<template>
  <section class="border-b-4 border-rose-600 bg-white px-4 py-4">
    <textarea v-model="body" maxlength="500" rows="3" aria-label="Nueva publicación"
              placeholder="¿Qué estás pensando?" class="w-full resize-none text-lg outline-none" />
    <p v-if="error" class="text-sm text-rose-700">{{ error }}</p>
    <div class="flex flex-wrap items-center justify-between gap-3">
      <input ref="fileInput" type="file" accept="image/png,image/jpeg" class="text-sm"
             @change="image = $event.target.files[0] ?? null" />
      <div class="flex items-center gap-3">
        <span class="text-sm text-slate-500">{{ remaining }}</span>
        <button type="button" :disabled="!canSend" @click="send"
                class="rounded-full bg-rose-600 px-5 py-2 font-semibold text-white disabled:opacity-40">
          {{ sending ? 'Publicando…' : 'Publicar' }}
        </button>
      </div>
    </div>
  </section>
</template>
