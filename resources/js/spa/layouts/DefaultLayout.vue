<script setup>
import NavBar from '../components/NavBar.vue'
</script>

<template>
  <div class="mx-auto min-h-screen max-w-2xl border-x border-slate-200 bg-white">
    <NavBar />
    <main>
      <slot />
    </main>
  </div>
</template>
