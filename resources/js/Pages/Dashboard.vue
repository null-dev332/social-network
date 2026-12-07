<script setup>
import { ref } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Avatar from '@/Components/Avatar.vue';
import Pager from '@/Components/Pager.vue';
import PostCard from '@/Components/PostCard.vue';
defineProps({ posts: Object, suggestions: Array });
const m = (usePage()).props.auth.user;
const b = ref([]);
function x(c) {
    b.value.push(c.id);
    router.post(route("users.follow", c.id), {  }, { preserveScroll: true, preserveState: true, async: true });
}
</script>

<template>
<Head title="Home" />
<AuthenticatedLayout>
  <div class="mx-auto flex max-w-[935px] justify-center gap-16 px-4 py-6 md:py-10">
    <div class="w-full max-w-[470px]">
      <div v-if="posts.data.length === 0" class="py-16 text-center">
        <h2 class="text-xl font-bold">Welcome to SocSit</h2>
        <p class="mt-2 text-sm text-neutral-500"> Follow people to see their posts here, or share your first one. </p>
        <Link class="btn-primary mt-5" :href="route(&quot;users.index&quot;)"> Find people </Link>
      </div>
      <div class="space-y-4">
        <PostCard v-for="i in posts.data" :key="i.id" :post="i" />
      </div>
      <Pager :paginator="posts" />
    </div>
    <aside class="hidden w-80 shrink-0 lg:block">
      <div class="flex items-center gap-3">
        <Link :href="route(&quot;users.show&quot;, m.id)">
          <Avatar :user="m" :size="44" />
        </Link>
        <div class="min-w-0 flex-1 text-sm">
          <Link class="block truncate font-semibold" :href="route(&quot;users.show&quot;, m.id)">{{ m.name }}</Link>
          <p class="truncate text-neutral-500">{{ m.email }}</p>
        </div>
        <Link class="text-xs font-semibold text-primary hover:text-primary-dark" :href="route(&quot;profile.edit&quot;)"> Settings </Link>
      </div>
      <template v-if="suggestions.length">
        <div class="mb-3 mt-6 flex items-center justify-between">
          <h3 class="text-sm font-semibold text-neutral-500">Suggested for you</h3>
          <Link class="text-xs font-semibold hover:text-neutral-500" :href="route(&quot;users.index&quot;)"> See all </Link>
        </div>
        <div v-for="i in suggestions" class="flex items-center gap-3 py-2" :key="i.id">
          <Link :href="route(&quot;users.show&quot;, i.id)">
            <Avatar :user="i" :size="36" />
          </Link>
          <div class="min-w-0 flex-1 text-sm">
            <Link class="block truncate font-semibold" :href="route(&quot;users.show&quot;, i.id)">{{ i.name }}</Link>
            <p class="text-xs text-neutral-500">{{ i.followers_count }} {{ i.followers_count === 1 ? "follower" : "followers" }}</p>
          </div>
          <span v-if="b.includes(i.id)" class="text-xs font-semibold text-neutral-500"> Following </span>
          <button v-else class="text-xs font-semibold text-primary hover:text-primary-dark" type="button" @click="x(i)"> Follow </button>
        </div>
      </template>
      <p class="mt-8 text-xs text-neutral-400">© {{ new Date().getFullYear() }} SocSit</p>
    </aside>
  </div>
</AuthenticatedLayout>
</template>
