<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Avatar from '@/Components/Avatar.vue';
import Pager from '@/Components/Pager.vue';
defineProps({ users: Object });
const m = (usePage()).props.auth.user;
function c(l) {
    confirm("Delete this user and all of their posts?") && router.delete(route("admin.users.destroy", l));
}
</script>

<template>
<AdminLayout title="Users">
  <div class="card overflow-x-auto">
    <table class="data-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="e in users.data" :key="e.id">
          <td>
            <div class="flex items-center gap-3">
              <Avatar :user="e" :size="28" />
              <span class="font-semibold">{{ e.name }}</span>
            </div>
          </td>
          <td class="text-neutral-600">{{ e.email }}</td>
          <td>
            <span class="rounded-full px-2 py-0.5 text-xs font-semibold capitalize" :class="{ &quot;bg-violet-100 text-violet-700&quot;: e.role === &quot;admin&quot;, &quot;bg-sky-100 text-sky-700&quot;: e.role === &quot;manager&quot;, &quot;bg-neutral-100 text-neutral-600&quot;: e.role === &quot;user&quot; }">{{ e.role }}</span>
          </td>
          <td class="whitespace-nowrap text-right">
            <Link class="link-edit" :href="route(&quot;admin.users.edit&quot;, e.id)">Edit</Link>
            <button v-if="e.id !== m.id" class="link-delete" type="button" @click="c(e.id)"> Delete </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
  <Pager :paginator="users" />
</AdminLayout>
</template>
