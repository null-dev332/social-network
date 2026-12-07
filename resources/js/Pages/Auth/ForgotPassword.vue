<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
defineProps({ status: { type: String } });
const form = useForm({ email: "" });
const m = () => {
    form.post(route("password.email"));
};
</script>

<template>
<GuestLayout>
  <template #footer>
    <Link class="font-semibold" :href="route(&quot;login&quot;)">Back to login</Link>
  </template>
  <Head title="Reset password" />
  <h1 class="text-center font-semibold">Trouble logging in?</h1>
  <p class="mb-5 mt-2 text-center text-sm text-neutral-500"> Enter your email and we'll send you a link to get back into your account. </p>
  <div v-if="status" class="mb-4 text-center text-sm text-green-600">{{ status }}</div>
  <form @submit.prevent="m">
    <TextInput id="email" type="email" placeholder="Email" required="" autofocus="" autocomplete="username" v-model="form.email" />
    <InputError class="mt-1" :message="form.errors.email" />
    <button class="btn-primary mt-4 w-full" type="submit" :disabled="form.processing"> Send reset link </button>
  </form>
</GuestLayout>
</template>
