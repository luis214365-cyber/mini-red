<script setup>
import { ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '../lib/api'
import { useFeedStore } from '../stores/feed'
import UserAvatar from '../components/UserAvatar.vue'
import PostCard from '../components/PostCard.vue'

const route = useRoute()
const feed = useFeedStore()
const profile = ref(null)
const error = ref('')

async function load(id) {
  profile.value = null
  error.value = ''
  try {
    const { data } = await api.get(`/api/users/${id}`)
    profile.value = data
  } catch {
    error.value = 'No se encontró ese usuario.'
  }
}

watch(() => route.params.id, (id) => id && load(id), { immediate: true })
</script>

<template>
  <p v-if="error" class="p-4 text-rose-700">{{ error }}</p>
  <template v-else-if="profile">
    <header class="border-b-4 border-rose-600 px-4 py-5">
      <UserAvatar :name="profile.data.name" :src="profile.data.avatar_url" :size="80" />
      <h1 class="mt-3 text-2xl font-bold">{{ profile.data.name }}</h1>
      <p v-if="profile.data.bio">{{ profile.data.bio }}</p>
      <p class="mt-2 text-sm text-slate-500">
        Publicaciones: {{ profile.stats.posts }}, seguidores: {{ profile.stats.followers }},
        siguiendo: {{ profile.stats.following }}
      </p>
    </header>
    <PostCard v-for="post in profile.posts" :key="post.id" :post="post" @like="feed.like" />
  </template>
  <p v-else class="p-4 text-slate-500">Cargando…</p>
</template>
