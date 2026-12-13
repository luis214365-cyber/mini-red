<script setup>
import { RouterLink } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import UserAvatar from './UserAvatar.vue'
import RealtimeIndicator from './RealtimeIndicator.vue'

const auth = useAuthStore()
const token = window.MiniRed?.csrfToken
</script>

<template>
  <nav class="sticky top-0 flex items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-3">
    <RouterLink to="/" class="text-2xl font-bold">Mini<span class="text-rose-600">Red</span></RouterLink>
    <div v-if="auth.isLoggedIn" class="flex items-center gap-3 text-sm">
      <RealtimeIndicator />
      <a href="/profile/edit" class="hover:underline">Editar perfil</a>
      <form method="POST" action="/logout">
        <input type="hidden" name="_token" :value="token" />
        <button type="submit" class="hover:underline">Cerrar sesión</button>
      </form>
      <RouterLink :to="`/users/${auth.user.id}`" aria-label="Mi perfil">
        <UserAvatar :name="auth.user.name" :src="auth.user.avatar_url" :size="36" />
      </RouterLink>
    </div>
  </nav>
</template>
