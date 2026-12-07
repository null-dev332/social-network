<script setup>
import { nextTick, onMounted, ref, watch } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { useEcho } from '@laravel/echo-vue';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Avatar from '@/Components/Avatar.vue';
import ConversationList from '@/Components/ConversationList.vue';
import Icon from '@/Components/Icon.vue';
import InputError from '@/Components/InputError.vue';
import { formatDate, formatTime } from '@/time.js';
const props = defineProps({ other: Object, messages: Array, conversations: Array });
const b = (usePage()).props.auth.user;
const n = ref([...props.messages || []]);
const box = ref(null);
const form = useForm({ content: "" });
watch(() => props.messages, (e) => {
    n.value = [...e || []];
    h();
});
function h() {
    nextTick(() => {
        box.value && (box.value.scrollTop = box.value.scrollHeight);
    });
}
function S(e) {
    const t = e?.message;
    t && (Number(t.sender_id) !== Number(props.other.id) || n.value.some(s => s.id === t.id) || (n.value.push(t), h(), (axios.post(route("messages.read", props.other.id))).catch(() => {})));
}
useEcho(`chat.${b.id}`, ".message.sent", S);
onMounted(h);
function A() {
    const e = form.content.trim();
    e && (n.value.push({ id: "new-" + Date.now(), sender_id: b.id, receiver_id: props.other.id, content: e, created_at: new Date().toISOString(), pending: true }), h(), form.post(route("messages.store", props.other.id), { preserveScroll: true, preserveState: true, async: true, onError: () => {
        n.value = n.value.filter(t => !t.pending);
        form.content = e;
    } }), form.content = "");
}
function p(e) {
    return Number(e.sender_id) === Number(b.id);
}
function B(e) {
    return e === 0 ? true : new Date(n.value[e].created_at) - new Date(n.value[e - 1].created_at) > 1800 * 1000;
}
function M(e) {
    const t = n.value[e + 1];
    return !t || p(t);
}
</script>

<template>
<Head :title="other.name" />
<AuthenticatedLayout>
  <div class="flex h-[calc(100dvh-6.5rem)] md:h-screen">
    <div class="hidden w-[360px] shrink-0 border-r border-neutral-200 md:block">
      <ConversationList :conversations="conversations" :active-id="other.id" />
    </div>
    <div class="flex min-w-0 flex-1 flex-col">
      <div class="flex items-center gap-3 border-b border-neutral-200 px-4 py-3">
        <Link class="md:hidden" :href="route(&quot;messages.index&quot;)" title="Back">
          <Icon class="h-6 w-6" name="back" />
        </Link>
        <Link class="flex items-center gap-3" :href="route(&quot;users.show&quot;, other.id)">
          <Avatar :user="other" :size="44" />
          <span class="font-semibold">{{ other.name }}</span>
        </Link>
      </div>
      <div class="flex-1 overflow-y-auto px-4 py-4" ref="box">
        <div class="flex flex-col items-center py-6 text-center">
          <Avatar :user="other" :size="96" />
          <p class="mt-3 text-lg font-semibold">{{ other.name }}</p>
          <Link class="btn-secondary mt-3" :href="route(&quot;users.show&quot;, other.id)">View profile</Link>
        </div>
        <template v-for="(s, g) in n">
          <p v-if="B(g)" class="my-4 text-center text-xs text-neutral-500">{{ formatDate(s.created_at) }}, {{ formatTime(s.created_at) }}</p>
          <div class="mb-0.5 flex items-end gap-2" :class="p(s) ? &quot;justify-end&quot; : &quot;justify-start&quot;">
            <template v-if="p(s)"></template>
            <div v-else class="w-7 shrink-0">
              <Avatar v-if="M(g)" :user="other" :size="28" />
            </div>
            <p class="max-w-[70%] whitespace-pre-wrap break-words rounded-3xl px-3.5 py-2 text-[15px]" :class="[p(s) ? &quot;bg-primary text-white&quot; : &quot;bg-neutral-100&quot;, { &quot;opacity-60&quot;: s.pending }]" :title="formatTime(s.created_at)">{{ s.content }}</p>
          </div>
        </template>
      </div>
      <form class="px-4 pb-4" @submit.prevent="A">
        <div class="flex items-center gap-2 rounded-full border border-neutral-300 px-4 py-1">
          <input class="flex-1 border-0 px-0 py-2 text-sm focus:ring-0" type="text" maxlength="1000" placeholder="Message..." autofocus="" v-model="form.content" />
          <button v-if="form.content.trim()" class="text-sm font-semibold text-primary hover:text-primary-dark disabled:opacity-50" type="submit"> Send </button>
        </div>
        <InputError class="mt-1 px-4" :message="form.errors.content" />
      </form>
    </div>
  </div>
</AuthenticatedLayout>
</template>
