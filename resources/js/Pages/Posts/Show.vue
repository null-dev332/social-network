<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Avatar from '@/Components/Avatar.vue';
import Icon from '@/Components/Icon.vue';
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';
import { formatDate, timeAgo } from '@/time.js';
const props = defineProps({ post: Object });
const v = (usePage()).props.auth.user;
const commentInput = ref(null);
const w = ref(false);
const $ = computed(() => props.post.user_id === v.id);
const z = ["admin", "manager"].includes(v.role);
const c = ref(props.post.liked);
const y = ref(props.post.likes_count);
const h = ref([...props.post.comments]);
watch(() => props.post, (s) => {
    c.value = s.liked;
    y.value = s.likes_count;
    h.value = [...s.comments];
});
const form = useForm({ content: "" });
function A() {
    const s = form.content.trim();
    s && (h.value.push({ id: "new-" + Date.now(), user_id: v.id, user: v, content: s, created_at: new Date().toISOString(), pending: true }), form.post(route("comments.store", props.post.id), { preserveScroll: true, preserveState: true, async: true, onError: () => {
        h.value.pop();
        form.content = s;
    } }), form.content = "");
}
function N() {
    c.value = !c.value;
    y.value += c.value ? 1 : -1;
    router.post(route("posts.like", props.post.id), {  }, { preserveScroll: true, preserveState: true, async: true });
}
function B() {
    c.value || N();
}
function F() {
    confirm("Delete this post?") && router.delete(route("posts.destroy", props.post.id));
}
function I(s) {
    confirm("Delete this comment?") && router.delete(route("comments.destroy", s), { preserveScroll: true });
}
function L(s) {
    return s.user_id === v.id || z;
}
</script>

<template>
<Head :title="post.user.name + &quot; on SocSit&quot;" />
<AuthenticatedLayout>
  <div class="mx-auto px-0 py-0 md:px-4 md:py-10" :class="post.image ? &quot;max-w-[935px]&quot; : &quot;max-w-[600px]&quot;">
    <div class="flex flex-col border-neutral-200 bg-white md:flex-row md:border">
      <div v-if="post.image" class="flex items-center justify-center bg-black md:w-[58%]">
        <img class="max-h-[600px] w-full object-contain" :src="&quot;/storage/&quot; + post.image" alt="" @dblclick="B" />
      </div>
      <div class="flex flex-1 flex-col md:max-h-[600px]" :class="{ &quot;md:min-h-[450px]&quot;: post.image }">
        <div class="flex items-center gap-3 border-b border-neutral-200 px-4 py-3">
          <Link :href="route(&quot;users.show&quot;, post.user.id)">
            <Avatar :user="post.user" :size="32" />
          </Link>
          <Link class="flex-1 text-sm font-semibold" :href="route(&quot;users.show&quot;, post.user.id)">{{ post.user.name }}</Link>
          <button v-if="$ || z" class="p-1 hover:text-neutral-500" type="button" title="More options" @click="w = true">
            <Icon class="h-6 w-6" name="dots" />
          </button>
        </div>
        <div class="flex-1 space-y-4 overflow-y-auto px-4 py-4">
          <div v-if="post.image" class="flex gap-3">
            <Avatar :user="post.user" :size="32" />
            <div class="min-w-0 text-sm">
              <p class="whitespace-pre-wrap break-words">
                <Link class="me-1 font-semibold" :href="route(&quot;users.show&quot;, post.user.id)">{{ post.user.name }}</Link>
                 
                {{ post.content }}
              </p>
              <p class="mt-1 text-xs text-neutral-500">{{ timeAgo(post.created_at) }}</p>
            </div>
          </div>
          <p v-else class="whitespace-pre-wrap break-words text-[17px] leading-relaxed">{{ post.content }}</p>
          <div v-for="o in h" class="flex gap-3" :class="{ &quot;opacity-50&quot;: o.pending }" :key="o.id">
            <Link :href="route(&quot;users.show&quot;, o.user.id)">
              <Avatar :user="o.user" :size="32" />
            </Link>
            <div class="min-w-0 flex-1 text-sm">
              <p class="whitespace-pre-wrap break-words">
                <Link class="me-1 font-semibold" :href="route(&quot;users.show&quot;, o.user.id)">{{ o.user.name }}</Link>
                 
                {{ o.content }}
              </p>
              <div class="mt-1 flex gap-3 text-xs text-neutral-500">
                <span>{{ timeAgo(o.created_at) }}</span>
                <button v-if="!o.pending &amp;&amp; L(o)" class="font-semibold hover:text-red-500" type="button" @click="I(o.id)"> Delete </button>
              </div>
            </div>
          </div>
          <div v-if="h.length === 0" class="py-6 text-center">
            <p class="font-semibold">No comments yet.</p>
            <p class="text-sm text-neutral-500">Start the conversation.</p>
          </div>
        </div>
        <div class="border-t border-neutral-200 px-4 pt-3">
          <div class="flex items-center gap-4">
            <button class="transition active:scale-90" :class="c ? &quot;text-like&quot; : &quot;hover:text-neutral-500&quot;" type="button" :title="c ? &quot;Unlike&quot; : &quot;Like&quot;" @click="N">
              <Icon class="h-7 w-7" name="heart" :filled="c" />
            </button>
            <button class="hover:text-neutral-500" type="button" title="Comment" @click="commentInput.focus()">
              <Icon class="h-7 w-7 -scale-x-100" name="comment" />
            </button>
          </div>
          <p class="mt-2 text-sm font-semibold">{{ y }} {{ y === 1 ? "like" : "likes" }}</p>
          <p class="mb-3 mt-1 text-xs uppercase tracking-wide text-neutral-500">{{ formatDate(post.created_at) }}</p>
        </div>
        <form class="border-t border-neutral-200 px-4 py-2" @submit.prevent="A">
          <div class="flex items-center gap-3">
            <input class="flex-1 border-0 px-0 py-2 text-sm focus:ring-0" ref="commentInput" type="text" maxlength="500" placeholder="Add a comment..." v-model="form.content" />
            <button class="text-sm font-semibold text-primary hover:text-primary-dark disabled:opacity-40" type="submit" :disabled="!form.content.trim()"> Post </button>
          </div>
          <InputError class="pb-1" :message="form.errors.content" />
        </form>
      </div>
    </div>
  </div>
  <Modal :show="w" max-width="sm" @close="w = false">
    <div class="divide-y divide-neutral-200 text-center text-sm">
      <button class="block w-full py-3.5 font-bold text-red-500" type="button" @click="F"> Delete </button>
      <Link v-if="$" class="block py-3.5" :href="route(&quot;posts.edit&quot;, post.id)">Edit</Link>
      <button class="block w-full py-3.5" type="button" @click="w = false">Cancel</button>
    </div>
  </Modal>
</AuthenticatedLayout>
</template>
