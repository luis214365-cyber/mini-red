<script setup>
import { ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '../lib/api'
import echo from '../lib/echo'
import { useFeedStore } from '../stores/feed'
import PostCard from '../components/PostCard.vue'
import CommentList from '../components/CommentList.vue'

const route = useRoute()
const feed = useFeedStore()
const post = ref(null)
const comments = ref([])
const newComment = ref('')
const sending = ref(false)
const error = ref('')

async function load(id) {
  post.value = null
  error.value = ''
  try {
    const { data } = await api.get(`/api/posts/${id}`)
    post.value = data.data
    comments.value = data.comments
  } catch {
    error.value = 'No se encontró esa publicación.'
  }
}

// Si cambia el :id de la URL, se vuelve a cargar.
watch(() => route.params.id, (id, _anterior, onCleanup) => {
  if (!id) return
  load(id)
  echo.channel(`posts.${id}`).listen('.CommentCreated', (e) => add(e.comment))
  onCleanup(() => echo.leave(`posts.${id}`))
}, { immediate: true })

// El mismo comentario puede llegar por HTTP y por WebSocket: no se repite.
function add(comment) {
  if (!post.value || comments.value.some((c) => c.id === comment.id)) return
  comments.value.push(comment)
  post.value.comments_count++
}

async function send() {
  if (!newComment.value.trim() || sending.value) return
  sending.value = true
  try {
    const { data } = await api.post(`/api/posts/${post.value.id}/comments`, { body: newComment.value })
    add(data.data)
    newComment.value = ''
  } finally {
    sending.value = false
  }
}
</script>

<template>
  <p v-if="error" class="p-4 text-rose-700">{{ error }}</p>
  <template v-else-if="post">
    <PostCard :post="post" @like="feed.like" />
    <CommentList :comments="comments" />
    <form class="flex gap-3 border-t border-slate-200 px-4 py-3" @submit.prevent="send">
      <input v-model="newComment" maxlength="300" aria-label="Comentario" placeholder="Escribe un comentario"
             class="flex-1 rounded-full border border-slate-300 px-4 py-2" />
      <button type="submit" :disabled="sending || !newComment.trim()"
              class="rounded-full bg-rose-600 px-5 py-2 font-semibold text-white disabled:opacity-40">
        Comentar
      </button>
    </form>
  </template>
  <p v-else class="p-4 text-slate-500">Cargando…</p>
</template>
