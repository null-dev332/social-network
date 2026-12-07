<script setup>
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Pager from '@/Components/Pager.vue';
defineProps({ messages: Object });
function c(a) {
    confirm("Delete this message?") && router.delete(route("admin.messages.destroy", a));
}
</script>

<template>
<AdminLayout title="Messages">
  <div class="card overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>From</th>
          <th>To</th>
          <th>Message</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="e in messages.data" :key="e.id">
          <td class="whitespace-nowrap font-semibold">{{ e.sender?.name }}</td>
          <td class="whitespace-nowrap">{{ e.receiver?.name }}</td>
          <td class="max-w-md truncate text-neutral-600">{{ e.content }}</td>
          <td class="whitespace-nowrap text-right">
            <Link class="link-edit" :href="route(&quot;admin.messages.edit&quot;, e.id)">Edit</Link>
            <button class="link-delete" type="button" @click="c(e.id)">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  <Pager :paginator="messages" />
</AdminLayout>
</template>
