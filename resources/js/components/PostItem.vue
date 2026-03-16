<template>
  <div class="bg-white border border-gray-200 rounded-lg mb-6 overflow-hidden shadow-sm">
    <div class="flex items-center p-4 border-b border-gray-200">
      <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-yellow-400 to-purple-600 p-0.5">
        <div
          class="w-full h-full bg-white rounded-full flex items-center justify-center font-bold text-xs text-gray-700"
        >
          {{ post.user.name.charAt(0) }}
        </div>
      </div>
      <span class="ml-3 font-semibold text-sm">{{ post.user.name }}</span>
      <button
        v-if="post.user_id === user?.id"
        @click="$emit('delete', post.id)"
        class="ml-auto text-red-500 text-xs font-semibold hover:text-red-700"
      >
        Delete
      </button>
    </div>

    <div v-if="post.image" class="w-full bg-gray-100 flex justify-center">
      <img
        :src="getImageUrl(post.image)"
        @dblclick="
          post.likes.some((val: Like) => val.user_id === user?.id)
            ? null
            : $emit('toggle-like', post.id)
        "
        class="w-full h-auto max-h-[600px] object-cover"
      />
    </div>

    <div class="p-4">
      <div class="flex items-center space-x-4 mb-2">
        <button @click="$emit('toggle-like', post.id)" class="focus:outline-none">
          <svg
            :class="isLiked ? 'text-red-500 fill-current' : 'text-gray-900'"
            class="w-6 h-6 hover:text-gray-500 transition-colors"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
            ></path>
          </svg>
        </button>
        <button class="focus:outline-none text-gray-900 hover:text-gray-500 transition-colors">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"
            ></path>
          </svg>
        </button>
      </div>
      <p class="font-semibold text-sm mb-1">{{ post.likes.length }} likes</p>

      <p v-if="post.content" class="text-sm">
        <span class="font-semibold mr-1">{{ post.user.name }}</span>
        {{ post.content }}
      </p>

      <div class="mt-3">
        <div
          v-for="comment in post.comments"
          :key="comment.id"
          class="text-sm mb-1 flex justify-between group"
        >
          <p>
            <span class="font-semibold mr-1">{{ comment.user.name }}</span>
            <span class="text-gray-700">{{ comment.content }}</span>
          </p>
          <button
            v-if="comment.user_id === user?.id"
            @click="$emit('delete-comment', { postId: post.id, commentId: comment.id })"
            class="text-xs text-red-500 hidden group-hover:block ml-2"
          >
            Delete
          </button>
        </div>
      </div>

      <form
        v-if="user"
        @submit.prevent="submitComment"
        class="mt-4 flex border-t border-gray-200 pt-3"
      >
        <input
          type="text"
          v-model="newComment"
          placeholder="Add a comment..."
          class="grow text-sm outline-none placeholder-gray-400"
        />
        <button
          type="submit"
          class="text-blue-500 font-semibold text-sm ml-2 outline-none hover:text-blue-700 disabled:opacity-50"
          :disabled="!newComment.trim()"
        >
          Post
        </button>
      </form>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import useAuth from '../composables/useAuth';
import { Post, Like } from '../types';

const props = defineProps<{
  post: Post;
}>();
const emit = defineEmits<{
  (e: 'toggle-like', id: number): void;
  (e: 'add-comment', payload: { postId: number; content: string }): void;
  (e: 'delete', id: number): void;
  (e: 'delete-comment', payload: { postId: number; commentId: number }): void;
}>();

const { user } = useAuth();
const newComment = ref('');

const getImageUrl = (imagePath: string) => {
  if (!imagePath) return ''; // You can put a default placeholder path here
  return imagePath.startsWith('http') ? imagePath : `/storage/${imagePath}`;
};

const isLiked = computed(() => {
  if (!user.value || !props.post.likes) return false;
  return props.post.likes.some((like: Like) => like.user_id === user.value?.id);
});

const submitComment = () => {
  if (!newComment.value.trim()) return;
  emit('add-comment', { postId: props.post.id, content: newComment.value });
  newComment.value = '';
};
</script>
