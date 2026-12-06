<script setup>
import UserAvatar from './UserAvatar.vue'

// Un comentario: recibe el objeto completo por props.
defineProps({
  comment: { type: Object, required: true },
})
</script>

<template>
  <div class="flex gap-3 py-2">
    <UserAvatar
      :name="comment.author?.name"
      :src="comment.author?.avatar_url"
      :size="32"
    />
    <div>
      <p class="text-sm">
        <strong>{{ comment.author?.name }}</strong>
        <span class="ml-1 text-xs text-gray-500">{{ comment.created_human }}</span>
      </p>
      <p class="text-sm text-gray-800">{{ comment.body }}</p>
    </div>
  </div>
</template>