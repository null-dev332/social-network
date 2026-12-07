<script setup>
import { computed, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useEcho } from '@laravel/echo-vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Avatar from '@/Components/Avatar.vue';
import CreatePostModal from '@/Components/CreatePostModal.vue';
import Icon from '@/Components/Icon.vue';
const page = usePage();
const m = computed(() => page.props.auth.user);
const w = computed(() => ["admin", "manager"].includes(m.value.role));
const f = ref(false);
const i = ref(false);
const r = ref(0);
const x = computed(() => (m.value.unread_messages || 0) + r.value);
useEcho(`chat.${page.props.auth.user.id}`, ".message.sent", (a) => {
    const e = a?.message;
    if (!e || e.receiver_id !== m.value.id) {
        return;
    }
    page.component === "Messages/Show" && Number(page.props.other?.id) === Number(e.sender_id) || (r.value += 1);
});
const v = ref("");
let k = null;
watch(() => page.props.flash, (a) => {
    a?.success && (v.value = a.success, clearTimeout(k), k = setTimeout(() => (v.value = ""), 3000));
}, { immediate: true });
function _() {
    return (route()).current("users.show", { user: m.value.id });
}
</script>

<template>
<div class="min-h-screen bg-white">
  <aside class="fixed inset-y-0 left-0 z-30 hidden w-[72px] flex-col border-r border-neutral-200 bg-white px-3 pb-5 pt-8 md:flex xl:w-60">
    <Link class="mb-8 px-3" :href="route(&quot;dashboard&quot;)">
      <ApplicationLogo class="hidden text-3xl xl:block" />
      <span class="font-logo text-3xl xl:hidden">S</span>
    </Link>
    <nav class="flex flex-1 flex-col gap-1">
      <Link class="sidebar-link" :class="{ &quot;font-bold&quot;: (route()).current(&quot;dashboard&quot;) }" :href="route(&quot;dashboard&quot;)">
        <Icon class="h-6 w-6" name="home" :stroke-width="(route()).current(&quot;dashboard&quot;) ? 2.5 : 1.8" />
        <span class="hidden xl:inline">Home</span>
      </Link>
      <Link class="sidebar-link" :class="{ &quot;font-bold&quot;: (route()).current(&quot;users.index&quot;) }" :href="route(&quot;users.index&quot;)">
        <Icon class="h-6 w-6" name="search" />
        <span class="hidden xl:inline">Search</span>
      </Link>
      <Link class="sidebar-link" :class="{ &quot;font-bold&quot;: (route()).current(&quot;messages.*&quot;) }" :href="route(&quot;messages.index&quot;)">
        <span class="relative">
          <Icon class="h-6 w-6 -rotate-12" name="send" />
          <span v-if="x" class="badge absolute -right-2 -top-2">{{ x }}</span>
        </span>
        <span class="hidden xl:inline">Messages</span>
      </Link>
      <button class="sidebar-link" type="button" @click="f = true">
        <Icon class="h-6 w-6" name="plus" />
        <span class="hidden xl:inline">Create</span>
      </button>
      <Link class="sidebar-link" :class="{ &quot;font-bold&quot;: _() }" :href="route(&quot;users.show&quot;, m.id)">
        <Avatar :class="{ &quot;ring-2 ring-neutral-900 ring-offset-1&quot;: _() }" :user="m" :size="24" />
        <span class="hidden xl:inline">Profile</span>
      </Link>
      <Link v-if="w" class="sidebar-link" :class="{ &quot;font-bold&quot;: (route()).current(&quot;admin.*&quot;) }" :href="route(&quot;admin.dashboard&quot;)">
        <Icon class="h-6 w-6" name="shield" />
        <span class="hidden xl:inline">Admin</span>
      </Link>
    </nav>
    <div class="relative">
      <div v-if="i" class="absolute bottom-14 left-0 z-40 w-56 overflow-hidden rounded-xl border border-neutral-200 bg-white py-1 shadow-lg">
        <Link class="menu-item" :href="route(&quot;profile.edit&quot;)">Settings</Link>
        <Link class="menu-item" :href="route(&quot;logout&quot;)" method="post" as="button"> Log out </Link>
      </div>
      <button class="sidebar-link w-full" type="button" @click="i = !i">
        <Icon class="h-6 w-6" name="menu" />
        <span class="hidden xl:inline">More</span>
      </button>
    </div>
  </aside>
  <header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-neutral-200 bg-white px-4 md:hidden">
    <Link :href="route(&quot;dashboard&quot;)">
      <ApplicationLogo class="text-[28px]" />
    </Link>
    <div class="relative flex items-center gap-4">
      <Link class="relative" :href="route(&quot;messages.index&quot;)">
        <Icon class="h-6 w-6 -rotate-12" name="send" />
        <span v-if="x" class="badge absolute -right-2 -top-2">{{ x }}</span>
      </Link>
      <button type="button" @click="i = !i">
        <Icon class="h-6 w-6" name="menu" />
      </button>
      <div v-if="i" class="absolute right-0 top-9 z-40 w-48 overflow-hidden rounded-xl border border-neutral-200 bg-white py-1 shadow-lg">
        <Link v-if="w" class="menu-item" :href="route(&quot;admin.dashboard&quot;)"> Admin </Link>
        <Link class="menu-item" :href="route(&quot;profile.edit&quot;)">Settings</Link>
        <Link class="menu-item" :href="route(&quot;logout&quot;)" method="post" as="button"> Log out </Link>
      </div>
    </div>
  </header>
  <div v-if="i" class="fixed inset-0 z-20" @click="i = false"></div>
  <main class="pb-12 md:ml-[72px] md:pb-0 xl:ml-60">
    <slot></slot>
  </main>
  <nav class="fixed inset-x-0 bottom-0 z-30 flex h-12 items-center justify-around border-t border-neutral-200 bg-white md:hidden">
    <Link class="p-2" :href="route(&quot;dashboard&quot;)">
      <Icon class="h-6 w-6" name="home" :stroke-width="(route()).current(&quot;dashboard&quot;) ? 2.5 : 1.8" />
    </Link>
    <Link class="p-2" :href="route(&quot;users.index&quot;)">
      <Icon class="h-6 w-6" name="search" :stroke-width="(route()).current(&quot;users.index&quot;) ? 2.5 : 1.8" />
    </Link>
    <button class="p-2" type="button" @click="f = true">
      <Icon class="h-6 w-6" name="plus" />
    </button>
    <Link class="p-2" :href="route(&quot;users.show&quot;, m.id)">
      <Avatar :class="{ &quot;ring-2 ring-neutral-900 ring-offset-1&quot;: _() }" :user="m" :size="26" />
    </Link>
  </nav>
  <Transition enter-active-class="transition duration-200" enter-from-class="translate-y-4 opacity-0" leave-active-class="transition duration-200" leave-to-class="translate-y-4 opacity-0">
    <div v-if="v" class="fixed bottom-16 left-1/2 z-50 -translate-x-1/2 rounded-lg bg-neutral-900 px-4 py-2.5 text-sm text-white shadow-lg md:bottom-6">{{ v }}</div>
  </Transition>
  <CreatePostModal :show="f" @close="f = false" />
</div>
</template>

<style scoped>
.sidebar-link {
    @apply flex items-center gap-4 rounded-lg p-3 text-[15px] transition hover:bg-neutral-100;
}
.menu-item {
    @apply block w-full px-4 py-3 text-left text-sm hover:bg-neutral-100;
}
.badge {
    @apply flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-like px-1 text-[11px] font-semibold text-white;
}
</style>
