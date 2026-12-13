<script setup>
import { onMounted, onUnmounted } from 'vue'
import { storeToRefs } from 'pinia'
import { useFeedStore } from '../stores/feed'
import echo from '../lib/echo'
import NewPostForm from '../components/NewPostForm.vue'
import PostCard from '../components/PostCard.vue'

const feed = useFeedStore()
const { posts, loading } = storeToRefs(feed)

onMounted(() => {
  feed.load()
  // El punto inicial es por broadcastAs().
  echo.channel('feed').listen('.PostCreated', (e) => feed.prepend(e.post))
})

// Al salir de la página se abandona el canal.
onUnmounted(() => echo.leave('feed'))

async function create(formData) {
  feed.prepend(await feed.create(formData))
}
</script>

<template>
  <NewPostForm :create="create" />
  <p v-if="loading && posts.length === 0" class="p-4 text-slate-500">Cargando publicaciones…</p>
  <PostCard v-for="post in posts" :key="post.id" :post="post" @like="feed.like" />
</template>
