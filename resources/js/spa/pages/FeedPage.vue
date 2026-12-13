<script setup>
import { onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import { useFeedStore } from '../stores/feed'
import NewPostForm from '../components/NewPostForm.vue'
import PostCard from '../components/PostCard.vue'

const feed = useFeedStore()
const { posts, loading } = storeToRefs(feed)

onMounted(() => feed.load())

async function create(formData) {
  feed.prepend(await feed.create(formData))
}
</script>

<template>
  <NewPostForm :create="create" />
  <p v-if="loading && posts.length === 0" class="p-4 text-slate-500">Cargando publicaciones…</p>
  <PostCard v-for="post in posts" :key="post.id" :post="post" @like="feed.like" />
</template>
