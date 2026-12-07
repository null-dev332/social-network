<script setup>
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Pager from '@/Components/Pager.vue';
defineProps({ posts: Object });
function _(s) {
    confirm("Delete this post?") && router.delete(route("admin.posts.destroy", s));
}
</script>

<template>
<AdminLayout title="Posts">
  <div class="card overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Author</th>
          <th>Post</th>
          <th>Comments</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="e in posts.data" :key="e.id">
          <td class="whitespace-nowrap font-semibold">{{ e.user?.name }}</td>
          <td class="max-w-md">
            <div class="flex items-center gap-3">
              <img v-if="e.image" class="h-10 w-10 shrink-0 rounded object-cover" :src="&quot;/storage/&quot; + e.image" alt="" />
              <Link class="truncate hover:underline" :href="route(&quot;posts.show&quot;, e.id)">{{ e.content }}</Link>
            </div>
          </td>
          <td class="text-neutral-600">{{ e.comments_count }}</td>
          <td class="whitespace-nowrap text-right">
            <Link class="link-edit" :href="route(&quot;admin.posts.edit&quot;, e.id)">Edit</Link>
            <button class="link-delete" type="button" @click="_(e.id)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  <Pager :paginator="posts" />
</AdminLayout>
</template>
