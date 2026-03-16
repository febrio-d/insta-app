<template>
  <div>
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
      <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="font-extrabold text-xl font-mono tracking-tight">InstaApp</div>
        <div v-if="user" class="flex items-center space-x-4">
          <span class="text-sm font-medium">{{ user.name }}</span>
          <button
            @click="logout"
            class="text-sm text-gray-500 hover:text-gray-900 border border-gray-500 px-3 py-1 rounded-md"
          >
            Logout
          </button>
        </div>
        <div v-else>
          <router-link to="/login" class="text-sm text-blue-500 font-semibold">Login</router-link>
        </div>
      </div>
    </nav>

    <main class="max-w-xl mx-auto py-8 px-4 sm:px-0">
      <div v-if="user" class="bg-white border border-gray-200 rounded-lg p-4 mb-8 shadow-sm">
        <form @submit.prevent="createPost" class="space-y-4">
          <textarea
            v-model="newPost.content"
            placeholder="What's on your mind?"
            class="w-full border-none p-2 focus:ring-0 outline-0 resize-none text-sm placeholder-gray-400"
            rows="2"
          ></textarea>

          <div v-if="imagePreview" class="relative mb-2">
            <img :src="imagePreview" class="max-h-48 rounded" />
            <button
              @click="clearImage"
              type="button"
              class="absolute top-1 right-1 bg-gray-900 bg-opacity-50 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-opacity-70"
            >
              &times;
            </button>
          </div>

          <div class="flex items-center justify-between border-t border-gray-200 pt-3">
            <div>
              <input
                type="file"
                ref="fileInput"
                @change="onFileChange"
                accept="image/*"
                class="hidden"
              />
              <button
                type="button"
                @click="fileInput?.click()"
                class="text-blue-500 hover:text-blue-700 p-1 rounded-full hover:bg-blue-50 transition-colors"
              >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                  ></path>
                </svg>
              </button>
            </div>
            <button
              type="submit"
              :disabled="loading.post || (!newPost.content.trim() && !fileInput?.value)"
              class="bg-blue-500 text-white px-4 py-1.5 rounded font-semibold text-sm hover:bg-blue-600 disabled:hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 transition-colors"
            >
              {{ loading.post ? 'Posting...' : 'Post' }}
            </button>
          </div>
        </form>
      </div>

      <div v-if="loading.fetch" class="text-center py-10">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-gray-900 mx-auto"></div>
      </div>
      <div v-else-if="posts.length === 0" class="text-center py-10 text-gray-500">
        No posts yet. Be the first to share something!
      </div>
      <div v-else>
        <PostItem
          v-for="post in posts"
          :key="post.id"
          :post="post"
          @toggle-like="toggleLike"
          @add-comment="addComment"
          @delete="deletePost"
          @delete-comment="deleteComment"
        />
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import useAuth from '../composables/useAuth';
import api from '../axios';
import PostItem from '../components/PostItem.vue';
import { Post, Like, Comment } from '../types';

const { user, fetchUser, logout: authLogout } = useAuth();
const router = useRouter();

const posts = ref<Post[]>([]);
const fileInput = ref<HTMLInputElement | null>(null);
const imagePreview = ref<string | null>(null);
const newPost = ref<{ content: string; image: File | null }>({ content: '', image: null });
const loading = ref({ fetch: true, post: false });

onMounted(async () => {
  await fetchUser();
  await fetchPosts();
});

const fetchPosts = async () => {
  loading.value.fetch = true;
  try {
    const response = await api.get('/posts');
    posts.value = response.data.data; // Using paginate
  } catch (e) {
    console.error('Failed to fetch posts', e);
  } finally {
    loading.value.fetch = false;
  }
};

const logout = async () => {
  await authLogout();
};

const onFileChange = (e: Event) => {
  const target = e.target as HTMLInputElement;
  const file = target.files?.[0];
  if (!file) return;

  newPost.value.image = file;
  const reader = new FileReader();
  reader.onload = (ev) => (imagePreview.value = ev.target?.result as string);
  reader.readAsDataURL(file);
};

const clearImage = () => {
  newPost.value.image = null;
  imagePreview.value = null;
  if (fileInput.value) fileInput.value.value = '';
};

const createPost = async () => {
  if (!newPost.value.content.trim() && !newPost.value.image) return;

  loading.value.post = true;
  const formData = new FormData();
  if (newPost.value.content) formData.append('content', newPost.value.content);
  if (newPost.value.image) formData.append('image', newPost.value.image);

  try {
    const response = await api.post('/posts', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    posts.value.unshift(response.data);
    newPost.value.content = '';
    clearImage();
  } catch (e) {
    console.error('Failed to create post', e);
    alert('Failed to construct post.');
  } finally {
    loading.value.post = false;
  }
};

const toggleLike = async (postId: number) => {
  if (!user.value) {
    router.push('/login');
    return;
  }

  try {
    const response = await api.post(`/posts/${postId}/like`);
    const post = posts.value.find((p) => p.id === postId);
    if (!post) return;

    if (response.data.status === 'liked') {
      post.likes.push({ user_id: user.value!.id, post_id: postId });
    } else {
      post.likes = post.likes.filter((l: Like) => l.user_id !== user.value!.id);
    }
  } catch (e) {
    console.error('Like toggle failed', e);
  }
};

const addComment = async ({ postId, content }: { postId: number; content: string }) => {
  if (!user.value) {
    router.push('/login');
    return;
  }

  try {
    const response = await api.post(`/posts/${postId}/comments`, { content });
    const post = posts.value.find((p) => p.id === postId);
    if (post) post.comments.push(response.data);
  } catch (e) {
    console.error('Comment failed', e);
  }
};

const deletePost = async (postId: number) => {
  if (!confirm('Are you sure you want to delete this post?')) return;
  try {
    await api.delete(`/posts/${postId}`);
    posts.value = posts.value.filter((p) => p.id !== postId);
  } catch (e) {
    console.error('Delete post failed', e);
  }
};

const deleteComment = async ({ postId, commentId }: { postId: number; commentId: number }) => {
  if (!confirm('Delete comment?')) return;
  try {
    await api.delete(`/comments/${commentId}`);
    const post = posts.value.find((p) => p.id === postId);
    if (post) post.comments = post.comments.filter((c: Comment) => c.id !== commentId);
  } catch (e) {
    console.error('Delete comment failed', e);
  }
};
</script>
