<script setup>
import { ref } from 'vue'

const nombre = window.MiniRed?.user?.data?.name ?? 'invitado'
const clics = ref(0)
</script>

<template>
  <main class="mx-auto max-w-2xl px-4 py-6">
    <h1 class="text-2xl font-bold">Hola, {{ nombre }}</h1>
    <button type="button" class="mt-4 rounded bg-rose-600 px-4 py-2 text-white" @click="clics++">
      Llevas {{ clics }} clics
    </button>
  </main>
</template>
