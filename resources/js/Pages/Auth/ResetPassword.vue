<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
const props = defineProps({ email: { type: String, required: true }, token: { type: String, required: true } });
const form = useForm({ token: props.token, email: props.email, password: "", password_confirmation: "" });
const n = () => {
    form.post(route("password.store"), { onFinish: () => form.reset("password", "password_confirmation") });
};
</script>

<template>
<GuestLayout>
  <Head title="New password" />
  <h1 class="mb-5 text-center font-semibold">Create a new password</h1>
  <form class="space-y-2" @submit.prevent="n">
    <div>
      <TextInput id="email" type="email" placeholder="Email" required="" autocomplete="username" v-model="form.email" />
      <InputError class="mt-1" :message="form.errors.email" />
    </div>
    <div>
      <TextInput id="password" type="password" placeholder="New password" required="" autofocus="" autocomplete="new-password" v-model="form.password" />
      <InputError class="mt-1" :message="form.errors.password" />
    </div>
    <div>
      <TextInput id="password_confirmation" type="password" placeholder="Confirm new password" required="" autocomplete="new-password" v-model="form.password_confirmation" />
      <InputError class="mt-1" :message="form.errors.password_confirmation" />
    </div>
    <button class="btn-primary !mt-4 w-full" type="submit" :disabled="form.processing"> Reset password </button>
  </form>
</GuestLayout>
</template>
