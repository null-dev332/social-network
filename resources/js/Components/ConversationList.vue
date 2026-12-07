<script setup>
import { ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useEcho } from '@laravel/echo-vue';
import Avatar from '@/Components/Avatar.vue';
import { timeAgo } from '@/time.js';
const props = defineProps({ conversations: { type: Array, default: () => [] }, activeId: { type: Number, default: null } });
const _ = (usePage()).props.auth.user;
const r = ref([...props.conversations]);
watch(() => props.conversations, o => (r.value = [...o || []]));
function x(o) {
    const s = o?.message;
    if (!s) {
        return;
    }
    const e = Number(s.sender_id) === Number(_.id);
    const u = Number(e ? s.receiver_id : s.sender_id);
    const b = e ? s.receiver_name : s.sender_name;
    const y = u === props.activeId;
    let t = r.value.find(c => Number(c.user.id) === u);
    t || (t = { user: { id: u, name: b || "User" }, unread: 0 });
    t.last_message = s.content;
    t.last_at = s.created_at;
    t.mine = e;
    !e && !y && (t.unread = (t.unread || 0) + 1);
    r.value = [t, ...r.value.filter(c => Number(c.user.id) !== u)];
}
useEcho(`chat.${_.id}`, ".message.sent", x);
</script>

<template>
<div class="flex h-full flex-col">
  <h2 class="px-6 pb-3 pt-6 text-xl font-bold">Messages</h2>
  <div v-if="r.length === 0" class="px-6 py-4 text-sm text-neutral-500"> No messages yet. Open someone's profile and press Message. </div>
  <div class="flex-1 overflow-y-auto">
    <Link v-for="e in r" class="flex items-center gap-3 px-6 py-2 hover:bg-neutral-50" :class="{ &quot;bg-neutral-100 hover:bg-neutral-100&quot;: e.user.id === activeId }" :key="e.user.id" :href="route(&quot;messages.show&quot;, e.user.id)">
      <Avatar :user="e.user" :size="56" />
      <div class="min-w-0 flex-1">
        <p class="truncate text-sm" :class="e.unread ? &quot;font-bold&quot; : &quot;&quot;">{{ e.user.name }}</p>
        <p class="flex gap-1 text-sm" :class="e.unread ? &quot;font-semibold text-neutral-900&quot; : &quot;text-neutral-500&quot;">
          <span class="truncate">
            <template v-if="e.mine">You: </template>
            {{ e.last_message }}
          </span>
          <span class="shrink-0">· {{ timeAgo(e.last_at) }}</span>
        </p>
      </div>
      <span v-if="e.unread" class="h-2 w-2 shrink-0 rounded-full bg-primary"></span>
    </Link>
  </div>
</div>
</template>
