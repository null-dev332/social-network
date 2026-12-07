<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
const form = useForm({ name: "", email: "", password: "", password_confirmation: "" });
const d = () => {
    form.post(route("register"), { onFinish: () => form.reset("password", "password_confirmation") });
};
</script>

<template>
<GuestLayout>
  <template #footer>
     Have an account? 
    <Link class="font-semibold text-primary" :href="route(&quot;login&quot;)">Log in</Link>
  </template>
  <Head title="Sign up" />
  <p class="-mt-4 mb-5 text-center font-semibold text-neutral-500"> Sign up to share posts and keep up with your friends. </p>
  <form class="space-y-2" @submit.prevent="d">
    <div>
      <TextInput id="email" type="email" placeholder="Email" required="" autocomplete="username" v-model="form.email" />
      <InputError class="mt-1" :message="form.errors.email" />
    </div>
    <div>
      <TextInput id="name" type="text" placeholder="Full name" required="" autofocus="" autocomplete="name" v-model="form.name" />
      <InputError class="mt-1" :message="form.errors.name" />
    </div>
    <div>
      <TextInput id="password" type="password" placeholder="Password" required="" autocomplete="new-password" v-model="form.password" />
      <InputError class="mt-1" :message="form.errors.password" />
    </div>
    <div>
      <TextInput id="password_confirmation" type="password" placeholder="Confirm password" required="" autocomplete="new-password" v-model="form.password_confirmation" />
      <InputError class="mt-1" :message="form.errors.password_confirmation" />
    </div>
    <button class="btn-primary !mt-4 w-full" type="submit" :disabled="form.processing"> Sign up </button>
  </form>
</GuestLayout>
</template>
