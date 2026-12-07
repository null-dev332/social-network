<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
const props = defineProps({ status: { type: String } });
const form = useForm({  });
const m = () => {
    form.post(route("verification.send"));
};
const u = computed(() => props.status === "verification-link-sent");
</script>

<template>
<GuestLayout>
  <Head title="Verify email" />
  <h1 class="text-center font-semibold">Check your email</h1>
  <p class="mb-5 mt-2 text-center text-sm text-neutral-500"> We sent you a link to verify your email address. Didn't get it? We can send another one. </p>
  <p v-if="u" class="mb-4 text-center text-sm text-green-600"> A new verification link has been sent. </p>
  <form @submit.prevent="m">
    <button class="btn-primary w-full" type="submit" :disabled="form.processing"> Resend email </button>
  </form>
  <Link class="mt-4 block w-full text-center text-sm text-neutral-500 hover:underline" :href="route(&quot;logout&quot;)" method="post" as="button"> Log out </Link>
</GuestLayout>
</template>
