<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
const form = useForm({ password: "" });
const a = () => {
    form.post(route("password.confirm"), { onFinish: () => form.reset() });
};
</script>

<template>
<GuestLayout>
  <Head title="Confirm password" />
  <p class="mb-5 text-center text-sm text-neutral-500"> Please enter your password again before you continue. </p>
  <form @submit.prevent="a">
    <TextInput id="password" type="password" placeholder="Password" required="" autocomplete="current-password" autofocus="" v-model="form.password" />
    <InputError class="mt-1" :message="form.errors.password" />
    <button class="btn-primary mt-4 w-full" type="submit" :disabled="form.processing"> Confirm </button>
  </form>
</GuestLayout>
</template>
