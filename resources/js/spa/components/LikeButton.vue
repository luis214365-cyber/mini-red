<script setup>
defineProps({
  liked: { type: Boolean, default: false },
  count: { type: Number, default: 0 },
})
const emit = defineEmits(['toggle'])
</script>

<template>
  <button type="button" :aria-pressed="liked" aria-label="Me gusta"
          class="flex items-center gap-1 rounded-full px-3 py-1 hover:bg-rose-50"
          :class="liked ? 'text-rose-600' : 'text-slate-500'" @click="emit('toggle')">
    <span class="text-xl">{{ liked ? '♥' : '♡' }}</span>
    <span>{{ count }}</span>
  </button>
</template>
