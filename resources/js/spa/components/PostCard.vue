<script setup>
import UserAvatar from './UserAvatar.vue'
import LikeButton from './LikeButton.vue'

// COMPONENTE COMPUESTO: arma su interfaz usando otros
// componentes más chicos. Recibe un "post" completo por props.
defineProps({
  post: { type: Object, required: true },
})
const emit = defineEmits(['like'])
</script>

<template>
  <article class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-100">
    <header class="flex items-center gap-3">
      <UserAvatar
        :name="post.author?.name"
        :src="post.author?.avatar_url"
        :size="42"
      />
      <div>
          <RouterLink :to="`/users/${post.author?.id}`" class="font-semibold hover:text-rose-500">
          {{ post.author?.name }}
        </RouterLink>
        <p class="text-xs text-gray-500">{{ post.created_human }}</p>
      </div>
    </header>

    <p class="mt-3 whitespace-pre-line text-gray-800">{{ post.body }}</p>

    <img
      v-if="post.image_url"
      :src="post.image_url"
      alt="Imagen de la publicación"
      class="mt-3 max-h-96 rounded-xl object-cover"
    />

    <footer class="mt-3 flex items-center gap-4 text-sm text-gray-600">
      <LikeButton
        :liked="post.liked_by_me"
        :count="post.likes_count"
        @toggle="emit('like', post)"
      />
          <RouterLink :to="`/posts/${post.id}`" class="hover:text-rose-500">
        💬 {{ post.comments_count }}
      </RouterLink>
    </footer>
  </article>
</template>