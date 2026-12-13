<script setup>
import UserAvatar from './UserAvatar.vue'

defineProps({
  comment: { type: Object, required: true },
})
</script>

<template>
  <div class="flex gap-3 px-4 py-3">
    <UserAvatar :name="comment.author.name" :src="comment.author.avatar_url" :size="32" />
    <div>
      <p class="font-semibold">{{ comment.author.name }}</p>
      <p class="break-words">{{ comment.body }}</p>
    </div>
  </div>
</template>
