<script setup>
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Pager from '@/Components/Pager.vue';
defineProps({ comments: Object });
function c(o) {
    confirm("Delete this comment?") && router.delete(route("admin.comments.destroy", o));
}
</script>

<template>
<AdminLayout title="Comments">
  <div class="card overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Author</th>
          <th>Comment</th>
          <th>On post</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="e in comments.data" :key="e.id">
          <td class="whitespace-nowrap font-semibold">{{ e.user?.name }}</td>
          <td class="max-w-xs truncate">{{ e.content }}</td>
          <td class="max-w-xs truncate text-neutral-500">{{ e.post?.content }}</td>
          <td class="whitespace-nowrap text-right">
            <Link class="link-edit" :href="route(&quot;admin.comments.edit&quot;, e.id)">Edit</Link>
            <button class="link-delete" type="button" @click="c(e.id)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  <Pager :paginator="comments" />
</AdminLayout>
</template>
