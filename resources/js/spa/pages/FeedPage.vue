<script setup>
import { ref, onMounted } from 'vue'
import api from '../lib/api'
import NewPostForm from '../components/NewPostForm.vue'
import PostCard from '../components/PostCard.vue'

const posts = ref([])
const loading = ref(true)
const error = ref('')

onMounted(async () => {
  try {
    const { data } = await api.get('/api/feed')
    posts.value = data.data
  } catch {
    error.value = 'No se pudo cargar el muro. Recarga la página.'
  } finally {
    loading.value = false
  }
})

async function create(formData) {
  const { data } = await api.post('/api/posts', formData)
  posts.value.unshift(data.data)
}

async function like(post) {
  const { data } = await api.post(`/api/posts/${post.id}/like`)
  Object.assign(post, data.data)
}
</script>

<template>
  <NewPostForm :create="create" />
  <p v-if="loading" class="p-4 text-slate-500">Cargando publicaciones…</p>
  <p v-else-if="error" class="p-4 text-rose-700">{{ error }}</p>
  <p v-else-if="posts.length === 0" class="p-4 text-slate-500">Aún no hay publicaciones. Escribe la primera.</p>
  <PostCard v-for="post in posts" :key="post.id" :post="post" @like="like" />
</template>
