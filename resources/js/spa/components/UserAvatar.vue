<script setup>
defineProps({
  name: { type: String, default: '?' },
  src: { type: String, default: null },
  size: { type: Number, default: 40 },
})
</script>

<template>
  <img v-if="src" :src="src" :alt="name" class="shrink-0 rounded-full object-cover"
       :style="{ width: size + 'px', height: size + 'px' }" />
  <span v-else class="grid shrink-0 place-items-center rounded-full bg-slate-800 font-semibold text-white"
        :style="{ width: size + 'px', height: size + 'px' }">
    {{ name.charAt(0).toUpperCase() }}
  </span>
</template>
