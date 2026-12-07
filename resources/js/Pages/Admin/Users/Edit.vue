<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
const props = defineProps({ user: Object });
const form = useForm({ name: props.user.name, email: props.user.email, bio: props.user.bio || "", role: props.user.role });
function v() {
    form.put(route("admin.users.update", props.user.id));
}
</script>

<template>
<AdminLayout title="Edit user">
  <form class="card max-w-xl space-y-5 p-6" @submit.prevent="v">
    <p class="rounded-lg bg-neutral-50 px-4 py-3 text-sm text-neutral-600"> The password can't be changed here. The user keeps the password from sign up or from a password reset. </p>
    <div>
      <InputLabel for="name" value="Name" />
      <input class="input" id="name" type="text" v-model="form.name" />
      <InputError class="mt-1" :message="form.errors.name" />
    </div>
    <div>
      <InputLabel for="email" value="Email" />
      <input class="input" id="email" type="email" v-model="form.email" />
      <InputError class="mt-1" :message="form.errors.email" />
    </div>
    <div>
      <InputLabel for="bio" value="Bio" />
      <textarea class="input resize-none" id="bio" rows="3" maxlength="500" v-model="form.bio"></textarea>
      <InputError class="mt-1" :message="form.errors.bio" />
    </div>
    <div>
      <InputLabel for="role" value="Role" />
      <select class="input" id="role" v-model="form.role">
        <option value="user">User</option>
        <option value="manager">Manager</option>
        <option value="admin">Admin</option>
      </select>
      <InputError class="mt-1" :message="form.errors.role" />
    </div>
    <div class="flex items-center gap-4">
      <PrimaryButton :disabled="form.processing">Save</PrimaryButton>
      <Link class="text-sm text-neutral-500 hover:text-neutral-900" :href="route(&quot;admin.users.index&quot;)">Cancel</Link>
    </div>
  </form>
</AdminLayout>
</template>
