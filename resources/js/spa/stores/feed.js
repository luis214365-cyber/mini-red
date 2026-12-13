import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../lib/api'

// Setup store: la lista de posts.
export const useFeedStore = defineStore('feed', () => {
  const posts = ref([])
  const loading = ref(false)

  async function load() {
    loading.value = true
    try {
      const { data } = await api.get('/api/feed')
      posts.value = data.data
    } finally {
      loading.value = false
    }
  }

  async function create(formData) {
    const { data } = await api.post('/api/posts', formData)
    return data.data
  }

  // Agrega al inicio sin repetir (también servirá para WebSocket).
  function prepend(post) {
    if (!posts.value.some((p) => p.id === post.id)) posts.value.unshift(post)
  }

  async function like(post) {
    const { data } = await api.post(`/api/posts/${post.id}/like`)
    Object.assign(post, data.data)
  }

  return { posts, loading, load, create, prepend, like }
})
