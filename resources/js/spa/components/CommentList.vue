<script setup>
// Traemos el componente hijo desde su archivo .vue
import CommentItem from './CommentItem.vue'

defineProps({
  comments: { type: Array, default: () => [] },
})
</script>

<template>
  <div>
    <!-- Este párrafo aparece solo si no hay comentarios -->
    <p v-if="comments.length === 0" class="text-sm text-gray-500">
      Sé el primero en comentar.
    </p>

    <CommentItem
      v-for="comment in comments"
      :key="comment.id"
      :comment="comment"
    />
  </div>
</template>