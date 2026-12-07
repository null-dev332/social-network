<script setup>
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Pager from '@/Components/Pager.vue';
defineProps({ follows: Object });
function i(a) {
    confirm("Remove this follow?") && router.delete(route("admin.follows.destroy", a));
}
</script>

<template>
<AdminLayout title="Follows">
  <div class="card overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Follower</th>
          <th>Follows</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="o in follows.data" :key="o.id">
          <td class="whitespace-nowrap font-semibold">{{ o.follower?.name }}</td>
          <td class="whitespace-nowrap">{{ o.followed?.name }}</td>
          <td class="text-right">
            <a class="mr-3 font-semibold" :href="route(&quot;admin.follows.edit&quot;, o.id)">Edit</a>
            <button class="link-delete" type="button" @click="i(o.id)">Remove</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  <Pager :paginator="follows" />
</AdminLayout>
</template>
