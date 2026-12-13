<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import echo from '../lib/echo'

const state = ref('connecting')
const conn = echo.connector?.pusher?.connection
const update = (s) => { state.value = s.current }

onMounted(() => {
  if (!conn) return
  state.value = conn.state
  conn.bind('state_change', update)
})
onUnmounted(() => conn?.unbind('state_change', update))
</script>

<template>
  <span class="flex items-center gap-1" :class="state === 'connected' ? 'text-emerald-700' : 'text-slate-500'">
    <span class="h-2 w-2 rounded-full" :class="state === 'connected' ? 'bg-emerald-500' : 'bg-slate-400'" />
    {{ state === 'connected' ? 'En vivo' : 'Sin conexión' }}
  </span>
</template>
