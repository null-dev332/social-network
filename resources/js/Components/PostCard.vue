<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import Avatar from '@/Components/Avatar.vue';
import Icon from '@/Components/Icon.vue';
import Modal from '@/Components/Modal.vue';
import { timeAgo } from '@/time.js';
const props = defineProps({ post: { type: Object, required: true } });
const b = (usePage()).props.auth.user;
const x = ref(false);
const c = ref(false);
const r = ref(false);
const i = computed(() => props.post.user_id === b.id);
const S = computed(() => i.value || ["admin", "manager"].includes(b.role));
const L = computed(() => props.post.content.length > 120);
const v = ref(props.post.liked);
const $ = ref(props.post.likes_count);
watch(() => props.post, (h) => {
    v.value = h.liked;
    $.value = h.likes_count;
});
function z() {
    v.value = !v.value;
    $.value += v.value ? 1 : -1;
    router.post(route("posts.like", props.post.id), {  }, { preserveScroll: true, preserveState: true, async: true });
}
function V() {
    c.value = true;
    setTimeout(() => (c.value = false), 700);
    v.value || z();
}
function N() {
    confirm("Delete this post?") && (x.value = false, router.delete(route("posts.destroy", props.post.id), { preserveScroll: true }));
}
</script>

<template>
<article class="border-b border-neutral-200 pb-4">
  <div class="flex items-center gap-3 py-3">
    <Link :href="route(&quot;users.show&quot;, post.user.id)">
      <Avatar :user="post.user" :size="32" />
    </Link>
    <div class="flex min-w-0 flex-1 items-center gap-1 text-sm">
      <Link class="truncate font-semibold" :href="route(&quot;users.show&quot;, post.user.id)">{{ post.user.name }}</Link>
      <span class="text-neutral-500">• {{ timeAgo(post.created_at) }}</span>
    </div>
    <button v-if="S" class="p-1 text-neutral-900 hover:text-neutral-500" type="button" title="More options" @click="x = true">
      <Icon class="h-6 w-6" name="dots" />
    </button>
  </div>
  <div v-if="post.image" class="relative overflow-hidden rounded border border-neutral-200 bg-neutral-100" @dblclick="V">
    <img class="max-h-[585px] w-full select-none object-cover" :src="&quot;/storage/&quot; + post.image" alt="" />
    <Transition enter-active-class="transition duration-200" enter-from-class="scale-50 opacity-0" leave-active-class="transition duration-300" leave-to-class="scale-110 opacity-0">
      <Icon v-if="c" class="pointer-events-none absolute left-1/2 top-1/2 h-24 w-24 -translate-x-1/2 -translate-y-1/2 text-white drop-shadow-lg" name="heart" filled="" />
    </Transition>
  </div>
  <p v-else class="whitespace-pre-wrap break-words rounded-lg bg-neutral-50 px-4 py-5 text-[15px] leading-relaxed">{{ post.content }}</p>
  <div class="flex items-center gap-4 pt-3">
    <button class="transition active:scale-90" :class="v ? &quot;text-like&quot; : &quot;hover:text-neutral-500&quot;" type="button" :title="v ? &quot;Unlike&quot; : &quot;Like&quot;" @click="z">
      <Icon class="h-7 w-7" name="heart" :filled="v" />
    </button>
    <Link class="hover:text-neutral-500" :href="route(&quot;posts.show&quot;, post.id)" title="Comment">
      <Icon class="h-7 w-7 -scale-x-100" name="comment" />
    </Link>
  </div>
  <p class="mt-2 text-sm font-semibold">{{ $ }} {{ $ === 1 ? "like" : "likes" }}</p>
  <p v-if="post.image" class="mt-1 whitespace-pre-wrap break-words text-sm">
    <Link class="me-1 font-semibold" :href="route(&quot;users.show&quot;, post.user.id)">{{ post.user.name }}</Link>
    <template v-if="!L || r">{{ post.content }}</template>
    <template v-else>
      {{ post.content.slice(0, 120) }}
      ... 
      <button class="text-neutral-500" type="button" @click="r = true">more</button>
    </template>
  </p>
  <Link v-if="post.comments_count > 0" class="mt-1 block text-sm text-neutral-500" :href="route(&quot;posts.show&quot;, post.id)"> View {{ post.comments_count === 1 ? "1 comment" : "all " + post.comments_count + " comments" }}</Link>
  <Link v-else class="mt-1 block text-sm text-neutral-500" :href="route(&quot;posts.show&quot;, post.id)"> Add a comment... </Link>
  <Modal :show="x" max-width="sm" @close="x = false">
    <div class="divide-y divide-neutral-200 text-center text-sm">
      <button v-if="S" class="block w-full py-3.5 font-bold text-red-500" type="button" @click="N"> Delete </button>
      <Link v-if="i" class="block py-3.5" :href="route(&quot;posts.edit&quot;, post.id)"> Edit </Link>
      <Link class="block py-3.5" :href="route(&quot;posts.show&quot;, post.id)">Go to post</Link>
      <button class="block w-full py-3.5" type="button" @click="x = false"> Cancel </button>
    </div>
  </Modal>
</article>
</template>
