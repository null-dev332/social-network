<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Avatar from '@/Components/Avatar.vue';
import Icon from '@/Components/Icon.vue';
import Pager from '@/Components/Pager.vue';
const props = defineProps({ users: Object, filters: Object });
const q = { class: "relative" };
const s = ref(props.filters.q || "");
let d = null;
function p() {
    clearTimeout(d);
    d = setTimeout(() => {
        router.get(route("users.index"), s.value ? { q: s.value } : {  }, { preserveState: true, replace: true });
    }, 300);
}
function _() {
    s.value = "";
    p();
}
</script>

<template>
<Head title="Search" />
<AuthenticatedLayout>
  <div class="mx-auto max-w-[600px] px-4 py-6 md:py-10">
    <h1 class="mb-5 text-2xl font-semibold">Search</h1>
    <div class="relative">
      <Icon class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-400" name="search" />
      <input class="block w-full rounded-lg border-0 bg-neutral-100 py-2.5 pl-9 pr-9 text-sm placeholder:text-neutral-500 focus:ring-0" type="text" placeholder="Search people" autofocus="" @input="p" v-model="s" />
      <button v-if="s" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-neutral-400 p-0.5 text-white" type="button" title="Clear" @click="_">
        <Icon class="h-3 w-3" name="close" />
      </button>
    </div>
    <p v-if="users.data.length === 0" class="py-12 text-center text-sm text-neutral-500"> No results found. </p>
    <div class="mt-4">
      <Link v-for="e in users.data" class="-mx-3 flex items-center gap-3 rounded-lg px-3 py-2 hover:bg-neutral-50" :key="e.id" :href="route(&quot;users.show&quot;, e.id)">
        <Avatar :user="e" :size="44" />
        <div class="min-w-0 flex-1">
          <p class="truncate text-sm font-semibold">{{ e.name }}</p>
          <p class="truncate text-sm text-neutral-500">
            <template v-if="e.bio">{{ e.bio }} • </template>
             
            {{ e.followers_count }}
             
            {{ e.followers_count === 1 ? "follower" : "followers" }}
          </p>
        </div>
      </Link>
    </div>
    <Pager :paginator="users" />
  </div>
</AuthenticatedLayout>
</template>
