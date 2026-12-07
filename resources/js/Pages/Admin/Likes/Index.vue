<script setup>
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Pager from '@/Components/Pager.vue';
defineProps({ likes: Object });
function l(r) {
    confirm("Delete this like?") && router.delete(route("admin.likes.destroy", r));
}
</script>

<template>
<AdminLayout title="Likes">
  <div class="card overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>User</th>
          <th>Post</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="s in likes.data" :key="s.id">
          <td class="whitespace-nowrap font-semibold">{{ s.user?.name }}</td>
          <td class="max-w-md truncate text-neutral-600">{{ s.post?.content }}</td>
          <td class="text-right">
            <a class="mr-3 font-semibold" :href="route(&quot;admin.likes.edit&quot;, s.id)">Edit</a>
            <button class="link-delete" type="button" @click="l(s.id)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  <Pager :paginator="likes" />
</AdminLayout>
</template>
