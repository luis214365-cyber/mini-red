<script setup>
import { computed } from 'vue'
import UserAvatar from './UserAvatar.vue'
import LikeButton from './LikeButton.vue'

const props = defineProps({
  post: { type: Object, required: true },
})
const emit = defineEmits(['like'])

const fecha = computed(() =>
  new Date(props.post.created_at).toLocaleString('es-MX', { dateStyle: 'medium', timeStyle: 'short' }))
</script>

<template>
  <article class="border-b border-slate-200 bg-white px-4 py-4">
    <header class="flex items-center gap-3">
      <UserAvatar :name="post.author?.name" :src="post.author?.avatar_url" :size="42" />
      <div>
        <p class="font-semibold">{{ post.author?.name }}</p>
        <p class="text-sm text-slate-500">{{ fecha }}</p>
      </div>
    </header>

    <p class="mt-3 whitespace-pre-line break-words">{{ post.body }}</p>
    <img v-if="post.image_url" :src="post.image_url" alt="Imagen de la publicación"
         class="mt-3 max-h-96 w-full rounded-xl object-cover" />

    <footer class="mt-2 flex items-center gap-4">
      <LikeButton :liked="post.liked_by_me" :count="post.likes_count" @toggle="emit('like', post)" />
      <span class="text-sm text-slate-500">{{ post.comments_count }} comentarios</span>
    </footer>
  </article>
</template>
