<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import TextInput from '@/Components/TextInput.vue';
defineProps({ canResetPassword: { type: Boolean }, status: { type: String } });
const form = useForm({ email: "", password: "", remember: false });
const i = () => {
    form.post(route("login"), { onFinish: () => form.reset("password") });
};
</script>

<template>
<GuestLayout>
  <template #footer>
     Don't have an account? 
    <Link class="font-semibold text-primary" :href="route(&quot;register&quot;)">Sign up</Link>
  </template>
  <Head title="Log in" />
  <div v-if="status" class="mb-4 text-center text-sm text-green-600">{{ status }}</div>
  <form class="space-y-2" @submit.prevent="i">
    <TextInput id="email" type="email" placeholder="Email" required="" autofocus="" autocomplete="username" v-model="form.email" />
    <TextInput id="password" type="password" placeholder="Password" required="" autocomplete="current-password" v-model="form.password" />
    <label class="flex items-center gap-2 pt-1 text-xs text-neutral-600">
      <Checkbox name="remember" v-model:checked="form.remember" />
       Remember me 
    </label>
    <button class="btn-primary !mt-4 w-full" type="submit" :disabled="form.processing"> Log in </button>
    <InputError class="pt-2 text-center" :message="form.errors.email || form.errors.password" />
  </form>
  <div v-if="canResetPassword" class="mt-5">
    <div class="flex items-center gap-4 text-xs font-semibold text-neutral-500">
      <span class="h-px flex-1 bg-neutral-300"></span>
       OR 
      <span class="h-px flex-1 bg-neutral-300"></span>
    </div>
    <Link class="mt-5 block text-center text-sm text-neutral-800 hover:underline" :href="route(&quot;password.request&quot;)"> Forgot password? </Link>
  </div>
</GuestLayout>
</template>
