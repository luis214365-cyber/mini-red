<script setup>
import CommentItem from './CommentItem.vue'

defineProps({
  comments: { type: Array, default: () => [] },
})
</script>

<template>
  <p v-if="comments.length === 0" class="px-4 py-3 text-slate-500">Sé el primero en comentar.</p>
  <CommentItem v-for="comment in comments" :key="comment.id" :comment="comment" />
</template>
