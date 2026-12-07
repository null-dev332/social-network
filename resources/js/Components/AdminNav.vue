<script setup>
import { Link, usePage } from '@inertiajs/vue3';
const e = (usePage()).props.auth.user.role === "admin";
const d = [{ label: "Overview", name: "admin.dashboard", active: "admin.dashboard", show: true }, { label: "Users", name: "admin.users.index", active: "admin.users.*", show: e }, { label: "Posts", name: "admin.posts.index", active: "admin.posts.*", show: true }, { label: "Comments", name: "admin.comments.index", active: "admin.comments.*", show: true }, { label: "Messages", name: "admin.messages.index", active: "admin.messages.*", show: e }, { label: "Likes", name: "admin.likes.index", active: "admin.likes.*", show: e }, { label: "Follows", name: "admin.follows.index", active: "admin.follows.*", show: e }];
</script>

<template>
<nav class="-mx-4 mb-6 mt-4 flex gap-6 overflow-x-auto border-b border-neutral-200 px-4 text-sm">
  <template v-for="s in d" :key="s.name">
    <Link v-if="s.show" class="-mb-px whitespace-nowrap border-b-2 py-3" :class="(route()).current(s.active) ? &quot;border-neutral-900 font-semibold&quot; : &quot;border-transparent text-neutral-500 hover:text-neutral-900&quot;" :href="route(s.name)">{{ s.label }}</Link>
  </template>
</nav>
</template>
